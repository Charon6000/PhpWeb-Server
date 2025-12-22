<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photo</title>
</head>
<body>
    <form method="post" 
        enctype="multipart/form-data" 
        action="">
        <input type="file" name="zdjecie"/><br/>
        Tytuł: <input type="text" name="tytul"/><br/>
        Autor: <input type="text" name="autor"/><br/>
        <input type="submit" value="Zatwierdź"/>
    </form>
</body>
</html>