<?php
include 'views/login.php';

//pobranie koniecznych funkcji z logiki biznesowej
require_once 'business.php';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    if(!isset($_POST['login']))
    {
        echo "Nie podano loginu.";
        return;
    }
    elseif(!isset($_POST['password']))
    {
        echo "Nie podano hasła";
        return;
    }
    
    $login = $_POST['login'];
    $password = $_POST['password'];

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