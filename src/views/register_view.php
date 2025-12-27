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
        enctype="multipart/form-data">
        <h1>Rejestracja</h1>
        <br/>
        <div class="login-form">
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                <input placeholder="Email" class="form-control" type="text" name="email"/>
            </div>
            <br/>
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                <input placeholder="Login" class="form-control" type="text" name="login"/>
            </div>
            <br/>
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                <input placeholder="Hasło" class="form-control" type="password" name="password"/>
            </div>
            <br/>
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                <input placeholder="Powtórz hasło" class="form-control" type="password" name="repeated_password"/>
            </div>
            <br/>
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-picture"></i></span>
                <input class="form-control" type="file" name="photo"/>
            </div>
            <br/>
        </div>
        <input class="btn btn-success" type="submit" value="Zatwierdź"/>
    </form>
    <a href="/login" style="color:blue; text-decoration: underline;">Mam już konto</a>
    <br/>

    <?php
    if(isset($model['errors']) && count($model['errors']) > 0)
        echo implode('<br>',$model['errors']);
    if(isset($model['feedback']) && count($model['feedback']) > 0)
        echo implode('<br>',$model['feedback']);
    ?>
</body>
</html>