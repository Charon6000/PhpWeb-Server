<?php
require_once 'business.php';

//pobranie strony galerii
if(!isset($_COOKIE['strona']))
    $strona = 0;
else
    $strona = (int)$_COOKIE['strona'];

if(isset($_POST['next']) && $_POST['next'] === ">")
    $strona +=1;
elseif(isset($_POST['next']) && $_POST['next'] === "<")
    $strona = ($strona>0) ? $strona -1 : 0;

setcookie('strona', $strona, time() +3600,'/');

//pobranie rozmiaru galerii
if(isset($_POST['rozmiar']) && $_POST['rozmiar']>0)
    $rozmiar = $_POST['rozmiar'];
elseif(isset($_COOKIE['rozmiar']))
    $rozmiar = (int)$_COOKIE['rozmiar'];
else
    $rozmiar = 10;
setcookie('rozmiar', $rozmiar, time()+3600);

include 'views/gallery_view.php';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $miniatures = array();
    $errors = array();

    //pobiera zdjecia z serwera
    list($miniatures, $errors) = load_images("miniatures/", $miniatures, $errors);
    echo implode("<br>",$errors);
    if(count($miniatures) === 0)
        return;

    // aktualizuj bazę danych zgodnie ze zmianami w formularzu
    if(isset($_POST['count']))
    {
        foreach($_POST['count'] as $id => $value)
        {
            $db = get_db();
            $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['count' => $value]]);
            echo $id . $value;
        }
    }

    //zapisz tylko te zaznaczone
    if(isset($_POST['showed']))
    {
        //wyzeruj wszystkie zapisane zdjecia
        $db = get_db();
        $db->images->updateMany([], ['$set' => ['showed'=>false]]);

        foreach($_POST['showed'] as $id => $value)
        {
            $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['showed' => $value]]);
            echo $id . $value;
        }
    }

    //wyświetla galerię
    draw_gallery($rozmiar, $strona ,$miniatures);
}
