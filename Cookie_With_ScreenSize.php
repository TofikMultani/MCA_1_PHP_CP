<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie With Screen Size</title>
    <script type="text/javascript">

        //Function to get screen size and set cookie
        function setCookie(name, value, days) {
            var expires = "";
            if (days) {
                var date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + "; path=/";
        }
        //Function to get the screen size and store it in a cookie
        function storeScreenSize() {
            var screenWidth = window.screen.width;
            var screenHeight = window.screen.height;
            var screenSize = screenWidth + "x" + screenHeight;
            setCookie("ScreenSize", screenSize, 7); // Cookie expires in 1 day
        
        }
        window.onload = storeScreenSize;
    </script>
</head>
<body>
    <h1>This is My Cookie With Screen Size PHP Program</h1>

</body>
</html>
<?php 
    if(isset($_COOKIE["ScreenSize"]))
    {
        echo "Your Screen Size is : ". $_COOKIE["ScreenSize"];
    }
    else
    {
        echo "Screen Size Cookie is Not Set";
    }
?>