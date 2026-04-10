<?php 

class BankTransfer implements PaymentMethode {

    public function sendPayment(float $amount): string {
        return "{$amount} payment done by bank transfer";
    }
}