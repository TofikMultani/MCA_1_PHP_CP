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
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #e3f2fd, #f8fbff);
        font-family: "Segoe UI", Arial, sans-serif;
        color: #1f2937;
    }

    h2{
        margin-bottom: 20px;
        color: #1e40af;
        font-weight: 700;
        text-align: center;
    }

    form{
        background: #ffffff;
        padding: 30px 35px;
        border-radius: 12px;
        width: 380px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        animation: slideFade 0.6s ease;
    }

    @keyframes slideFade{
        from{
            opacity: 0;
            transform: translateY(20px);
        }
        to{
            opacity: 1;
            transform: translateY(0);
        }
    }

    label{
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    input,
    select{
        width: 100%;
        padding: 10px 12px;
        margin-top: 6px;
        margin-bottom: 14px;
        border-radius: 8px;
        border: 1px solid #c7d2fe;
        font-size: 14px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input:focus,
    select:focus{
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
    }

    input[type="submit"],
    input[type="button"]{
        width: 100%;
        padding: 11px;
        border: none;
        border-radius: 8px;
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #ffffff;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 10px;
        box-shadow: 0 6px 14px rgba(0,0,0,0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    input[type="submit"]:hover,
    input[type="button"]:hover{
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(0,0,0,0.3);
    }

    input[type="submit"]:active,
    input[type="button"]:active{
        transform: translateY(0);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    p{
        font-size: 14px;
        color: #374151;
        text-align: center;
        margin-bottom: 15px;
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