<?php

namespace App;

class PaymentContext {
    private PaymentStrategy $strategy;

    public function setStrategy(PaymentStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function executePayment(float $amount) {

        $this->strategy->pay($amount);
    }
}