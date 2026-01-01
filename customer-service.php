<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Service - AASHI FAUCETS</title>
    <!-- Bootstrap CSS offline -->
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <!-- Font Awesome offline -->
    <link rel="stylesheet" href="./assets/css/all.min.css">
    <!-- Your custom CSS -->
    <link rel="stylesheet" href="./assets/css/style.css">
    <style>
        /* Customer Service Page Specific Styles */
        .service-hero {
            background: linear-gradient(135deg, #f9f9f9 0%, #ffffff 100%);
            padding: 80px 0 40px 0;
            margin-top: 0;
        }

        .service-content {
            padding: 60px 0;
        }

        .vision-brand {
            color: #da3732;
            font-weight: 700;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid #da3732;
            text-align: center;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: #da3732;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            color: white;
            font-size: 2rem;
        }

        .support-form {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-top: 4px solid #da3732;
        }

        .form-control, .form-select {
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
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

        .faq-item {
            border-bottom: 1px solid #e9ecef;
            padding: 20px 0;
        }

        .faq-question {
            color: #333;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .faq-answer {
            color: #666;
            margin-top: 10px;
            display: none;
        }

        .faq-question.active + .faq-answer {
            display: block;
        }

        .support-channels {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
        }

        .channel-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .channel-icon {
            width: 50px;
            height: 50px;
            background: #da3732;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            margin-right: 15px;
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

        .section-title-center::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .section-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 3rem;
        }

        .priority-badge {
            background: #da3732;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 10px;
        }

        .file-upload {
            border: 2px dashed #e9ecef;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload:hover {
            border-color: #da3732;
            background: rgba(218, 55, 50, 0.05);
        }

        .file-upload i {
            font-size: 2.5rem;
            color: #da3732;
            margin-bottom: 15px;
        }

        /* Mobile Responsive */
        @media (max-width: 767.98px) {
            .service-hero {
                padding: 60px 0 30px 0;
            }

            .service-hero h1 {
                font-size: 2.2rem !important;
            }

            .service-content {
                padding: 40px 0;
            }

            .section-title {
                font-size: 2rem;
            }

            .service-card, .support-form {
                padding: 25px 20px;
                margin-bottom: 25px;
            }

            .service-icon {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }

            .channel-item {
                flex-direction: column;
                text-align: center;
            }

            .channel-icon {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 575.98px) {
            .service-hero h1 {
                font-size: 1.8rem !important;
            }

            .section-title {
                font-size: 1.7rem;
            }

            .support-form {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="service-hero">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold mb-3">Customer Service <span class="vision-brand">VISION Sanitary Fittings</span></h1>
                    <p class="lead section-subtitle">Dedicated support for all your sanitary fitting needs</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Services -->
    <section class="service-content">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title section-title-center">How Can We Help You?</h2>
                    <p class="section-subtitle">Choose from our comprehensive support services</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <!-- Technical Support -->
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h4>Technical Support</h4>
                        <p>Get expert assistance with installation, maintenance, and troubleshooting of your sanitary fittings.</p>
                        <ul class="list-unstyled mt-3">
                            <li>• Installation Guidance</li>
                            <li>• Maintenance Tips</li>
                            <li>• Troubleshooting</li>
                            <li>• Product Specifications</li>
                        </ul>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h4>Product Information</h4>
                        <p>Detailed information about our product range, specifications, and compatibility.</p>
                        <ul class="list-unstyled mt-3">
                            <li>• Product Catalogs</li>
                            <li>• Specifications</li>
                            <li>• Compatibility Check</li>
                            <li>• Usage Guidelines</li>
                        </ul>
                    </div>
                </div>

                <!-- Warranty & Claims -->
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Warranty & Claims</h4>
                        <p>Comprehensive warranty support and claim processing for all VISION products.</p>
                        <ul class="list-unstyled mt-3">
                            <li>• Warranty Registration</li>
                            <li>• Claim Processing</li>
                            <li>• Replacement Services</li>
                            <li>• Policy Information</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Support Form -->
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="support-form">
                        <h3 class="mb-4">Submit Support Request <span class="priority-badge">24-48h Response</span></h3>
                        <form id="supportForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fullName" class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" id="fullName" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="contactEmail" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="contactEmail" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phoneNumber" class="form-label">Phone Number *</label>
                                        <input type="tel" class="form-control" id="phoneNumber" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="productModel" class="form-label">Product Model</label>
                                        <input type="text" class="form-control" id="productModel" placeholder="e.g., VF-2024-BM">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="issueType" class="form-label">Issue Type *</label>
                                        <select class="form-select" id="issueType" required>
                                            <option value="">Select Issue Type</option>
                                            <option value="technical">Technical Support</option>
                                            <option value="installation">Installation Help</option>
                                            <option value="warranty">Warranty Claim</option>
                                            <option value="product-info">Product Information</option>
                                            <option value="complaint">Complaint</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="priorityLevel" class="form-label">Priority Level</label>
                                        <select class="form-select" id="priorityLevel">
                                            <option value="low">Low - General Inquiry</option>
                                            <option value="medium" selected>Medium - Need assistance</option>
                                            <option value="high">High - Urgent issue</option>
                                            <option value="critical">Critical - System down</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="issueDescription" class="form-label">Issue Description *</label>
                                        <textarea class="form-control" id="issueDescription" rows="5" placeholder="Please describe your issue in detail..." required></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Attach Files (Optional)</label>
                                        <div class="file-upload" onclick="document.getElementById('fileInput').click()">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p>Click to upload images or documents</p>
                                            <small class="text-muted">Max file size: 10MB</small>
                                            <input type="file" id="fileInput" multiple style="display: none;">
                                        </div>
                                        <div id="fileList" class="mt-2"></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="urgentCallback">
                                        <label class="form-check-label" for="urgentCallback">
                                            Request urgent callback <small class="text-muted">(We'll call within 2 hours)</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-custom btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Support Request
                                    </button>
                                    <small class="d-block mt-2 text-muted">We typically respond within 24-48 hours</small>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Support Channels & FAQ -->
                <div class="col-lg-4">
                    <div class="support-channels mb-4">
                        <h4 class="mb-4">Quick Support Channels</h4>
                        
                        <div class="channel-item">
                            <div class="channel-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Phone Support</h6>
                                <p class="mb-0">+92 300 1234567</p>
                                <small class="text-muted">Mon-Fri: 9AM-6PM</small>
                            </div>
                        </div>
                        
                        <div class="channel-item">
                            <div class="channel-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">WhatsApp</h6>
                                <p class="mb-0">+92 300 1234567</p>
                                <small class="text-muted">24/7 Quick Responses</small>
                            </div>
                        </div>
                        
                        <div class="channel-item">
                            <div class="channel-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Email</h6>
                                <p class="mb-0">support@visionfaucets.com</p>
                                <small class="text-muted">Detailed inquiries</small>
                            </div>
                        </div>
                    </div>

                    <div class="faq-section">
                        <h4 class="mb-4">Frequently Asked Questions</h4>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                What is the warranty period for VISION products?
                                <i class="fas fa-chevron-down ms-auto"></i>
                            </div>
                            <div class="faq-answer">
                                All VISION Sanitary Fittings come with a 10-year warranty against manufacturing defects. Specific terms may vary by product category.
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                How do I register my product warranty?
                                <i class="fas fa-chevron-down ms-auto"></i>
                            </div>
                            <div class="faq-answer">
                                You can register your warranty online through our website, via email at warranty@visionfaucets.com, or by filling out and mailing the warranty card included with your product.
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                Do you provide installation services?
                                <i class="fas fa-chevron-down ms-auto"></i>
                            </div>
                            <div class="faq-answer">
                                Yes, we offer professional installation services through our certified partners. Contact our support team to schedule an installation appointment.
                            </div>
                        </div>
                        
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                What should I do if my product is leaking?
                                <i class="fas fa-chevron-down ms-auto"></i>
                            </div>
                            <div class="faq-answer">
                                First, turn off the water supply. Then contact our technical support team immediately at +92 300 1234567 for emergency assistance and guidance.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    
    <!-- Customer Service Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const supportForm = document.getElementById('supportForm');
            const fileInput = document.getElementById('fileInput');
            const fileList = document.getElementById('fileList');
            
            // Support Form Submission
            supportForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form values
                const fullName = document.getElementById('fullName').value;
                const contactEmail = document.getElementById('contactEmail').value;
                const phoneNumber = document.getElementById('phoneNumber').value;
                const issueType = document.getElementById('issueType').value;
                const priorityLevel = document.getElementById('priorityLevel').value;
                const issueDescription = document.getElementById('issueDescription').value;
                const urgentCallback = document.getElementById('urgentCallback').checked;
                
                // Simple validation
                if (fullName && contactEmail && phoneNumber && issueType && issueDescription) {
                    // Here you would typically send the form data to your server
                    const message = `Thank you, ${fullName}! Your ${priorityLevel} priority support request has been submitted. `;
                    const callbackMessage = urgentCallback ? 'We will call you within 2 hours.' : 'We will respond within 24-48 hours.';
                    
                    alert(message + callbackMessage);
                    supportForm.reset();
                    fileList.innerHTML = '';
                } else {
                    alert('Please fill in all required fields.');
                }
            });
            
            // File Upload Handling
            fileInput.addEventListener('change', function(e) {
                fileList.innerHTML = '';
                const files = e.target.files;
                
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const fileElement = document.createElement('div');
                    fileElement.className = 'd-flex justify-content-between align-items-center p-2 border rounded mb-2';
                    fileElement.innerHTML = `
                        <div>
                            <i class="fas fa-file me-2 text-muted"></i>
                            <span>${file.name}</span>
                            <small class="text-muted">(${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile(this)">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    fileList.appendChild(fileElement);
                }
            });
            
            // Add animation to service cards
            const serviceCards = document.querySelectorAll('.service-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });
            
            serviceCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
        });
        
        // FAQ Toggle Function
        function toggleFAQ(element) {
            element.classList.toggle('active');
            const icon = element.querySelector('i');
            if (element.classList.contains('active')) {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }
        
        // File Removal Function
        function removeFile(button) {
            button.parentElement.remove();
        }
    </script>
</body>

</html>