<?php
    session_start();
    include_once('functions/functions.php');
    $dbConnect = dbLink();
    if($dbConnect){
        echo '<!-- Connection established -->';
    }

    $logoutStatus = $_GET['logout'];
    if($logoutStatus == 'logout'){
        $_SESSION['username'] = NULL;
        $_SESSION['password'] = NULL;
        $_SESSION['position'] = NULL;
        $_SESSION['validate'] = NULL;
        session_destroy();
        session_regenerate_id();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="wrapper">
        <div class="header"><h1>GYM WEBSITE</h1>
            <label class="toggle-label" for="menu-toggle">☰</label>
            <input type="checkbox" id="menu-toggle">
            <nav>
                <?php
                navigation("index");
                ?>
            </nav>
        </div>
        <section class="hero">
            <h1>Transform Your Strength, Redefine Your Limits.</h1>
            <p>Unlock your full potential with expert trainers, world-class equipment, and a community that pushes you forward.
                Whether you're lifting for power or training for life—your journey starts here.
            </p>
            <a href="../pages/timetable.php">View Classes</a>
        </section>
        <section class="intro">
            <h2>We're more than just a gym — we're a community.</h2>
            <p>At our gym, we believe in the power of community. Our members are not just individuals; they are part of a supportive network that motivates and inspires each other every day.
                Whether you're a seasoned athlete or just starting your fitness journey, you'll find a welcoming environment where everyone is encouraged to reach their goals.</p>
        </section>
        <section class="services">
            <h2>Our Services</h2>
            <div class="service-item">
                <img src="images/class.webp" alt="class schedule icon">
                <h3>Group Classes</h3>
                <p>High-energy group sessions designed to challenge and inspire. From HIIT to yoga — there's a class for every fitness level.</p>
            </div>
            <div class="service-item">
                <img src="images/personal-trainer.webp" alt="personal trainer icon">
                <h3>Personal Training</h3>
                <p>One-on-one coaching tailored to your goals. Our expert trainers will guide, motivate, and help you get results faster.</p>
            </div>
            <div class="service-item">
                <img src="images/equipment.webp" alt="gym equipment icon">  
                <h3>Equipment</h3>
                <p>State-of-the-art equipment to help you achieve your fitness goals. From free weights to cardio machines, we have everything you need.</p>
            </div>
        </section>
    </div>
    <footer>
        <div class="footer-links-left">
            <h3>Contact Information</h3>
            <p>Phone: (123) 456-7890</p>
            <p>Email:<a href="mailto:gym@example.com"> gym@example.com </a></p>
            <a href="https://www.example.com/contact">Contact Us</a>
        </div>
        <div class="footer-center">
            <h3>Location</h3>
            <p>123 Fitness St, Workout City, Fitland</p>
            <p>Staff Hours: Mon-Fri 6 AM - 10 PM, Sat-Sun 8 AM - 12 PM</p>
        </div>
        <div class="social-media-right">
            <h3>Follow Us</h3>
            <a href="https://www.facebook.com" target="_blank">Facebook</a> |
            <a href="https://www.twitter.com" target="_blank">Twitter</a> |
            <a href="https://www.instagram.com" target="_blank">Instagram</a>
        </div>
    </footer>
</body>
</html>
