<?php

//obsługa logiki biznesowej
require_once 'business.php';

//algorytm wyszukiwania zdjęć
function searching(&$model)
{
    //searching jest wywoływany ajaxem więc ma odpowiedź tylko na get
    if($_SERVER['REQUEST_METHOD'] === 'GET')
    {
        $miniatures = array();
        $errors = array();

        //pobiera zdjecia z serwera, które pasują do wyszukiwania
        if(isset($_GET['searchValue']))
            $miniatures = get_gallery_search($errors, $_GET['searchValue']);

        if(count($errors) ===0)
        {
            //pobiera zdjęcia z serwera
            $id = isset($_SESSION["id"]) ? $_SESSION["id"] : null;
            $model['miniatures'] = get_images_from_db($miniatures, $id);

            //jeśli podano rozmiar, ograniczomy liczbę wyświetlanych zdjęć
            if(isset($_GET['rozmiar']))
                $model['miniatures'] = get_images_for_gallery($model['miniatures'], 1, (int)$_GET['rozmiar']);

            // załączenie komponentu wyświetlającego galerię zdjęć
            include_once 'components/gallery_component.php';
        }
    }
    return null;
}

//wywołanie formularza wyszukiwania
function search(&$model)
{
    return 'search_view';
}

//obsługa logiki logowania
function login(&$model)
{
    $model['errors'] = array();

    // dla metody POST
    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        //jeśli nie zalogowany to wyświetl formularz
        if(!isset($_SESSION['id']))
        {
            // walidacja loginu i hasła
            if(!isset($_POST['login']))
                array_push($model['errors'], "Nie podano loginu.");
            elseif(!isset($_POST['password']))
                array_push($model['errors'], "Nie podano hasła");
            else
            {
                //pobranie loginu i hasła z protokołu
                $login = $_POST['login'];
                $password = $_POST['password'];

                $user = get_user_by_login($login);

                // walidacja pobranego użytkownika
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
        else //jesli zalogowany to pokaż profil
        {
            $user = get_user_by_ID($_SESSION['id']);
            $model['login'] = $user['login'];
            $model['email'] = $user['email'];
            $model['profile_photo'] = 'static/ProfilesFoto/' . $user['photo'];
            return 'logged_view';
        }
        
    }
    else // dla metody GET
    {
        // jeśli zalogowany, wyświetl profil
        if(isset($_SESSION['id']))
        {
            $user = get_user_by_ID($_SESSION['id']);

            //walidajca wczytanego użytkownika
            if($user === null)
            {
                session_destroy();
                session_unset();
                $model['feedback'] = "<p>Błąd wczytywania użytkownika. Wylogowano.</p>";
                hide_images();
                return 'login_view';
            }

            //pobranie adresu do zdjęcia profilu
            $path= 'static/ProfilesFoto/' . $user['photo'];
            if(is_file($path))
                $model['profile_photo'] = $path;

            //pobranie loginu i emaila profilu
            $model['login'] = ($user['login'] ?? "");
            $model['email'] = ($user['email'] ?? "");

            // jeżeli użytkownik kliknął wyloguj, wyloguj
            if(isset($_GET['logout']))
            {
                //usuwanie ustawień sesji i przesłanie informaji zwrotnej
                session_destroy();
                session_unset();
                $model['feedback'] = "<p>Pomyślnie wylogowano</p>";

                //czyścimy koszyk
                hide_images();
                reset_counts();
                return 'login_view';
            }
            return 'logged_view';
        }
        return 'login_view';
    }
}

//obsługa logiki wyświetlania galerii zjdęć
function gallery(&$model)
{
    //rozmiar galerii
    $model['rozmiar'] = 3;

    //pobranie strony galerii
    if(isset($_GET['strona']))
        $model['strona'] = (int)$_GET['strona'];
    else if(isset($_COOKIE['strona']))
        $model['strona'] = (int)$_COOKIE['strona'];
    else
        $model['strona'] = 1;

    $model['miniatures'] = array();
    $model['errors'] = array();
    $model['feedback'] = array();
    
    // dal metody POST, aktualizuj zaznaczenia zdjęć
    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        //pobierz wyświetlane zdjecia
        $images = array();
        $images = load_images("static/miniatures/", $images, $model['errors']);
        $id = isset($_SESSION["id"]) ? $_SESSION["id"] : null;
        $images = get_images_from_db($images, $id);

        //ukryj wyświetlane zdjecia
        hide_images(get_images_for_gallery($images, $model['strona'], $model['rozmiar']));

        //pokaż tylko zaznaczone zdjęcia
        if(isset($_POST['showed']))
        {         
            //ustaw zaznaczone jako widoczne
            foreach($_POST['showed'] as $id => $value)
                set_image($id);
        }
    }
    
    //pobiera zdjecia z serwera
    $model['miniatures'] = load_images("static/miniatures/", $model['miniatures'], $model['errors']);
    
    // sprawdzanie czy są jakieś miniatury
    if(count($model['miniatures']) === 0)
    {
        array_push($model['errors'], "Brak miniatur.");
        return 'gallery_view';
    }
    else
    {
        //pobranie zdjęć z serwera i sprawdzenie uprawnień
        $id = isset($_SESSION["id"]) ? $_SESSION["id"] : null;
        $model['miniatures'] = get_images_from_db($model['miniatures'], $id);

        // zapisanie ilości dostępnych miniatur, aby wyświetlac pagging
        $model['miniatures_count'] = count($model['miniatures']);
    }

    // dla metody GET, zmień stronę przyciskami
    if($_SERVER['REQUEST_METHOD'] === 'GET')
    {
        if(isset($_GET['next']) && $_GET['next'] === ">" && ($model['strona']-1)*$model['rozmiar'] < (count($model['miniatures'])-$model['rozmiar']))
            $model['strona'] += 1;
        elseif(isset($_GET['next']) && $_GET['next'] === "<" && $model['strona'] > 1)
            $model['strona'] = ($model['strona']>0) ? $model['strona'] -1 : 0;
    }
    
    //ustaw "dane ciasteczkowe" ;) strony
    setcookie('strona', $model['strona'], time() +3600,'/');

    // pobranie zdjęć do wyświetlenia w galerii na konkretnej stronie i rozmiarze
    $model['miniatures'] = get_images_for_gallery($model['miniatures'], $model['strona'], $model['rozmiar']);

    return 'gallery_view';
}

//obsługa logiki zapisywania zdjęć
function upload(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        // walidacja argumentów metody POST
        if(isset($_FILES['zdjecie']) && isset($_POST['tytul']) && isset($_POST['autor']))
        {
            $file = $_FILES['zdjecie'];
            $title = $_POST['tytul'];
            $author = $_POST['autor'];
        }
        else return 'upload_view';

        //zmienne przechowujące błędy i informacje zwrotne
        $model['errors'] = array();
        $model['feedback'] = array();

        // szukanie znaków białych (img src nie działa jesli plik ma spacje w nazwie)
        if(preg_match('/\s/', $title) || preg_match('/\s/', $author))
            array_push($model['errors'], "Tytuł i autor nie mogą zawierać znaków białych.");

        //sprawdzenie czy pliki maja rozmiar najwyżej 1 MB
        check_image_size($model['errors'], $file);

        //sprawdzenie czy pliki maja format PNG lub JPG
        $extension = check_format($model['errors'], $file);

        //zapisanie pliku do folderu images jeśli spełnia warunki
        if(count($model['errors']) === 0)
        {
            // nazwa zdjęcia to <tytuł>-<autor>.<rozszerzenie pliku>
            $file_name = $title . '-' . $author . $extension;

            // sprawdzenie czy udało się załadować zdjęcie
            array_push($model['errors'], upload_photo($file, 'static/images', $file_name));
            
            // sprawdzenie czy udało się załadować miniaturę
            if(upload_photo_miniature($file, 'static/miniatures', $file_name))
                array_push($model['feedback'], "Upload miniatury przebiegł pomyślnie!");
            else
                array_push($model['errors'], "Nie udało się zapisać miniatury!");

            // dla zalogowanych użytkowników obsługa wyboru dostępu public/private
            if(isset($_SESSION['id']))
            {
                if(isset($_POST['is_public']) && $_POST['is_public'] === 'public')
                    $is_public = true;
                else
                    $is_public = false;
            }
            else    //dla nie zalogowanych automatycznie public
                $is_public = true;

            //dodanie zdjęcia do bazy danych
            $text = add_image_to_db($title, $author, $file_name, $is_public);
            
            //sprawdzenie czy zdjęcie zostało dodane
            if($text->getInsertedCount() === 1)
                array_push($model['feedback'], "Dodano zdjęcie do bazy danych.");
            else
                array_push($model['errors'], "Nie udało się dodać zdjęcia do bazy danych.");
        }
    }
    return 'upload_view';
}

//obsługa logiki koszyka
function cart(&$model)
{
    $model['miniatures'] = array();
    $model['errors'] = array();
    $model['feedback'] = array();

    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        // aktualizuj bazę danych zgodnie ze zmianami w formularzu
        if(isset($_POST['count']))
        {
            foreach($_POST['count'] as $id => $value)
            {
                if($value < 1)
                    $value = 1;

                set_image_count($id, $value);
            }
        }

        //wyzeruj wszystkie zapisane zdjecia
        hide_images();

        if(isset($_POST['delete']))
        {
            //ustaw zaznaczone jako widoczne
            foreach($_POST['delete'] as $id => $value)
                set_image($id);
        }

        array_push($model['feedback'], "Dokonano zmian.");
    }

    //pobiera zdjecia z serwera
    $model['miniatures'] = load_images("static/miniatures/", $model['miniatures'], $model['errors']);
    
    // walidacja miniatur
    if(count($model['miniatures']) === 0)
        array_push($model['errors'], "Brak miniatur.");
    else 
    {
        // pobranie wiadomości o zdjęciach z bazy danych
        $id = isset($_SESSION["id"]) ? $_SESSION["id"] : null;
        $model['miniatures'] = get_images_from_db($model['miniatures'], $id);
    };

    $model['miniatures'] = get_images_for_cart($model['miniatures']);

    return 'cart_view';
}

//obsługa logiki rejestracji
function register(&$model)
{
    //jeśli już zalogowany to przekieruj do profilu
    if(isset($_SESSION['id']))
        return 'redirect:login';

    if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        //zmienne przechowujące błędy i informacje zwrotne
        $model['errors'] = array();
        $model['feedback'] = array();

        // Walidacja formularza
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
        else if(!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE)
            array_push($model['errors'], "Nie podano zdjęcia profilowego lub wystąpił błąd podczas uploadu.");

        if(count($model['errors']) > 0)
            return 'register_view';

        $photo = $_FILES['photo'];
        $email = $_POST['email'];
        $login = $_POST['login'];
        $password = $_POST['password'];

        $extension = check_format($model['errors'], $photo);
        check_image_size($model['errors'], $photo);

        //walidacja loginu
        if(!is_login_availabe($login))
            array_push($model['errors'], "Użytkownik już istnieje.<br>");

        //zapisanie pliku do folderu images jeśli spełnia warunki
        if(count($model['errors']) === 0)
        {
            $text = add_user_to_db($email, $login, $password, $extension);
            
            //sprawdzenie czy użytkwnik został dodany
            if($text->getInsertedCount() === 1)
                array_push($model['feedback'], "Dodano użytkownika do bazy danych.<br>");
            else
                array_push($model['errors'], "Nie udało się dodać użytkownika do bazy danych.<br>");

            //sprawdzenie czy miniatura została zapisana
            if(count($model['errors']) === 0 && upload_photo_miniature($photo, 'static/ProfilesFoto', $login . $extension))
            {
                $model['feedback'][] = "Zostałeś zarejestrowany, teraz się zaloguj!<br>";
                return 'register_view';
            }
            else
                array_push($model['errors'], "Nie udało się zapisać miniatury!<br>");
        }
    }
    return 'register_view';
}