<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
</head>
<body>
    <div class="cart:
        <div class="cart_number"><?= get_number_from_cart() ?></div>
        <img class="cart_icon" src="https://img.icons8.com/?size=100&id=QVQY51sDgy1I&format=png&color=000000" />
    </div>
    <?php
    if(isset($model['miniatures']) && count($model['miniatures']) > 0 && count($model['errors']) === 0)
        draw_cart($model['miniatures']);
    else if(isset($model['errors']) && count($model['errors']) > 0)
        echo implode("<br>",$model['errors']);
    ?>
</body>
</html>