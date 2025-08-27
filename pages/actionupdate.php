<?php
session_start();
include_once '../functions/functions.php';
$dbConnect = dbLink();
if($dbConnect){
    echo '<!-- Connection established -->';
}
$userid = $_POST['userid']; 
$newname = $_POST['newname'];
$newpass = $_POST['newpass'] ?? null;
$newdesc = $_POST['newdesc'] ?? null;
$newday = $_POST['newday'] ?? null;
$newtime = $_POST['newtime'] ?? null;
$table = $_POST['table'];
update($dbConnect,$userid,$newname,$newpass,$newdesc,$newday,$newtime,$table);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body onload="bounce()">
<script>
    function bounce(){
        window.location.href = "dashboard.php?msg=success";
    }
</script>
</body>
</html>