<?php
namespace App;

class CreditCardPayment implements PaymentStrategy {
    public function pay(float $amount, array $data = []): bool {
        $cardNumber = $data['card_number'] ?? 'N/A';
        echo "Processing payment of {$amount} EGP with Credit Card: {$cardNumber}.";
        
        return true;
    }
}