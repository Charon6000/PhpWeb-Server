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
    if($_SERVER['REQUEST_METHOD'] === 'GET')
    {
        if(!isset($_SESSION['id']))
        {
            if(!isset($_GET['login']))
            {
                echo "Nie podano loginu.";
            }
            elseif(!isset($_GET['password']))
            {
                echo "Nie podano hasła";
            }
            else
            {
                $login = $_GET['login'];
                $password = $_GET['password'];

                $errors = array();

                $db =get_db();
                $user = $db->users->findOne(['login' => $login]);
                if($user === null)
                    array_push($errors, "Użytkownik nie istnieje.<br>");
                else if(!password_verify($password, $user['password']))
                    array_push($errors, "Złe hasło dla podanego loginu.<br>");

                //zapisanie pliku do folderu images jeśli spełnia warunki
                if(count($errors) === 0)
                {
                    // Zapisz id do sesji
                    $_SESSION['id'] = $user['_id'];
                    echo "Zostałeś zalogowany!";
                }

                echo implode('<br>',$errors);
            }


            return 'login_view';
        }
        else
        {
            $db =get_db();
            $user = $db->users->findOne(['_id' => $_SESSION['id']]);

            $path= 'ProfilesFoto/' . $user['photo'];
            if(is_file($path))
                echo "<img class='profile' src='" . $path . "'/><br/>";
            echo "<h1>" . $user['login'] . "</h1>";
            echo "<p>" . $user['email'] . "</p>";

            if(isset($_GET['logout']))
            {
                session_destroy();
                session_unset();
                echo "<p>Pomyślnie wylogowano</p>";
            }
            return 'logged_view';
        }
    }
}

function gallery(&$model)
{
    //pobranie strony galerii
    if(!isset($_COOKIE['strona']))
        $strona = 0;
    else
        $strona = (int)$_COOKIE['strona'];

    if(isset($_POST['next']) && $_POST['next'] === ">")
        $strona +=1;
    elseif(isset($_POST['next']) && $_POST['next'] === "<")
        $strona = ($strona>0) ? $strona -1 : 0;

    setcookie('strona', $strona, time() +3600,'/');

    //pobranie rozmiaru galerii
    if(isset($_POST['rozmiar']) && $_POST['rozmiar']>0)
        $rozmiar = $_POST['rozmiar'];
    elseif(isset($_COOKIE['rozmiar']))
        $rozmiar = (int)$_COOKIE['rozmiar'];
    else
        $rozmiar = 10;
    setcookie('rozmiar', $rozmiar, time()+3600);

    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $miniatures = array();
        $errors = array();

        //pobiera zdjecia z serwera
        list($miniatures, $errors) = load_images("miniatures/", $miniatures, $errors);
        if(count($miniatures) === 0)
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
            {
                $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['showed' => 'on']]);
                // echo $id . $value;
            }
        }
        echo implode("<br>",$errors);

        //wyświetla galerię
        draw_gallery($rozmiar, $strona ,$miniatures);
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
                $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['count' => $value]]);
                // echo $id . $value;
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
    $miniatures = array();
    $errors = array();

    //pobiera zdjecia z serwera
    list($miniatures, $errors) = load_images("miniatures/", $miniatures, $errors);
    echo implode("<br>",$errors);
    if(count($miniatures) === 0)
        return;

    //wyświetla galerię
    draw_cart($miniatures);

    return 'cart_view';
}

function register(&$model)
{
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

        if(!is_login_availabe($login))
            array_push($errors, "Użytkownik już istnieje.<br>");

        //zapisanie pliku do folderu images jeśli spełnia warunki
        if(count($errors) === 0)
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
    return 'register_view';
}