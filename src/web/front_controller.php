<?php
//sesja
session_start();

//obsuługa autoload
require_once '../../vendor/autoload.php';

//obsługa adresów
require_once '../routing.php';
//obsluga wywołąń kontrolerów i widoków
require_once '../dispatcher.php';
//obsługa kontrolerów
require_once '../controllers.php';

//czyszczenie z powtarzających się / w linku
$action_url = trim($_GET['action'] ?? '', '/');
dispatch($routing, $action_url);