<?php 
    include('config.php');

        $departments = $con->query("SELECT * FROM department");

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $title = $_POST['title'];
        $author = $_POST['author'];
        $dept_id = $_POST['dept_id'];
        $subject = $_POST['subject'];
        $price = $_POST['price'];
        $publication_year = $_POST['publication_year'];
        $con->query("INSERT into books(title,author,dept_id,subject,price,publication_year) VALUES ('$title','$author',$dept_id,'$subject',$price,$publication_year)");
        header("Location: index.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>


    <style>
        body {
            text-align: center;
            background-color: #f8f9fa;
            font-family: Arial;
        }
        form{
            display: inline-block;
            margin-top: 50px;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: while;
        }
        input,select {
            padding: 8px;
            margin: 8px;
        }
    </style>
</head>
<body>
    <h2>Add Book</h2>
    <form method="POST">
        Title : <input type="text" name="title" required><br>
        Author : <input type="text" name="author"><br>
        Department : 
        <select name="dept_id" required>
            <option value =""> Select Department </option>
            <?php 
                while($d= $departments->fetch_assoc())
                {
                    echo "<option value='{$d['dept_id']}'>{$d['dept_name']}</option>";
                }
            ?>
        </select> <br>
        Subject : <input type="text" name="subject" required><br>
        Price : <input type="number" name="price" step="0.01" required><br>
        Publication Year : <input type="number" name="publication_year" required><br>
        
        <input type="submit" value="Add">
    </form>
</body>
</html>