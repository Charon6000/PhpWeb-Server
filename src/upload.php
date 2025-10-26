<?php
$file = $_FILES['zdjecie'];

//zapisanie pliku do folderu images
$upload_dir = '/var/www/dev/src/web/images/';
$file_name = basename($file['name']);
$target = $upload_dir . $file_name;
$tmp_path = $file['tmp_name'];
if(move_uploaded_file($tmp_path, $target)){
echo "Upload przebiegł pomyślnie!\n";
}

//sprawdzenie czy pliki maja format PNG lub JPG
//sprawdzenie czy pliki maja rozmiar najwyżej 1 MB
//feedback dla użytkownika
//walidacja wszystkiego
//zrobienie fcji i wrzucenie ich do business.php

include 'views/upload_view.php';