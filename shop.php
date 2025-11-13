<?php
$page_title = 'Shop';
require_once 'config/database.php';
require_once 'includes/header.php';

// Get filter parameters
$category = isset($_GET['category']) ? mysqli_real_escape_string(db_connect(), $_GET['category']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string(db_connect(), $_GET['search']) : '';

$conn = db_connect();

// Build query
$sql = "SELECT * FROM products WHERE 1=1";

if ($category) {
    $sql .= " AND category = '$category'";
}

if ($search) {
    $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
}

$sql .= " ORDER BY name ASC";
$result = mysqli_query($conn, $sql);

// Get categories
$categories_sql = "SELECT DISTINCT category FROM products ORDER BY category";
$categories_result = mysqli_query($conn, $categories_sql);
?>

<div class="container my-5">
    <h1 class="page-title mb-4">Our Products</h1>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="/shop.php" class="row g-3">
                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search products..."
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php
                        while ($cat = mysqli_fetch_assoc($categories_result)) {
                            $selected = ($category == $cat['category']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($cat['category']) . '" ' . $selected . '>'
                                 . htmlspecialchars($cat['category']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <?php if ($category || $search): ?>
                <a href="/shop.php" class="btn btn-outline-secondary">Clear Filters</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="row g-4">
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while ($product = mysqli_fetch_assoc($result)) {
        ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-card">
                        <img src="/assets/images/products/<?php echo htmlspecialchars($product['image']); ?>"
                             class="product-image"
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             onerror="this.src='/assets/images/placeholder.jpg'">
                        <div class="product-body">
                            <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                            <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="mb-3">
                                <span class="product-price">₦<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                            <form method="POST" action="/cart_handler.php" class="add-to-cart-form">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <div class="input-group mb-2">
                                    <input type="number"
                                           name="quantity"
                                           class="form-control"
                                           value="1"
                                           min="1"
                                           max="<?php echo $product['stock']; ?>">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-cart-plus"></i> Add
                                    </button>
                                </div>
                            </form>
                            <small class="text-muted">
                                <i class="fas fa-box"></i> Stock: <?php echo $product['stock']; ?>
                            </small>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo '<div class="col-12"><div class="alert alert-info">No products found.</div></div>';
        }
        db_close($conn);
        ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
