<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vision Sanitary Fittings</title>
<link rel="shortcut icon" href="assets/img/logo.png" type="image/x-icon">

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="assets/css/all.min.css">

<!-- Custom CSS -->
<link rel="stylesheet" href="assets/css/style.css">

<style>
    /* Nav item container */
    .custom-nav-item {
        position: relative;
        list-style: none;
    }

    /* Nav link */
    .custom-nav-link {
        display: inline-block;
        padding: 10px 15px;
        color: #444;
        text-decoration: none;
        cursor: pointer;
        transition: color 0.3s;
    }

    .custom-nav-link:hover {
        color: #da3732;
    }

    /* Dropdown menu */
    .custom-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 150px;
        background: #fff;
        border: 1px solid #ddd;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 0;
        margin: 0;
        list-style: none;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.2s ease;
        z-index: 100;
    }

    /* Show dropdown when parent is active */
    .custom-nav-item.active .custom-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    /* Dropdown links */
    .custom-dropdown-link {
        display: block;
        padding: 10px 15px;
        color: #444;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }

    .custom-dropdown-link:hover {
        background: #f5f5f5;
        color: #da3732;
    }
</style>
<header class="header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container d-flex justify-content-between align-items-center">

            <!-- Mobile menu toggle -->
            <button class="navbar-toggler me-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Logo -->
            <a class="navbar-brand mx-auto d-flex align-items-center" href="/index.php">
                <img src="/assets/img/logo.png" alt="Vision Sanitary Fittings" class="logo-img">
            </a>

            <!-- Mobile search icon -->
            <a href="#" class="d-block d-lg-none ms-2">
                <i class="fas fa-search fa-lg" style="color:#da3732;"></i>
            </a>

            <!-- Navigation -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>

                    <!-- Custom Products Dropdown -->
                    <li class="custom-nav-item">
                        <a href="#" class="custom-nav-link">Products ▾</a>
                        <ul class="custom-dropdown">
                            <li><a href="bathroom-sets.php" class="custom-dropdown-link">Bathroom Sets</a></li>
                            <li><a href="kitchen-sets.php" class="custom-dropdown-link">Kitchen Sets</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="customer-service.php">Customer Care</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About Us</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact Us</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="assets/vision.pdf" target="blank">Catalogue</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- JS Files -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>

<script>
    // Highlight current page nav link
    document.addEventListener('DOMContentLoaded', function () {
        const currentLocation = window.location.href;
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            if (link.href === currentLocation) link.classList.add('active');
        });
    });

    // Footer collapse on mobile
    document.addEventListener("DOMContentLoaded", function () {
        if (window.innerWidth <= 767) {
            const footerHeaders = document.querySelectorAll(".footer h5");
            footerHeaders.forEach(header => {
                header.addEventListener("click", () => {
                    header.classList.toggle("active");
                    const links = header.nextElementSibling;
                    if (links) links.classList.toggle("show");
                });
            });
        }
    });
</script>

<script>
// Custom dropdown toggle
document.querySelectorAll('.custom-nav-item').forEach(item => {
  item.querySelector('.custom-nav-link').addEventListener('click', e => {
    e.preventDefault();
    item.classList.toggle('active');

    // Close other dropdowns
    document.querySelectorAll('.custom-nav-item').forEach(otherItem => {
      if (otherItem !== item) otherItem.classList.remove('active');
    });
  });
});

// Close dropdown if clicked outside
document.addEventListener('click', e => {
  document.querySelectorAll('.custom-nav-item').forEach(item => {
    if (!item.contains(e.target)) item.classList.remove('active');
  });
});
</script>