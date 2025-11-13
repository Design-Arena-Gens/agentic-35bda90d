<?php
$page_title = 'Order Successful';
require_once 'config/database.php';
require_once 'includes/header.php';

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    header('Location: /shop.php');
    exit;
}

$conn = db_connect();
$sql = "SELECT * FROM orders WHERE id = $order_id";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    header('Location: /shop.php');
    exit;
}

// Get order items
$sql = "SELECT oi.*, p.name, p.image
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = $order_id";
$items_result = mysqli_query($conn, $sql);

db_close($conn);
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-4">
                <div class="success-icon mb-3">
                    <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                </div>
                <h1 class="text-success mb-3">Order Successful!</h1>
                <p class="lead">Thank you for your order. Your payment has been received.</p>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Order ID:</div>
                        <div class="col-sm-8">#<?php echo $order_id; ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Transaction ID:</div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($order['transaction_id']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Customer Name:</div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Email:</div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($order['customer_email']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Phone:</div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Total Amount:</div>
                        <div class="col-sm-8 text-success fw-bold">₦<?php echo number_format($order['total_amount'], 2); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 fw-bold">Order Date:</div>
                        <div class="col-sm-8"><?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="/assets/images/products/<?php echo htmlspecialchars($item['image']); ?>"
                                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                 class="cart-item-image me-3"
                                                 onerror="this.src='/assets/images/placeholder.jpg'">
                                            <span><?php echo htmlspecialchars($item['name']); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₦<?php echo number_format($item['price'], 2); ?></td>
                                    <td>₦<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                A confirmation email has been sent to <strong><?php echo htmlspecialchars($order['customer_email']); ?></strong>
            </div>

            <div class="text-center">
                <a href="/shop.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> Continue Shopping
                </a>
                <a href="/" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-home"></i> Go to Home
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
