<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <label for="name">name</label>
        <input type="text" name="name"> 
        <br> 
        <input type="file" name="certificate">
        <br>
        <input type="submit" name="submit" value="submit">
    </form>
</body>
</html>
<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    if(isset($_FILES['certificate']&& 
    $_FILES['certificate']['error']===UPLOAD_ERR_OK)){
        $temp = $_FILES['certificate']['name'];

        $destination = "Docs/". basename($filename);
        if(move_uploaded_file($temp,$destination)){
            echo "succsec";
        }
        else {
            echo "fileed";
        }
    }
}
?>