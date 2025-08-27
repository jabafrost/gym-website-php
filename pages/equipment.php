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
                navigation('equipment');
                ?>
            </nav>
        </div>
        <section class="weights-bars">
            <h1>Weights & Bars</h1>
            <div class="equipment-item">
                <img src="../images/barbell.webp" alt="Barbell">
                <h2>Olympic Barbell</h2>
                <p>Heavy-duty bar used for squats, deadlifts, and bench press — essential for strength training.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/zbar.webp" alt="EZ Curl Bar">
                <h2>EZ Curl Bar</h2>
                <p>Shorter bar with a curved grip, designed to reduce wrist strain during curls and tricep exercises.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/dumbell.webp" alt="Dumbbells">
                <h2>Dumbbells Set</h2>
                <p>Standardized plates for adding resistance to barbells and machines, available in various weights.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/kettlebells.webp" alt="Kettlebells">
                <h2>Kettlebells</h2>
                <p>Round weights with a handle, ideal for dynamic moves like swings, snatches, and core workouts.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/trapbar.webp" alt="Trap Bar">
                <h2>Trap Bar</h2>
                <p>Hex-shaped bar used for safer deadlifts, reducing pressure on the lower back and shoulders.</p>
            </div>
        </section>
        <section class="strenght-machines"> 
            <h1>Strength Machines</h1>
            <div class="equipment-item">
                <img src="../images/legpress.webp" alt="Leg Press Machine">
                <h2>Leg Press Machine</h2>
                <p>Targets the quads, glutes, and hamstrings — great for building lower-body strength safely.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/chestpress.webp" alt="Chest Press Machine">
                <h2>Chest Press Machine</h2>
                <p>Simulates a bench press while offering back support and controlled movement.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/latpulldown.webp" alt="Lat Pulldown Machine">
                <h2>Lat Pulldown Machine</h2>
                <p>Works the back and biceps by pulling a bar down toward your chest or behind your neck.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/seatedrow.webp" alt="Seated Row Machine">
                <h2>Seated Row Machine</h2>
                <p>Strengthens the mid-back and shoulders — ideal for posture and pulling strength.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/smith.webp" alt="Smith Machine">
                <h2>Smith Machine</h2>
                <p>A guided barbell system for squats, presses, and more — adds stability and safety.</p>
            </div>
        </section>
        <section class="conditioning-equipment">
            <h1>Conditioning Equipment</h1>
            <div class="equipment-item">
                <img src="../images/battleropes.webp" alt="Battle Ropes">
                <h2>Battle Ropes</h2>
                <p>Thick ropes used for high-intensity, full-body conditioning — great for cardio and endurance.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/plyoboxes.webp" alt="Plyo Boxes">
                <h2>Plyo Boxes</h2>
                <p>Sturdy boxes for jump training (plyometrics), improving explosive power and agility.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/medicineballs.webp" alt="Medicine Balls">
                <h2>Medicine Balls</h2>
                <p>Weighted balls used for throws, slams, and core workouts — helps build speed and coordination.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/dipstation.webp" alt="Dip Station">
                <h2>Bodyweight Dip Station</h2>
                <p>Fixed bars for upper body exercises like dips and leg raises using your own body weight.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/ladder.webp" alt="Agility Ladders">
                <h2>Agility Ladders</h2>
                <p>A floor ladder used for footwork drills — boosts speed, coordination, and cardio fitness.</p>
            </div>
        </section>
        <section class="cardio-equipment">
            <h1>Cardio Equipment</h1>
            <div class="equipment-item">
                <img src="../images/treadmill.webp" alt="Treadmill">
                <h2>Treadmills</h2>
                <p>Perfect for walking, jogging, or running indoors — includes incline and speed settings.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/elliptical.webp" alt="Elliptical Cross Trainer">
                <h2>Elliptical Cross Trainer</h2>
                <p>Low-impact machine that mimics walking or running, working both arms and legs.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/bike.webp" alt="Stationary Bike">
                <h2>Stationary Bikes</h2>
                <p>Great for leg strength and cardio — adjustable resistance and built-in workout programs.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/rowing.webp" alt="Rowing Machine">
                <h2>Rowing Machines</h2>
                <p>Full-body cardio machine simulating rowing — works your back, arms, legs, and core.</p>
            </div>
            <div class="equipment-item">
                <img src="../images/skierg.webp" alt="SkiErg">
                <h2>SkiErg</h2>
                <p>Simulates Nordic skiing — targets upper body and cardio endurance with minimal joint impact.</p>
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