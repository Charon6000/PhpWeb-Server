<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photo</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <form method="post" 
        enctype="multipart/form-data" >
        <h1>Prześlij zdjęcie</h1>
        <div class="login-form">
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-picture"></i></span>
                <input class="form-control" type="file" name="zdjecie"/>
            </div>
            <br/>
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-pencil"></i></span>
                <input class="form-control" placeholder="Tytuł" type="text" name="tytul"/><br/>
            </div>
            <br/>
            <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                <input 
                    class="form-control" 
                    placeholder="Login" 
                    type="text" 
                    name="autor" 
                    value= "<?= isset($_SESSION['id']) ? get_user_login_by_ID($_SESSION['id']) : ""?>" 
                />
            </div>
            <br/>
            <?php
            if(isset($_SESSION['id'])){ ?>
            <div class="radio">
                <label>
                    <input type='radio' name='is_public' value ='public' checked />
                    Publiczne
                </label>
            </div>
            <div class="radio">
                <label>
                    <input type='radio' name='is_public' value ='private' checked />
                    Prywatne
                </label>
            </div>
            <?php } ?>
            <input class="btn btn-info" type="submit" value="Zatwierdź"/>
        </div>
    </form>
    <?php
    if(isset($model['feedback']) && count($model['feedback']) > 0)
        echo implode('<br>',$model['feedback']);
    
    if(isset($model['errors']) && count($model['errors']) > 0)
        echo implode('<br>',$model['errors']);
    ?>
</body>
</html>