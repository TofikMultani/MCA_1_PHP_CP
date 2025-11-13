<?php
      include ('config.php');

      if($_SERVER['REQUEST_METHOD'] == 'POST')
      {
        $name = trim($_POST['dept_name']);

        // check if department name already exists
        $check = $con -> query ("SELECT * FROM department WHERE LOWER(dept_name) = LOWER('$name')");

        if($check->num_rows >0)
        {
            //Department already exists
            echo "<script> 
            alert(Department name already exists! Please enter a unique name.);
            window.location.href = 'add_dept.php';
            </script>";
        }
        else
        {
            //Insert new department
            $con -> query("INSERT INTO department (dept_name) VALUES ('$name')");
            echo "<script>
            alert('Department added successfully!');
            window.location.href = 'index.php';
            </script>";
        }
      }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Department</title>
    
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
    <h2>Add New Department</h2>
    <form method="POST">
        <label > Department Name:</label>
        <input type="text" name="dept_name" required><br>
        <input type="submit" value="Add">
    </form>
</body>
</html>