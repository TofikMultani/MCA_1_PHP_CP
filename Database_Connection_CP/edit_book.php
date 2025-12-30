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