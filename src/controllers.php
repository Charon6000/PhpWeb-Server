<?php

//obsługa logiki biznesowej
require_once 'business.php';

function searching(&$model)
{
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
    return null;
}

function search(&$model)
{
    return 'search_view';
}

function login(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        if(!isset($_SESSION['id']))
        {
            $model['errors'] = array();
            if(!isset($_POST['login']))
                array_push($model['errors'], "Nie podano loginu.");
            elseif(!isset($_POST['password']))
                array_push($model['errors'], "Nie podano hasła");
            else
            {
                $login = $_POST['login'];
                $password = $_POST['password'];

                $db =get_db();
                $user = $db->users->findOne(['login' => $login]);
                if($user === null)
                    array_push($model['errors'], "Użytkownik nie istnieje.<br>");
                else if(!password_verify($password, $user['password']))
                    array_push($model['errors'], "Złe hasło dla podanego loginu.<br>");

                //zapisanie pliku do folderu images jeśli spełnia warunki
                if(count($model['errors']) === 0)
                {
                    // Zapisz id do sesji
                    $_SESSION['id'] = $user['_id'];
                    $model['feedback'] = "Zostałeś zalogowany!";
                    return 'redirect:login';
                }
            }
            return 'login_view';
        }
        else
        {
            //jesli zalogowany to pobierz dane uzytkownika
            $db =get_db();
            $user = $db->users->findOne(['_id' => $_SESSION['id']]);
            $model['login'] = $user['login'];
            $model['email'] = $user['email'];
            $model['profile_photo'] = 'ProfilesFoto/' . $user['photo'];
            return 'logged_view';
        }
        
    }
    else
    {
        if(isset($_SESSION['id']))
        {
            $db =get_db();
            $user = $db->users->findOne(['_id' => $_SESSION['id']]);

            $path= 'ProfilesFoto/' . $user['photo'];
            if(is_file($path))
                $model['profile_photo'] = $path;
            $model['login'] = $user['login'];
            $model['email'] = $user['email'];

            if(isset($_GET['logout']))
            {
                session_destroy();
                session_unset();
                $model['feedback'] = "<p>Pomyślnie wylogowano</p>";
                return 'login_view';
            }
            return 'logged_view';
        }
        return 'login_view';
    }
}

function gallery(&$model)
{
    //pobranie strony galerii
    if(!isset($_COOKIE['strona']))
        $model['strona'] = 0;
    else
        $model['strona'] = (int)$_COOKIE['strona'];

    if(isset($_POST['next']) && $_POST['next'] === ">")
        $model['strona'] +=1;
    elseif(isset($_POST['next']) && $_POST['next'] === "<")
        $model['strona'] = ($model['strona']>0) ? $model['strona'] -1 : 0;

    setcookie('strona', $model['strona'], time() +3600,'/');

    //pobranie rozmiaru galerii
    if(isset($_POST['rozmiar']) && $_POST['rozmiar']>0)
        $model['rozmiar'] = $_POST['rozmiar'];
    elseif(isset($_COOKIE['rozmiar']))
        $model['rozmiar'] = (int)$_COOKIE['rozmiar'];
    else
        $model['rozmiar'] = 10;
    setcookie('rozmiar', $model['rozmiar'], time()+3600);

    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $model['miniatures'] = array();
        $model['errors'] = array();

        //pobiera zdjecia z serwera
        list($model['miniatures'], $model['errors']) = load_images("miniatures/", $model['miniatures'], $model['errors']);
        
        if(count($model['miniatures']) === 0)
        {
            echo "Brak miniatur.";
            return;
        }

        //zapisz tylko te zaznaczone
        if(isset($_POST['showed']))
        {
            //wyzeruj wszystkie zapisane zdjecia
            $db = get_db();
            $db->images->updateMany([], ['$set' => ['showed'=>false]]);

            foreach($_POST['showed'] as $id => $value)
                $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['showed' => 'on']]);
        }
        
    }
    return 'gallery_view';
}

function upload(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        if(isset($_FILES['zdjecie']) && isset($_POST['tytul']) && isset($_POST['autor']))
        {
            $file = $_FILES['zdjecie'];
            $title = $_POST['tytul'];
            $author = $_POST['autor'];
        }
        else return;

        //zmienne przechowujące błędy i informacje zwrotne
        $model['errors'] = array();
        $model['feedback'] = array();

        if(preg_match('/\s/', $title) || preg_match('/\s/', $author))
        {
            array_push($model['errors'], "Tytuł i autor nie mogą zawierać znaków białych.");
        }

        //sprawdzenie czy pliki maja rozmiar najwyżej 1 MB
        check_image_size($model['errors'], $file);

        //sprawdzenie czy pliki maja format PNG lub JPG
        $extension = check_format($model['errors'], $file);

        //zapisanie pliku do folderu images jeśli spełnia warunki
        if(count($model['errors']) === 0)
        {
            $file_name = $title . '-' . $author . $extension;

            array_push($model['errors'], upload_photo($file, 'images', $file_name));
            
            if(upload_photo_miniature($file, 'miniatures', $file_name))
                array_push($model['feedback'], "Upload miniatury przebiegł pomyślnie!");
            else
                array_push($model['errors'], "Nie udało się zapisać miniatury!");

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
                array_push($model['feedback'], "Dodano zdjęcie do bazy danych.");
            else
                array_push($model['errors'], "Nie udało się dodać zdjęcia do bazy danych.");
        }
    }
    return 'upload_view';
}

function cart(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $db = get_db();

        // aktualizuj bazę danych zgodnie ze zmianami w formularzu
        if(isset($_POST['count']))
        {
            foreach($_POST['count'] as $id => $value)
            {
                if($value < 1)
                    $value = 1;
                $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['count' => $value]]);
            }
        }

        if(isset($_POST['delete']))
        {

            foreach($_POST['delete'] as $id => $value)
            {
                $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['showed' => 'off']]);
            }
        }

        echo "Dokonano zmian.";
    }
    $model['miniatures'] = array();
    $model['errors'] = array();

    //pobiera zdjecia z serwera
    list($model['miniatures'], $model['errors']) = load_images("miniatures/", $model['miniatures'], $model['errors']);

    return 'cart_view';
}

function register(&$model)
{
    if(isset($_SESSION['id']))
        return 'redirect:login';

    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $model['errors'] = array();
        $model['feedback'] = array();

        if(!isset($_POST['email']) || empty($_POST['email']))
            array_push($model['errors'], "Nie podano emaila.");
        else if(!isset($_POST['login']) || empty($_POST['login']))
            array_push($model['errors'], "Nie podano loginu.");
        else if(!isset($_POST['password']) || empty($_POST['password']))
            array_push($model['errors'], "Nie podano hasła");
        else if(!isset($_POST['repeated_password']) || empty($_POST['repeated_password']))
            array_push($model['errors'], "Nie podano potwierdzenia hasła.");
        else if(strcmp($_POST['password'], $_POST['repeated_password']) !== 0)
            array_push($model['errors'], "Hasła nie są zgodne.");
        else if(!isset($_FILES['photo']) || empty($_FILES['photo']))
            array_push($model['errors'], "Nie podano zdjęcia profilowego.");

        $photo = $_FILES['photo'];
        $email = $_POST['email'];
        $login = $_POST['login'];
        $password = $_POST['password'];

        $extension = check_format($model['errors'], $photo);
        check_image_size($model['errors'], $photo);

        if(!is_login_availabe($login))
            array_push($model['errors'], "Użytkownik już istnieje.<br>");

        //zapisanie pliku do folderu images jeśli spełnia warunki
        if(count($model['errors']) === 0)
        {
            $db =get_db();
            $password = password_hash($password, PASSWORD_DEFAULT);

                $user = [
                    'email' => $email,
                    'login' => $login,
                    'password' => $password,
                    'photo' => $login . $extension
                ];
            $text = $db->users->insertOne($user);
                
            if($text->getInsertedCount() === 1)
                array_push($model['feedback'], "Dodano użytkownika do bazy danych.<br>");
            else
                array_push($model['errors'], "Nie udało się dodać użytkownika do bazy danych.<br>");

            if(count($model['errors']) === 0 && upload_photo_miniature($photo, 'ProfilesFoto', $login . $extension))
            {
                array_push($model['feedback'], "Upload miniatury przebiegł pomyślnie!<br>");
                return 'redirect:login';
            }
            else
                array_push($model['errors'], "Nie udało się zapisać miniatury!<br>");
        }
    }
    return 'register_view';
}