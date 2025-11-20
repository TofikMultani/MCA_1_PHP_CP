<?php
    include ('config.php');

    $search ="";
    if(isset($_GET['search'])){
        $search = $con->real_escape_string($_GET['search']);

    }
    $sql = "SELECT * FROM Books ";

    if($search != "")
        {
            $sql .= " WHERE title LIKE '%$search%' ";
        }

    $result = $con->query($sql);

    while($d=$result->fetch_assoc())
        {
            echo"<tr>
                    <td>{$d['book_id']}</td>
                    <td>{$d['title']}</td>
                    <td>
                        <a href='edit_book.php?id={$d['book_id']}'>Edit</a> |
                        <a href='delete_book.php?id={$d['book_id']}'>Delete</a>
                    </td>
                </tr>";
        }
?>