<?php

//pobranie koniecznych funkcji z logiki biznesowej
require_once 'business.php';

if($_SERVER['REQUEST_METHOD'] === 'GET')
{
    if(!isset($_SESSION['id']))
    {
        include 'views/login_view.php';
        
        if(!isset($_GET['login']))
        {
            echo "Nie podano loginu.";
            return;
        }
        elseif(!isset($_GET['password']))
        {
            echo "Nie podano hasła";
            return;
        }
        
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
    else
    {
        include 'views/logged_view.php';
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
    }
}