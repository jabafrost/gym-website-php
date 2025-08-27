<?php
 session_start();
include_once('../functions/functions.php');
$dbConnect = dbLink();
if($dbConnect){
    echo '<!-- Connection established -->';
}
if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
    <script>alert("Class added successfully!");
         if (window.history.replaceState) {
            const cleanUrl = window.location.origin + window.location.pathname;
            window.history.replaceState(null, null, cleanUrl);
        }
    </script>
<?php endif;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>    
    <link rel="stylesheet" href="../css/style.css">
    <style>
    </style>
</head>
<body>
    <div class="wrapper">
    <div class="header"><h1>GYM</h1>
    <label class="toggle-label" for="menu-toggle">☰</label>
    <input type="checkbox" id="menu-toggle">
    <nav>
        <?php
            navigation('dashboard');
        ?>
    </nav>
    </div>
        <div class="content">
            <?php
                if($_SESSION['validate'] == 'validated'){
                    //Do something once validated
                    echo '
                    <div class="admin-create">
                    <button class="back-button" onclick="window.location.href=\'dashboard.php\'">Back</button>
                        <h2>Create a New class</h2>
                        <form action="actionclass.php" method="post">
                            <label for="classname">Class Name:</label>
                            <input type="text" id="classname" name="classname" placeholder="Enter Class Name" required>
                            <label for="classdesc">Class Description:</label>
                            <textarea id="classdesc" name="classdesc"  placeholder="Enter Class Description" required></textarea>
                            <label for="classday">Class Day:</label>
                            <select id="classday" name="classday">
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                                <option value="Sunday">Sunday</option>
                            </select>
                            <label for="classtime">Class Time:</label>
                            <select id="classtime" name="classtime">
                                <option value="7:00 AM">07:00 AM</option>
                                <option value="8:00 AM">08:00 AM</option>
                                <option value="9:00 AM">09:00 AM</option>
                                <option value="10:00 AM">10:00 AM</option>
                                <option value="11:00 AM">11:00 AM</option>
                                <option value="12:00 PM">12:00 PM</option>
                                <option value="1:00 PM">01:00 PM</option>
                                <option value="2:00 PM">02:00 PM</option>
                                <option value="3:00 PM">03:00 PM</option>
                                <option value="4:00 PM">04:00 PM</option>
                                <option value="5:00 PM">05:00 PM</option>
                                <option value="6:00 PM">06:00 PM</option>
                                <option value="7:00 PM">07:00 PM</option>
                                <option value="8:00 PM">08:00 PM</option>
                            </select>
                            <input type="submit" value="Add Class">
                        </form>           
                    </div>';
                }else{
                    //Get the user to try to login again.
                    echo 'Not Valid, click Home and try again';
                }
            ?>
        </div>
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