<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Miniatures gallery</title>
</head>
<body>
    <?php
        if(isset($model['miniatures']) && count($model['miniatures'])>0  && count($model['errors'])===0)
            include '../components/gallery_component.php';
        
        if(isset($model['errors']) && count($model['errors'])>0)
            echo implode("<br>", $model['errors']);

        if(isset($model['feedback']) && count($model['feedback']) > 0)
            echo implode("<br>",$model['feedback']);
    ?>
</body>
</html>