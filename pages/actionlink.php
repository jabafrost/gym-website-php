<?php
 session_start();
include_once('../functions/functions.php');
$dbConnect = dbLink();
if($dbConnect){
    echo '<!-- Connection established -->';
}
 $rawName = $row['name'];
            $cleanId = str_replace(' ', '_', $rawName);
$table = $_POST['table'];

if($_POST['staff'] != NULL){
    $user = str_replace('_',' ',$_POST['staff']);
    $class = str_replace('_',' ',$_POST['class']);
}else if($_POST['client'] != NULL && $_POST['class'] != NULL){
    $user = str_replace('_',' ',$_POST['client']);
    $class = str_replace('_',' ',$_POST['class']);
}
else if ($_POST['exercises'] != NULL && $_POST['workout'] != NULL){ 
    $user = str_replace('_',' ',$_POST['exercises']);
    $class = str_replace('_',' ',$_POST['workout']);
}
else {
    $user = str_replace('_',' ',$_POST['client']);
    $class = str_replace('_',' ',$_POST['workout']);
}

$result = insertlink($dbConnect, $table, $user, $class);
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
    window.location.href = "dashboard.php?msg=success";
</script>
  
</body>
</html>