<?php
// Start session if needed, but this is a public landing page.
session_name('gnhs_student');
session_start();
// If already logged in, we could change "Login" to "Dashboard" or similar
$isLoggedIn = !empty($_SESSION['loggedIn']) && $_SESSION['userType'] === 'student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GNHS Lost & Found Tracker</title>
    <!-- Modern Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #0f453a; /* Deep green */
            --primary-orange: #f59e0b; 
            --button-beige: #e9dec9;
            --text-light: #ffffff;
            --text-muted: #d1d5db;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        section {
            padding: 5rem 5%;
            min-height: auto;
            position: relative;
            z-index: 1;
        }
        
        .section-title {
            font-size: 2.8rem;
            margin-bottom: 2rem;
            font-weight: 800;
            text-align: center;
            color: var(--primary-orange);
            text-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .section-content {
            max-width: 1100px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.08);
            padding: 3rem;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.15);
            backdrop-filter: blur(20px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .section-content p {
            font-size: 1.25rem;
            line-height: 1.7;
            margin-bottom: 1.2rem;
            color: var(--text-light);
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        .bg-wrapper {
            position: fixed;
            top: -20px; left: -20px; right: -20px; bottom: -20px;
            background-image: url('image.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(15px);
            z-index: -2;
        }

        .bg-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(15, 69, 58, 0.50); /* Dark green 50% transparent overlay */
            z-index: -1;
        }

        /* Navigation */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 1000;
            background-color: rgba(15, 69, 58, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 3rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-light);
            text-decoration: none;
            letter-spacing: -0.5px;
            white-space: nowrap;
        }

        .logo i {
            color: var(--primary-orange);
            font-size: 1.8rem;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.3s, transform 0.2s;
        }

        .nav-links a:hover {
            color: var(--primary-orange);
            transform: translateY(-2px);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .search-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-container input {
            background: transparent;
            border: 1px solid rgba(245, 158, 11, 0.6);
            border-radius: 6px;
            padding: 0.6rem 1rem 0.6rem 2.8rem;
            color: var(--text-light);
            font-size: 0.9rem;
            width: 250px;
            transition: all 0.3s;
        }

        .search-container input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-container input:focus {
            outline: none;
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
            width: 280px;
        }

        .search-container i {
            position: absolute;
            left: 1rem;
            color: var(--primary-orange);
            font-size: 0.95rem;
        }

        .btn {
            padding: 0.7rem 1.8rem;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: none;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-login {
            background-color: var(--primary-orange);
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-login:hover {
            background-color: #d98604;
            box-shadow: 0 6px 12px rgba(245, 158, 11, 0.3);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2rem 5%;
            gap: 4rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
            min-height: calc(100vh - 100px);
        }

        .hero-content {
            flex: 1;
            max-width: 650px;
            animation: slideUp 0.8s ease-out forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-content h1 {
            font-size: 3.8rem;
            line-height: 1.15;
            margin-bottom: 1.8rem;
            font-weight: 800;
            letter-spacing: -1px;
            text-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .hero-content p {
            font-size: 1.15rem;
            line-height: 1.6;
            margin-bottom: 2.5rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        .hero-buttons {
            display: flex;
            gap: 1.2rem;
        }

        .btn-report {
            background-color: var(--button-beige);
            color: var(--bg-color);
        }

        .btn-report:hover {
            background-color: #f7ede1;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-browse {
            background-color: var(--primary-orange);
            color: white;
        }

        .btn-browse:hover {
            background-color: #d98604;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
        }

        .hero-image {
            flex: 1.2;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            position: relative;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.2));
            animation: float 6s ease-in-out infinite;
            z-index: 2;
        }

        /* Decorative Blob behind image */
        .blob {
            position: absolute;
            width: 80%;
            height: 80%;
            background: rgba(233, 222, 201, 0.1);
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            z-index: 1;
            animation: blobShape 8s ease-in-out infinite alternate;
        }

        @keyframes blobShape {
            0% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; transform: scale(1); }
            100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; transform: scale(1.05) rotate(5deg); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            color: var(--text-light);
            font-size: 1.8rem;
            cursor: pointer;
            background: none;
            border: none;
        }

        /* Responsive */
        @media (max-width: 1100px) {
            .hero-content h1 {
                font-size: 3.2rem;
            }
            .search-container input {
                width: 200px;
            }
            .search-container input:focus {
                width: 220px;
            }
            .nav-links {
                gap: 1.2rem;
            }
        }

        @media (max-width: 900px) {
            nav {
                padding: 1.5rem 5%;
            }
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 2rem;
                gap: 3rem;
            }
            .hero-content {
                max-width: 100%;
            }
            .hero-content h1 {
                font-size: 2.8rem;
            }
            .hero-buttons {
                justify-content: center;
            }
            .hero-image {
                justify-content: center;
                width: 100%;
            }
            
            .nav-links, .search-container {
                display: none;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .nav-right {
                gap: 1rem;
            }
        }

        @media (max-width: 500px) {
            .logo {
                font-size: 1.4rem;
            }
            .hero-content h1 {
                font-size: 2.2rem;
            }
            .hero-buttons {
                flex-direction: column;
                width: 100%;
            }
            .btn {
                width: 100%;
            }
        }

        /* Layout for sections with images */
        .section-layout {
            display: flex;
            align-items: center;
            gap: 3rem;
            width: 100%;
        }

        .section-layout.reverse {
            flex-direction: row-reverse;
        }

        .section-text {
            flex: 1;
        }

        .section-image {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .section-image img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            object-fit: contain;
            max-height: 350px;
        }
        
        .section-image img.illustration {
            animation: float 6s ease-in-out infinite;
            filter: drop-shadow(0 15px 25px rgba(0,0,0,0.1));
        }

        @media (max-width: 850px) {
            .section-layout, .section-layout.reverse {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="bg-wrapper"></div>
    <div class="bg-overlay"></div>

    <nav>
        <div class="nav-left">
            <a href="index.php" class="logo">
                <img src="logo.png" alt="GNHS Logo" style="height: 70px; width: auto;">
                GNHS Lost and Found Tracker
            </a>
            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#contact">Contact</a>
                <a href="#support">Help and Support</a>
                <a href="#about">About Us</a>
            </div>
        </div>
        <div class="nav-right">
            <?php if ($isLoggedIn): ?>
                <a href="students.php" class="btn btn-login"><i class="fas fa-columns"></i> Dashboard</a>
            <?php else: ?>
                <a href="student_login.php" class="btn btn-login">Login</a>
            <?php endif; ?>
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <div class="hero" id="home">
        <div class="hero-content">
            <h1>Lost Something On Campus?<br>Let's Help You Find It</h1>
            <p>Searched every corner of campus? Don't stress! Post, search, or report lost and found items in minutes. Reconnect with what matters.</p>
            <div class="hero-buttons">
                <a href="<?php echo $isLoggedIn ? 'students.php' : 'student_login.php'; ?>" class="btn btn-report">Report an Item</a>
                <a href="<?php echo $isLoggedIn ? 'students.php' : 'student_login.php'; ?>" class="btn btn-browse">Browse Lost Items</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="blob"></div>
            <img src="gnhs_hero_img.png" alt="GNHS Students searching for lost items">
        </div>
    </div>

    <!-- Additional Sections for Navigation Links -->
    <section id="contact">
        <h2 class="section-title">Contact Us</h2>
        <div class="section-content">
            <div class="section-layout">
                <div class="section-text" style="text-align: left;">
                    <p>If you need immediate assistance or have any questions regarding the Lost and Found system, please reach out to the school administration or visit the designated office.</p>
                    <p><i class="fas fa-map-marker-alt" style="color:var(--primary-orange); margin-right:10px; width: 20px; text-align:center;"></i> Guipos National High School Campus, Administration Building</p>
                    <p><i class="fas fa-envelope" style="color:var(--primary-orange); margin-right:10px; width: 20px; text-align:center;"></i> admin@gnhs.edu.ph</p>
                    <p><i class="fas fa-phone" style="color:var(--primary-orange); margin-right:10px; width: 20px; text-align:center;"></i> (062) 123-4567</p>
                </div>
                <div class="section-image">
                    <img src="gnhs_contact_img.png" alt="GNHS Contact Illustration" style="border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); object-fit: cover; width: 100%; height: 300px;">
                </div>
            </div>
        </div>
    </section>

    <section id="support">
        <h2 class="section-title">Help & Support</h2>
        <div class="section-content">
            <div class="section-layout reverse">
                <div class="section-text" style="text-align: left;">
                    <h3 style="margin-bottom:1.5rem; color:var(--primary-orange); font-size:1.6rem;">How to use the platform:</h3>
                    <p><strong>1. Report an Item:</strong> If you've found something on campus, log in to your account and submit a detailed report with a photo of the item.</p>
                    <p><strong>2. Browse Lost Items:</strong> Lost something? Browse our real-time database to see if anyone has turned it in.</p>
                    <p><strong>3. Claiming:</strong> If you spot your item, note the details and proceed to the administration office with proof of ownership to retrieve it.</p>
                </div>
                <div class="section-image">
                    <img src="gnhs_support_img.png" alt="GNHS Help and Support Process" class="illustration" style="max-height: 250px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                </div>
            </div>
        </div>
    </section>

    <section id="about" style="margin-bottom: 4rem;">
        <h2 class="section-title">About Us</h2>
        <div class="section-content">
            <div class="section-layout">
                <div class="section-text" style="text-align: left;">
                    <p>The <strong>Guipos National High School Lost and Found Tracker</strong> is a dedicated platform designed to help students and staff easily recover lost items. Our goal is to create a supportive community where lost belongings are quickly reunited with their rightful owners.</p>
                    <p>Whether you've lost a notebook, an ID card, or any other valuable item on campus, our system makes it simple to report, browse, and claim your belongings, ensuring nothing stays lost for long.</p>
                </div>
                <div class="section-image">
                    <img src="image.jpg" alt="GNHS Campus Background" style="border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); object-fit: cover; width: 100%; height: 300px;">
                </div>
            </div>
        </div>
    </section>

</body>
</html>
