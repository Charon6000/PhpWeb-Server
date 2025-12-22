<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Miniatures gallery</title>
</head>
<body>
    <form method="post" 
        enctype="multipart/form-data" 
        action="?action=gallery">
        <input type="submit" value="<" name="next"/>
        <input type="submit" value=">" name="next"/>
        Ile zdjęć Pan sobie życzy?
        <input type="number" name="rozmiar"/>
        <input type="submit" value="Zatwierdź"/>
    </form>
</body>
</html>