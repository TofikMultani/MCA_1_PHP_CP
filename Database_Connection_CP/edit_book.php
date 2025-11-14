<?php 
include ('config.php');
$id = $_GET['id'];
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $title = $_POST['title'];
    $author = $_POST['author'];
    $dept_id = $_POST['dept_id'];
    $subject = $_POST['subject'];
    $price = $_POST['price'];
    $publication_year = $_POST['publication_year'];

    $con -> query ("UPDATE books SET  title ='$title', author='$author', dept_id= $dept_id, subject='$subject', price=$price, publication_year=$publication_year where book_id= $id");

    header("Location: index.php");
}

$result = $con->query("SELECT * FROM books WHERE book_id = $id");
$row= $result->fetch_assoc();
$departments = $con->query("SELECT * FROM department");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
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
    <h2> Edit Book</h2>
    <form method="POST">
        Title : <input type="text" name="title" value="<?php echo $row['title']; ?>" required><br>
        Author : <input type="text" name="author" value="<?php echo $row['author']; ?>"><br>
        Department : 
        <select name="dept_id" required>
            <option value =""> Select Department </option>
            <?php 
                while($d= $departments->fetch_assoc())
                {
                    $selected = ($d['dept_id'] == $row['dept_id']) ? 'selected' : '';
                    echo "<option value='{$d['dept_id']}' $selected>{$d['dept_name']}</option>";
                }
            ?>
        </select> <br>
        Subject : <input type="text" name="subject" value="<?php echo $row['subject']; ?>"><br>
        Price : <input type="number" name="price" value="<?php echo $row['price']; ?>" step="0.01"><br>
        Publication Year : <input type="number" name="publication_year" value="<?php echo $row['publication_year']; ?>"><br>
        
        
        <input type="submit" value="Update">
    </form>
</body>
</html>