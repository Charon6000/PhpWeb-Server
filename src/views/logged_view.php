<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <form method="get" 
        enctype="multipart/form-data" 
        action="">
        <input name="logout" type="submit" value="Wyloguj"/><br/>
        <?php
            echo "<img class='profile' src='" . ($model['profile_photo']??" ") . "'/><br/>";
            echo "<h1>" . ($model['login']??" ") . "</h1>";
            echo "<p>" . ($model['email']??" ") . "</p>";
        ?>
    </form>
    <?php
        if(isset($model['feedback']))
            echo $model['feedback'];
        else if(isset($model['errors']) && count($model['errors'])>0)
            echo implode('<br>', $model['errors']);
    ?>
</body>
</html>