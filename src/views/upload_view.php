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
        enctype="multipart/form-data" 
        action="">
        <input type="file" name="zdjecie"/><br/>
        Tytuł: <input type="text" name="tytul"/><br/>
        Autor: <input type="text" name="autor" value= "<?= isset($_SESSION['id']) ? get_user_login_by_ID($_SESSION['id']) : ""?>" /><br/>
        <?php
        if(isset($_SESSION['id']))
        {
            echo "<label>Publiczne</label>";
            echo "<input type='radio' name='is_public' value ='public' checked /><br/>";
            echo "<label>Prywatne</label>";
            echo "<input type='radio' name='is_public' value ='private'/><br/>";
        }
        ?>
        <input type="submit" value="Zatwierdź"/>
    </form>
    <?php
    if(isset($model['feedback']) && count($model['feedback']) > 0)
        echo implode('<br>',$model['feedback']);
    
    if(isset($model['errors']) && count($model['errors']) > 0)
        echo implode('<br>',$model['errors']);
    ?>
</body>
</html>