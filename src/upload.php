<?php
require_once 'business.php';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $file = $_FILES['zdjecie'];

    //zmienna przechowująca błędy
    $errors = array();

    //sprawdzenie czy pliki maja rozmiar najwyżej 1 MB
    if($file['size'] > 1000000)
        array_push($errors, 'Plik jest za duży, może mieć maksymalnie 1 MB.');
    elseif($file['size'] === 0)
        array_push($errors, 'Nie podano pliku');

    //sprawdzenie czy pliki maja format PNG lub JPG
    $errors = check_format($errors, $file);

    //zapisanie pliku do folderu images jeśli spełnia warunki
    if(count($errors) === 0)
    {
        echo upload_photo('images', $file);
    }

    //feedback dla użytkownika
    echo implode('<br>',$errors);
}

//zrobienie fcji i wrzucenie ich do business.php

include 'views/upload_view.php';