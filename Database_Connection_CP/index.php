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
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
        text-align: center;
    }

    h2, h3{
        margin-top: 25px;
        color: #333;
    }

    a{
        text-decoration: none;
        color: #0066cc;
        font-weight: bold;
    }

    a:hover{
        color: #003d80;
    }

    table{
        margin: 25px auto;
        width: 85%;
        border-collapse: collapse;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        background: white;
        border-radius: 6px;
        overflow: hidden;
    }

    th{
        background-color: #007acc;
        color: white;
        padding: 12px;
        font-size: 16px;
        text-transform: uppercase;
    }

    td{
        padding: 12px;
        border-bottom: 1px solid #dddddd;
        font-size: 15px;
        color: #333;
    }

    tr:hover{
        background-color: #f0f8ff;
    }

    .actions a{
        margin: 0 8px;
        color: #007acc;
    }

    .actions a:hover{
        color: #005c99;
    }
</style>

<script>
    // AJAX function to search departments
    function searchDept()
    {
        let s = document.getElementById('dept-search').value;
        let req = new XMLHttpRequest();
        req.onreadystatechange = function()
        {
            if(this.readyState ==4 && this.status ==200)
            {
                document.getElementById('dept-table-body').innerHTML = this.responseText;
            }
        };
        req.open("GET","search_dept.php?search="+s,true);
        req.send(); 
    }

     // AJAX function to search Books
    function searchBook()
    {
        let s = document.getElementById('book-search').value;
        let req = new XMLHttpRequest();
        req.onreadystatechange = function()
        {
            if(this.readyState ==4 && this.status ==200)
            {
                document.getElementById('book-table-body').innerHTML = this.responseText;
            }
        };
        req.open("GET","search_book.php?search="+s,true);
        req.send(); 
    }
</script>
</head>
<body>
    <h2>Library Management System</h2>

    <!------------- Department Section With AJAX SEARCH------------------>
    
    <h3>Department</h3>

    <input type="text" id="dept-search" onkeyup="searchDept()" placeholder="Search Departments">
    <br><br>

    <a href="add_dept.php">Add Department</a>


    <table>
        <tr>
            <th> ID </th>
            <th> Department Name </th>
            <th> Actions </th>
        </tr>
        <tbody id="dept-table-body">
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
        </tbody>
    </table>
    <h3>Books</h3>

     <input type="text" id="book-search" onkeyup="searchBook()" placeholder="Search Books">
    <br><br>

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
          <tbody id="book-table-body">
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
    </tbody>
</body>
</html>