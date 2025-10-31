<?php
require_once 'business.php';
include 'views/gallery_view.php';

if($_SERVER['REQUEST_METHOD'] === 'GET')
{
    $strona = 0;
    // if(!isset($_SESSION['strona']))
    // {
    //     setcookie("strona", 0);
    // }
    // $strona = $_SESSION['strona'];

    // if(isset($_GET['next']) && $_GET['next'] === ">")
    //     $strona ++;
    // elseif(isset($_GET['next']) && $_GET['next'] === "<")
    //     $strona--;
    // setcookie("strona", $strona);
    // echo $strona;

    if(isset($_GET['rozmiar']))
        $rozmiar = $_GET['rozmiar'];
    else
        $rozmiar = 10;
    $miniatures = array();
    $dir = "miniatures/";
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

    echo implode("<br>",$miniatures);
    echo "<table><tr>";
    for($i = 0; $i<$rozmiar && $i + $strona < count($miniatures); $i++)
    {
        echo "<th><img src = " . $dir . $miniatures[$i + $strona] . "></th>";
    }
    echo "</tr></table>";
}
