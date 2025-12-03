<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">Company Name</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Team</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold">Welcome to Company Name</h1>
                    <p class="lead">We deliver innovative solutions that drive business success and create lasting value for our clients.</p>
                    <a href="#contact" class="btn btn-primary btn-lg">Get Started</a>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <img src="https://placehold.co/600x400/6366f1/ffffff?text=Hero+Image" alt="Hero" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">About Us</h2>
                    <div class="section-divider"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <h3>Company Profile</h3>
                    <p>Founded in 2020, Company Name has been at the forefront of delivering cutting-edge solutions to businesses worldwide. With a team of passionate professionals and a commitment to excellence, we've helped over 500+ clients achieve their digital transformation goals.</p>
                    <p>Our approach combines innovative thinking with practical execution, ensuring that every project delivers measurable results and exceeds expectations.</p>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="vision-card">
                                <h4>Vision</h4>
                                <p>To be the leading provider of innovative business solutions globally, empowering organizations to thrive in the digital age.</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="mission-card">
                                <h4>Mission</h4>
                                <p>To deliver exceptional value through innovative solutions, outstanding service, and unwavering commitment to our clients' success.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Our Services</h2>
                    <div class="section-divider"></div>
                    <p class="lead">We offer comprehensive solutions tailored to your business needs</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-laptop-code fa-2x"></i>
                        </div>
                        <h4>Web Development</h4>
                        <p>Custom web applications built with the latest technologies to meet your specific business requirements.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-mobile-alt fa-2x"></i>
                        </div>
                        <h4>Mobile Apps</h4>
                        <p>Native and cross-platform mobile applications that deliver exceptional user experiences.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                        <h4>Digital Marketing</h4>
                        <p>Comprehensive digital marketing strategies to increase your online visibility and drive conversions.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-cloud fa-2x"></i>
                        </div>
                        <h4>Cloud Solutions</h4>
                        <p>Scalable cloud infrastructure and migration services to optimize your IT operations.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt fa-2x"></i>
                        </div>
                        <h4>Cybersecurity</h4>
                        <p>Advanced security solutions to protect your digital assets and ensure data integrity.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-robot fa-2x"></i>
                        </div>
                        <h4>AI & Automation</h4>
                        <p>Intelligent automation and AI-powered solutions to streamline your business processes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Our Portfolio</h2>
                    <div class="section-divider"></div>
                    <p class="lead">Check out some of our recent projects</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="portfolio-item">
                        <img src="https://placehold.co/400x300/8b5cf6/ffffff?text=E-Commerce+Platform" alt="Project 1" class="img-fluid rounded">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h5>E-Commerce Platform</h5>
                                <p>Full-featured online shopping experience</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="portfolio-item">
                        <img src="https://placehold.co/400x300/06b6d4/ffffff?text=Mobile+App" alt="Project 2" class="img-fluid rounded">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h5>Health & Fitness App</h5>
                                <p>Mobile application for fitness tracking</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="portfolio-item">
                        <img src="https://placehold.co/400x300/10b981/ffffff?text=Corporate+Website" alt="Project 3" class="img-fluid rounded">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h5>Corporate Website</h5>
                                <p>Professional website for financial services</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="portfolio-item">
                        <img src="https://placehold.co/400x300/f59e0b/ffffff?text=SaaS+Dashboard" alt="Project 4" class="img-fluid rounded">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h5>SaaS Dashboard</h5>
                                <p>Analytics dashboard for business intelligence</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="portfolio-item">
                        <img src="https://placehold.co/400x300/ef4444/ffffff?text=Mobile+Game" alt="Project 5" class="img-fluid rounded">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h5>Mobile Game</h5>
                                <p>Interactive gaming experience</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="portfolio-item">
                        <img src="https://placehold.co/400x300/8b5cf6/ffffff?text=ERP+System" alt="Project 6" class="img-fluid rounded">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h5>ERP System</h5>
                                <p>Enterprise resource planning solution</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Our Team</h2>
                    <div class="section-divider"></div>
                    <p class="lead">Meet our talented professionals</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="team-member text-center">
                        <img src="https://placehold.co/300x300/e2e8f0/64748b?text=John+Doe" alt="John Doe" class="img-fluid rounded-circle mb-3">
                        <h5>John Doe</h5>
                        <p class="text-muted">CEO & Founder</p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="team-member text-center">
                        <img src="https://placehold.co/300x300/e2e8f0/64748b?text=Jane+Smith" alt="Jane Smith" class="img-fluid rounded-circle mb-3">
                        <h5>Jane Smith</h5>
                        <p class="text-muted">CTO</p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="team-member text-center">
                        <img src="https://placehold.co/300x300/e2e8f0/64748b?text=Mike+Johnson" alt="Mike Johnson" class="img-fluid rounded-circle mb-3">
                        <h5>Mike Johnson</h5>
                        <p class="text-muted">Lead Developer</p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-stack-overflow"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="team-member text-center">
                        <img src="https://placehold.co/300x300/e2e8f0/64748b?text=Sarah+Wilson" alt="Sarah Wilson" class="img-fluid rounded-circle mb-3">
                        <h5>Sarah Wilson</h5>
                        <p class="text-muted">Design Director</p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-dribbble"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Contact Us</h2>
                    <div class="section-divider"></div>
                    <p class="lead">Get in touch with us today</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <form id="contactForm" class="contact-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control" id="name" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="email" class="form-control" id="email" placeholder="Your Email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="subject" placeholder="Subject">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" id="message" rows="5" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
                    </form>
                    <div id="formMessage" class="mt-3" style="display: none;"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Company Name</h5>
                    <p>Delivering innovative solutions that drive business success and create lasting value.</p>
                </div>
                <div class="col-md-3">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-white">Home</a></li>
                        <li><a href="#about" class="text-white">About Us</a></li>
                        <li><a href="#services" class="text-white">Services</a></li>
                        <li><a href="#portfolio" class="text-white">Portfolio</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Contact Info</h6>
                    <address>
                        <p><i class="fas fa-map-marker-alt"></i> 123 Business St, City</p>
                        <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                        <p><i class="fas fa-envelope"></i> info@company.com</p>
                    </address>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <p>&copy; 2024 Company Name. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>