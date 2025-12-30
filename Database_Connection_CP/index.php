<?php
include ('config.php');

// Pagination for Department

$dept_limit = 5; 
$dept_page = isset($_GET['dept_page']) ? (int)$_GET['dept_page'] : 1;
$dept_offset = ($dept_page - 1) * $dept_limit;

// Count total department records
$dept_total = $con->query("SELECT COUNT(*) AS total FROM department")->fetch_assoc()['total'];
$dept_pages = ceil($dept_total / $dept_limit);

$dept_result = $con->query("SELECT * FROM department LIMIT $dept_offset, $dept_limit");

// Pagination for Books

$book_limit = 5;
$book_page = isset($_GET['book_page']) ? (int)$_GET['book_page'] : 1;
$book_offset = ($book_page - 1) * $book_limit;

// Count total book records
$book_total = $con->query("SELECT COUNT(*) AS total FROM books")->fetch_assoc()['total'];
$book_pages = ceil($book_total / $book_limit);

$book_query = "SELECT books.*, department.dept_name 
               FROM books 
               LEFT JOIN department ON books.dept_id = department.dept_id 
               LIMIT $book_offset, $book_limit";
$book_result = $con->query($book_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD OPERATIONS LIBRARY MANAGEMENT</title>

<style>
    body{
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #e8f0ff, #f5f9ff);
        margin: 0;
        padding: 20px;
        text-align: center;
        color: #1f2937;
    }

    h2{
        color: #0f172a;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    h3{
        margin-top: 30px;
        color: #1e40af;
        font-weight: 600;
    }

    a{
        text-decoration: none;
        color: #2563eb;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    a:hover{
        color: #1e40af;
    }

    input[type="text"]{
        padding: 11px 16px;
        width: 270px;
        border-radius: 8px;
        border: 1px solid #c7d2fe;
        background-color: #ffffff;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input[type="text"]:focus{
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
    }

    table{
        margin: 28px auto;
        width: 92%;
        border-collapse: collapse;
        background-color: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        animation: fadeUp 0.6s ease;
    }

    @keyframes fadeUp{
        from{
            opacity: 0;
            transform: translateY(15px);
        }
        to{
            opacity: 1;
            transform: translateY(0);
        }
    }

    th{
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #ffffff;
        padding: 15px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    td{
        padding: 14px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        color: #374151;
        transition: background-color 0.25s ease;
    }

    tr:nth-child(even){
        background-color: #f8fafc;
    }

    tr:hover{
        background-color: #eef4ff;
    }

    .pagination{
        margin-top: 18px;
    }

    .pagination a{
        margin: 5px;
        padding: 9px 16px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: #ffffff;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 6px 14px rgba(0,0,0,0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pagination a:hover{
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    }

    .pagination a.active{
        background: linear-gradient(135deg, #1e40af, #0f172a);
    }



    /* Add Department & Add Book Button Style */
        a[href*="add_dept"],
        a[href*="add_book"]{
        display: inline-block;
        margin: 10px 0 20px;
        padding: 10px 20px;
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #ffffff;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.3px;
        box-shadow: 0 6px 14px rgba(0,0,0,0.2);
        transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

a[href*="add_dept"]:hover,
a[href*="add_book"]:hover{
    background: linear-gradient(135deg, #1e40af, #0f172a);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.3);
}

a[href*="add_dept"]:active,
a[href*="add_book"]:active{
    transform: translateY(0);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

</style>




<script>
    function searchDept()
    {
        let s = document.getElementById("dept-search").value;
        let req = new XMLHttpRequest();
        req.onreadystatechange = function(){
            if(this.readyState == 4 && this.status == 200){
                document.getElementById("dept-table-body").innerHTML = this.responseText;
            }
        };
        req.open("GET","search_dept.php?search=" + s, true);
        req.send();
    }

    function searchBook() {
        let s = document.getElementById("book-search").value;

        let req = new XMLHttpRequest();
        req.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("book-table-body").innerHTML = this.responseText;
            }
        };
        req.open("GET", "search_book.php?search=" + s, true);
        req.send();
    }
</script>

</head>
<body>
    <h2>Library Management System</h2>
    <h3>Department</h3>

    <input type="text" id="dept-search" onkeyup="searchDept()" placeholder="Search Department">
    <br><br>

    <a href="add_dept.php">Add Department</a>

<table>
<tr>
    <th> ID </th>
    <th> Department Name </th>
    <th> Actions </th>
</tr>

<tbody id="dept-table-body">
<?php while($row = $dept_result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['dept_id'] ?></td>
    <td><?= $row['dept_name'] ?></td>
    <td>
        <a href="edit_dept.php?id=<?= $row['dept_id'] ?>">Edit</a> |
        <a href="delete_dept.php?id=<?= $row['dept_id'] ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

<!-- Pagination Department -->
<div class="pagination">
<?php if($dept_page > 1): ?>
    <a href="?dept_page=<?= $dept_page - 1 ?>">⬅ Prev</a>
<?php endif; ?>

<?php for($i = 1; $i <= $dept_pages; $i++): ?>
    <a href="?dept_page=<?= $i ?>" class="<?= ($dept_page == $i) ? 'active' : '' ?>"> <?= $i ?> </a>
<?php endfor; ?>

<?php if($dept_page < $dept_pages): ?>
    <a href="?dept_page=<?= $dept_page + 1 ?>">Next ➡</a>
<?php endif; ?>
</div>

<!-- BOOKS SECTION -->
<h3>Books</h3>

<input type="text" id="book-search" onkeyup="searchBook()" placeholder="Search Books">
<br><br>

<a href="add_book.php"> Add Book </a>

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
<?php while($row = $book_result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['book_id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['author'] ?></td>
    <td><?= $row['dept_name'] ?></td>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['price'] ?></td>
    <td><?= $row['publication_year'] ?></td>
    <td>
        <a href="edit_book.php?id=<?= $row['book_id'] ?>">Edit</a> |
        <a href="delete_book.php?id=<?= $row['book_id'] ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

<!-- Pagination Books -->
<div class="pagination">
<?php if($book_page > 1): ?>
    <a href="?book_page=<?= $book_page - 1 ?>">⬅ Prev</a>
<?php endif; ?>

<?php for($i = 1; $i <= $book_pages; $i++): ?>
    <a href="?book_page=<?= $i ?>" class="<?= ($book_page == $i) ? 'active' : '' ?>"> <?= $i ?> </a>
<?php endfor; ?>

<?php if($book_page < $book_pages): ?>
    <a href="?book_page=<?= $book_page + 1 ?>">Next ➡</a>
<?php endif; ?>
</div>

</body>
</html>
