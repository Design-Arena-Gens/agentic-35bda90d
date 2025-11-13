<?php
$page_title = 'Home';
require_once 'config/database.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-primary mb-3">All In Packaging Solution</h1>
                <p class="lead text-secondary mb-3">Safety & Clean</p>
                <p class="fs-5 mb-4">
                    Your trusted partner for eco-friendly, clean, and safe packaging solutions.
                    We provide premium quality packaging products that protect your food while
                    protecting our environment.
                </p>
                <a href="/shop.php" class="btn btn-primary btn-lg me-3">
                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                </a>
                <a href="/contact.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-envelope me-2"></i>Contact Us
                </a>
            </div>
            <div class="col-lg-6">
                <img src="/assets/images/hero-packaging.jpg" alt="Eco-friendly Packaging" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-4">About AIPS</h2>
                <p class="fs-5 text-muted">
                    All In Packaging Solution (AIPS) is committed to providing sustainable and
                    hygienic packaging solutions for businesses across Nigeria. Our products are
                    designed with safety and cleanliness in mind, ensuring that your customers
                    receive their food in the best possible condition.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center section-title mb-5">Why Choose AIPS?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4>Eco-Friendly</h4>
                    <p class="text-muted">
                        All our products are made from biodegradable and recyclable materials,
                        helping reduce environmental impact.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Safe & Clean</h4>
                    <p class="text-muted">
                        Food-grade materials that meet international safety standards,
                        ensuring hygiene and quality.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h4>Quality Assured</h4>
                    <p class="text-muted">
                        Durable and reliable packaging solutions that protect your products
                        during storage and transport.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center section-title mb-5">Featured Products</h2>
        <div class="row g-4">
            <?php
            $conn = db_connect();
            $sql = "SELECT * FROM products LIMIT 3";
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($product = mysqli_fetch_assoc($result)) {
            ?>
                    <div class="col-md-4">
                        <div class="product-card">
                            <img src="/assets/images/products/<?php echo htmlspecialchars($product['image']); ?>"
                                 class="product-image"
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='/assets/images/placeholder.jpg'">
                            <div class="product-body">
                                <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                                <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="product-price">₦<?php echo number_format($product['price'], 2); ?></span>
                                    <a href="/shop.php" class="btn btn-primary btn-sm">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            db_close($conn);
            ?>
        </div>
        <div class="text-center mt-4">
            <a href="/shop.php" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h2 class="mb-3">Ready to Get Started?</h2>
                <p class="fs-5 mb-4">
                    Explore our range of eco-friendly packaging solutions and make your business more sustainable today.
                </p>
                <a href="/shop.php" class="btn btn-light btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Browse Products
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
