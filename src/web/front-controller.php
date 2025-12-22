<?php
//sesja
//kontrola dostepu
session_start();

//obsuługa autoload
require_once '../../vendor/autoload.php';

//obsługa adresów
require_once '../routing.php';

if(!isset($_GET['action']))
    $_GET['action'] = '';

$action_url = $_GET['action'];

require $routing[$action_url];