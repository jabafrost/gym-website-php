<?php
 session_start();
include_once('../functions/functions.php');
$dbConnect = dbLink();
if($dbConnect){
    echo '<!-- Connection established -->';
}

//print_r($_POST);
$workoutname = $_POST['workoutname'];
$workoutdesc = $_POST['workoutdesc'];

$result = insertworkout($dbConnect,$workoutname,$workoutdesc);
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
<body onload="bounce()">
<script>
    function bounce(){
        window.location.href = 'addworkout.php?msg=success';
    }
</script>

</body>
</html>