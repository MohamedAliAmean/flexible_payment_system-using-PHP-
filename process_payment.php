<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\PaymentFactory;
use App\PaymentException;

echo "<h1>Payment Processing</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $paymentMethodName = $_POST['payment_method'] ?? null;
    $amount = (float) ($_POST['amount'] ?? 0);

    if ($paymentMethodName && $amount > 0) {
        $paymentStrategy = PaymentFactory::create($paymentMethodName);
        $paymentData = $_POST['payment_data'] ?? [];

        if ($paymentStrategy) {
            try {
                
                $success = $paymentStrategy->pay($amount, $paymentData);
                if ($success) {
                    echo "<p style='color:green;'>The payment was processed successfully!</p>";
                } else {
                    echo "<p style='color:red;'>The payment failed for an unknown reason.</p>";
                }
            } catch (PaymentException $e) {
                echo "<p style='color:red;'>A payment error occurred: " . $e->getMessage() . "</p>";
            } catch (\Exception $e) {
                echo "<p style='color:red;'>A general error occurred: " . $e->getMessage() . "</p>";
            }
        } else {
            echo "<p style='color:red;'>Error: The payment method '{$paymentMethodName}' is not supported.</p>";
        }
    } else {
        echo "<p style='color:red;'>Error: Incomplete payment data.</p>";
    }
} else {
    echo "<p>No request to process.</p>";
}

echo '<a href="checkout.php">Back to Checkout Page</a>';