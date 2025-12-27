<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <form method="post">
        <h1>Logowanie</h1>
        <br/>
        <div class="login-form">
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                <input id="login" class="form-control" placeholder="Login" type="text" name="login"/>
            </div>
            <br/>
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                <input id="password" class="form-control" placeholder="Hasło" type="password" name="password"/>
            </div>
            <br/>
            <input class="btn btn-primary klikacz" type="submit" value="Zatwierdź"/>
        </div>
    </form>
    <a href="/register" style="color:blue; text-decoration: underline;">Nie mam jeszcze konta</a>
    <br/>

    <?php
        if(isset($model['feedback']))
            echo $model['feedback'];
        else if(isset($model['errors']) && count($model['errors'])>0)
            echo implode('<br>', $model['errors']);
    ?>
</body>
</html>