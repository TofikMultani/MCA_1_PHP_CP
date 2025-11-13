<?php 
    include('config.php');
    $id = $_GET['id'];
    $con -> query("DELETE FROM books WHERE book_id = $id");
    header("Location: index.php");
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Book</title>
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
        input {
            padding: 8px;
            margin: 8px;
        }
    </style>
</head>
<body>
    <h2> Delete Book</h2>
    <form method="POST" action="delete_book_action.php?id=<?php echo $_GET['id']; ?>">
        <p> Are you sure you want to delete this book? </p>
        <input type="submit" value="Delete">
    </form>
</body>
</html>