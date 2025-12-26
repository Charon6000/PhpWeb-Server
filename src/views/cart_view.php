<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <div >
        <img 
            class="img-fluid img-rounded cart_icon icon" 
            src="https://img.icons8.com/?size=100&id=QVQY51sDgy1I&format=png&color=000000" 
        />
        <div class=" translate-middle badge"><?= get_number_from_cart() ?></div>
    </div>
    <?php
    if(isset($model['miniatures']) && count($model['miniatures']) > 0 && count($model['errors']) === 0)
        include '../components/cart_component.php';

    if(isset($model['errors']) && count($model['errors']) > 0)
        echo implode("<br>",$model['errors']);

    if(isset($model['feedback']) && count($model['feedback']) > 0)
        echo implode("<br>",$model['feedback']);
    ?>
</body>
</html>