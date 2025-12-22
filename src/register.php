<?php
include 'views/register_view.php';

//pobranie koniecznych funkcji z logiki biznesowej
require_once 'business.php';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    if(!isset($_POST['email']))
    {
        echo "Nie podano emaila.";
        return;
    }
    elseif(!isset($_POST['login']))
    {
        echo "Nie podano loginu.";
        return;
    }
    elseif(!isset($_POST['password']))
    {
        echo "Nie podano hasła";
        return;
    }
    elseif(!isset($_POST['repeated_password']))
    {
        echo "Nie podano potwierdzenia hasła.";
        return;
    }
    elseif($_POST['password'] !== $_POST['repeated_password'])
    {
        echo "Hasła nie są zgodne.";
        return;
    }
    elseif(!isset($_FILES['photo']))
    {
        echo "Nie podano zdjęcia profilowego.";
        return;
    }
    $photo = $_FILES['photo'];
    $email = $_POST['email'];
    $login = $_POST['login'];
    $password = $_POST['password'];

    $errors = array();

    // $user = $db->users->findOne(['login' => $login]);

    $extension = check_format($errors, $photo);
    check_image_size($errors, $photo);

    $db =get_db();
    $user = $db->users->findOne(['login' => $login]);
    if($user !== null)
        array_push($errors, "Użytkownik już istnieje.<br>");

     //zapisanie pliku do folderu images jeśli spełnia warunki
    if(count($errors) === 0)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $db = get_db();
            $user = [
                'email' => $email,
                'login' => $login,
                'password' => $password,
                'photo' => $login . $extension
            ];
        $text = $db->users->insertOne($user);
            
        if($text->getInsertedCount() === 1)
            echo "Dodano użytkownika do bazy danych.<br>";
        else
            array_push($errors, "Nie udało się dodać użytkownika do bazy danych.<br>");

        if(upload_photo_miniature($photo, 'ProfilesFoto', $login . $extension))
            echo "Upload miniatury przebiegł pomyślnie!<br>";
        else
            array_push($errors, "Nie udało się zapisać miniatury!<br>");
    }


    echo implode('<br>',$errors);
}