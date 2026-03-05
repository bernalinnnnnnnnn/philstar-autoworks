<?php
require_once 'backend/config.php';

// Check login status
$logged_in = isset($_SESSION['user_id']);
$role = $_SESSION['role'] ?? '';
$user_name = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Philstar Autoworks - Auto Care Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #faf0dc;
            color: #182978;
            line-height: 1.6;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ----- NAVIGATION ----- */
        .navbar {
            background: #182978;
            padding: 15px 0;
            box-shadow: 0 4px 10px rgba(24, 41, 120, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo a {
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            color: #acbfe6;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-links a:hover {
            color: #acbfe6;
        }

        .btn-login, .btn-dashboard {
            background: #6688cc;
            color: white;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-login:hover, .btn-dashboard:hover {
            background: #acbfe6;
            color: #182978;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(172, 191, 230, 0.3);
        }

        .welcome-text {
            color: white;
            font-weight: 500;
            margin-right: 5px;
        }

        /* ----- HERO SECTION ----- */
        .hero {
            background: linear-gradient(135deg, #182978 0%, #6688cc 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
            border-radius: 24px;
            margin: 40px 0;
            box-shadow: 0 15px 30px rgba(24, 41, 120, 0.3);
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        /* ----- BUTTONS ----- */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #6688cc;
            color: white;
            box-shadow: 0 8px 16px rgba(102, 136, 204, 0.3);
        }

        .btn:hover {
            background: #182978;
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(24, 41, 120, 0.3);
        }

        .btn-primary {
            background: #6688cc;
        }

        .btn-secondary {
            background: #acbfe6;
            color: #182978;
            box-shadow: 0 4px 8px rgba(172, 191, 230, 0.3);
        }

        .btn-secondary:hover {
            background: #182978;
            color: white;
        }

        /* ----- SECTIONS ----- */
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #182978;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #6688cc;
            border-radius: 3px;
        }

        /* ----- CARDS ----- */
        .card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #acbfe6;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 35px rgba(24, 41, 120, 0.1);
            border-color: #6688cc;
        }

        .card h3 {
            color: #182978;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card h3 i {
            color: #6688cc;
            font-size: 1.4rem;
        }

        .card p {
            color: #2d3e50;
            line-height: 1.6;
        }

        .card ul {
            list-style: none;
            padding: 0;
        }

        .card ul li {
            padding: 8px 0;
            border-bottom: 1px solid #f0e8d8;
            color: #182978;
        }

        .card ul li:last-child {
            border-bottom: none;
        }

        .card ul li i {
            color: #6688cc;
            margin-right: 8px;
        }

        /* ----- ABOUT SECTION (two‑column) ----- */
        .about-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 50px;
        }

        .about-text p {
            margin-bottom: 15px;
            color: #2d3e50;
        }

        /* ----- SERVICES GRID ----- */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        /* ----- CONTACT GRID ----- */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 50px;
        }

        .contact-item {
            margin-bottom: 10px;
        }

        .map-link {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background: #acbfe6;
            color: #182978;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .map-link:hover {
            background: #6688cc;
            color: white;
        }

        /* ----- FOOTER ----- */
        .footer {
            background: #182978;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
            text-align: center;
        }

        .footer p {
            opacity: 0.8;
        }

        /* ----- RESPONSIVE ----- */
        @media (max-width: 768px) {
            .navbar .container {
                flex-direction: column;
                gap: 15px;
            }
            .nav-links {
                justify-content: center;
            }
            .about-grid {
                grid-template-columns: 1fr;
            }
            .hero h1 {
                font-size: 2.2rem;
            }
            .hero p {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .nav-links {
                flex-direction: column;
                width: 100%;
            }
            .btn-login, .btn-dashboard {
                width: 100%;
                text-align: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-car"></i> Philstar Autoworks
                </a>
            </div>
            <div class="nav-links">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="#services"><i class="fas fa-tools"></i> Services</a>
                <a href="#contact"><i class="fas fa-phone"></i> Contact</a>
                
                <?php if ($logged_in): ?>
                    <span class="welcome-text">Welcome, <?= htmlspecialchars($user_name) ?>!</span>
                    <?php if ($role === 'admin'): ?>
                        <a href="admin_dashboard.php" class="btn-dashboard"><i class="fas fa-tachometer-alt"></i> Admin</a>
                    <?php else: ?>
                        <a href="customer_dashboard.php" class="btn-dashboard"><i class="fas fa-history"></i> My Services</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn-login"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class=
    "container main-content">
        <section id="home">
            <!-- Hero -->
            <div class="hero">
                <h1>Philstar Autoworks</h1>
                <p>Your Trusted Partner in Automotive Excellence</p>
                <a href="inquiry.php" class="btn btn-primary">Schedule Service Now</a>
            </div>

            <!-- About Section -->
            <section>
                <h2 class="section-title">About Our Shop</h2>
                <div class="about-grid">
                    <div class="about-text">
                        <p>With years of dedicated service to the automotive community, Philstar Autoworks has built a reputation for excellence in vehicle diagnostics and repair. Our team of certified technicians combines extensive experience with state-of-the-art diagnostic equipment to provide accurate, efficient solutions for all your automotive needs.</p>
                        <p>We understand that your vehicle is essential to your daily life. That's why we're committed to transparent communication, quality workmanship, and getting you back on the road safely and quickly. From routine maintenance to complex system repairs, we treat every vehicle with the care and attention it deserves.</p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-star"></i> Why Choose Us</h3>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Certified Technicians</li>
                            <li><i class="fas fa-check-circle"></i> Advanced Diagnostics</li>
                            <li><i class="fas fa-check-circle"></i> Quality Parts & Service</li>
                            <li><i class="fas fa-check-circle"></i> Transparent Pricing</li>
                            <li><i class="fas fa-check-circle"></i> Customer Satisfaction</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Services Section -->
            <section id="services">
                <h2 class="section-title">Our Services</h2>
                <div class="services-grid">
                    <div class="card">
                        <h3><i class="fas fa-search"></i> Advanced Diagnostics & Scanning</h3>
                        <p>Comprehensive computer diagnostics using professional-grade equipment to quickly and accurately identify vehicle issues, saving you time and money.</p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-bolt"></i> Electrical & Powertrain Systems</h3>
                        <p>Expert diagnosis and repair of engine management systems, sensors, wiring, and all electrical components to keep your vehicle running smoothly.</p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-cogs"></i> Transmission Services</h3>
                        <p>Complete transmission diagnostics, repair, and maintenance for both automatic and manual transmissions to ensure optimal performance.</p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-wrench"></i> Under Chassis Work</h3>
                        <p>Professional suspension, steering, and undercarriage inspection and repair to maintain vehicle safety and handling characteristics.</p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-microchip"></i> ECU Programming & Calibration</h3>
                        <p>Software updates, engine control unit programming, and system calibration using manufacturer-approved procedures and equipment.</p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-snowflake"></i> Air Conditioning Services</h3>
                        <p>Complete A/C system diagnostics, repair, recharge, and maintenance to keep you comfortable in any weather condition.</p>
                    </div>
                </div>
            </section>

            <!-- Contact Section -->
            <section id="contact">
                <h2 class="section-title">Shop Information</h2>
                <div class="contact-grid">
                    <div class="card">
                        <h3><i class="fas fa-clock"></i> Operating Hours</h3>
                        <p>Monday - Saturday</p>
                        <p>7:30 AM - 5:00 PM</p>
                        <p>Sunday: Closed</p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-phone-alt"></i> Contact Us</h3>
                        <p>Phone: 0919 458 3828</p>
                        <p>Email: kherslyn11@gmail.com</p>
                        <p><strong>Main Branch:</strong> Carlos D. Tibayan Street, Molino 3, Bacoor, Cavite<br>
                            <a href="https://www.google.com/maps/place/Philstar+Autoworks+Molino+3/@14.4016796,120.9751861,845m/data=!3m2!1e3!4b1!4m6!3m5!1s0x3397d3003561a753:0x8f245205f52eb925!8m2!3d14.4016744!4d120.977761!16s%2Fg%2F11w7kl4t05?entry=ttu&g_ep=EgoyMDI2MDIxMS4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="map-link">View on Google Maps</a>
                        </p>
                        <p style="margin-top:10px;"><strong>Extension:</strong> Bahayang Pag-asa, 2A Avenida Rizal, Bacoor, Cavite<br>
                        <a href="https://www.google.com/maps/place/Philstar+auto+works+extension/@14.397797,120.971443,845m/data=!3m2!1e3!4b1!4m6!3m5!1s0x3397d30023b443fb:0x51eb21f7ccde44e0!8m2!3d14.3977918!4d120.9740179!16s%2Fg%2F11zjczfnz2?entry=ttu&g_ep=EgoyMDI2MDIxMS4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="map-link">View on Google Maps</a>
                        </p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-car"></i> We Service</h3>
                        <p><strong>Specialty:</strong> GM, Chevrolet, Cadillac, GMC, Hummer</p>
                        <p>All Makes & Models</p>
                        <p>Domestic & Import Vehicles</p>
                        <p>Cars, SUVs, & Trucks</p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-credit-card"></i> Payment Options</h3>
                        <p>Cash</p>
                        <p>GCash</p>
                        <p>Bank Transfer</p>
                    </div>
                </div>
            </section>
        </section>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Philstar Autoworks. All rights reserved. | Developed by: Bernalyn, Aldridge & Aldrin.</p>
        </div>
    </footer>
</body>
</html>