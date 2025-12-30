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
    <h2> Delete Department</h2>
    <form method="POST">
        <label> Are you sure you want to delete this department? </label><br><br>
        <input type="button" value="Cancel" onclick="window.location.href='index.php'">
        <input type="submit" value="Delete">

    </form>
</body>
</html>