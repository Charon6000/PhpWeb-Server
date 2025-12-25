<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form method="post" 
        enctype="multipart/form-data" 
        action="">
        Login: <input type="text" name="login"/><br/>
        Hasło: <input type="password" name="password"/><br/>
        <input type="submit" value="Zatwierdź"/>
    </form>
    <?php
        if(isset($model['feedback']))
            echo $model['feedback'];
        else if(isset($model['errors']) && count($model['errors'])>0)
            echo implode('<br>', $model['errors']);
    ?>
</body>
</html>