<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <form method="post" 
        enctype="multipart/form-data" 
        action="?action=register">
        Email: <input type="text" name="email"/><br/>
        Login: <input type="text" name="login"/><br/>
        Hasło: <input type="password" name="password"/><br/>
        Potwierdź hasło: <input type="password" name="repeated_password"/><br/>
        Zdjęcie profilowe<input type="file" name="photo"/><br/>
        <input type="submit" value="Zatwierdź"/>
    </form>
</body>
</html>