<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table</title>
</head>
<body>
   <form method="POST">
    <label for="number">Enter Number :</label>
    <input type="number" id="number" name="number" required>
    <input type="submit" value="Generate Table">
   </form>

   <?php
        if($_POST)
        {
            $number = $_POST["number"];
            echo "<h2>Multiplication Table of $number</h2>";
            echo "<table border='1' cellpadding='10'>";

            for($i=1;$i<=10;$i++)
            {
                $result = $number * $i;
                echo "<tr>
                            <td>
                            $number * $i = $result
                        </td>
                      </tr>";
            }
            echo "</table>";
        }
   ?>
</body>
</html>