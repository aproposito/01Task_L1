<?php
interface PaymentMethode {

public function sendPayment(float $amount): string; 

}