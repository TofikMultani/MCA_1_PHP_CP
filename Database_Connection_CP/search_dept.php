<?php
    include ('config.php');

    $search ="";
    if(isset($_GET['search'])){
        $search = $con->real_escape_string($_GET['search']);

    }
    $sql = "SELECT * FROM department ";

    if($search != "")
        {
            $sql .= " WHERE dept_name LIKE '%$search%' ";
        }

    $result = $con->query($sql);

    while($d=$result->fetch_assoc())
        {
            echo"<tr>
                    <td>{$d['dept_id']}</td>
                    <td>{$d['dept_name']}</td>
                    <td>
                        <a href='edit_dept.php?id={$d['dept_id']}'>Edit</a> |
                        <a href='delete_dept.php?id={$d['dept_id']}'>Delete</a>
                    </td>
                </tr>";
        }
?>