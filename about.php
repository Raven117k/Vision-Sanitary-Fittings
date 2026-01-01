<!-- Header -->
<?php include 'header.php'; ?>
<style>
    /* ========================
   About-Us Page
======================== */

/* About Page Hero Section */
.about-hero {
  background: linear-gradient(135deg, #f9f9f9 0%, #ffffff 100%);
  padding: 60px 0 30px 0;
  margin-top: 0;
}

.about-hero h1 {
  text-align: center;
  color: #da3732;
  font-size: 55px;
  font-weight: 700;
  margin-bottom: 20px;
}

.about-hero .lead {
  font-size: 1.2rem;
  text-align: center;
}

/* About Content */
.about-content {
  padding: 40px 0;
}

.vision-brand {
  color: #da3732;
  font-weight: 700;
}

/* CEO Section */
.ceo-section {
  background: #f8f9fa;
  padding: 40px 0;
  margin-top: 30px;
}

.ceo-card {
  background: white;
  border-radius: 12px;
  padding: 30px 25px;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
  text-align: center;
  max-width: 500px;
  margin: 0 auto;
}

.ceo-signature {
  font-family: cursive;
  font-size: 20px;
  color: #333;
  margin-top: 15px;
}

/* Stats Section */
.stats-section {
  padding: 40px 0;
  background: linear-gradient(135deg, #da3732 0%, #b72e28 100%);
  color: white;
  text-align: center;
}

.stat-number {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 8px;
}

.stat-label {
  font-size: 1rem;
  opacity: 0.9;
}

/* Timeline Styles */
.timeline {
  position: relative;
  padding: 30px 0;
}

.timeline::before {
  content: "";
  position: absolute;
  left: 25px;
  top: 0;
  bottom: 0;
  width: 3px;
  background: #da3732;
  z-index: 1;
}

.timeline-item {
  margin-bottom: 50px;
  position: relative;
  padding-left: 70px;
}

.timeline-content {
  background: white;
  padding: 25px 20px;
  border-radius: 10px;
  box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
  position: relative;
  border-left: 3px solid #da3732;
}

.timeline-year {
  background: #da3732;
  color: white;
  padding: 10px 15px;
  border-radius: 20px;
  font-weight: 700;
  position: absolute;
  left: 0;
  top: 0;
  z-index: 2;
  font-size: 0.9rem;
  min-width: 80px;
  text-align: center;
  transform: translateX(-50%);
}

/* Section Titles */
.section-title {
  font-size: 2rem;
  font-weight: 700;
  color: #333;
  margin-bottom: 1rem;
  position: relative;
}

.section-title::after {
  content: "";
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 3px;
  background: #da3732;
}

.heading-underline {
  width: 80px;
  height: 4px;
  background: #da3732;
  margin: 0 auto 30px auto;
  border-radius: 2px;
}

/* ========================
   Responsive Styles
======================== */

/* Mobile */
@media (max-width: 575.98px) {
  .about-hero {
    padding: 40px 0 20px 0;
  }

  .about-hero h1 {
    font-size: 2rem !important;
    text-align: center;
    margin-bottom: 1rem !important;
  }

  .about-hero .lead {
    font-size: 1.1rem;
  }

  .about-content {
    padding: 30px 0;
  }

  .ceo-card {
    padding: 25px 20px;
    margin: 0 15px;
  }

  .ceo-signature {
    font-size: 18px;
  }

  .stats-section {
    padding: 30px 0;
  }

  .stat-number {
    font-size: 2rem;
  }

  .stat-label {
    font-size: 0.9rem;
  }

  /* Timeline Mobile Fix */
  .timeline::before {
    display: none;
  }

  .timeline-item {
    padding-left: 0;
    margin-bottom: 50px;
    width: 100%;
    text-align: center;
  }

  .timeline-content {
    margin-left: 0;
    width: 90%;
    margin: 0 auto;
    padding: 20px 15px;
    text-align: center;
    border-left: none;
    border-top: 3px solid #da3732;
  }

  .timeline-year {
    left: 50%;
    top: -15px;
    transform: translateX(-50%);
    min-width: 80px;
    font-size: 0.9rem;
    padding: 8px 12px;
  }
}

/* Tablets */
@media (min-width: 576px) and (max-width: 991.98px) {
  .about-hero h1 {
    font-size: 2.5rem !important;
  }

  .timeline::before {
    left: 50%;
    transform: translateX(-50%);
  }

  .timeline-item {
    padding-left: 0;
    width: 100%;
  }

  .timeline-content {
    width: 85%;
    margin: 0 auto;
    margin-top: 40px;
  }

  .timeline-year {
    left: 50%;
    top: -20px;
    transform: translateX(-50%);
    min-width: 100px;
  }
}

/* Large screens */
@media (min-width: 992px) {
  .timeline::before {
    left: 50%;
    transform: translateX(-50%);
  }

  .timeline-item {
    padding-left: 0;
    width: 100%;
    display: flex;
    align-items: center;
    margin-bottom: 60px;
  }

  .timeline-item:nth-child(odd) .timeline-content {
    margin-right: auto;
    margin-left: 0;
    width: 45%;
  }

  .timeline-item:nth-child(even) .timeline-content {
    margin-left: auto;
    margin-right: 0;
    width: 45%;
  }

  .timeline-year {
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    min-width: 100px;
    font-size: 1rem;
  }
}

</style>
<!-- Hero Section -->
<section class="about-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-6 order-2 order-lg-1">
                <h1 class="display-4 fw-bold mb-4">About <span class="vision-brand">VISION Sanitary Fittings</span>
                </h1>
                <p class="lead mb-4 mb-lg-0">Leading the way in premium sanitary fittings and bathroom solutions for
                    over four decades.</p>
            </div>
            <div class="col-12 col-lg-6 order-1 order-lg-2 mb-4 mb-lg-0">
                <img src="./assets/img/logo-banner.jpeg" alt="About VISION Sanitary Fittings" class="img-fluid rounded shadow"
                    style="width: 100%; height: 300px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Company History -->
<section class="about-content">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="text-center mb-5">
                    <h2 class="section-title">Our Journey</h2>
                    <div class="heading-underline"></div>
                </div>

                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">1985</div>
                        <div class="timeline-content">
                            <h4 class="mb-3">Foundation</h4>
                            <p class="mb-0"><span class="vision-brand">VISION Sanitary Fittings</span> was
                                established in 1985 as a registered partnership business with ISO 9001-2000
                                certification.</p>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-year">40 Years</div>
                        <div class="timeline-content">
                            <h4 class="mb-3">Excellence</h4>
                            <p class="mb-0">Over the past 40 years, <span class="vision-brand">VISION Sanitary
                                    Fittings</span> has achieved great success as a professional bathroom products
                                manufacturer, focusing on both quality and service.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="about-content bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10 mx-auto">
                <div class="row">
                    <div class="col-12 col-lg-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h3 class="card-title h4 mb-3">Our Vision</h3>
                                <p class="card-text mb-0"><span class="vision-brand">VISION Sanitary Fittings</span>
                                    is a leading brand in Pakistan developing and promoting new products and
                                    concepts designed to improve our lifestyle.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h3 class="card-title h4 mb-3">Quality & Service</h3>
                                <p class="card-text mb-0">This success combined with the experience gained assures
                                    <span class="vision-brand">VISION Sanitary Fittings</span> will be able to
                                    provide high quality products and specialized services.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 mt-lg-5">
                    <p class="mb-3 mb-lg-4">Our reputation for quality products and services, combined with elite
                        services has increased the demand for <span class="vision-brand">VISION Sanitary
                            Fittings</span> products in our local and worldwide markets.</p>

                    <p class="mb-3 mb-lg-4">In order to keep up pace with the flourishing demand for our products
                        and services, <span class="vision-brand">VISION Sanitary Fittings</span> is now looking for
                        worldwide distributors, who desire the best products and services for their customers and
                        are dedicated to establish a strong reputation in the market.</p>

                    <p class="mb-3 mb-lg-4"><span class="vision-brand">VISION Sanitary Fittings</span> is an
                        evolutionary company, always keeping up to date with the current market trends and
                        developing new ideas and styles to stay ahead of our competitors.</p>

                    <p class="mb-0">Our current line of products includes bathroom accessories like Wall Shower, Tub
                        Mixer, Basin Mixer, Sink Mixer & etc.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row text-center">
            <div class="col-6 col-md-3 mb-4">
                <div class="stat-number">40+</div>
                <div class="stat-label">Years Experience</div>
            </div>
            <div class="col-6 col-md-3 mb-4">
                <div class="stat-number">500+</div>
                <div class="stat-label">Products</div>
            </div>
            <div class="col-6 col-md-3 mb-4">
                <div class="stat-number">50+</div>
                <div class="stat-label">Countries</div>
            </div>
            <div class="col-6 col-md-3 mb-4">
                <div class="stat-number">1000+</div>
                <div class="stat-label">Happy Clients</div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="about-content">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-3 mb-lg-4">Our Mission</h2>
                <p class="lead mb-3">Our goal at <span class="vision-brand">VISION Sanitary Fittings</span> is to
                    produce high quality products for our customers with unique designs at competitive prices.</p>
                <p class="mb-0">Focusing on reliable top quality products and services for our customers ensures
                    that we have long lasting relationships which are fruitful to all.</p>
            </div>
        </div>
    </div>
</section>

<!-- CEO Section -->
<section class="ceo-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 mx-auto">
                <div class="ceo-card">
                    <h3 class="mb-3">Message from Leadership</h3>
                    <p class="mb-3">"At <span class="vision-brand">VISION Sanitary Fittings</span>, we believe in
                        continuous innovation and maintaining the highest standards of quality. Our journey of 40
                        years is a testament to our commitment to excellence."</p>
                    <div class="ceo-signature">Nadeem Ahmed</div>
                    <p class="text-muted mt-2 mb-0">C.E.O at <span class="vision-brand">VISION Sanitary
                            Fittings</span></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="./assets/js/bootstrap.bundle.min.js"></script>

<!-- Mobile Optimization Script -->
<script>
    // Enhance mobile touch experience
    document.addEventListener('DOMContentLoaded', function () {
        // Add touch feedback to cards
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.addEventListener('touchstart', function () {
                this.style.transform = 'translateY(-2px)';
            });
            card.addEventListener('touchend', function () {
                this.style.transform = 'translateY(0)';
            });
        });

        // Optimize images for mobile
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            img.setAttribute('loading', 'lazy');
        });
    });
</script>