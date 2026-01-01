<?php
include 'header.php';
include 'conn.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Invalid Product ID</p>";
    include 'footer.php';
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<p>Product not found</p>";
    include 'footer.php';
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['title']); ?> - VISION Sanitary Fittings</title>
    <!-- Bootstrap CSS offline -->
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <!-- Font Awesome offline -->
    <link rel="stylesheet" href="./assets/css/all.min.css">
    <!-- Your custom CSS -->
    <link rel="stylesheet" href="./assets/css/style.css">
    <style>
        /* Product Detail Page Specific Styles */
        .product-hero {
            background: linear-gradient(135deg, #f9f9f9 0%, #ffffff 100%);
            padding: 40px 0 20px 0;
            margin-top: 0;
        }

        .product-content {
            padding: 40px 0;
        }

        .vision-brand {
            color: #da3732;
            font-weight: 700;
        }

        .product-gallery {
            position: relative;
        }

        .main-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .main-image img {
            width: 100%;
            height: 500px;
            /* keep your preferred height */
            object-fit: contain;
            /* fit the entire image inside */
            background-color: #FFFFFF;
            /* optional, fills empty space */
        }

        .thumbnail-gallery {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 10px 0;
        }

        .thumbnail {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .thumbnail.active {
            border-color: #da3732;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background-color: #f9f9f9;
        }

        .product-info {
            padding-left: 30px;
        }

        .product-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .product-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .product-price {
            font-size: 2rem;
            font-weight: 700;
            color: #da3732;
            margin-bottom: 20px;
        }

        .product-old-price {
            font-size: 1.3rem;
            color: #999;
            text-decoration: line-through;
            margin-left: 10px;
        }

        .product-discount {
            background: #da3732;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-left: 10px;
        }

        /* FIXED: Product Meta - Responsive Design */
        .product-meta {
            margin: 25px 0;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #da3732;
            transition: all 0.3s ease;
        }

        .meta-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .meta-item i {
            color: #da3732;
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .meta-text {
            flex: 1;
            color: #333;
            font-weight: 500;
        }

        .warranty-badge {
            background: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 8px;
            display: inline-block;
        }

        .color-options {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .color-option {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .color-option.active {
            border-color: #da3732;
            transform: scale(1.1);
        }

        .color-chrome {
            background: linear-gradient(45deg, #c0c0c0, #e8e8e8);
        }

        .color-gold {
            background: linear-gradient(45deg, #ffd700, #daa520);
        }

        .color-matte {
            background: linear-gradient(45deg, #404040, #606060);
        }

        .color-bronze {
            background: linear-gradient(45deg, #cd7f32, #8c7853);
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 2px solid #e9ecef;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            border-color: #da3732;
            color: #da3732;
        }

        .quantity-input {
            width: 60px;
            height: 40px;
            border: 2px solid #e9ecef;
            border-left: none;
            border-right: none;
            text-align: center;
            font-weight: 600;
        }

        .btn-primary-custom {
            background: #da3732;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .btn-primary-custom:hover {
            background: #b72e28;
            transform: translateY(-2px);
        }

        .btn-outline-custom {
            border: 2px solid #da3732;
            color: #da3732;
            background: transparent;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-bottom: 10px;
        }

        .btn-outline-custom:hover {
            background: #da3732;
            color: white;
            transform: translateY(-2px);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
            border-top: 3px solid #da3732;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: #da3732;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin: 0 auto 15px auto;
        }

        .specs-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }

        .specs-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
        }

        .specs-table td:first-child {
            font-weight: 600;
            color: #333;
            width: 30%;
        }

        .specs-table tr:last-child td {
            border-bottom: none;
        }

        .tab-content {
            padding: 30px 0;
        }

        .nav-tabs .nav-link {
            border: none;
            color: #666;
            font-weight: 600;
            padding: 15px 25px;
            border-bottom: 3px solid transparent;
        }

        .nav-tabs .nav-link.active {
            color: #da3732;
            border-bottom: 3px solid #da3732;
            background: transparent;
        }

        .related-products {
            background: #f8f9fa;
            padding: 60px 0;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            margin-bottom: 30px;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-card-body {
            padding: 20px;
        }

        .product-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .product-card-price {
            color: #da3732;
            font-weight: 700;
            font-size: 1.2rem;
        }

        /* Mobile Responsive */
        @media (max-width: 767.98px) {
            .product-hero {
                padding: 30px 0 15px 0;
            }

            .product-info {
                padding-left: 0;
                margin-top: 30px;
            }

            .product-title {
                font-size: 1.8rem;
            }

            .main-image img {
                height: 300px;
            }

            /* FIXED: Responsive meta grid */
            .meta-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .meta-item {
                padding: 10px 12px;
            }

            .meta-item i {
                font-size: 1rem;
                margin-right: 10px;
            }

            .meta-text {
                font-size: 0.9rem;
            }

            .warranty-badge {
                font-size: 0.7rem;
                padding: 3px 6px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .btn-primary-custom,
            .btn-outline-custom {
                width: 100%;
                margin-right: 0;
            }

            .color-options {
                justify-content: center;
            }

            .product-price {
                font-size: 1.8rem;
                text-align: center;
            }

            .product-old-price {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 575.98px) {
            .product-title {
                font-size: 1.6rem;
                text-align: center;
            }

            .product-subtitle {
                text-align: center;
            }

            .product-price {
                font-size: 1.6rem;
            }

            /* FIXED: Extra small screens */
            .meta-item {
                padding: 8px 10px;
            }

            .meta-text {
                font-size: 0.85rem;
            }

            .color-option {
                width: 35px;
                height: 35px;
            }

            .features-grid {
                gap: 15px;
            }

            .feature-card {
                padding: 20px;
            }

            .feature-icon {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
        }

        @media (max-width: 400px) {
            .product-title {
                font-size: 1.4rem;
            }

            .product-price {
                font-size: 1.4rem;
            }

            .meta-grid {
                gap: 8px;
            }

            .meta-item {
                padding: 6px 8px;
            }

            .meta-text {
                font-size: 0.8rem;
            }
        }

        /* Tablet Responsive */
        @media (min-width: 768px) and (max-width: 991.98px) {
            .meta-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .product-info {
                padding-left: 20px;
            }
        }
    </style>

    <!-- Header -->

    <!-- Product Hero -->
    <section class="product-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="./index.php" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Products</a></li>
                    <li class="breadcrumb-item"><a href="#"
                            class="text-decoration-none"><?php echo htmlspecialchars($product['category']); ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?php echo htmlspecialchars($product['title']); ?>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Product Detail -->
    <section class="product-content">
        <div class="container">
            <div class="row">
                <!-- Product Gallery -->
                <div class="col-lg-6">
                    <div class="product-gallery">
                        <div class="main-image">
                            <img src="assets/product-img/<?php echo htmlspecialchars($product['img_1']); ?>"
                                alt="<?php echo htmlspecialchars($product['title']); ?>" id="mainProductImage">
                        </div>
                        <div class="thumbnail-gallery">
                            <?php if ($product['img_1']): ?>
                                <div class="thumbnail active"
                                    onclick="changeImage('assets/product-img/<?php echo htmlspecialchars($product['img_1']); ?>')">
                                    <img src="assets/product-img/<?php echo htmlspecialchars($product['img_1']); ?>"
                                        alt="Product View 1">
                                </div>
                            <?php endif; ?>

                            <?php if ($product['img_2']): ?>
                                <div class="thumbnail"
                                    onclick="changeImage('assets/product-img/<?php echo htmlspecialchars($product['img_2']); ?>')">
                                    <img src="assets/product-img/<?php echo htmlspecialchars($product['img_2']); ?>"
                                        alt="Product View 2">
                                </div>
                            <?php endif; ?>

                            <?php if ($product['img_3']): ?>
                                <div class="thumbnail"
                                    onclick="changeImage('assets/product-img/<?php echo htmlspecialchars($product['img_3']); ?>')">
                                    <img src="assets/product-img/<?php echo htmlspecialchars($product['img_3']); ?>"
                                        alt="Product View 3">
                                </div>
                            <?php endif; ?>

                            <?php if ($product['img_4']): ?>
                                <div class="thumbnail"
                                    onclick="changeImage('assets/product-img/<?php echo htmlspecialchars($product['img_4']); ?>')">
                                    <img src="assets/product-img/<?php echo htmlspecialchars($product['img_4']); ?>"
                                        alt="Product View 4">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <div class="product-info">
                        <h1 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h1>
                        <p class="product-subtitle"><?php echo htmlspecialchars($product['model_no']); ?></p>
                        <!-- <div class="product-price">
                            ₨ <?php echo number_format($product['price'], 0); ?>
                            <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                                <span class="product-old-price">₨
                                    <?php echo number_format($product['old_price'], 0); ?></span>
                                <span class="product-discount">
                                    <?php
                                    $discount = (($product['old_price'] - $product['price']) / $product['old_price']) * 100;
                                    echo round($discount) . '% OFF';
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div> -->
                        <!-- FIXED: Responsive Product Meta Section -->
                        <div class="product-meta">
                            <div class="meta-grid">
                                <div class="meta-item">
                                    <i class="fas fa-star"></i>
                                    <span class="meta-text">
                                        <?php echo $product['rating'] ?? '4.8'; ?>/5
                                        (<?php echo $product['reviews'] ?? '247'; ?> Reviews)
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span class="meta-text">
                                        <?php echo $product['sold_count'] ?? '150'; ?>+ Sold This Month
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <span class="meta-text">
                                        <?php echo $product['warranty'] ?? '10'; ?> Years Warranty
                                        <span class="warranty-badge">Premium</span>
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-truck"></i>
                                    <span class="meta-text">Free Installation in Major Cities</span>
                                </div>
                            </div>
                        </div>

                        <?php if ($product['colors']): ?>
                            <div class="color-selection">
                                <h5>Available Colors:</h5>
                                <div class="color-options">
                                    <?php
                                    $colors = explode(',', $product['colors']);
                                    foreach ($colors as $color):
                                        $colorClass = 'color-' . strtolower(str_replace(' ', '-', trim($color)));
                                        ?>
                                        <div class="color-option <?php echo $colorClass; ?> <?php echo $color === $colors[0] ? 'active' : ''; ?>"
                                            title="<?php echo trim($color); ?>" onclick="selectColor(this)">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="features-grid">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <h6>Water Efficient</h6>
                                <p class="mb-0">Saves up to 30% water</p>
                            </div>
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-bolt"></i>
                                </div>
                                <h6>Quick Response</h6>
                                <p class="mb-0">Instant temperature control</p>
                            </div>
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <h6>Anti-Scale</h6>
                                <p class="mb-0">Prevents lime buildup</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Tabs -->
            <div class="row mt-5">
                <div class="col-12">
                    <ul class="nav nav-tabs" id="productTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                                data-bs-target="#description" type="button" role="tab">Description</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="specifications-tab" data-bs-toggle="tab"
                                data-bs-target="#specifications" type="button" role="tab">Specifications</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="installation-tab" data-bs-toggle="tab"
                                data-bs-target="#installation" type="button" role="tab">Installation</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="productTabsContent">
                        <!-- Description Tab -->
                        <div class="tab-pane fade show active" id="description" role="tabpanel">
                            <h4>Product Description</h4>
                            <p><?php echo nl2br(htmlspecialchars($product['descrip'])); ?></p>
                        </div>

                        <!-- Specifications Tab -->
                        <div class="tab-pane fade" id="specifications" role="tabpanel">
                            <h4>Technical Specifications</h4>
                            <table class="specs-table">
                                <tr>
                                    <td>Product Type</td>
                                    <td><?php echo htmlspecialchars($product['type'] ?? 'Single Lever Basin Mixer'); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Material</td>
                                    <td><?php echo htmlspecialchars($product['material'] ?? 'Solid Brass Body with Chrome Plating'); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Cartridge Type</td>
                                    <td><?php echo htmlspecialchars($product['cartridge'] ?? 'Ceramic Disc (40mm)'); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Warranty</td>
                                    <td><?php echo htmlspecialchars($product['warranty_details'] ?? '10 Years on Cartridge, 5 Years on Finish'); ?>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Installation Tab -->
                        <div class="tab-pane fade" id="installation" role="tabpanel">
                            <h4>Installation Guide</h4>
                            <p>Our <?php echo htmlspecialchars($product['title']); ?> is designed for easy installation.
                                Follow these simple steps:</p>

                            <h5>Professional Installation Recommended</h5>
                            <p>For optimal performance and to maintain warranty, we recommend professional installation.
                                <strong>Free installation available in major cities.</strong>
                            </p>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Note:</strong> Ensure water supply is turned off before installation. Use thread
                                seal tape on all connections.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products Section can be added here with dynamic data -->

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="./assets/js/bootstrap.bundle.min.js"></script>

    <!-- Product Detail Script -->
    <script>
        // Image Gallery Functionality
        function changeImage(src) {
            document.getElementById('mainProductImage').src = src;

            // Update active thumbnail
            const thumbnails = document.querySelectorAll('.thumbnail');
            thumbnails.forEach(thumb => thumb.classList.remove('active'));
            event.currentTarget.classList.add('active');
        }

        // Color Selection
        function selectColor(element) {
            const colors = document.querySelectorAll('.color-option');
            colors.forEach(color => color.classList.remove('active'));
            element.classList.add('active');
        }

        // Quantity Control
        let quantity = 1;

        function increaseQuantity() {
            quantity++;
            document.getElementById('quantity').value = quantity;
        }

        function decreaseQuantity() {
            if (quantity > 1) {
                quantity--;
                document.getElementById('quantity').value = quantity;
            }
        }

        // Add to Cart Functionality
        function addToCart() {
            const selectedColor = document.querySelector('.color-option.active')?.title || 'Default';
            const productName = document.querySelector('.product-title').textContent;
            const priceText = document.querySelector('.product-price').textContent;
            const price = priceText.split('₨')[1].split(' ')[0].trim().replace(',', '');

            alert(`Added to Cart:\n${productName}\nColor: ${selectedColor}\nQuantity: ${quantity}\nTotal: ₨ ${(quantity * parseInt(price)).toLocaleString()}`);
        }
    </script>

    <?php
    $conn->close();
    ?>