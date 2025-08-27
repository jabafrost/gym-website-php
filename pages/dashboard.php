<?php
 session_start();
include_once('../functions/functions.php');
$dbConnect = dbLink();
if($dbConnect){
    echo '<!-- Connection established -->';
}

// Validate username and password
if($_SESSION['validate'] != 'validated'){
    if($_SESSION['username'] != NULL){
        $username = $SESSION['username'];
        $pwd = $SESSION['password'];
        $position = $SESSION['position'];
        if($_SESSION['username'] == 'admin'){
            $position = 'staff';
        }   
    } else{
        $username = $_POST['username'];
        $pwd = $_POST['pwd'];
        $position = $_POST['position'];
    }
    $validation = validateUser($dbConnect,$username,$pwd,$position);
}
if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
    <script>alert("Action completed successfully!");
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
                    $username = ucfirst($_SESSION['username']);
                    $userid = $_SESSION['userid'];
                    switch($_SESSION['position']){
                        case 'admin': 
                        echo '
                        <div class="admin-dashboard">
                            <h2>Admin Dashboard</h2>
                            <h4>Welcome '.$username.'</h4>
                            <div class="user-creation">
                                <a href="adduser.php">Add a new User</a>
                                <div class="client-creation-left">';                        
                                    viewItem($dbConnect,"client");
                                    echo '
                                </div>
                                <div class="staff-creation-right">';
                                    viewItem($dbConnect,"staff");
                                    echo '
                                </div>
                            </div>
                            <div class="class-creation">
                                <a href="addclass.php">Add a new Class</a>';
                                    viewItem($dbConnect,"class");
                                    echo '
                            </div>
                            <div class="workout-creation">
                                 <a href="addworkout.php">Add a new Workout</a>';
                                        viewItem($dbConnect,"workout");
                                    echo '
                                <a href="addexercise.php">Assign Exercises to a Workout</a>
                                <table class="viewtable">';
                                    listWorkouts($dbConnect);
                            echo '
                                </table>  
                            </div>
                        </div>
                        <div class="assignator">
                            <div class="assign-trainer-left">
                                <h3>Assign Trainers to Classes</h3>';                            
                                link_user_class($dbConnect, "staff", "stafftoclass");
                                echo '
                                <div class="trainer-class-table">';
                                    view_link($dbConnect,"staff");
                                echo '
                                </div>
                            </div>
                            <div class="assign-client-right">
                                <h3>Assign Clients to Classes</h3>';
                                link_user_class($dbConnect, "client", "clienttoclass");
                                echo '
                                <div class="client-class-table">';
                                view_link($dbConnect,"client");
                                echo '
                                </div>
                            </div>
                        </div>';                        
                        break;
                        case 'staff':
                        echo '
                        <div class="admin-dashboard">
                            <h2>Trainer Dashboard</h2>
                            <h4>Welcome '.$username.'</h4>
                                <div class="trainer-workout">
                                    <div class="trainer-workout-left">       
                                        <h3>Assign Workouts to Clients</h3>';
                                        link_user_class($dbConnect, "workout", "workouttoclient");
                                    echo '
                                    </div>
                                    <div class="trainer-workout-right">
                                        <a href="addworkout.php">Add a new Workout</a>';
                                        viewItem($dbConnect,"workout");
                                    echo '
                                        <a href="addexercise.php">Assign Exercises to a Workout</a>
                                        <table class="viewtable">';
                                            listWorkouts($dbConnect);
                                    echo '
                                        </table>
                                    </div>  
                                </div>';
                            echo '
                            <div class="trainer-client-workout">
                                <h3>Assigned Workouts</h3>';
                                view_link($dbConnect,"workout");
                            echo '
                            </div>
                            <div class="trainer-class-client">
                                <div class="trainer-class-left">
                                    <h4>My Assigned Classes</h4>
                                    <table class="viewtable">
                                    <tr>
                                        <th>Name</th>
                                        <th>Day </th>
                                        <th>Time</th>
                                    </tr>';
                                    listClasses($dbConnect, $userid, "staff");
                                    echo '
                                    </table>
                                </div>
                                <div class="trainer-client-right">
                                    <h4>Clients In My Classes</h4>
                                    <table class="viewtable">';                           
                                    listClients($dbConnect, $userid, "client");
                                echo '
                                    </table>
                                </div>
                            </div>
                        </div>';
                        break;
                        case '' : echo '
                        <div class="client-dashboard">
                            <h2>Client Dashboard</h2>
                            <h4>Welcome '.$username.'</h4>
                            <p>Here you can view your assigned routines and classes.</p>
                            <div class="class-list">
                                <h4>My Classes</h4>
                                <table class="viewtable">
                                <tr>
                                    <th>Class Name</th>
                                    <th>Class Day</th>
                                    <th>Class Time</th>
                                </tr>';
                                listClasses($dbConnect, $userid, "client");
                                echo '
                                </table>
                            </div>
                            <div class="routine-list">
                                <h4>My Routines</h4>
                                <table class="viewtable">';
                                    listWorkouts2($dbConnect, $userid);
                                    echo '
                                </table>  
                            </div>
                        </div>';
                        break;
                    }
                }else{
                    //Get the user to try to login again.
                    echo 'Not Valid, try again';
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