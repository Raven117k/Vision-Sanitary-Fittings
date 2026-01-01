<?php
include 'header.php';
include 'conn.php';

// Fetch all products from Kitchen category
$stmt = $conn->prepare("SELECT * FROM products WHERE category = 'Kitchen-Sets' ORDER BY id DESC");
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Sets - VISION Sanitary Fittings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #da3732;
            --primary-light: rgba(218, 55, 50, 0.1);
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--gray-50);
            color: var(--gray-900);
            line-height: 1.5;
        }

        /* Container */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }

        /* Hero Section */
        .page-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 16px;
            text-align: center;
        }

        .page-hero h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .page-hero p {
            font-size: 0.95rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Products Section */
        .products-section {
            padding: 40px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.75rem;
        }

        .section-subtitle {
            font-size: 0.9rem;
            color: var(--gray-600);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Products Grid - Fixed Responsive Layout */
        .products-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            width: 100%;
        }

        /* Product Card */
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            position: relative;
            width: 100%;
            margin: 0 auto;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .product-image {
            width: 100%;
            height: 200px;
            position: relative;
            overflow: hidden;
            background: var(--gray-100);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-badge {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            background: var(--primary);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            z-index: 2;
        }

        .product-content {
            padding: 1rem;
        }

        .product-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .product-model {
            color: var(--gray-600);
            font-size: 0.8rem;
            margin-bottom: 0.75rem;
        }

        .product-description {
            color: var(--gray-600);
            font-size: 0.8rem;
            line-height: 1.5;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-meta {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--gray-600);
            font-size: 0.8rem;
        }

        .stars {
            color: #fbbf24;
        }

        .product-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn {
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            flex: 1;
            justify-content: center;
            min-height: 44px; /* Touch-friendly */
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #c53030;
            transform: translateY(-1px);
        }

        /* Stats Bar */
        .stats-bar {
            background: white;
            padding: 2rem 0;
            border-top: 1px solid var(--gray-200);
            border-bottom: 1px solid var(--gray-200);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            color: var(--gray-600);
            font-weight: 500;
            font-size: 0.8rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 2rem 1rem;
            color: var(--gray-600);
        }

        .empty-state-icon {
            font-size: 2.5rem;
            color: var(--gray-300);
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            color: var(--gray-700);
        }

        /* Mobile-First Responsive Breakpoints */

        /* Small tablets and large phones (481px and up) */
        @media (min-width: 481px) {
            .container {
                padding: 0 20px;
            }
            
            .page-hero {
                padding: 50px 20px;
            }

            .page-hero h1 {
                font-size: 2rem;
            }

            .page-hero p {
                font-size: 1rem;
            }

            .products-section {
                padding: 50px 0;
            }

            .section-header {
                margin-bottom: 2.5rem;
            }

            .section-title {
                font-size: 1.75rem;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.25rem;
            }

            .product-image {
                height: 220px;
            }

            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 1.5rem;
            }

            .stat-item h3 {
                font-size: 1.5rem;
            }

            .product-meta {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        /* Tablets and small desktops (769px and up) */
        @media (min-width: 769px) {
            .container {
                padding: 0 24px;
            }

            .page-hero {
                padding: 80px 0;
            }

            .page-hero h1 {
                font-size: 2.5rem;
            }

            .page-hero p {
                font-size: 1.1rem;
            }

            .products-section {
                padding: 80px 0;
            }

            .section-header {
                margin-bottom: 3rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .products-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 1.5rem;
            }

            .product-image {
                height: 240px;
            }

            .product-content {
                padding: 1.25rem;
            }

            .stats-bar {
                padding: 2.5rem 0;
            }
        }

        /* Large desktops (1025px and up) */
        @media (min-width: 1025px) {
            .products-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 2rem;
            }

            .product-image {
                height: 260px;
            }

            .section-title {
                font-size: 2.5rem;
            }
        }

        /* Touch-friendly improvements */
        @media (hover: none) {
            .product-card:hover {
                transform: none;
            }
            
            .btn:hover {
                transform: none;
            }
        }

        /* Improved focus states for accessibility */
        .btn:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        .product-card:focus-within {
            outline: 2px solid var(--primary);
            outline-offset: 4px;
        }

        /* Ensure images are responsive */
        img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="page-hero">
        <div class="container">
            <h1>Premium Kitchen Sets</h1>
            <p>Discover our exquisite collection of kitchen fittings designed to enhance your cooking space with style and functionality</p>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-bar">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3><?php echo $products->num_rows; ?>+</h3>
                    <p>Premium Products</p>
                </div>
                <div class="stat-item">
                    <h3>10 Year</h3>
                    <p>Warranty</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Customer Support</p>
                </div>
                <div class="stat-item">
                    <h3>100%</h3>
                    <p>Quality Guarantee</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Kitchen Collection</h2>
                <p class="section-subtitle">Engineered for durability and designed for modern kitchens</p>
            </div>

            <?php if ($products->num_rows > 0): ?>
                <div class="products-grid">
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php if (!empty($product['img_1'])): ?>
                                    <img src="assets/product-img/<?php echo htmlspecialchars($product['img_1']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['title']); ?>"
                                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjNmNGY2Ii8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iOWNhMGI2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+UHJvZHVjdCBJbWFnZTwvdGV4dD48L3N2Zz4='">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;color:#9ca3af;">
                                        <i class="fas fa-image fa-3x"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                                    <?php 
                                    $discount = (($product['old_price'] - $product['price']) / $product['old_price']) * 100;
                                    ?>
                                    <div class="product-badge">
                                        <?php echo round($discount); ?>% OFF
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="product-content">
                                <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                                <div class="product-model">Model: <?php echo htmlspecialchars($product['model_no']); ?></div>
                                
                                <p class="product-description">
                                    <?php 
                                    $description = $product['descrip'] ?? 'Premium quality kitchen fitting with excellent durability and modern design.';
                                    echo htmlspecialchars($description);
                                    ?>
                                </p>

                                <div class="product-meta">
                                    <div class="product-price">
                                        ₨ <?php echo number_format($product['price'] ?? 0, 0); ?>
                                        <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                                            <span style="font-size: 0.85rem; color: #9ca3af; text-decoration: line-through; margin-left: 0.5rem;">
                                                ₨ <?php echo number_format($product['old_price'], 0); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="product-rating">
                                        <div class="stars">
                                            <?php
                                            $rating = $product['rating'] ?? 4.5;
                                            $fullStars = floor($rating);
                                            $hasHalfStar = ($rating - $fullStars) >= 0.5;
                                            
                                            for ($i = 0; $i < $fullStars; $i++) {
                                                echo '<i class="fas fa-star"></i>';
                                            }
                                            if ($hasHalfStar) {
                                                echo '<i class="fas fa-star-half-alt"></i>';
                                            }
                                            for ($i = $fullStars + ($hasHalfStar ? 1 : 0); $i < 5; $i++) {
                                                echo '<i class="far fa-star"></i>';
                                            }
                                            ?>
                                        </div>
                                        <span>(<?php echo $product['reviews'] ?? '50'; ?>)</span>
                                    </div>
                                </div>

                                <div class="product-actions">
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>No Kitchen Sets Available</h3>
                    <p>We're currently updating our collection. Please check back later.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section class="stats-bar" style="background: var(--gray-50);">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <i class="fas fa-shield-alt fa-2x" style="color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3>10-Year Warranty</h3>
                    <p>Comprehensive protection</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-truck fa-2x" style="color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3>Free Installation</h3>
                    <p>In major cities</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-tint fa-2x" style="color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3>Water Efficient</h3>
                    <p>Save up to 40% water</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-headset fa-2x" style="color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3>24/7 Support</h3>
                    <p>Expert assistance</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>

<?php 
include 'footer.php';
$stmt->close();
$conn->close();
?>