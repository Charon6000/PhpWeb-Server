<?php
//sesja
//kontrola dostepu
session_start();

//obsuługa autoload
require_once '../../vendor/autoload.php';

//obsługa adresów
require_once '../routing.php';
//obsluga wywołąń kontrolerów i widoków
require_once '../dispatcher.php';
//obsługa kontrolerów
require_once '../controllers.php';

if(!isset($_GET['action']))
    $_GET['action'] = '';

$action_url = $_GET['action'];
dispatch($routing, $action_url);