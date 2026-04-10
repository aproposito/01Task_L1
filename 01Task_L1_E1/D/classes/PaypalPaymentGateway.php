<?php

class PayPalPaymentGateway implements PaymentMethode {

    public function sendPayment(float $amount): string {
        return "{$amount} payment processed by Paypal";
    }
}