<?php
 session_start();
include_once('../functions/functions.php');
$dbConnect = dbLink();
if($dbConnect){
    echo '<!-- Connection established -->';
}
if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
    <script>alert("User created successfully!");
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
        <div class="header"><h1>GYM</h1></div>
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
                    <h2>Create a New User</h2>
                    <form action="actionadd.php" method="post">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" placeholder="Enter Username" required>
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" placeholder="Enter Password" required>
                        <label for="position">Role:</label>
                        <select id="position" name="position" required>
                            <option value="client">Client</option>
                            <option value="staff">Staff</option>
                        </select>
                        <input type="submit" value="Add User">
                    </form>           
                </div>';
            }else{
                //Get the user to try to login again.
                echo 'Not Valid, click Home and try again';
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