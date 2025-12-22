<?php
include 'views/upload_view.php';

//pobranie koniecznych funkcji z logiki biznesowej
require_once 'business.php';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    if(isset($_FILES['zdjecie']) && isset($_POST['tytul']) && isset($_POST['autor']))
    {
        $file = $_FILES['zdjecie'];
        $title = $_POST['tytul'];
        $author = $_POST['autor'];
    }
    else return;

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
        echo upload_photo($file);
        echo upload_photo_miniature($file);

        //dodanie zdjęcia do bazy danych
        $db =get_db();
        $image = [
            'title' => $title,
            'author' => $author,
            'filename' => $file['name']
        ];
        $text = $db->images->insertOne($image);
        
        if($text)
            echo "Dodano zdjęcie do bazy danych.<br>";
        else
            array_push($errors, "Nie udało się dodać zdjęcia do bazy danych.<br>");
    }

    //feedback dla użytkownika
    echo implode('<br>',$errors);
}
