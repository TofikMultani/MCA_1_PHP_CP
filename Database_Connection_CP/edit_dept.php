<?php
include ('config.php');

$id = $_GET['id'];

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $name = $_POST['dept_name'];
    $con -> query ("UPDATE department SET  dept_name ='$name' where dept_id= $id");

    header("Location: index.php");
}
$result = $con -> query("SELECT * FROM department WHERE  dept_id = $id");
$row = $result -> fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Department</title>

    <style>
        body{
            text-align: center;
            font-family: Arial, sans-serif;
        }
        form{
            margin-top: 50px;
        }
        label{
            font-size: 18px;
        }
        input[type="text"]{
            padding: 5px;
            font-size: 16px;
            margin: 10px;
        }
        input[type="submit"]{
            padding: 7px 15px;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2> Edit Department</h2>
    <form method="POST">
        <label > Department Name:</label>
        <input type="text" name="dept_name" value="<?php echo $row['dept_name']; ?>" required><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>