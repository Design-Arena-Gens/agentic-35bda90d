<?php
$page_title = 'Checkout';
require_once 'config/database.php';
require_once 'includes/header.php';

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart_items)) {
    header('Location: /cart.php');
    exit;
}

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Flutterwave public key (should be in environment variable)
$flutterwave_public_key = getenv('FLUTTERWAVE_PUBLIC_KEY') ?: 'FLWPUBK-YOUR-PUBLIC-KEY-HERE';
?>

<div class="container my-5">
    <h1 class="page-title mb-4">Checkout</h1>

    <div class="row">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Billing Information</h5>
                </div>
                <div class="card-body">
                    <form id="checkout-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Delivery Address *</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state" class="form-label">State *</label>
                                <input type="text" class="form-control" id="state" name="state" required>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                            <span>₦<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>₦<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery:</span>
                        <span class="text-success">FREE</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary">₦<?php echo number_format($total, 2); ?></strong>
                    </div>

                    <button type="button" id="pay-button" class="btn btn-success w-100 btn-lg">
                        <i class="fas fa-lock"></i> Pay with Flutterwave
                    </button>

                    <div class="text-center mt-3">
                        <img src="https://flutterwave.com/images/logo-colored.svg" alt="Flutterwave" height="30">
                        <p class="small text-muted mt-2">Secure payment processing</p>
                    </div>
                </div>
            </div>

            <a href="/cart.php" class="btn btn-outline-primary w-100">
                <i class="fas fa-arrow-left"></i> Back to Cart
            </a>
        </div>
    </div>
</div>

<script src="https://checkout.flutterwave.com/v3.js"></script>
<script>
document.getElementById('pay-button').addEventListener('click', function() {
    const form = document.getElementById('checkout-form');

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const firstName = document.getElementById('first_name').value;
    const lastName = document.getElementById('last_name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;

    FlutterwaveCheckout({
        public_key: "<?php echo $flutterwave_public_key; ?>",
        tx_ref: "AIPS-" + Date.now(),
        amount: <?php echo $total; ?>,
        currency: "NGN",
        payment_options: "card, banktransfer, ussd",
        customer: {
            email: email,
            phone_number: phone,
            name: firstName + " " + lastName
        },
        customizations: {
            title: "All In Packaging Solution",
            description: "Payment for packaging products",
            logo: window.location.origin + "/assets/images/logo.png"
        },
        callback: function(data) {
            if (data.status === "successful") {
                // Save order to database
                fetch('/process_order.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        transaction_id: data.transaction_id,
                        customer_name: firstName + " " + lastName,
                        customer_email: email,
                        customer_phone: phone,
                        address: document.getElementById('address').value,
                        city: document.getElementById('city').value,
                        state: document.getElementById('state').value,
                        total_amount: <?php echo $total; ?>,
                        items: <?php echo json_encode($cart_items); ?>
                    })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        window.location.href = '/order_success.php?order_id=' + result.order_id;
                    } else {
                        alert('Error processing order. Please contact support.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error processing order. Please contact support.');
                });
            } else {
                alert('Payment was not successful. Please try again.');
            }
        },
        onclose: function() {
            console.log('Payment modal closed');
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
