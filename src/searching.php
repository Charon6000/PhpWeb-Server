<?php
require_once 'business.php';

if($_SERVER['REQUEST_METHOD'] === 'GET')
{
    
    $miniatures = array();
    $errors = array();

    //pobiera zdjecia z serwera, które pasują do wyszukiwania
    if(isset($_GET['searchValue']))
        $miniatures = get_gallery_search($errors, $_GET['searchValue']);

    if(count($errors) ===0)
    {
        draw_gallery(10, 0 ,$miniatures);
    }
}
else
{
    // cos
    echo "dupa";
}
