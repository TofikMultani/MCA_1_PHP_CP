<?php
include ('config.php');

$id = $_GET['id'];

//check if any book is linked to this department
$check = $con -> query("SELECT * FROM books WHERE dept_id = $id");

if($check -> num_rows >0)
{
    // show alert and redirect back 
    echo "<script> 
    alert('Cannot delete department! Books are assigned to it.');
    window.location.href='index.php';
    </script>";
}
else
    {
        // safe to delete department
        $con -> query("DELETE FROM department WHERE dept_id = $id");
        header("Location: index.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete department</title>

</head>
<body>
    <h2> Delete Department</h2>
    <form method="POST">
        <label> Are you sure you want to delete this department? </label><br><br>
        <input type="button" value="Cancel" onclick="window.location.href='index.php'">
        <input type="submit" value="Delete">

    </form>
</body>
</html>