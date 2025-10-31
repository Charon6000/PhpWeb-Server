<?php
require_once 'business.php';

//pobranie strony galerii
if(!isset($_COOKIE['strona']))
    $strona = 0;
else
    $strona = (int)$_COOKIE['strona'];

if(isset($_GET['next']) && $_GET['next'] === ">")
    $strona +=1;
elseif(isset($_GET['next']) && $_GET['next'] === "<")
    $strona = ($strona>0) ? $strona -1 : 0;

setcookie('strona', $strona, time() +3600,'/');

//pobranie rozmiaru galerii
if(isset($_GET['rozmiar']) && $_GET['rozmiar']>0)
    $rozmiar = $_GET['rozmiar'];
elseif(isset($_COOKIE['rozmiar']))
    $rozmiar = (int)$_COOKIE['rozmiar'];
else
    $rozmiar = 10;
setcookie('rozmiar', $rozmiar, time()+3600);

include 'views/gallery_view.php';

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
    draw_gallery($rozmiar, $strona ,$miniatures);
}
