<?php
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
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $file_name = $file['tmp_name'];
    if($file_name !== "")
    {
        $mime_type = finfo_file($finfo, $file_name);
        if ($mime_type !== 'image/jpeg' && $mime_type !== 'image/png')
            array_push($errors, 'Nie poprawny format, plik może być jedynie w formacie png i jpg');
    }
    else
        array_push($errors, "Nie można odczytać pliku, możliwe, że nazwa jest za długa.");

    //zapisanie pliku do folderu images jeśli spełnia warunki
    if(count($errors) === 0)
    {
        $upload_dir = '/var/www/dev/src/web/images/';
        $file_name = basename($file['name']);
        $target = $upload_dir . $file_name;
        $tmp_path = $file['tmp_name'];
        if(move_uploaded_file($tmp_path, $target))
            echo "Upload przebiegł pomyślnie!<br>";
    }

    //feedback dla użytkownika
    echo implode('<br>',$errors);
}


//walidacja wszystkiego
//zrobienie fcji i wrzucenie ich do business.php

include 'views/upload_view.php';