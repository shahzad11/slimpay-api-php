<?php
/**
 * SlimPay SEPA Direct Debit API PHP Wrapper Class
 * 
 * A simple, lightweight PHP library for integrating SlimPay SEPA payments.
 * 
 * Developed by: WebZeto (webzeto.com) & Shahzad Mirza (shahzadmirza.com)
 * 
 * @author Shahzad Mirza
 * @website https://webzeto.com
 * @portfolio https://shahzadmirza.com
 * @version 1.0.0
 * @license MIT
 */

class SlimPayAPI {

    /**
     * Configuration Constants
     */
    const TEST_API_ENDPOINT = 'https://api.preprod.slimpay.com/';
    const PRODUCTION_API_ENDPOINT = 'https://api.slimpay.com/';

    /**
     * Merchant Configuration
     */
    private $appId;
    private $appSecret;
    private $creditorReference;
    private $apiEndpoint;
    private $environment;
    private $accessToken;

    /**
     * Constructor
     * 
     * @param array $config Configuration array
     * @param string $environment 'test' or 'production'
     */
    public function __construct($config = [], $environment = 'test') {
        $this->environment = strtolower($environment);
        
        $this->apiEndpoint = ($this->environment === 'production') 
            ? self::PRODUCTION_API_ENDPOINT 
            : self::TEST_API_ENDPOINT;
        
        $this->appId = isset($config['appId']) ? $config['appId'] : '';
        $this->appSecret = isset($config['appSecret']) ? $config['appSecret'] : '';
        $this->creditorReference = isset($config['creditorReference']) ? $config['creditorReference'] : '';
    }
    
    /**
     * Authenticate and get access token
     */
    private function authenticate() {
        $url = $this->apiEndpoint . 'oauth/token';
        
        $authData = [
            'grant_type' => 'client_credentials',
            'scope'      => 'api'
        ];
        
        $headers = [
            'Authorization: Basic ' . base64_encode($this->appId . ':' . $this->appSecret),
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($authData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            $data = json_decode($response, true);
            $this->accessToken = $data['access_token'];
            return true;
        } else {
            throw new Exception('Authentication failed: ' . $response);
        }
    }
    
    /**
     * Create a checkout (mandate + payment)
     */
    public function createCheckout($params) {
        if (empty($this->accessToken)) {
            $this->authenticate();
        }
        
        $url = $this->apiEndpoint . 'checkouts';
        
        $checkoutData = [
            'started' => true,
            'subscriber' => [
                'reference' => isset($params['subscriberReference']) ? $params['subscriberReference'] : ('SUB-' . uniqid()),
                'companyName' => isset($params['companyName']) ? $params['companyName'] : '',
                'email' => isset($params['email']) ? $params['email'] : ''
            ],
            'items' => [
                [
                    'type' => 'signMandate',
                    'mandate' => [
                        'reference' => isset($params['mandateReference']) ? $params['mandateReference'] : ('MND-' . uniqid()),
                        'signatory' => [
                            'companyName' => isset($params['companyName']) ? $params['companyName'] : '',
                            'email' => isset($params['email']) ? $params['email'] : ''
                        ]
                    ]
                ]
            ],
            'mandate' => [
                'reference' => isset($params['mandateReference']) ? $params['mandateReference'] : ('MND-' . uniqid()),
                'signatory' => [
                    'companyName' => isset($params['companyName']) ? $params['companyName'] : '',
                    'email' => isset($params['email']) ? $params['email'] : ''
                ]
            ],
            'creditor' => [
                'reference' => $this->creditorReference
            ],
            'returnUrl' => isset($params['returnUrl']) ? $params['returnUrl'] : '',
            'cancelUrl' => isset($params['cancelUrl']) ? $params['cancelUrl'] : ''
        ];
        
        // Add payment if specified
        if (isset($params['amount']) && isset($params['currency'])) {
            $checkoutData['items'][] = [
                'type' => 'payment',
                'payment' => [
                    'reference' => isset($params['paymentReference']) ? $params['paymentReference'] : ('PMT-' . uniqid()),
                    'amount' => $params['amount'],
                    'currency' => $params['currency'],
                    'scheme' => 'SEPA.DIRECT_DEBIT.CORE',
                    'label' => isset($params['label']) ? $params['label'] : 'Payment'
                ]
            ];
        }
        
        return $this->makeRequest('POST', $url, $checkoutData);
    }
    
    /**
     * Create a payment using existing mandate
     */
    public function createPayment($params) {
        if (empty($this->accessToken)) {
            $this->authenticate();
        }
        
        $url = $this->apiEndpoint . 'payments';
        
        $paymentData = [
            'reference' => isset($params['reference']) ? $params['reference'] : ('PMT-' . uniqid()),
            'amount' => $params['amount'],
            'currency' => $params['currency'],
            'scheme' => 'SEPA.DIRECT_DEBIT.CORE',
            'label' => isset($params['label']) ? $params['label'] : 'Payment',
            'creditor' => [
                'reference' => $this->creditorReference
            ],
            'mandate' => [
                'reference' => $params['mandateReference']
            ],
            'subscriber' => [
                'reference' => $params['subscriberReference']
            ]
        ];
        
        return $this->makeRequest('POST', $url, $paymentData);
    }
    
    /**
     * Get payment status
     */
    public function getPayment($paymentId) {
        if (empty($this->accessToken)) {
            $this->authenticate();
        }
        
        $url = $this->apiEndpoint . 'payments/' . $paymentId;
        return $this->makeRequest('GET', $url);
    }
    
    /**
     * Get mandate details
     */
    public function getMandate($mandateReference) {
        if (empty($this->accessToken)) {
            $this->authenticate();
        }
        
        $url = $this->apiEndpoint . 'mandates/' . $mandateReference;
        return $this->makeRequest('GET', $url);
    }
    
    /**
     * Refund a payment
     */
    public function refundPayment($params) {
        if (empty($this->accessToken)) {
            $this->authenticate();
        }
        
        $url = $this->apiEndpoint . 'refunds';
        
        $refundData = [
            'reference' => isset($params['reference']) ? $params['reference'] : ('RFD-' . uniqid()),
            'amount' => $params['amount'],
            'currency' => $params['currency'],
            'payment' => $params['paymentId'],
            'creditor' => [
                'reference' => $this->creditorReference
            ],
            'label' => isset($params['label']) ? $params['label'] : 'Refund'
        ];
        
        return $this->makeRequest('POST', $url, $refundData);
    }
    
    /**
     * Make API request
     */
    private function makeRequest($method, $url, $data = null) {
        $headers = [
            'Authorization: Bearer ' . $this->accessToken,
            'Content-Type: application/json',
            'Accept: application/hal+json',
            'User-Agent: WebZeto-SlimPay-PHP/1.0.0'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            throw new Exception('cURL Error: ' . $curlError);
        }
        
        $responseData = json_decode($response, true);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            return $responseData;
        } else {
            $errorMessage = isset($responseData['message']) ? $responseData['message'] : 'API Error';
            throw new Exception(sprintf('SlimPay API Error (%d): %s', $httpCode, $errorMessage));
        }
    }
}
?>
