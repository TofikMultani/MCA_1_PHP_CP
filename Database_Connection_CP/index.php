<?php
    include ('config.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD OPERATIONS LIBRARY MANAGEMENT</title>

<style>
    body{
        text-align: center;
        font-family: Arial, sans-serif;
    }
    table{
        margin: 20px auto;
        border-collapse: collapse;
        width: 70%;
    }
    td{
        border: 1px solid black;
        color: blue;
    }
    th{
        border: 1px solid black;
        background-color: lightgray;
        padding: 10px;
    }
    a{
        text-decoration: none;
        color : blue;
    }
    h2,h3{
        margin-top: 20px;
    }
</style>
</head>
<body>
    <h2>Library Management System</h2>
    <h3>Department</h3>

    <a href="add_dept.php">Add Department</a>
    <table>
        <tr>
            <th> ID </th>
            <th> Department Name </th>
            <th> Actions </th>
        </tr>
        <?php
        $result = $con->query("SELECT * FROM department");
        while($row = $result->fetch_assoc())
        {
            echo "<tr>

                    <td>{$row['dept_id']}</td>
                    <td>{$row['dept_name']}</td>
                    <td>
                        <a href='edit_dept.php?id={$row['dept_id']}'>Edit</a> |
                        <a href='delete_dept.php?id={$row['dept_id']}'>Delete</a>
                    </td>
                </tr>";
        }

        ?>
    </table>
    <h3>Books</h3>
    <a href = "add_book.php"> Add Book </a>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Department</th>
            <th>Subject</th>
            <th>Price</th>
            <th>Publication Year</th>
            <th>Action</th>
        </tr>
        
        <?php 
            $sql = "SELECT  books.*, department.dept_name from books Left join department on books.dept_id = department.dept_id";
            $result = $con-> query($sql);
            while ($row = $result -> fetch_assoc())
            {
                 echo "<tr>

                    <td>{$row['book_id']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['author']}</td>
                    <td>{$row['dept_name']}</td>
                    <td>{$row['subject']}</td>
                    <td>{$row['price']}</td>
                    <td>{$row['publication_year']}</td>

                    <td>
                        <a href='edit_book.php?id={$row['book_id']}'>Edit</a> |
                        <a href='delete_book.php?id={$row['book_id']}'>Delete</a>
                    </td>
                </tr>";
            }
        ?>
    </table>

</body>
</html>