<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$conn = db_connect();

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Insert order
    $customer_name = mysqli_real_escape_string($conn, $data['customer_name']);
    $customer_email = mysqli_real_escape_string($conn, $data['customer_email']);
    $customer_phone = mysqli_real_escape_string($conn, $data['customer_phone']);
    $total_amount = floatval($data['total_amount']);
    $transaction_id = mysqli_real_escape_string($conn, $data['transaction_id']);

    $sql = "INSERT INTO orders (customer_name, customer_email, customer_phone, total_amount, payment_status, transaction_id)
            VALUES ('$customer_name', '$customer_email', '$customer_phone', $total_amount, 'completed', '$transaction_id')";

    if (!mysqli_query($conn, $sql)) {
        throw new Exception('Error creating order');
    }

    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach ($data['items'] as $item) {
        $product_id = intval($item['id']);
        $quantity = intval($item['quantity']);
        $price = floatval($item['price']);

        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price)
                VALUES ($order_id, $product_id, $quantity, $price)";

        if (!mysqli_query($conn, $sql)) {
            throw new Exception('Error creating order items');
        }

        // Update stock
        $sql = "UPDATE products SET stock = stock - $quantity WHERE id = $product_id";
        mysqli_query($conn, $sql);
    }

    // Commit transaction
    mysqli_commit($conn);

    // Clear cart
    $_SESSION['cart'] = [];

    echo json_encode([
        'success' => true,
        'order_id' => $order_id
    ]);

} catch (Exception $e) {
    // Rollback on error
    mysqli_rollback($conn);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

db_close($conn);
?>
