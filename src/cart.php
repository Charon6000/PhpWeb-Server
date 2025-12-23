<?php
require_once 'business.php';
include 'views/cart_view.php';

if($_SERVER['REQUEST_METHOD'] === 'GET')
{
    $miniatures = array();
    $errors = array();

    //pobiera zdjecia z serwera
    list($miniatures, $errors) = load_images("miniatures/", $miniatures, $errors);
    echo implode("<br>",$errors);
    if(count($miniatures) === 0)
        return;

    //wyświetla galerię
    draw_cart($miniatures);
}
else
{
    $db = get_db();

    // aktualizuj bazę danych zgodnie ze zmianami w formularzu
    if(isset($_POST['count']))
    {
        foreach($_POST['count'] as $id => $value)
        {
            $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['count' => $value]]);
            // echo $id . $value;
        }
    }

    if(isset($_POST['delete']))
    {

        foreach($_POST['delete'] as $id => $value)
        {
            $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['showed' => 'off']]);
        }
    }

    echo "Dokonano zmian.";
}
