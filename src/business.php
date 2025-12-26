<?php
function upload_photo($file, $folderName, $file_name=null)
{    
    if($file_name === null)
        $upload_dir = '/var/www/dev/src/web/' . $folderName . '/' . trim(basename($file['name']));
    else
        $upload_dir = '/var/www/dev/src/web/' . $folderName . '/' . $file_name;

    $tmp_path = $file['tmp_name'];
    if(move_uploaded_file($tmp_path, $upload_dir))
        return "Upload przebiegł pomyślnie!<br>";
    else
        return "Nie udało się zapisać pliku!<br>";
}

function upload_photo_miniature($file, $folderName, $file_name = null)
{
    //jeśli nie podano ścieżki źródłowej to pobieram z folderu images

    if($file_name === null)
    {
        $upload_dir = '/var/www/dev/src/web/' . $folderName . '/' . trim(basename($file['name']));
        $source_path = '/var/www/dev/src/web/images/' . trim(basename($file['name']));
    }
    else
    {
        $upload_dir = '/var/www/dev/src/web/' . $folderName . '/' . $file_name;
        $source_path = '/var/www/dev/src/web/images/' . $file_name;
    }
    
    //jeśli nie ma pliku w images, czyli oryginał nie jest zapisany, to biorę z tmp_name
    if(is_file($source_path) === false)
        $source_path = $file['tmp_name'];

    //pobieram rozmiar oryginału
    list($width, $height) = getimagesize($source_path);

    //puste zdj które potem nadpiszę
    $thumb = imagecreatetruecolor(200, 125);

    // //pobranie zdj do formatu zależnie od rozszerzenia (może i się da move_uploaded_file ale w dokumentacji php gd już było tak, więc zostaje)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $source_path);
    switch ($mime_type) {
        case 'image/jpeg':
            $source = imagecreatefromjpeg($source_path);
            break;
        case 'image/png':
            $source = imagecreatefrompng($source_path);
            break;
        default:
            return;
    }

    //nadpisanie $thumb przez przeskalowany $source
    imagecopyresampled($thumb, $source, 0, 0, 0, 0, 200, 125, $width, $height);

    //zapisanie zdj fcją z php gd
    if (imagejpeg($thumb, $upload_dir, 100))
        return true;
    else 
        return false;
}

function check_format(&$errors, $file)
{
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $file_name = $file['tmp_name'];
    if($file_name !== "" && isset($finfo))
    {
        $mime_type = finfo_file($finfo, $file_name);
        if($mime_type === 'image/jpeg')
            return '.jpg';
        elseif($mime_type === 'image/png')
            return '.png';
        else
            array_push($errors, 'Nie poprawny format, plik może być jedynie w formacie png i jpg');
    }
    else
        array_push($errors, "Nie można odczytać pliku, możliwe, że nazwa jest za długa.");
    return null;
}

function check_image_size(&$errors, $file)
{
    if($file['size'] > 1000000)
        array_push($errors, 'Plik jest za duży, może mieć maksymalnie 1 MB.');
    elseif($file['size'] === 0)
        array_push($errors, 'Nie podano pliku');
}

function load_images($dir, $miniatures, &$errors)
{
    if(is_dir($dir))
    {
        if($dh = opendir($dir))
        {
            while (($file = readdir($dh)) != false)
            {
                if(is_file($dir . $file))
                    array_push($miniatures, $file);
            }
        }
        else
            array_push($errors, "Nie można otworzyć folderu");
    }
    else
        array_push($errors, "Nie znaleziono folderu: " . $dir);
    return $miniatures;
}

function get_images_for_gallery($miniatures)
{
    $images_list = array();

    for($i = 0; $i<count($miniatures); $i++)
    {
        $image = get_image_from_db($miniatures[$i]);

        if($image !== null)
        {
            //walidacja zdjecia
            if(!isset($image['is_public']))
                $image['is_public'] = false;

            if(!isset($image['showed'])) 
                $image['showed'] = 'off';

            if(!isset($image['count']))
                $image['count'] = 1;

            replace_image_in_db($image);
            
            // Kiedy to nie właściciel zdjecia
            if(!$image['is_public'] && isset($_SESSION['id']) && strcmp($image['author'], get_user_login_by_ID($_SESSION['id'])) !== 0)
            {
                continue; 
            }
            // Kiedy to właściciel zdjęcia
            else if(!$image['is_public'] && isset($_SESSION['id']) && strcmp($image['author'], get_user_login_by_ID($_SESSION['id'])) === 0)
            {
                $image['title'] = $image['title'] . " (zdj prywatne)";
            }
            // Kiedy nie zalogowany
            else if(!$image['is_public'] && !isset($_SESSION['id']))
            {
                continue; 
            }
            array_push($images_list, $image);
        }
    }
    return $images_list;
}

function get_images_for_cart($miniatures)
{
    $images_list = array();

    for($i = 0; $i<count($miniatures); $i++)
    {
        $image = get_image_from_db($miniatures[$i]);

        if($image !== null && isset($image['showed']) && $image['showed'] === 'on')
        {
            //walidacja zdjecia
            if(!isset($image['is_public']))
                $image['is_public'] = false;

            if(!isset($image['showed'])) 
                $image['showed'] = 'off';

            if(!isset($image['count']))
                $image['count'] = 1;
            
            replace_image_in_db($image);
            
            // Kiedy to nie właściciel zdjecia
            if(!$image['is_public'] && isset($_SESSION['id']) && strcmp($image['author'], get_user_login_by_ID($_SESSION['id'])) !== 0)
            {
                continue; 
            }
            // Kiedy to właściciel zdjęcia
            else if(!$image['is_public'] && isset($_SESSION['id']) && strcmp($image['author'], get_user_login_by_ID($_SESSION['id'])) === 0)
            {
                $image['title'] = $image['title'] . " (zdj prywatne)";
            }
            // Kiedy nie zalogowany
            else if(!$image['is_public'] && !isset($_SESSION['id']))
            {
                continue; 
            }
            array_push($images_list, $image);
        }
    }
    return $images_list;
}

function draw_cart($miniatures)
{
    $rozmiar = 20;
    echo "<form method='post'>";
    echo "<table><tr>";
    for($i = 0; $i<$rozmiar && $i < count($miniatures); $i++)
    {
        $image = get_image_from_db($miniatures[$i]);

        if($image !== null && isset($image['showed']) && $image['showed'] === 'on')
        {
            echo "<th><a href= images/". $miniatures[$i] . "><img src = miniatures/" . $miniatures[$i] . "></a>";
            echo "<br/><b>" . $image['title'] . " - " . $image['author'] . "</b><br/>";
            
            if(!isset($image['showed'])) 
            {
                $image['showed'] = 'off';
                replace_image_in_db($image);
            }

            echo "<input name='delete[{$image['_id']}]' type='checkbox'>";

            echo "<input type='number' name='count[{$image['_id']}]' value ='" . $image['count'] . "'>";
        }
        echo "</th>";
    }
    echo "<input type='submit' value='Usuń zaznaczone z zapamiętanych' />";
    echo "</tr></table></form>";
}

// pobierz bazę danych
function get_db()
{
    $mongo = new MongoDB\Client(
        "mongodb://localhost:27017/wai",
        [
            'username' => 'wai_web',
            'password' => 'w@i_w3b',
        ]);

    $db = $mongo->wai;

    return $db;
}

function get_image_from_db($name)
{
    $db = get_db();
    $image = $db->images->findOne(['filename' => $name]);

    return $image;
}

function replace_image_in_db($image)
{
    $db = get_db();
    $db->images->replaceOne(['_id'=>$image['_id']], $image);
}

function get_number_from_cart()
{
    $db = get_db();
    $cart_list = $db->images->find(['showed' => 'on']);
    $counter = 0;
    foreach($cart_list as $item)
        $counter += $item['count'];

    return $counter;

}

function is_login_availabe($login)
{
    $db =get_db();
    $user = $db->users->findOne(['login' => $login]);
    if($user !== null)
        return false;
    return true;
}

function get_user_login_by_ID($id)
{
    $db = get_db();
    $user = $db->users->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

    if($user !== null)
        return $user['login'];

    return "";
}

function get_gallery_search(&$errors, $searchValue)
{
    $miniatures = array();
    $db = get_db();
    $query = ['title'=> ['$regex' => $searchValue, '$options' => 'i']];
    $images = $db->images->find($query);

    if($images === null)
    {
        array_push($errors, "Brak wyników wyszukiwania");
        return $miniatures;
    }
    
    foreach($images as $image)
        $miniatures[] = $image['filename'];

    return $miniatures;
}

function add_user_to_db($email, $login, $password, $extension)
{
    $db =get_db();
    $password = password_hash($password, PASSWORD_DEFAULT);

        $user = [
            'email' => $email,
            'login' => $login,
            'password' => $password,
            'photo' => $login . $extension
        ];
    return $db->users->insertOne($user);
}

function get_user_by_login($login)
{
    $db =get_db();
    return $db->users->findOne(['login' => $login]);
}

function get_user_by_ID($id)
{
    $db =get_db();
    return $db->users->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);
}

function hide_images()
{
    $db = get_db();
    $db->images->updateMany([], ['$set' => ['showed'=>'off']]);
}

function set_image($id, $value = 'on')
{
    $db = get_db();
    $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['showed' => $value]]);
}

function add_image_to_db($title, $author, $file_name, $is_public)
{
    $db =get_db();
    $image = [
        'title' => $title,
        'author' => $author,
        'filename' => $file_name,
        'showed' => 'off',
        'count' => 1,
        'is_public' => $is_public
    ];
    return $db->images->insertOne($image);
}

function set_image_count($id, $value)
{
    $db = get_db();
    $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['count' => $value]]);
}