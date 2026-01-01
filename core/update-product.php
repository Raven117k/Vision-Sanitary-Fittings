<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
ob_start();
include 'conn.php';
include 'header.php';

$categories = ['Bathroom Tap', 'Kitchen-Sets'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid product ID.');
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    die('Product not found.');
}

function uploadImage($inputName, $existingImage)
{
    $uploadDir = '../assets/product-img/';
    if (!empty($_FILES[$inputName]['name'])) {
        $fileName = time() . '_' . basename($_FILES[$inputName]['name']);
        $targetPath = $uploadDir . $fileName;
        move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetPath);
        return $fileName;
    }
    return $existingImage;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $model_no = $_POST['model_no'];
    $descrip = $_POST['descrip'];
    $price = isset($_POST['price']) && is_numeric($_POST['price']) ? $_POST['price'] : 0;
    $old_price = isset($_POST['old_price']) && is_numeric($_POST['old_price']) ? $_POST['old_price'] : 0;
    $colors = $_POST['colors'];
    $warranty = $_POST['warranty'];
    $rating = $_POST['rating'];
    $reviews = $_POST['reviews'];
    $sold_count = $_POST['sold_count'];
    $material = $_POST['material'];
    $cartridge = $_POST['cartridge'];

    $img_1 = uploadImage('img_1', $product['img_1']);
    $img_2 = uploadImage('img_2', $product['img_2']);
    $img_3 = uploadImage('img_3', $product['img_3']);
    $img_4 = uploadImage('img_4', $product['img_4']); // new

    $stmt = $conn->prepare("UPDATE products SET title=?, category=?, model_no=?, price=?, old_price=?, colors=?, warranty=?, rating=?, reviews=?, sold_count=?, material=?, cartridge=?, img_1=?, img_2=?, img_3=?, img_4=?, descrip=? WHERE id=?");
    $stmt->bind_param(
        "sssdsssdiisssssssi",
        $title,
        $category,
        $model_no,
        $price,
        $old_price,
        $colors,
        $warranty,
        $rating,
        $reviews,
        $sold_count,
        $material,
        $cartridge,
        $img_1,
        $img_2,
        $img_3,
        $img_4,
        $descrip,
        $id
    );


    if ($stmt->execute()) {
        header("Location: list-products.php?updated=1");
        exit;
    } else {
        $error = "Error updating product: " . $stmt->error;
    }

    $stmt->close();
}
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #da3732;
            --primary-10: rgba(218, 55, 50, 0.1);
            --primary-20: rgba(218, 55, 50, 0.2);
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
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
            min-height: 100vh;
        }

        .admin-layout {
            min-height: 100vh;
            padding: 0;
        }

        .admin-header {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            padding: 1.5rem 2rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .admin-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gray-900);
        }

        .admin-header p {
            color: var(--gray-600);
            margin-top: 0.25rem;
        }

        .admin-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .form-navigation {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            padding: 1.5rem 2rem;
        }

        .nav-steps {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-step {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            color: var(--gray-600);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .nav-step.active {
            background: white;
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        .nav-step-number {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--gray-300);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .nav-step.active .nav-step-number {
            background: var(--primary);
            color: white;
        }

        .form-sections {
            padding: 2rem;
        }

        .form-section {
            margin-bottom: 3rem;
            opacity: 0.5;
            transition: opacity 0.3s;
        }

        .form-section.active {
            opacity: 1;
        }

        .section-header {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .section-description {
            color: var(--gray-600);
            font-size: 0.875rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
        }

        .required::after {
            content: "*";
            color: var(--primary);
            margin-left: 0.25rem;
        }

        input,
        select,
        textarea {
            padding: 0.75rem 1rem;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.2s;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-10);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .file-upload-container {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .file-upload {
            border: 2px dashed var(--gray-300);
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            transition: all 0.2s;
            cursor: pointer;
            position: relative;
        }

        .file-upload:hover {
            border-color: var(--primary);
            background: var(--primary-10);
        }

        .file-upload input {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload-icon {
            color: var(--gray-400);
            margin-bottom: 0.75rem;
        }

        .file-upload-text {
            font-size: 0.875rem;
            color: var(--gray-600);
        }

        .file-upload-hint {
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-top: 0.5rem;
        }

        .file-name-display {
            font-size: 0.75rem;
            color: var(--primary);
            padding: 0.5rem;
            background: var(--primary-10);
            border-radius: 4px;
            margin-top: 0.5rem;
            display: none;
        }

        .file-name-display.show {
            display: block;
        }

        .current-file {
            margin-top: 0.75rem;
            padding: 0.5rem;
            background: var(--gray-100);
            border-radius: 4px;
            font-size: 0.75rem;
            color: var(--gray-600);
        }

        .current-file strong {
            color: var(--gray-700);
        }

        .form-actions {
            background: var(--gray-50);
            border-top: 1px solid var(--gray-200);
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #c53030;
        }

        .btn-secondary {
            background: white;
            color: var(--gray-700);
            border: 1px solid var(--gray-300);
        }

        .btn-secondary:hover {
            background: var(--gray-50);
        }

        .btn-outline {
            background: transparent;
            color: var(--gray-600);
            border: 1px solid var(--gray-300);
        }

        .btn-outline:hover {
            background: var(--gray-50);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .admin-content {
                padding: 1rem;
            }

            .form-sections {
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .nav-steps {
                flex-direction: column;
                gap: 0.5rem;
            }

            .admin-header {
                padding: 1rem;
            }

            .form-navigation {
                padding: 1rem;
            }

            .form-actions {
                flex-direction: column;
                gap: 1rem;
            }

            .form-actions>div {
                width: 100%;
                display: flex;
                gap: 0.5rem;
            }

            .btn {
                flex: 1;
                justify-content: center;
            }
        }

        /* Utility */
        .hidden {
            display: none;
        }
    </style>
</head>

<body>
    <div class="admin-layout">
        <div class="admin-header">
            <h1>Edit Product</h1>
            <p>Update product details for <?php echo htmlspecialchars($product['title']); ?></p>
        </div>

        <div class="admin-content">
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="form-container">
                <nav class="form-navigation">
                    <ul class="nav-steps">
                        <li class="nav-step active" data-step="1">
                            <span class="nav-step-number">1</span>
                            <span>Basic Info</span>
                        </li>
                        <li class="nav-step" data-step="2">
                            <span class="nav-step-number">2</span>
                            <span>Pricing & Details</span>
                        </li>
                        <li class="nav-step" data-step="3">
                            <span class="nav-step-number">3</span>
                            <span>Media & Description</span>
                        </li>
                    </ul>
                </nav>

                <form method="POST" enctype="multipart/form-data" class="form-sections">
                    <!-- Step 1: Basic Information -->
                    <div class="form-section active" data-step="1">
                        <div class="section-header">
                            <h2 class="section-title">Basic Information</h2>
                            <p class="section-description">Update the fundamental details about your product</p>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label class="required">Product Title</label>
                                <input type="text" name="title" value="<?= htmlspecialchars($product['title']) ?>"
                                    required placeholder="Enter product name">
                            </div>

                            <div class="form-group">
                                <label class="required">Category</label>
                                <select name="category" required>
                                    <option value="">Select category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat) ?>" <?= ($product['category'] == $cat ? 'selected' : '') ?>>
                                            <?= htmlspecialchars($cat) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Model Number</label>
                                <input type="text" name="model_no"
                                    value="<?= htmlspecialchars($product['model_no'] ?? '') ?>" placeholder="CT-103">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Pricing & Details -->
                    <div class="form-section" data-step="2">
                        <div class="section-header">
                            <h2 class="section-title">Pricing & Specifications</h2>
                            <p class="section-description">Update pricing and technical specifications</p>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="required">Current Price (₨)</label>
                                <input type="number" name="price" step="0.01"
                                    value="<?= htmlspecialchars($product['price'] ?? '') ?>" placeholder="12499.00"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Original Price (₨)</label>
                                <input type="number" name="old_price" step="0.01"
                                    value="<?= htmlspecialchars($product['old_price'] ?? '') ?>" placeholder="15999.00">
                            </div>

                            <div class="form-group">
                                <label>Available Colors</label>
                                <input type="text" name="colors"
                                    value="<?= htmlspecialchars($product['colors'] ?? '') ?>"
                                    placeholder="Chrome, Gold, Matte Black">
                            </div>

                            <div class="form-group">
                                <label>Warranty</label>
                                <input type="text" name="warranty"
                                    value="<?= htmlspecialchars($product['warranty'] ?? '') ?>" placeholder="10 Years">
                            </div>

                            <div class="form-group">
                                <label>Material</label>
                                <input type="text" name="material"
                                    value="<?= htmlspecialchars($product['material'] ?? '') ?>"
                                    placeholder="Solid Brass with Chrome Plating">
                            </div>

                            <div class="form-group">
                                <label>Cartridge Type</label>
                                <input type="text" name="cartridge"
                                    value="<?= htmlspecialchars($product['cartridge'] ?? '') ?>"
                                    placeholder="Ceramic Disc (40mm)">
                            </div>

                            <div class="form-group">
                                <label>Rating</label>
                                <input type="number" name="rating" step="0.1" min="0" max="5"
                                    value="<?= htmlspecialchars($product['rating'] ?? '') ?>" placeholder="4.8">
                            </div>

                            <div class="form-group">
                                <label>Reviews Count</label>
                                <input type="number" name="reviews"
                                    value="<?= htmlspecialchars($product['reviews'] ?? '') ?>" placeholder="247">
                            </div>

                            <div class="form-group">
                                <label>Sold Count</label>
                                <input type="number" name="sold_count"
                                    value="<?= htmlspecialchars($product['sold_count'] ?? '') ?>" placeholder="150">
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Media & Description -->
                    <div class="form-section" data-step="3">
                        <div class="section-header">
                            <h2 class="section-title">Media & Description</h2>
                            <p class="section-description">Update product images and detailed description</p>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Main Image</label>
                                <div class="file-upload-container">
                                    <div class="file-upload" id="img1-container">
                                        <div class="file-upload-icon">
                                            <i class="fas fa-cloud-upload-alt fa-2x"></i>
                                        </div>
                                        <div class="file-upload-text">Click to update main image</div>
                                        <div class="file-upload-hint">PNG, JPG, WEBP up to 10MB</div>
                                        <?php if (!empty($product['img_1'])): ?>
                                            <div class="current-file">
                                                <strong>Current:</strong> <?= htmlspecialchars($product['img_1']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="img_1" accept="image/*" id="img1"
                                            onchange="displayFileName(this, 'img1-name')">
                                    </div>
                                    <div class="file-name-display" id="img1-name"></div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Additional Image 1</label>
                                <div class="file-upload-container">
                                    <div class="file-upload" id="img2-container">
                                        <div class="file-upload-icon">
                                            <i class="fas fa-cloud-upload-alt fa-2x"></i>
                                        </div>
                                        <div class="file-upload-text">Click to update second image</div>
                                        <div class="file-upload-hint">PNG, JPG, WEBP up to 10MB</div>
                                        <?php if (!empty($product['img_2'])): ?>
                                            <div class="current-file">
                                                <strong>Current:</strong> <?= htmlspecialchars($product['img_2']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="img_2" accept="image/*" id="img2"
                                            onchange="displayFileName(this, 'img2-name')">
                                    </div>
                                    <div class="file-name-display" id="img2-name"></div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Additional Image 2</label>
                                <div class="file-upload-container">
                                    <div class="file-upload" id="img3-container">
                                        <div class="file-upload-icon">
                                            <i class="fas fa-cloud-upload-alt fa-2x"></i>
                                        </div>
                                        <div class="file-upload-text">Click to update third image</div>
                                        <div class="file-upload-hint">PNG, JPG, WEBP up to 10MB</div>
                                        <?php if (!empty($product['img_3'])): ?>
                                            <div class="current-file">
                                                <strong>Current:</strong> <?= htmlspecialchars($product['img_3']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="img_3" accept="image/*" id="img3"
                                            onchange="displayFileName(this, 'img3-name')">
                                    </div>
                                    <div class="file-name-display" id="img3-name"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Additional Image 3</label>
                                <div class="file-upload-container">
                                    <div class="file-upload" id="img4-container">
                                        <div class="file-upload-icon">
                                            <i class="fas fa-cloud-upload-alt fa-2x"></i>
                                        </div>
                                        <div class="file-upload-text">Click to update fourth image</div>
                                        <div class="file-upload-hint">PNG, JPG, WEBP up to 10MB</div>
                                        <?php if (!empty($product['img_4'])): ?>
                                            <div class="current-file">
                                                <strong>Current:</strong> <?= htmlspecialchars($product['img_4']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="img_4" accept="image/*" id="img4"
                                            onchange="displayFileName(this, 'img4-name')">
                                    </div>
                                    <div class="file-name-display" id="img4-name"></div>
                                </div>
                            </div>


                            <div class="form-group full-width">
                                <label>Product Description</label>
                                <textarea name="descrip"
                                    placeholder="Enter detailed product description..."><?= htmlspecialchars($product['descrip']) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div>
                            <a href="list-products.php" class="btn btn-outline">
                                <i class="fas fa-arrow-left"></i>
                                Back to List
                            </a>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">
                                <i class="fas fa-arrow-left"></i>
                                Previous
                            </button>
                            <button type="button" class="btn btn-primary" id="nextBtn">
                                Next
                                <i class="fas fa-arrow-right"></i>
                            </button>
                            <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">
                                <i class="fas fa-save"></i>
                                Update Product
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Multi-step form functionality
        const steps = document.querySelectorAll('.nav-step');
        const sections = document.querySelectorAll('.form-section');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');
        let currentStep = 1;

        function updateNavigation() {
            // Update step indicators
            steps.forEach((step, index) => {
                if (index + 1 === currentStep) {
                    step.classList.add('active');
                } else {
                    step.classList.remove('active');
                }
            });

            // Update sections
            sections.forEach((section, index) => {
                if (index + 1 === currentStep) {
                    section.classList.add('active');
                } else {
                    section.classList.remove('active');
                }
            });

            // Update buttons
            prevBtn.style.display = currentStep > 1 ? 'inline-flex' : 'none';
            nextBtn.style.display = currentStep < 3 ? 'inline-flex' : 'none';
            submitBtn.style.display = currentStep === 3 ? 'inline-flex' : 'none';
        }

        nextBtn.addEventListener('click', () => {
            if (currentStep < 3) {
                currentStep++;
                updateNavigation();
            }
        });

        prevBtn.addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                updateNavigation();
            }
        });

        // Step navigation
        steps.forEach((step, index) => {
            step.addEventListener('click', () => {
                currentStep = index + 1;
                updateNavigation();
            });
        });

        // File name display functionality
        function displayFileName(input, displayElementId) {
            const displayElement = document.getElementById(displayElementId);

            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                displayElement.textContent = 'New file selected: ' + fileName;
                displayElement.classList.add('show');
            } else {
                displayElement.textContent = '';
                displayElement.classList.remove('show');
            }
        }

        // Form validation before proceeding to next step
        nextBtn.addEventListener('click', function () {
            if (currentStep === 1) {
                // Validate step 1
                const title = document.querySelector('input[name="title"]');
                const category = document.querySelector('select[name="category"]');

                if (!title.value.trim()) {
                    alert('Please enter a product title');
                    title.focus();
                    return false;
                }

                if (!category.value) {
                    alert('Please select a category');
                    category.focus();
                    return false;
                }
            }

            if (currentStep === 2) {
                // Validate step 2
                const price = document.querySelector('input[name="price"]');

                if (!price.value || parseFloat(price.value) <= 0) {
                    alert('Please enter a valid price');
                    price.focus();
                    return false;
                }
            }
        });
    </script>
</body>

</html>

<?php include 'footer.php'; ?>