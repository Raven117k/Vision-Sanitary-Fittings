<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - AASHI FAUCETS</title>
    <!-- Bootstrap CSS offline -->
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <!-- Font Awesome offline -->
    <link rel="stylesheet" href="./assets/css/all.min.css">
    <!-- Your custom CSS -->
    <link rel="stylesheet" href="./assets/css/style.css">
    <style>
        /* Contact Page Specific Styles */
        .contact-hero {
            background: linear-gradient(135deg, #f9f9f9 0%, #ffffff 100%);
            padding: 80px 0 40px 0;
            margin-top: 0;
        }

        .contact-content {
            padding: 60px 0;
        }

        .vision-brand {
            color: #da3732;
            font-weight: 700;
        }

        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid #da3732;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .contact-icon {
            width: 70px;
            height: 70px;
            background: #da3732;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            color: white;
            font-size: 1.8rem;
        }

        .contact-form {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-top: 4px solid #da3732;
        }

        .form-control {
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #da3732;
            box-shadow: 0 0 0 0.2rem rgba(218, 55, 50, 0.15);
        }

        .btn-primary-custom {
            background: #da3732;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background: #b72e28;
            transform: translateY(-2px);
        }

        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 400px;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: #da3732;
            border-radius: 2px;
        }

        .section-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 3rem;
        }

        .contact-info h4 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .contact-info p {
            color: #666;
            margin-bottom: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            width: 45px;
            height: 45px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #da3732;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: #da3732;
            color: white;
            transform: translateY(-3px);
        }

        /* Mobile Responsive */
        @media (max-width: 767.98px) {
            .contact-hero {
                padding: 60px 0 30px 0;
            }

            .contact-hero h1 {
                font-size: 2.2rem !important;
            }

            .contact-content {
                padding: 40px 0;
            }

            .section-title {
                font-size: 2rem;
            }

            .contact-card,
            .contact-form {
                padding: 25px 20px;
                margin-bottom: 25px;
            }

            .contact-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .map-container {
                height: 300px;
            }
        }

        @media (max-width: 575.98px) {
            .contact-hero h1 {
                font-size: 1.8rem !important;
            }

            .section-title {
                font-size: 1.7rem;
            }

            .contact-form {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold mb-3">Contact <span class="vision-brand">VISION Sanitary
                            Fittings</span></h1>
                    <p class="lead section-subtitle">Get in touch with us for premium sanitary solutions and exceptional
                        customer service</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="contact-content">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">Get In Touch</h2>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <!-- Address -->
                <div class="col-md-4">
                    <div class="contact-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Our Address</h4>
                        <p>123 Industrial Area, Phase II</p>
                        <p>Gujranwala, Punjab</p>
                        <p>Pakistan</p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="col-md-4">
                    <div class="contact-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Phone Number</h4>
                        <p>+92 300 1234567</p>
                        <p>+92 321 7654321</p>
                    </div>
                </div>

                <!-- Email & WhatsApp -->
                <div class="col-md-4">
                    <div class="contact-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email & WhatsApp</h4>
                        <p>info@visionfaucets.com</p>
                        <p>sales@visionfaucets.com</p>
                        <p>WhatsApp: +92 300 1234567</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Contact Form -->
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="contact-form">
                        <h3 class="mb-4">Send Us a Message</h3>
                        <form id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" id="name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="subject" class="form-label">Subject *</label>
                                        <input type="text" class="form-control" id="subject" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="message" class="form-label">Message *</label>
                                        <textarea class="form-control" id="message" rows="5" required></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-custom btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="col-lg-4">
                    <div class="contact-info">
                        <h4 class="mt-4">Follow Us</h4>
                        <div class="social-links">
                            <a href="#" class="social-link">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="contact-content bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title mb-4">Find Us</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="map-container">
                        <!-- Replace with your actual Google Maps embed code -->
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3401.454994999299!2d74.2187223150852!3d31.520520981371253!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3919045c28d401e5%3A0xb6d14ff5c5d1838a!2sGujranwala%2C%20Punjab%2C%20Pakistan!5e0!3m2!1sen!2s!4v1641234567890!5m2!1sen!2s"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="./assets/js/bootstrap.bundle.min.js"></script>

    <!-- Contact Form Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const contactForm = document.getElementById('contactForm');

            contactForm.addEventListener('submit', function (e) {
                e.preventDefault();

                // Get form values
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const subject = document.getElementById('subject').value;
                const message = document.getElementById('message').value;

                // Simple validation
                if (name && email && subject && message) {
                    // Here you would typically send the form data to your server
                    // For now, we'll just show an alert
                    alert('Thank you for your message, ' + name + '! We will get back to you soon.');
                    contactForm.reset();
                } else {
                    alert('Please fill in all required fields.');
                }
            });

            // Add animation to contact cards on scroll
            const contactCards = document.querySelectorAll('.contact-card');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });

            contactCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
        });
    </script>
</body>

</html>