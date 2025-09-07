<?php
$orderTotal = 500;
$currency = "USD"; 
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Payment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background-color: #f8f9fa;
    }

    .payment-container {
        max-width: 500px;
        margin: 50px auto;
        padding: 30px;
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .payment-header {
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 15px;
        margin-bottom: 25px;
    }

    #payment_fields>div {
        margin-top: 15px;
    }
    </style>
</head>

<body>

    <div class="container">
        <div class="payment-container">
            <div class="payment-header text-center">
                <h1 class="h3">Checkout</h1>
                <p class="lead">Total Amount: <span class="fw-bold"><?php echo $orderTotal . ' ' . $currency; ?></span>
                </p>
            </div>

            <form action="process_payment.php" method="POST">
                <input type="hidden" name="amount" value="<?php echo $orderTotal; ?>">

                <div class="mb-3">
                    <label for="payment_method" class="form-label">Select Payment Method:</label>
                    <select name="payment_method" id="payment_method" class="form-select form-select-lg" required
                        onchange="showPaymentFields()">
                        <!-- 4. Translate dropdown options -->
                        <option value="" selected>-- Choose a method --</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="fawry">Fawry</option>
                    </select>
                </div>

                <div id="payment_fields">
                    <div id="credit_card_fields" style="display:none;" class="mb-3">
                        <label for="card_number" class="form-label">Card Number:</label>
                        <input type="text" name="payment_data[card_number]" class="form-control"
                            placeholder="xxxx-xxxx-xxxx-xxxx">
                    </div>
                    <div id="paypal_fields" style="display:none;" class="mb-3">
                        <label for="email" class="form-label">PayPal Email:</label>
                        <input type="email" name="payment_data[email]" class="form-control"
                            placeholder="you@example.com">
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Pay Now</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function showPaymentFields() {
        document.querySelectorAll('#payment_fields > div').forEach(div => div.style.display = 'none');

        const selectedMethod = document.getElementById('payment_method').value;

        if (selectedMethod) {
            const fieldsDiv = document.getElementById(selectedMethod + '_fields');
            if (fieldsDiv) {
                fieldsDiv.style.display = 'block';
            }
        }
    }
    </script>

</body>

</html>