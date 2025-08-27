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
            navigation('timetable');
            ?>
        </nav>
        </div>
        <section class="class-availability">
            <?php
                viewTimetable($dbConnect,"class");
            ?>
        </section>
        <section class="class-descriptions">
            <?php
                viewClassDesc($dbConnect,"class");
            ?>
        </section>
        <section class="book-trainer">
            <h2>Main Personal Trainers</h2>
            <p>Our personal trainers are here to help you achieve your fitness goals. Whether you're looking to lose weight, build muscle, or improve your overall health, our trainers can provide personalized guidance and support.</p>
            <div class="personal-trainer-cards">
                <?php
                    $trainers = getTrainers($dbConnect);
                    foreach($trainers as $trainer){
                        echo '<div class="trainer-card">';
                        echo '<h3>'.$trainer['name'].'</h3>';
                        echo '<img src="../images/'.$trainer['name'].'.webp" alt="'.$trainer['name'].'">';
                        echo '</div>';
                    }
                ?>
            </div>
        </section>
        <section class="book-trainer <?= (isset($_SESSION['username']) && $_SESSION['position'] == '') ? 'visible' : 'invisible' ?>">
        <h2>Book a Personal Trainer</h2>
            <form method="post">
                <label for="trainer">Select Trainer:</label>
                <select name="trainer" id="trainer">
                    <?php
                        $trainers = getTrainers($dbConnect);
                        foreach($trainers as $trainer){
                            echo '<option value="'.$trainer['name'].'">'.$trainer['name'].'</option>';
                        }
                    ?>
                </select>
                <label for="date">Preferred Date:</label>
                <input type="date" id="date" name="date" required>
                <input type="submit" value="Book Now">
            </form>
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