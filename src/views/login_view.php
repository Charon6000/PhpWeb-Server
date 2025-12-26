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
    <form method="post" 
        enctype="multipart/form-data" 
        action="">
        <div class="login-form">
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                <input id="login" class="form-control" placeholder="Login" type="text" name="login"/>
                <br/>
            </div>
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                <input id="password" class="form-control" placeholder="Hasło" type="password" name="password"/>
                <br/>
            </div>
            <input class="btn btn-success klikacz" type="submit" value="Zatwierdź"/>
        </div>
    </form>
    <?php
        if(isset($model['feedback']))
            echo $model['feedback'];
        else if(isset($model['errors']) && count($model['errors'])>0)
            echo implode('<br>', $model['errors']);
    ?>
</body>
</html>