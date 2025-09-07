<?php
namespace App;

interface PaymentStrategy {
    /**
     * @param float
     * @param array
     * @return bool
     */
    public function pay(float $amount, array $data = []): bool;
}