<?php
// MySQLi Object-Oriented Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "Library";
// Create connection
$con = new mysqli($servername, $username, $password, $database);

//check connection
if(mysqli_connect_error())
{
    die("Connection failed: " . mysqli_connect_error());
}
else
{   
   // echo "Connected successfully"."<br>";
}
?>