<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
</head>
<body align="Center">
    <form method="POST">
        <label for="num1"> Number 1 :</label>
        <input type="number" id="num1" name="num1" required>
        <br><br>

        <label for="num2"> Number 2 :</label>
        <input type="number" id="num2" name="num2" required>
        <br><br>

        <label for="operation"> Operation : </label>
        <select id="operation" name="operation" required>
            <option value="add"> Addition (+) </option>
            <option value="subtract"> Subtraction (-) </option>
            <option value="multiply"> Multiplication (*) </option>
            <option value="divide"> Division (/) </option>
        </select>
        <br><br>
        <input type="submit" value="Calculate">
        </form>

        <?php 
            echo "<center>";
            if($_POST)
            {
                $num1 = $_POST["num1"];
                $num2 = $_POST["num2"];
                $operation = $_POST["operation"];
                $result = calculate($num1, $num2, $operation);
                echo "<h3>Result : " . $result . "</h3>";
            }

            //Defining User Defined Function
            function add($a,$b)
            {
                return $a + $b;
            }

            function sub($a,$b)
            {
                return $a - $b;
            }

            function multi($a,$b)
            {
                return $a * $b;
            }

            function div($a,$b)
            {
                if($b == 0)
                {
                    return "Error: Division by zero";
                }
                else
                {
                    return $a / $b;
                }
            }

            function calculate($a,$b,$operation)
            {
                switch($operation)
                {

                    case "add":
                        return add($a,$b);
                        break;

                    case "subtract":
                        return sub($a,$b);
                        break;

                    case "multiply":
                        return multi($a,$b);
                        break;

                    case "divide":
                        return div($a,$b);
                        break; 
                    default:
                        return "Invalid Operation";
                }
            }
            echo "</center>";
        ?>
    
</body>
</html>