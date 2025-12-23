<?php
require_once 'business.php';
include 'views/upload_view.php';

//pobranie koniecznych funkcji z logiki biznesowej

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
    check_image_size($errors, $file);

    //sprawdzenie czy pliki maja format PNG lub JPG
    $extension = check_format($errors, $file);

    //zapisanie pliku do folderu images jeśli spełnia warunki
    if(count($errors) === 0)
    {
        $file_name = $title . '-' . $author . $extension;

        echo upload_photo($file, 'images', $file_name);
        
        if(upload_photo_miniature($file, 'miniatures', $file_name))
            echo "Upload miniatury przebiegł pomyślnie!<br>";
        else
            array_push($errors, "Nie udało się zapisać miniatury!<br>");

        if(isset($_SESSION['id']))
        {
            if(isset($_POST['is_public']) && $_POST['is_public'] === 'public')
                $is_public = true;
            else
                $is_public = false;
        }
        else
            $is_public = true;

        //dodanie zdjęcia do bazy danych
        $db =get_db();
        $image = [
            'title' => $title,
            'author' => $author,
            'filename' => $file_name,
            'showed' => 'off',
            'count' => 1,
            'is_public' => $is_public
        ];
        $text = $db->images->insertOne($image);
        
        if($text->getInsertedCount() === 1)
            echo "Dodano zdjęcie do bazy danych.<br>";
        else
            array_push($errors, "Nie udało się dodać zdjęcia do bazy danych.<br>");
    }

    //feedback dla użytkownika
    echo implode('<br>',$errors);
}
