<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if($dbConnect){
        echo '<!-- Connection established -->';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="wrapper">
        <div class="header"><h1>GYM</h1>
        <label class="toggle-label" for="menu-toggle">☰</label>
        <input type="checkbox" id="menu-toggle">
        <nav>
            <?php
            navigation('index');
            ?>
        </nav>
        </div>
        <section class="contact-intro">
            <h1>CONTACT US</h1>
            <p>Have questions about classes, memberships, or personal training? We're here to help! Fill out the form below or drop by the gym — we'd love to hear from you.</p>
        </section>
        <section class="contact-form">
            <form action="submit_contact.php" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name*" required>
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number*" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address*" required>
                <label for="message">Message:</label>
                <textarea id="message" name="message" placeholder="Type your message here*" rows="5" required></textarea>
                <input type="submit" value="Send Message">
            </form>
        </section>
        <section class="contact-info">
            <h2>Contact Information</h2>
            <div class="contact-left">
                <h3>Address</h3>
                <p>123 Fitness St, Workout City, Fitland</p>
                <h3>Phone</h3>
                <p>(123) 456-7890</p>
                <h3>Email</h3>
                <p><a href="mailto:gym@example.com">gym@example.com</a></p>
            </div>
            <div class="contact-right">
                <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d4190.159392399539!2d153.3856871055814!3d-27.978900889769996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sembed%20map!5e0!3m2!1sen!2sau!4v1749650286471!5m2!1sen!2sau" 
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </section>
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
    </div>
</body>
</html>