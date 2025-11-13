<?php
$page_title = 'Orders';
require_once '../config/database.php';
require_once 'header.php';

$conn = db_connect();

// Get order details if order_id is provided
$selected_order = null;
if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    $sql = "SELECT * FROM orders WHERE id = $order_id";
    $result = mysqli_query($conn, $sql);
    $selected_order = mysqli_fetch_assoc($result);

    // Get order items
    if ($selected_order) {
        $sql = "SELECT oi.*, p.name, p.image
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = $order_id";
        $order_items = mysqli_query($conn, $sql);
    }
}

// Get all orders
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
?>

<h2 class="mb-4">Orders Management</h2>

<?php if ($selected_order): ?>
    <div class="mb-3">
        <a href="/admin/orders.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Orders List
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Order #<?php echo $selected_order['id']; ?> Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($selected_order['customer_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($selected_order['customer_email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($selected_order['customer_phone']); ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Total Amount:</strong> ₦<?php echo number_format($selected_order['total_amount'], 2); ?></p>
                    <p><strong>Payment Status:</strong>
                        <span class="badge bg-<?php echo $selected_order['payment_status'] == 'completed' ? 'success' : 'warning'; ?>">
                            <?php echo ucfirst($selected_order['payment_status']); ?>
                        </span>
                    </p>
                    <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($selected_order['transaction_id']); ?></p>
                    <p><strong>Order Date:</strong> <?php echo date('F j, Y g:i A', strtotime($selected_order['created_at'])); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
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
                    <?php while ($item = mysqli_fetch_assoc($order_items)): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="/assets/images/products/<?php echo htmlspecialchars($item['image']); ?>"
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         style="width: 50px; height: 50px; object-fit: cover;"
                                         class="me-3"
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

<?php else: ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                                <td>₦<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $order['payment_status'] == 'completed' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($order['payment_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="/admin/orders.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php
db_close($conn);
require_once 'footer.php';
?>
