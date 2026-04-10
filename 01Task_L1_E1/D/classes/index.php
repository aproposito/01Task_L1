<?php
require_once __DIR__. '/PaymentMethode.php';
require_once __DIR__. '/PaymentProcessor.php';
require_once __DIR__. '/BankTransfer.php';
require_once __DIR__. '/PaypalPaymentGateway.php';
require_once __DIR__. '/StripePaymentGateway.php';

$bank = new BankTransfer();
$paypal = new PayPalPaymentGateway();
$stripe = new StripePaymentGateway();

$processor1 = new PaymentProcessor($bank);
$processor2 = new PaymentProcessor($paypal);
$processor3 = new PaymentProcessor($stripe);

echo $processor1->sendPayment(100.0). '<br>'; 
echo $processor2->sendPayment(100.0). '<br>';
echo $processor3->sendPayment(100.0). '<br>';
