<?php
 session_start();
include_once('../functions/functions.php');
$dbConnect = dbLink();
if($dbConnect){
    echo '<!-- Connection established -->';
}

$classname = $_POST['classname'];
$classdesc = $_POST['classdesc'];
$classday = $_POST['classday'];
$classtime = $_POST['classtime'];
$result = insertclass($dbConnect,$classname,$classdesc,$classday,$classtime);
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
        window.location.href = 'addclass.php?msg=success';
    }
</script>

</body>
</html>