<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photo</title>
</head>
<body>
    <?php
$upload_dir = '/var/www/dev/src/web/images/';
$file = $_FILES['zdjecie'];
$file_name = basename($file['name']);
$target = $upload_dir . $file_name;
$tmp_path = $file['tmp_name'];
if(move_uploaded_file($tmp_path, $target)){
echo "Upload przebiegł pomyślnie!\n";
}
?>
    <form method="post" 
        enctype="multipart/form-data" 
        action="">
        <input type="file" name="zdjecie"/>
        <input type="submit" value="Zatwierdź"/>
    </form>
</body>
</html>