<?php
include('config.php');

$search = "";
if(isset($_GET['search'])){
    $search = $con->real_escape_string($_GET['search']);
}

$sql = "
    SELECT books.*, department.dept_name 
    FROM books 
    LEFT JOIN department ON books.dept_id = department.dept_id
";

if($search != ""){
    $sql .= " WHERE 
                books.title LIKE '%$search%' 
                OR books.author LIKE '%$search%'
                OR books.subject LIKE '%$search%'
                OR department.dept_name LIKE '%$search%'";
}

$result = $con->query($sql);

while($row = $result->fetch_assoc()){
    echo "
        <tr>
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
