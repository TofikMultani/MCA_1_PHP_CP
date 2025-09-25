<?php
setcookie("C_Name","House",time()+ 20);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Demo Example In PHP</title>
</head>
<body>
    <h1>This is My Cookie Demo PHP Program</h1>
    <?php 
    if(isset($_COOKIE["C_Name"]))
    {
        echo "Cookie is Create with Value : ". $_COOKIE["C_Name"];
    }
    else
    {
        echo "Cookie is Not Set";
    }
    ?>
</body>
</html>