<?php
session_start();
include_once '../functions/functions.php';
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
                navigation('dashboard');
                ?>
            </nav>
        </div>
    <div class="content">
        <?php
            if($_SESSION['validate']=='validated'){
                $userid = $_GET['itemid'];
                $table = $_GET['table'];
                $name = str_replace('_',' ', $_GET['name']);
            }else{
                echo 'Not Valid, Click <a href="index.php">Home</a> and try again.';
            }   

            switch($table){
                case 'workout':
                    echo '
                        <div class="admin-create">
                            <button class="back-button" onclick="window.location.href=\'dashboard.php\'">Back</button>
                        <h2>Update '.ucfirst($table).' Details</h2>
                        <form action="actionupdate.php" method="post">
                            <label for="newname">Name:</label>
                            <input type="text" name="newname" placeholder="'.$name.'" value="'.$name.'" required>
                            <label for="newdesc">Description:</label>
                            <textarea name="newdesc" placeholder="Enter Description" required></textarea>
                            <input type="hidden" name="userid" value="'.$userid.'">
                            <input type="hidden" name="table" value="'.$table.'">
                            <input type="submit" value="Update">
                        </form>
                    </div>';
                break;
                case 'class':
                    echo '
                        <div class="admin-create">
                            <button class="back-button" onclick="window.location.href=\'dashboard.php\'">Back</button>
                        <h2>Update '.ucfirst($table).' Details</h2>
                        <form action="actionupdate.php" method="post">
                            <label for="newname">Name:</label>
                            <input type="text" name="newname" placeholder="'.$name.'" value="'.$name.'" required>
                            <label for="newdesc">Description:</label>
                            <textarea name="newdesc" placeholder="Enter Description" required></textarea>
                            <label for="newday">Day:</label>
                            <select name="newday" required>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                                <option value="Sunday">Sunday</option>
                            </select>
                            <label for="newtime">Time:</label>
                            <select name="newtime" required>
                                <option value="7:00 AM">7:00 AM</option>
                                <option value="8:00 AM">8:00 AM</option>
                                <option value="9:00 AM">9:00 AM</option>
                                <option value="10:00 AM">10:00 AM</option>
                                <option value="11:00 AM">11:00 AM</option>
                                <option value="12:00 PM">12:00 PM</option>
                                <option value="1:00 PM">1:00 PM</option>
                                <option value="2:00 PM">2:00 PM</option>
                                <option value="3:00 PM">3:00 PM</option>
                                <option value="4:00 PM">4:00 PM</option>
                                <option value="5:00 PM">5:00 PM</option>
                                <option value="6:00 PM">6:00 PM</option>
                                <option value="7:00 PM">7:00 PM</option>
                                <option value="8:00 PM">8:00 PM</option>
                            </select>
                            <input type="hidden" name="userid" value="'.$userid.'">
                            <input type="hidden" name="table" value="'.$table.'">
                            <input type="submit" value="Update">
                        </form>
                    </div>';
                break;
                default:
                    echo '
                        <div class="admin-create">
                            <button class="back-button" onclick="window.location.href=\'dashboard.php\'">Back</button>
                        <h2>Update '.ucfirst($table).' Details</h2>
                        <form action="actionupdate.php" method="post">
                            <label for="newname">Name:</label>
                            <input type="text" name="newname" placeholder="'.$name.'" value="'.$name.'" disabled>
                            <label for="newpass">New Password:</label>
                            <input type="password" name="newpass" placeholder="Enter New Password" required>
                            <input type="hidden" name="userid" value="'.$userid.'">
                            <input type="hidden" name="table" value="'.$table.'">
                            <input type="submit" value="Update">
                        </form>
                    </div>';
                break;
            }
        ?>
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