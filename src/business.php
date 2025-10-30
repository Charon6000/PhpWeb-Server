<?php
function upload_photo($type,$file)
{
    $upload_dir = '/var/www/dev/src/web/' . $type . '/';
    $file_name = basename($file['name']);
    $target = $upload_dir . $file_name;
    $tmp_path = $file['tmp_name'];
    if(move_uploaded_file($tmp_path, $target))
        return "Upload przebiegł pomyślnie!<br>";
    else
        return "Nie udało się zapisać pliku!<br>";
}

function check_format($errors, $file)
{
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $file_name = $file['tmp_name'];
    if($file_name !== "")
    {
        $mime_type = finfo_file($finfo, $file_name);
        if ($mime_type !== 'image/jpeg' && $mime_type !== 'image/png')
            array_push($errors, 'Nie poprawny format, plik może być jedynie w formacie png i jpg');
    }
    else
        array_push($errors, "Nie można odczytać pliku, możliwe, że nazwa jest za długa.");
    return $errors;
}