<?php

namespace App;


use App\PaymentStrategy;
use App\PaymentException;

class FawryPayment implements PaymentStrategy {
    /**
     * {@inheritdoc}
     */
    public function pay(float $amount, array $data = []): bool {

        $customerPhone = $data['phone_number'] ?? 'N/A';

        echo "Generating Fawry payment code for an amount of {$amount} EGP. Please use this code to pay. (Customer phone: {$customerPhone})";
        
        
        return true;
    }
}