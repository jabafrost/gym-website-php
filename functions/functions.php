<?php

 function dbLink(){
    $db_user = 'mri';
    $db_pass = 'password';
    $db_host = 'localhost';
    $db = 'ictweb513';
    try{
        $db = new PDO("mysql:host=$db_host;dbname=$db", $db_user,$db_pass);
    } catch (Exception $e){
        echo "Unable to access database. ".$e;
    }
    error_reporting(0);
    return $db;
 }

    function validateUser($dbConnect,$username,$pwd,$table){
        $sql = "SELECT * FROM $table";
        foreach ($dbConnect->query($sql) as $row){
            if($username == $row['name']){
                if(password_verify($pwd, $row['password'])){
                    $_SESSION['username'] = $username;
                    $_SESSION['password'] = $pwd;
                    $_SESSION['position'] = $row['position'];
                    $_SESSION['userid'] = $row['id'];
                    $_SESSION['validate'] = 'validated';
                    return true;
                }
            }
        }
        return false;
    }

 function navigation($page){
    if($_SESSION['validate'] == 'validated'){
        echo '
        <ul>
        <li><a href="../index.php">Home</a></li>
        <li><a href="../pages/about.php">About</a></li>
        <li><a href="../pages/equipment.php">Equipment</a></li>
        <li><a href="../pages/timetable.php">Timetable</a></li>
        <li><a href="../pages/contact.php">Contact</a></li>
        <li><a href="../pages/dashboard.php">Dashboard</a></li>
        <li><a href="../index.php?logout=logout">Logout</a></li>
        </ul>';
    }else{
        //anonymous access
        echo '
        <ul>
        <li><a href="../index.php">Home</a></li>
        <li><a href="../pages/about.php">About</a></li>
        <li><a href="../pages/equipment.php">Equipment</a></li>
        <li><a href="../pages/timetable.php">Timetable</a></li>
        <li><a href="../pages/contact.php">Contact</a></li>
        </ul>
        <form action="../pages/dashboard.php" method="post">
            <input type="text" id="username" name="username" placeholder="Enter Username">
            <input type="password" id="pwd" name="pwd" placeholder="Enter Password">
            <label for="position">Select Position:</label>
            <select id="position" name="position">
                <option value="client">Client</option>
                <option value="staff">Staff</option>
            </select>
            <input type="submit" value="Login">
        </form>
        ';
    }
 }
 

    function insertuser($dbConnect,$username,$password, $table){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        if($table =="staff"){
            $sql = "INSERT INTO $table(id, name, password, position) VALUES(NULL, :un, :pwd, :pos)";
            $query = $dbConnect->prepare($sql);
            $query->bindParam(":un",$username);
            $query->bindParam(":pwd",$hashedPassword);
            $query->bindParam(":pos",$table);
            $result = $query->execute();
            return $result;
        } else{
            $table = 'client';
            $sql ="INSERT INTO $table(id,name,password) VALUES(NULL,:un,:pwd)";
            $query = $dbConnect->prepare($sql);
            $query->bindParam(":un", $username);
            $query->bindParam(":pwd", $hashedPassword);
            $result = $query->execute();
            return $result;
        }
    }
    
    function insertclass($dbConnect,$classname, $classdesc, $classday, $classtime){
        $table = 'class';
        $sql = "INSERT INTO $table(id, name, description, day, time) VALUES(NULL, :un, :ds, :dy, :tm)";
        $query = $dbConnect->prepare($sql);
        $query->bindParam(":un",$classname);
        $query->bindParam(":ds",$classdesc);
        $query->bindParam(":dy",$classday);
        $query->bindParam(":tm",$classtime);
        $result = $query->execute();
        return $result;
    }

    function insertworkout($dbConnect,$workoutname, $workoutdesc){
        $table = 'workout';
        $sql = "INSERT INTO $table(id, name, description) VALUES(NULL, :un, :ds)";
        $query = $dbConnect->prepare($sql);
        $query->bindParam(":un",$workoutname);
        $query->bindParam(":ds",$workoutdesc);
        $result = $query->execute();
        return $result;
    }


    function viewItem($dbConnect,$table){
        $sql ="SELECT * FROM $table";
        switch($table){
            case 'workout':
            echo '
            <div>
                <h3> Current '.ucfirst($table).' List</h3>
                <table class="viewtable">
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Remove</th>
                        <th>Update</th>
                    </tr>';
                    foreach($dbConnect->query($sql) as $row){
                    $rawName = $row['name'];
                    $cleanId = str_replace(' ', '_', $rawName);
                    echo '
                    <tr>
                        <td>'.$row['name'].'</td><td>'.$row['description'].'</td>
                        <td class="remove"><a href="remove.php?itemid='.$row['id'].'&table=workout">Remove</a></td>
                        <td class="update"><a href="update.php?itemid='.$row['id'].'&table='.$table.'&name='.$cleanId.'">Update</a></td>
                    </tr>';
                    }
                    echo '
                </table>
            </div>';
            break;
            case 'class':
            echo '
            <div>
                <h3> Current '.ucfirst($table).' List</h3>
                <table class="viewtable">
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Remove</th>
                        <th>Update</th>
                    </tr>';
                    foreach($dbConnect->query($sql) as $row){
                    $rawName = $row['name'];
                    $cleanId = str_replace(' ', '_', $rawName);
                    echo '
                    <tr>
                        <td>'.$row['name'].'</td><td>'.$row['description'].'</td><td>'.$row['day'].'</td>
                        <td>'.$row['time'].'</td><td class="remove"><a href="remove.php?itemid='.$row['id'].'&table=class">Remove</a></td>
                        <td class="update"><a href="update.php?itemid='.$row['id'].'&table='.$table.'&name='.$cleanId.'">Update</a></td>
                    </tr>';
                    }
                    echo '
                </table>
            </div>';
            break;
            default:
                echo '
            <div>
            <h3> Current '.ucfirst($table).' List</h3>
            <table class="viewtable">
                <tr>
                    <th>Name</th>
                    <th>Remove</th>
                    <th>Update</th>
                </tr>';
                    foreach($dbConnect->query($sql) as $row){
                    $rawName = $row['name'];
                    $cleanId = str_replace(' ', '_', $rawName);
                    echo '
                    <tr>
                        <td>'.$row['name'].'</td><td class="remove"><a href="remove.php?itemid='.$row['id'].'&table='.$table.'">Remove</a></td>
                        <td class="update"><a href="update.php?itemid='.$row['id'].'&table='.$table.'&name='.$cleanId.'">Update</a></td>
                    </tr>';
                    }
                    echo '
                </table>
            </div>';
            break;
        }
    }

    function viewTimetable($dbConnect,$table){
        $sql ="SELECT * FROM $table ORDER BY 
        CASE
            WHEN Day = 'Sunday' THEN 1
            WHEN Day = 'Monday' THEN 2
            WHEN Day = 'Tuesday' THEN 3
            WHEN Day = 'Wednesday' THEN 4
            WHEN Day = 'Thursday' THEN 5
            WHEN Day = 'Friday' THEN 6
            WHEN Day = 'Saturday' THEN 7
        END ASC";
            echo '
            <div>
                <h2> Weekly Classes List</h2>
                <p>Stay on top of your fitness goals with our weekly class schedule. Whether you are into high-energy cardio, mindful movement, or strength training, 
                there is something for everyone—every day of the week. Browse the timetable below and find the perfect time to join your favourite class.
                </p>
                <table class="viewtable">
                    <tr>
                        <th>Name</th>
                        <th>Day</th>
                        <th>Time</th>
                    </tr>';
                    foreach($dbConnect->query($sql) as $row){
                    echo '
                    <tr>
                        <td>'.$row['name'].'</td><td>'.$row['day'].'</td>
                        <td>'.$row['time'].'</td>
                    </tr>';
                    }
                    echo '
                </table>
            </div>';
        }

        function getTrainers($dbConnect){
            $sql = "SELECT * FROM staff WHERE position = 'staff'";
            $trainers = [];
            foreach($dbConnect->query($sql) as $row){
                $trainers[] = ['name' => $row['name'], 'id' => $row['id']];
            }
            return $trainers;
        }

        function viewClassDesc($dbConnect,$table){
            $sql ="SELECT TRIM(IF(LOCATE('(', Name) > 0,SUBSTRING(Name, 1, LOCATE('(', Name) - 1),Name)) AS TrimmedName,
                    GROUP_CONCAT(DISTINCT Description SEPARATOR ' | ') AS Descriptions
                    FROM 
                    class
                    GROUP BY 
                    TrimmedName;";
            echo '
            <div>
                <h2> Class Descriptions</h2>';
                    foreach($dbConnect->query($sql) as $row){
                    echo '
                    <div class="class-cards">
                        <h3>'.$row['TrimmedName'].'</h3>
                        <img src="../images/'.str_replace(' ','_',$row['TrimmedName']).'.webp" alt="Class Image">
                        <p>'.$row['Descriptions'].'</p>
                    </div>';
                    }
                    echo '
            </div>';
        }

    function link_user_class($dbConnect,$table,$tagid){
        echo '
        <form action="actionlink.php" method="post">';    
        switch($table){
            case 'staff':
                dropdown($dbConnect,"staff",$tagid);
                dropdown($dbConnect,"class",$tagid);
                echo '
                <input type="hidden" name="table" value="staff">
                <input type="submit" value="Assign Trainer">
                </form>';
                break;
            case 'client':
                dropdown($dbConnect,"client",$tagid);
                dropdown($dbConnect,"class",$tagid);
                echo '
                <input type="hidden" name="table" value="client">
                <input type="submit" value="Assign Client">
                </form>';
                break;
            case 'workout':
                dropdown($dbConnect,"client",$tagid);
                dropdown($dbConnect,"workout",$tagid);
                echo '
                <input type="hidden" name="table" value="workout">
                <input type="submit" value="Assign Workout">
                </form>';
                break;
            case 'exercises':
                dropdown($dbConnect,"workout",$tagid);
                dropdown($dbConnect,"exercises",$tagid);
                echo '
                <label for="sets">Select Sets:</label>
                <select id="sets" name="sets">
                    <option value="1">1 Set</option>
                    <option value="3">3 Sets</option>
                </select>
                <label for="reps">Select Reps:</label>
                <select id="reps" name="reps">
                    <option value="15">15 Reps</option>
                    <option value="8,10,12">8,10,12 Reps</option>
                </select>
                <input type="hidden" name="table" value="exercises">
                <input type="submit" value="Assign Exercise">
                </form>';
                break;
            default:
                echo '<h3>Invalid Table</h3>';
                return;
        }
    }

    function dropdown($dbConnect,$table,$tagid){
        echo '
        <label for="'.$table.'-'.$tagid.'"> Select '.$table.':</label>
        <select id="'.$table.'-'.$tagid.'" name="'.$table.'">';
        $sql ="SELECT * FROM $table";
        switch($table){
            case 'class':
                foreach($dbConnect->query($sql)as $row){
                    $rawName = $row['name'];
                    $cleanId = str_replace(' ', '_', $rawName);
                    echo '<option id="'.$tagid.'-'.$cleanId.'-'.$row['id'].'" value="'.$row['id'].'">'.$row['name'].' - '. $row['day'].' - '. $row['time'].'</option>';
                    }
                    echo '</select>';
                break;
            case 'exercises':
                foreach($dbConnect->query($sql)as $row){
                    $rawName = $row['name'];
                    $cleanId = str_replace(' ', '_', $rawName);
                    echo '<option id="'.$tagid.'-'.$cleanId.'-'.$row['id'].'" value="'.$row['id'].'">'.$row['name'].'</option>';
                    }
                    echo '</select>';
                break;
            default:
                foreach($dbConnect->query($sql)as $row){
                    $rawName = $row['name'];
                    $cleanId = str_replace(' ', '_', $rawName);
                    echo '<option id="'.$tagid.'-'.$cleanId.'-'.$row['id'].'" value="'.$row['id'].'">'.$row['name'].'</option>';
                    }
                    echo '</select>';
            break;
        }

    }

    function insertlink($dbConnect, $table, $user, $class){
        switch($table){
            case 'staff':
                $sql = "INSERT into trainertoclass(id,classid,staffid) VALUES(NULL,:cid,:uid)";
                $query = $dbConnect->prepare($sql);
                $query->bindParam(":uid", $user);
                $query->bindParam(":cid", $class);
                $result = $query->execute();
                break;
            case 'client':
                $sql = "INSERT into clienttoclass(id,classid,clientid) VALUES(NULL,:cid,:uid)";
                $query = $dbConnect->prepare($sql);
                $query->bindParam(":uid", $user);
                $query->bindParam(":cid", $class);
                $result = $query->execute();
                break;
            case 'workout':
                $sql = "INSERT into workouttoclient(id,workoutid,clientid) VALUES(NULL,:cid,:uid)";
                $query = $dbConnect->prepare($sql);
                $query->bindParam(":uid", $user);
                $query->bindParam(":cid", $class);
                $result = $query->execute();
                break;
            case 'exercises':
                $sql = "INSERT into exercisetoworkout(id,workoutid,exerciseid,sets,reps) VALUES(NULL,:cid,:uid,:sets,:reps)";
                $query = $dbConnect->prepare($sql);
                $query->bindParam(":uid", $user);
                $query->bindParam(":cid", $class);
                $query->bindParam(":sets", $_POST['sets']);
                $query->bindParam(":reps", $_POST['reps']);
                $result = $query->execute();
                break;
            default:
                return false;
        }
        return $result;
    }
    
    function view_link($dbConnect,$table){
        switch($table){
            case 'workout':
                $sqltable = 'workouttoclient';
                 $sql ="SELECT DISTINCT * from $sqltable";
                echo '<table class="viewtable">
                <tr>
                    <th>Client</th>
                    <th>Workout</th>
                    <th>Remove</th>
                </tr>';
            foreach($dbConnect->query($sql)as $row){
                $tableid = $row['id'];
                echo '<tr><td>'.$name = returndetail($dbConnect,$row['clientid'],"client");
                echo '</td>';
                echo '<td>'.$workout = returndetail2($dbConnect,$row['workoutid'],"workout");
                echo '</td>';
                echo '<td class="remove"><a href="remove.php?itemid='.$tableid.'&table=workouttoclient">Remove</a></td>';
                echo '</tr>';
            }
            echo '</table>';
                break;
            case 'client':
                $sqltable = 'clienttoclass';
                $sql ="SELECT DISTINCT * from $sqltable";
            echo '<h3>Clients Enrolments</h3>';
            echo '<table class="viewtable">
            <tr>
                <th>Client</th>
                <th>Class</th>
                <th>Day</th>
                <th>Time</th>
                <th>Remove</th>
            </tr>';
            foreach($dbConnect->query($sql)as $row){
                $tableid = $row['id'];
                echo '<tr><td>'.$name = returndetail($dbConnect,$row['clientid'],"client");
                echo '</td>';
                echo $class = returndetail2($dbConnect,$row['classid'],"class");
                echo '<td class="remove"><a href="remove.php?itemid='.$tableid.'&table=clienttoclass">Remove</a></td>';
                echo '</tr>';
            }
            echo '</table>';
                break;
            case 'staff':
                $sqltable = 'trainertoclass';
                  $sql ="SELECT DISTINCT * from $sqltable";
            echo '<h3>Trainers Teaching Classes</h3>';
            echo '<table class="viewtable">
            <tr>
                <th>Trainer</th>
                <th>Class</th>
                <th>Day</th>
                <th>Time</th>
                <th>Remove</th>
            </tr>';
            foreach($dbConnect->query($sql)as $row){
                $tableid = $row['id'];
                echo '<tr><td>'.$name = returndetail2($dbConnect,$row['staffid'],"staff");
                echo '</td>';
                echo $class = returndetail2($dbConnect,$row['classid'],"class");
                echo '<td class="remove"><a href="remove.php?itemid='.$tableid.'&table=trainertoclass">Remove</a></td>';
                echo '</tr>';
            }
            echo '</table>';
                break;
            default:
                echo '<h3>Invalid Table</h3>';
                return;
        }

    }

    function returndetail($dbConnect,$id,$table){
        $sql ="SELECT * FROM $table";
        foreach($dbConnect->query($sql) as $row){            
            if($id == $row['id'] && $table == "class"){
                return '<tr><td>'.$row['name'].'</td><td>'.$row['day'] .'</td><td>'.$row['time'].'</td></tr>';
            }
            else if($id == $row['id'] && $table == "workout"){
                return '<tr><td>'.$row['name'].'</td><td>'.$row['description'] .'</td></tr>';
                
            }else if($id == $row['id'] ){
                return $row['name'];
            }
        }
    }

    function returndetail2($dbConnect,$id,$table){
        $sql ="SELECT * FROM $table";
        foreach($dbConnect->query($sql) as $row){
            if($id == $row['id'] && $table == "class"){
                return '<td>'.$row['name'].'</td><td>'.$row['day'] .'</td><td>'.$row['time'].'</td>';
            }
            else if($id == $row['id'] ){
                return $row['name'];
            }

        }
    }

    function returndetail3($dbConnect,$id,$table){
        $sql ="SELECT * FROM $table";
        foreach($dbConnect->query($sql) as $row){
            if($id == $row['id'] && $table == "class"){
                return '<tr><th>'.$row['name'].' - '.$row['day'] .' - '.$row['time'].'</th></tr>';
            }
            else if($id == $row['id']  ){
                return $row['name'];
            }

        }
    }

    function listClasses($dbConnect,$userid,$table){

        switch($table){
            case 'staff':
                $sqltable = 'trainertoclass';
                $sql = "SELECT * FROM $sqltable";
                foreach($dbConnect->query($sql) as $row){
                    if($userid == $row['staffid']){
                        $id = $row['classid'];
                        $result = returndetail($dbConnect,$id,"class");
                        echo ucfirst($result);
                    }
                }
                break;
            case 'client':
                $sqltable = 'clienttoclass';
                $sql = "SELECT * FROM $sqltable";
                foreach($dbConnect->query($sql) as $row){
                    if($userid == $row['clientid']){
                        $id = $row['classid'];
                        $result = returndetail($dbConnect,$id,"class");
                        echo ucfirst($result);
                    }
                }
                break;
            case 'workout':
                $sqltable = 'workouttoclient';
                $sql = "SELECT * FROM $sqltable";
                foreach($dbConnect->query($sql) as $row){
                    if($userid == $row['clientid']){
                        $id = $row['workoutid'];
                        $result = returndetail($dbConnect,$id,"workout");
                        echo ucfirst($result);
                    }
                }
                break;
            default:
                echo '<h3>Invalid Table</h3>';
                return;
        }

    }

    function listClients($dbConnect,$userid,$table){
        $sqltable = 'trainertoclass';
        $sql = "SELECT * FROM $sqltable";
        foreach($dbConnect->query($sql) as $row){
            if($userid == $row['staffid']){
                $id = $row['classid'];
                $result = returndetail3($dbConnect,$id,"class");
                echo ucfirst($result);
                listClientsByClass($dbConnect,$id, "clienttoclass");   
            }
        }
    }

    function listClientsByClass($dbConnect,$id,$table){
        $sql = "SELECT * FROM $table";
        foreach($dbConnect->query($sql) as $row){
            if($id == $row['classid']){
                $clientid = $row['clientid'];
                $result = returndetail($dbConnect,$clientid,"client");
                echo  '<tr><td>'.ucfirst($result). '</td></tr>';
            }
        }
    }

    function listWorkouts($dbConnect) {
    $sql = "SELECT * FROM workout";
    foreach ($dbConnect->query($sql) as $workout) {
        echo "<tr><th colspan='6'>" . htmlspecialchars($workout['name']) . "</th></tr>
        <tr><th class=\"table-header2\">Workout</th><th class=\"table-header2\">Equipment</th><th class=\"table-header2\">Sets</th>
        <th class=\"table-header2\">Reps</th><th class=\"table-header2\">Remove</th></tr>";

        $workoutid = $workout['id'];
        $sql2 = "SELECT ew.id, e.name AS exercise, e.equipment, ew.sets, ew.reps 
                 FROM exercisetoworkout ew 
                 INNER JOIN exercises e ON ew.exerciseid = e.id 
                 WHERE ew.workoutid = :wid";
        
        $query = $dbConnect->prepare($sql2);
        $query->bindParam(":wid", $workoutid);
        $query->execute();

        foreach ($query as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['exercise']) . "</td>";
            echo "<td>" . htmlspecialchars($row['equipment']) . "</td>";
            echo "<td>" . htmlspecialchars($row['sets']) . "</td>";
            echo "<td>" . htmlspecialchars($row['reps']) . "</td>";
            echo '<td class="remove"><a href="remove.php?itemid='.$row['id'].'&table=exercisetoworkout">Remove</a></td>';
            echo "</tr>";
            }
        }
    }

    function listWorkouts2($dbConnect, $userid) {
    $sql = "SELECT w.id, w.name 
            FROM workout w 
            INNER JOIN workouttoclient wc ON w.id = wc.workoutid 
            WHERE wc.clientid = '$userid'";
    foreach ($dbConnect->query($sql) as $workout) {
        echo "<tr><th colspan='5'>" . htmlspecialchars($workout['name']) . "</th></tr>
        <tr><th class=\"table-header2\">Workout</th><th class=\"table-header2\">Equipment</th><th class=\"table-header2\">Sets</th>
        <th class=\"table-header2\">Reps</th></tr>";

        $workoutid = $workout['id'];
        $sql2 = "SELECT ew.id, e.name AS exercise, e.equipment, ew.sets, ew.reps 
                 FROM exercisetoworkout ew 
                 INNER JOIN exercises e ON ew.exerciseid = e.id
                 INNER JOIN workouttoclient wc ON ew.workoutid = wc.workoutid
                 WHERE wc.clientid = :uid AND ew.workoutid = :wid"; 
        
        $query = $dbConnect->prepare($sql2);
        $query->bindParam(":wid", $workoutid);
        $query->bindParam(":uid", $userid);
        $query->execute();

        foreach ($query as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['exercise']) . "</td>";
            echo "<td>" . htmlspecialchars($row['equipment']) . "</td>";
            echo "<td>" . htmlspecialchars($row['sets']) . "</td>";
            echo "<td>" . htmlspecialchars($row['reps']) . "</td>";
            echo "</tr>";
            }
        }
    }

    function removeitem($dbConnect, $itemid, $table){
        $sql = "DELETE FROM $table WHERE id = :id";
        $query = $dbConnect->prepare($sql);
        $query->bindParam(":id", $itemid);
        $result = $query->execute();
    }

    function update($dbConnect,$userid,$newname,$newpass,$newdesc,$newday,$newtime,$table){
        $hashedPassword = password_hash($newpass, PASSWORD_DEFAULT);
        switch($table){
            case 'workout':
                 $sql = "UPDATE $table SET name = :nm, description = :ds WHERE id = :id";
                $query = $dbConnect->prepare($sql);
                $query->bindParam(":nm", $newname);
                $query->bindParam(":ds", $newdesc);
                $query->bindParam(":id", $userid);
                $result = $query->execute();
                return $result;
            case 'class':
                $sql = "UPDATE $table SET name = :nm, description = :ds, day = :dy, time = :tm WHERE id = :id";
                $query = $dbConnect->prepare($sql);
                $query->bindParam(":nm", $newname);
                $query->bindParam(":ds", $newdesc);
                $query->bindParam(":dy", $newday);
                $query->bindParam(":tm", $newtime);
                $query->bindParam(":id", $userid);
                $result = $query->execute();
                return $result;
            default:
                $sql = "UPDATE $table SET password = :pwd WHERE id = :id";
                $query = $dbConnect->prepare($sql);
                $query->bindParam(":pwd", $hashedPassword);
                $query->bindParam(":id", $userid);
                $result = $query->execute();
                return $result;
        }
    }
    
?>