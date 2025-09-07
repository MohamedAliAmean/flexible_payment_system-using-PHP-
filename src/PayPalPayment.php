<?php
namespace App;

class PayPalPayment implements PaymentStrategy {
    public function pay(float $amount, array $data = []): bool {
        $email = $data['email'] ?? null;
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new PaymentException("Invalid or missing email for PayPal payment.");
        }
        echo "Redirecting to PayPal for user: {$email}.";
        return true;
    }
}