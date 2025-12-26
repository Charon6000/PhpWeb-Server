<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <form method="post" 
        enctype="multipart/form-data" 
        action="">
        Email: <input type="text" name="email"/><br/>
        Login: <input type="text" name="login"/><br/>
        Hasło: <input type="password" name="password"/><br/>
        Potwierdź hasło: <input type="password" name="repeated_password"/><br/>
        Zdjęcie profilowe<input type="file" name="photo"/><br/>
        <input type="submit" value="Zatwierdź"/>
    </form>

    <?php
    if(isset($model['errors']) && count($model['errors']) > 0)
        echo implode('<br>',$model['errors']);
    if(isset($model['feedback']) && count($model['feedback']) > 0)
        echo implode('<br>',$model['feedback']);
    ?>
</body>
</html>