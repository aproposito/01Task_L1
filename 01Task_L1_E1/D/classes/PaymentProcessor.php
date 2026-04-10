<?php

class PaymentProcessor {
    private PaymentMethode $paymentMethode;

    public function __construct(PaymentMethode $paymentMethode) {
        $this->paymentMethode = $paymentMethode;
    }

    public function sendPayment(float $amount): string {
        return $this->paymentMethode->sendPayment($amount);
    }
}