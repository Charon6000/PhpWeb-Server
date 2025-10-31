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
if(isset($_COOKIE['rozmiar']))
    $rozmiar = (int)$_COOKIE['rozmiar'];
elseif(isset($_GET['rozmiar']) && $_GET['rozmiar']>0)
    $rozmiar = $_GET['rozmiar'];
else
    $rozmiar = 10;
setcookie('rozmiar', $rozmiar, time()+3600);

include 'views/gallery_view.php';

if($_SERVER['REQUEST_METHOD'] === 'GET')
{
    $miniatures = array();
    $dir = "miniatures/";
    $dir_original = "images/";
    if(is_dir($dir))
    {
        if($dh = opendir($dir))
        {
            while (($file = readdir($dh)) != false)
            {
                if(is_file($dir . $file))
                    array_push($miniatures, $file);
            }
        }
        else
            echo "Nie można otworzyć folderu";
    }
    else
        echo "Nie znaleziono folderu: " . $dir;

    if(count($miniatures) === 0)
        return;

    echo "<table><tr>";
    for($i = 0; $i<$rozmiar && $i + $strona < count($miniatures); $i++)
    {
        echo "<th><a href=" . $dir_original . $miniatures[$i + $strona] . "><img src = " . $dir . $miniatures[$i + $strona] . "></a></th>";
    }
    echo "</tr></table>";
}
