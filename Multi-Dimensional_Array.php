<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi-Dimensional Array</title>
</head>
<body align="center">

<?php
    $students = array(
        array(
            "name" => "Priya",
            "age" => 10,
            "grade" => "4th"
        ),
        array(
            "name" => "Riya",
            "age" => 11,
            "grade" => "5th"
        ),
        array(
            "name" => "jenisha",
            "age" => 12,
            "grade" => "6th"
        )
    );

    echo "<center>";
    echo "<h2>Student Information</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>Name</th>
            <th>Age</th>
            <th>Grade</th>
          </tr>";

          foreach($students as $std)
          {
            echo "<tr>";
            foreach($std as $key => $value)
            {
                echo "<td>$value</td>";
            }
            echo "</tr>";
          }
        echo "</table>";
        echo "</center>";
?>
</body>
</html>