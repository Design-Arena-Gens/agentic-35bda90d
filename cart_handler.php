<?php
session_start();
require_once 'config/database.php';

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'add':
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

        if ($product_id > 0 && $quantity > 0) {
            // Get product details
            $conn = db_connect();
            $sql = "SELECT * FROM products WHERE id = $product_id";
            $result = mysqli_query($conn, $sql);

            if ($result && $product = mysqli_fetch_assoc($result)) {
                // Check if product already in cart
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$product_id] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'image' => $product['image'],
                        'quantity' => $quantity
                    ];
                }
                $_SESSION['message'] = 'Product added to cart successfully!';
                $_SESSION['message_type'] = 'success';
            }
            db_close($conn);
        }
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;

    case 'update':
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

        if ($product_id > 0) {
            if ($quantity > 0) {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
                $_SESSION['message'] = 'Cart updated successfully!';
                $_SESSION['message_type'] = 'success';
            } else {
                unset($_SESSION['cart'][$product_id]);
                $_SESSION['message'] = 'Product removed from cart!';
                $_SESSION['message_type'] = 'info';
            }
        }
        header('Location: /cart.php');
        exit;

    case 'remove':
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

        if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            $_SESSION['message'] = 'Product removed from cart!';
            $_SESSION['message_type'] = 'info';
        }
        header('Location: /cart.php');
        exit;

    case 'clear':
        $_SESSION['cart'] = [];
        $_SESSION['message'] = 'Cart cleared!';
        $_SESSION['message_type'] = 'info';
        header('Location: /cart.php');
        exit;

    default:
        header('Location: /shop.php');
        exit;
}
?>
