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
        <div class="header"><h1>GYM WEBSITE</h1>
            <label class="toggle-label" for="menu-toggle">☰</label> 
            <input type="checkbox" id="menu-toggle">
            <nav>
                <?php
                navigation("index");
                ?>
            </nav>
        </div>
        <section class="hero-about">
            <h1>Our Journey, Your Strength.</h1>
            <p>Founded with a passion for fitness and a commitment to community, We started as a small neighborhood training space and has grown into a 
                full-featured facility with modern equipment, expert staff, and a loyal membership base. What began as a dream shared by a few trainers has now 
                become a trusted place where people of all ages and goals come to improve their health, push their limits, and build lasting results.
            </p>
        </section>
        <section class="achievements">
            <h2>Our Achievements</h2>
            <ul>
                <li>Helped over 2,000 members reach personal fitness milestones since opening.</li>
                <li>Voted “Best Community Gym” three years in a row by local fitness magazines.</li>
                <li>Successfully ran over 100 fitness events and challenges, including charity bootcamps.</li>
                <li>Partnered with local schools for youth training programs and sports mentoring.</li>
                <li>Opened a dedicated personal training wing in 2025 with top-tier coaching tools.</li>
            </ul>
        </section>
        <section class="our-team">
            <h2> Meet Our Team</h2>
            <div class="team-member">
                <img src="../images/jordan-smith.webp" alt="Jordan Smith">
                <h3>Jordan Smith</h3>
                <h5>Head Coach & Co-Founder</h5>
                <p>Specialist in strength training and sports performance with over 15 years of experience.</p>
            </div>
            <div class="team-member">
                <img src="../images/rachel-lee.webp" alt="rachel lee">
                <h3>Rachel Lee</h3>
                <h5>Personal Training Manager</h5>
                <p>Certified PT and nutrition coach focused on tailored programs for individual goals.</p>
            </div>
            <div class="team-member">
                <img src="../images/carlos-martinez.webp" alt="Carlos Martinez">
                <h3>Carlos Martinez</h3>
                <h5>Group Classes Coordinator</h5>
                <p>Energetic instructor who leads our most popular HIIT and circuit classes.</p>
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