<?php
/**
 * SlimPay API - Example Usage
 */

require_once 'slimpay.class.php';

// Configuration
$config = [
    'appId'             => 'your_app_id_here',
    'appSecret'         => 'your_app_secret_here',
    'creditorReference' => 'your_creditor_reference_here'
];

$environment = 'test';

// ==================== EXAMPLE 1: Create Checkout (Mandate + Payment) ====================
try {
    echo "=== Example 1: Create Checkout ===\n\n";
    
    $slimpay = new SlimPayAPI($config, $environment);
    
    $checkout = $slimpay->createCheckout([
        'subscriberReference' => 'CUST-' . time(),
        'companyName'         => 'ACME Corporation',
        'email'               => 'billing@acme.com',
        'mandateReference'    => 'MND-' . uniqid(),
        'amount'              => '99.99',
        'currency'            => 'EUR',
        'label'               => 'Monthly Subscription - Premium Plan',
        'paymentReference'    => 'PMT-' . uniqid(),
        'returnUrl'           => 'https://yoursite.com/payment/success',
        'cancelUrl'           => 'https://yoursite.com/payment/cancel'
    ]);
    
    echo "✓ Checkout Created!\n";
    echo "  Checkout ID: " . $checkout['id'] . "\n";
    echo "  Checkout URL: " . $checkout['url'] . "\n";
    echo "  State: " . $checkout['state'] . "\n";
    echo "\n  → Redirect customer to: " . $checkout['url'] . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 2: Create Payment (Existing Mandate) ====================
try {
    echo "=== Example 2: Create Payment with Existing Mandate ===\n\n";
    
    $slimpay = new SlimPayAPI($config, $environment);
    
    $payment = $slimpay->createPayment([
        'reference'         => 'PMT-' . time(),
        'amount'            => '149.99',
        'currency'          => 'EUR',
        'mandateReference'  => 'your_signed_mandate_ref',
        'subscriberReference'=> 'CUST-12345',
        'label'             => 'Invoice #12345 - March 2024'
    ]);
    
    echo "✓ Payment Created!\n";
    echo "  Payment ID: " . $payment['id'] . "\n";
    echo "  Reference: " . $payment['reference'] . "\n";
    echo "  Amount: " . $payment['amount'] . " " . $payment['currency'] . "\n";
    echo "  State: " . $payment['state'] . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 3: Get Payment Status ====================
try {
    echo "=== Example 3: Get Payment Status ===\n\n";
    
    $slimpay = new SlimPayAPI($config, $environment);
    
    $paymentId = 'your_payment_id_here';
    
    $payment = $slimpay->getPayment($paymentId);
    
    echo "Payment Details:\n";
    echo "  ID: " . $payment['id'] . "\n";
    echo "  Reference: " . $payment['reference'] . "\n";
    echo "  Amount: " . $payment['amount'] . " " . $payment['currency'] . "\n";
    echo "  State: " . $payment['state'] . "\n";
    echo "  Label: " . $payment['label'] . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 4: Get Mandate Details ====================
try {
    echo "=== Example 4: Get Mandate Details ===\n\n";
    
    $slimpay = new SlimPayAPI($config, $environment);
    
    $mandateReference = 'your_mandate_reference_here';
    
    $mandate = $slimpay->getMandate($mandateReference);
    
    echo "Mandate Details:\n";
    echo "  Reference: " . $mandate['reference'] . "\n";
    echo "  State: " . $mandate['state'] . "\n";
    if (isset($mandate['signatory'])) {
        echo "  Signatory: " . ($mandate['signatory']['companyName'] ?? $mandate['signatory']['honorific'] . ' ' . $mandate['signatory']['familyName']) . "\n";
    }
    echo "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 5: Process Refund ====================
try {
    echo "=== Example 5: Process Refund ===\n\n";
    
    $slimpay = new SlimPayAPI($config, $environment);
    
    $refund = $slimpay->refundPayment([
        'reference'   => 'RFD-' . time(),
        'amount'      => '49.99',
        'currency'    => 'EUR',
        'paymentId'   => 'original_payment_id',
        'label'       => 'Refund - Customer Request'
    ]);
    
    echo "✓ Refund Created!\n";
    echo "  Refund ID: " . $refund['id'] . "\n";
    echo "  Reference: " . $refund['reference'] . "\n";
    echo "  Amount: " . $refund['amount'] . " " . $refund['currency'] . "\n";
    echo "  State: " . $refund['state'] . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

echo "=== End of Examples ===\n";
?>
