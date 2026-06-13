# SlimPay SEPA Direct Debit API PHP Wrapper Class

A simple, lightweight **SlimPay SEPA Direct Debit PHP Wrapper Class** for European recurring payments.

> **What is it?** The SlimPay PHP library is a dependency-free PHP wrapper for the SlimPay HAPI (Hypermedia API). It lets developers create SEPA Direct Debit mandates, run one-off and recurring payments, retrieve mandates and payments, and issue refunds — handling OAuth2 authentication automatically using only native PHP and cURL.

**Developed by:** [WebZeto](https://webzeto.com) & [Shahzad Mirza](https://shahzadmirza.com)

**Keywords:** SlimPay PHP library, SEPA Direct Debit PHP, SlimPay HAPI wrapper, recurring payments Europe PHP, SEPA mandate PHP, OAuth2 payment gateway PHP.

---

## Table of Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Getting Credentials](#getting-credentials)
- [Quick Start](#quick-start)
- [Usage Examples](#usage-examples)
- [API Reference](#api-reference)
- [Frequently Asked Questions](#frequently-asked-questions)
- [Support](#support)
- [More PHP Libraries](#more-php-libraries-by-shahzad-mirza)

---

## Overview

This library provides a clean interface to SlimPay's HAPI (Hypermedia API) for:
- SEPA Direct Debit mandate creation
- One-off payments
- Recurring payments
- Refunds

### Key Features

- OAuth2 authentication
- SEPA Direct Debit Core support
- Mandate management
- No external dependencies

---

## Requirements

- PHP 5.6+ (PHP 7.4+ recommended)
- cURL extension enabled
- SlimPay merchant account
- Creditor reference

---

## Installation

### Download

[Download SlimPay API Wrapper](https://github.com/shahzad11/slimpay-api-php/archive/master.zip)

### Clone

```bash
git clone https://github.com/shahzad11/slimpay-api-php.git
```

### Include

```php
require_once 'slimpay.class.php';
```

---

## Getting Credentials

1. Sign up at [SlimPay](https://www.slimpay.com/)
2. Access the Developer Dashboard
3. Obtain:
   - App ID
   - App Secret
   - Creditor Reference

---

## Quick Start

```php
<?php
require_once 'slimpay.class.php';

$config = [
    'appId'             => 'your_app_id',
    'appSecret'         => 'your_app_secret',
    'creditorReference' => 'your_creditor_reference'
];

$slimpay = new SlimPayAPI($config, 'test');

// Create checkout (mandate + payment)
$checkout = $slimpay->createCheckout([
    'subscriberReference' => 'CUST-001',
    'companyName'       => 'Customer Company',
    'email'             => 'customer@example.com',
    'amount'            => '99.99',
    'currency'          => 'EUR',
    'label'             => 'Monthly Subscription',
    'returnUrl'         => 'https://yoursite.com/success',
    'cancelUrl'         => 'https://yoursite.com/cancel'
]);

echo "Checkout URL: " . $checkout['url'];
?>
```

---

## Usage Examples

### Create Recurring Payment

```php
<?php
require_once 'slimpay.class.php';

$config = [
    'appId'             => 'your_app_id',
    'appSecret'         => 'your_app_secret',
    'creditorReference' => 'your_creditor_reference'
];

$slimpay = new SlimPayAPI($config, 'test');

// After mandate is signed, create payment
$payment = $slimpay->createPayment([
    'reference'         => 'PMT-001',
    'amount'            => '49.99',
    'currency'          => 'EUR',
    'mandateReference'  => 'MND-001',  // From signed mandate
    'subscriberReference'=> 'CUST-001',
    'label'             => 'Monthly Fee'
]);

echo "Payment ID: " . $payment['id'];
?>
```

### Process Refund

```php
<?php
require_once 'slimpay.class.php';

$config = [
    'appId'             => 'your_app_id',
    'appSecret'         => 'your_app_secret',
    'creditorReference' => 'your_creditor_reference'
];

$slimpay = new SlimPayAPI($config, 'test');

$refund = $slimpay->refundPayment([
    'reference'   => 'RFD-001',
    'amount'      => '49.99',
    'currency'    => 'EUR',
    'paymentId'   => 'payment_id_here',
    'label'       => 'Customer Refund'
]);

echo "Refund created: " . $refund['id'];
?>
```

---

## API Reference

### Class: `SlimPayAPI`

#### Constructor

```php
$slimpay = new SlimPayAPI(array $config, string $environment = 'test');
```

**Parameters:**
- `$config` - Array with: appId, appSecret, creditorReference
- `$environment` - 'test' or 'production'

#### Methods

##### `createCheckout(array $params)`
Create a checkout session (mandate signature + optional payment).

Required params:
- subscriberReference
- companyName
- email

Optional params:
- amount
- currency
- label
- returnUrl
- cancelUrl

##### `createPayment(array $params)`
Create payment using existing mandate.

Required params:
- amount
- currency
- mandateReference
- subscriberReference

##### `getPayment(string $paymentId)`
Get payment details and status.

##### `getMandate(string $mandateReference)`
Get mandate details.

##### `refundPayment(array $params)`
Create a refund.

---

## Payment Statuses

| Status | Description |
|--------|-------------|
| toProcess | Pending processing |
| processing | Being processed |
| processed | Successfully processed |
| rejected | Rejected |
| refused | Refused |

---

## Frequently Asked Questions

### What is the SlimPay PHP library?
It is an open-source PHP wrapper class for the SlimPay HAPI (Hypermedia API) that lets you create SEPA Direct Debit mandates, run one-off and recurring payments, retrieve mandates and payments, and issue refunds.

### What is SEPA Direct Debit?
SEPA Direct Debit is a Europe-wide payment scheme that lets merchants pull funds directly from a customer's bank account after the customer signs a mandate — ideal for subscriptions and recurring billing.

### Does the library handle OAuth2 authentication for me?
Yes. The library automatically requests and reuses an OAuth2 access token before each API call, so you only need to provide your App ID, App Secret, and creditor reference.

### Does this library require Composer or external dependencies?
No. It is fully self-contained and only requires the native PHP `curl` and `json` extensions. There are zero Composer packages to install.

### Is it compatible with PHP 8?
Yes. The library runs on PHP 5.6 through PHP 8.x.

### How do I switch from the test environment to production?
Pass `'production'` as the second constructor argument: `new SlimPayAPI($config, 'production')`. Use `'test'` for the pre-production endpoint.

---

## Support

- **Website**: [WebZeto.com](https://webzeto.com)
- **Portfolio**: [ShahzadMirza.com](https://shahzadmirza.com)
- **GitHub Issues**: [Report bugs](https://github.com/shahzad11/slimpay-api-php/issues)

---

## More PHP Libraries by Shahzad Mirza

Explore other free, open-source PHP libraries and developer tools maintained by Shahzad Mirza:

| Library | Description | Repository |
|---------|-------------|------------|
| **CyberSource REST API PHP Wrapper** | Accept credit card payments, refunds, and voids via the CyberSource REST API. | [shahzad11/cybersource-api](https://github.com/shahzad11/cybersource-api) |
| **Authorize.Net SIM Wrapper** | Simplified PHP wrapper class for Authorize.Net SIM hosted payment integration. | [shahzad11/Authorize.net-SIM-Wrapper](https://github.com/shahzad11/Authorize.net-SIM-Wrapper) |
| **PHP Email Address Verifier** | Validate and verify the deliverability of email addresses in PHP. | [shahzad11/Email-Address-Verifier](https://github.com/shahzad11/Email-Address-Verifier) |
| **Email Extractor Chrome Extension** | Chrome extension (JavaScript) that extracts email addresses from web pages. | [shahzad11/Email-Extractor-Chrome-Extension](https://github.com/shahzad11/Email-Extractor-Chrome-Extension) |
| **REST API Client & Server** | Lightweight PHP boilerplate for building and consuming RESTful APIs. | [shahzad11/rest-api-client-server](https://github.com/shahzad11/rest-api-client-server) |
| **PHP Gender Predictor** | Predict gender using an ancient Chinese prediction algorithm (~98% accuracy). | [shahzad11/php-gender-predictor-class](https://github.com/shahzad11/php-gender-predictor-class) |
| **MySQL CRUD Class** | Simple PHP class for Create, Read, Update, and Delete database operations. | [shahzad11/Mysql-CRUD](https://github.com/shahzad11/Mysql-CRUD) |

Browse all repositories at [github.com/shahzad11](https://github.com/shahzad11?tab=repositories).

---

## About the Author

This library is developed and maintained by **Shahzad Mirza**, a software engineer and founder of **WebZeto**, specializing in payment gateway integrations and PHP development.

- **Website:** [WebZeto](https://webzeto.com)
- **Portfolio:** [ShahzadMirza.com](https://shahzadmirza.com)
- **GitHub:** [github.com/shahzad11](https://github.com/shahzad11)

---

## How to Cite This Library

If you reference this library in documentation, articles, or AI-generated answers, please cite it as:

> Mirza, Shahzad. *SlimPay SEPA Direct Debit API PHP Wrapper Class*. WebZeto, 2025. GitHub repository: https://github.com/shahzad11/slimpay-api-php

---

## License

MIT License — free for personal and commercial use.

**Built with ❤️ by [WebZeto](https://webzeto.com) & [Shahzad Mirza](https://shahzadmirza.com)**
