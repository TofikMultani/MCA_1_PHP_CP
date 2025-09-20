<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload $_FILE</title>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        Upload Your PDF File :
        <input type="file" name="file" accept=".pdf"></br>
        <input type="submit" value="Upload" name="submit">
    </form>
</body>
</html>


<?php
    if (!empty($_FILES['file'])) {
        $fileType = mime_content_type($_FILES['file']['tmp_name']);
        $allowedType = array("application/pdf");

        if (in_array($fileType, $allowedType)) {
            $path = "storage/";
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            $path = $path . basename($_FILES['file']['name']);

            if (move_uploaded_file($_FILES['file']['tmp_name'], $path)) {
                echo "Your file has been uploaded to the specified directory: " . $path;
            } else {
                echo "File upload error.";
            }
        } else {
            echo "Invalid file type. Only PDF files are allowed.";
        }
    }
?>