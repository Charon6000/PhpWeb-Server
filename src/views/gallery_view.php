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
    <?php
    if(isset($model['miniatures']) && count($model['miniatures'])>0 && isset($model['rozmiar']) && isset($model['strona']) && count($model['errors'])===0)
        draw_gallery($model['rozmiar'], $model['strona'] ,$model['miniatures']);
    else if(isset($model['errors']) && count($model['errors'])!==0)
        echo implode("<br>", $model['errors']);
    ?>
</body>
</html>