<?php
// przesłanie zdjęcia do bazy danych
function upload_photo($file, $folderName, $file_name=null)
{    
    // ustaw ścieżkę do zapisania pliku
    if($file_name === null) // usuwa znaki białe
        $upload_dir = __DIR__ .'/web/' . $folderName . '/' . trim(basename($file['name']));
    else
        $upload_dir = __DIR__ .'/web/' . $folderName . '/' . $file_name;

    // przenieś zdjęcie do serwera
    $tmp_path = $file['tmp_name'];
    if(move_uploaded_file($tmp_path, $upload_dir))
        return "Upload przebiegł pomyślnie!<br>";
    else
        return "Nie udało się zapisać pliku!<br>" . $upload_dir;
}

//przesłanie miniaturki do bazy danych
function upload_photo_miniature($file, $folderName, $file_name = null)
{
    //jeśli nie podano ścieżki źródłowej to pobierz z folderu images
    if($file_name === null)
    {
        $upload_dir = __DIR__ .'/web/' . $folderName . '/' . trim(basename($file['name']));
        $source_path = __DIR__ .'/web/static/images/' . trim(basename($file['name']));
    }
    else
    {
        $upload_dir = __DIR__ .'/web/' . $folderName . '/' . $file_name;
        $source_path = __DIR__ .'/web/static/images/' . $file_name;
    }
    
    //jeśli nie ma pliku w images, czyli oryginał nie jest zapisany, to biorę z tmp_name
    if(is_file($source_path) === false)
        $source_path = $file['tmp_name'];

    //pobieram rozmiar oryginału
    list($width, $height) = getimagesize($source_path);

    //puste zdj które potem nadpiszę o wybranym formacie
    $thumb = imagecreatetruecolor(200, 125);

    //pobranie zdj do formatu zależnie od rozszerzenia (może i się da move_uploaded_file ale w dokumentacji php gd już było tak, więc zostaje)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    //nie użyłem check_format() bo zmieniam ścieżkę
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

//sprawdzenie poprawności formatu zdjęcia (PNG/JPG)
function check_format(&$errors, $file)
{
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $file_name = $file['tmp_name'];

    // czy można odczytać plik 
    if(!empty($file_name) && isset($finfo))
    {
        // sprawdzenie formatu pliku i zwrócenie informacji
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

//sprawdzenie poprawności wielkości zdjęcia (1 MB)
function check_image_size(&$errors, $file)
{
    // sprawdzam czy rozmier to więcej niż 1 MB i zwracam informację do errors
    if($file['size'] > 1000000)
        array_push($errors, 'Plik jest za duży, może mieć maksymalnie 1 MB.');
    elseif($file['size'] === 0)
        array_push($errors, 'Nie podano pliku');
}

//pobranie zdjęć z serwera
function load_images($dir, $miniatures, &$errors)
{
    // sprawdzam czy folder istnieje
    if(is_dir($dir))
    {
        // otwieram folder
        if($dh = opendir($dir))
        {
            // dodaje pliki do tablicy jesli to możliwe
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

//sprawdza czy zdjęcie istnieje na serwerze - przydatne gdy początkowo ściągamy z bazy (searching)
function image_on_server($dir, $miniature)
{
    // sprawdzam czy folder istnieje
    if(is_dir($dir))
    {
        // otwieram folder
        if($dh = opendir($dir))
        {
            // sprawdzam czy plik istnieje w folderze
            while (($file = readdir($dh)) != false)
            {
                if(is_file($dir . $miniature))
                    return true;
            }
        }
    }
    return false;
}

// z podanych zdjęć znajdź te które są w bazie danych
function get_images_from_db($miniatures, $id, $change = true)
{
    $images_list = array();

    // przechodzę przez kazde zdjęcie
    for($i = 0; $i<count($miniatures); $i++)
    {
        $image = get_image_from_db($miniatures[$i]);

        if($image !== null)
        {
            //walidacja zdjecia - baza danych była zmieniana w trakcie pisania strony
            if(!isset($image['is_public']))
                $image['is_public'] = false;

            if(!isset($image['showed'])) 
                $image['showed'] = 'off';

            if(!isset($image['count']))
                $image['count'] = 1;

            // jeżeli można, to zmieniamy zdjęcie na poprawione do bazy i zmieniamy nazwę
            if($change)
            {            
                replace_image_in_db($image);

                // Kiedy to nie właściciel zdjecia
                if(!$image['is_public'] && $id !== null && strcmp($image['author'], get_user_login_by_ID($id)) !== 0)
                {
                    continue; 
                }
                // Kiedy to właściciel zdjęcia
                else if(!$image['is_public'] && $id !== null && strcmp($image['author'], get_user_login_by_ID($id)) === 0)
                {
                    $image['title'] = $image['title'] . " (zdj prywatne)";
                }
                // Kiedy nie zalogowany
                else if(!$image['is_public'] && $id === null)
                {
                    continue; 
                }
                else if(preg_match('/\s/', $image['title']) || preg_match('/\s/', $image['author']))
                    continue;
                else if(!image_on_server("static/images/", $image['filename']) || !image_on_server("static/miniatures/", $image['filename']))
                    continue;

            }
            array_push($images_list, $image);
        }
    }
    return $images_list;
}

// z podanych zdjęć znajdź te które powinny być w galeri na podanej stronie
function get_images_for_gallery($miniatures, $page, $size)
{
    $images_list = array();
    for($i = ($page-1)*$size; $i < count($miniatures) && $i < $page * $size; $i++)
    {
        // sprawdzenie czy nie ma znaków białych
        array_push($images_list, $miniatures[$i]);
    }

    return $images_list;
}

// z podanych zdjęć znajdź te które powinny być w koszyku
function get_images_for_cart($miniatures)
{
    $images_list = array();

    foreach($miniatures as $image)
    {
        // jeżeli zdjęcie zaznaczone, pokaż je
        if(isset($image['showed']) && $image['showed'] === 'on')
            array_push($images_list, $image);
    }

    return $images_list;
}

// pobierz bazę danych - prosto z prezentacji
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

// za pomocą nazwy znajdź zdjęcie w bazie danych
function get_image_from_db($name)
{
    $db = get_db();
    
    if($image = $db->images->findOne(['filename' => $name]))
        return $image;
    return null;
}

//podmień bazy danych na te podane o tym samym id
function replace_image_in_db($image)
{
    $db = get_db();
    $db->images->replaceOne(['_id'=>$image['_id']], $image);
}

// zwraca ilość arkuszy w koszyku
function get_number_from_cart()
{
    $db = get_db();

    //pobierz zdjęcia w koszyku
    $cart_list = $db->images->find(['showed' => 'on']);
    
    $counter = 0;

    //uzyskaj sumę arkuszy dodając je ze zdjęć z koszyka
    foreach($cart_list as $item)
        $counter += $item['count'];

    //zwróć licznik
    return $counter;

}

// zwraca bool, czy login nie jest zajęty
function is_login_availabe($login)
{
    $user = get_user_by_login($login);

    // jesli nie ma użytkownika o danym loginie to login jest wolny
    if($user !== null)
        return false;
    return true;
}

// zwróc login użytkownika o danym id
function get_user_login_by_ID($id)
{
    $db = get_db();

    //znajdź użytkownika o id
    $user = $db->users->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

    //jeśli istnieje zwróć jego login
    if($user !== null)
        return $user['login'];

    return "";
}

// zwróć wyniki wyszukiwania zdjęć
function get_gallery_search(&$errors, $searchValue)
{
    $miniatures = array();

    $db = get_db();

    //za pomoca regexów znajdź tytuł podobny do wyszukiwania
    $query = ['title'=> ['$regex' => $searchValue, '$options' => 'i']];
    $images = $db->images->find($query);

    // jeśli nie ma wyników zwróć error
    if($images === null)
    {
        array_push($errors, "Brak wyników wyszukiwania");
        return $miniatures;
    }
    
    //nazwy wyników dodaj do tablicy
    foreach($images as $image)
        array_push($miniatures, $image['filename']);

    return $miniatures;
}

// dodaj użytkownika do bazy danych
function add_user_to_db($email, $login, $password, $extension)
{
    $db =get_db();

    //zaszyfruj hasło
    $password = password_hash($password, PASSWORD_DEFAULT);

    //ustaw wartości użytkownika
    $user = [
        'email' => $email,
        'login' => $login,
        'password' => $password,
        'photo' => $login . $extension
    ];

    // dodaj użytkownika do bazy danych
    return $db->users->insertOne($user);
}

// zwróć użytkownika o podanym loginie
function get_user_by_login($login)
{
    $db =get_db();
    return $db->users->findOne(['login' => $login]);
}

// zwróć użytkownika o podanym id
function get_user_by_ID($id)
{
    $db =get_db();
    return $db->users->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);
}

// wyrzuć z kosza podane lub wszystkie zdjęcia
function hide_images($images = null)
{
    if($images !== null)
    {
        // ustaw showed na off i count na 1 dla każdego zdjęcia
        foreach($images as $image)
        {
            set_image($image['_id'], 'off');
        }
    }
    else
    {
        $db = get_db();
        // ustaw showed na off dla każdego zdjęcia
        $db->images->updateMany([], ['$set' => ['showed'=>'off']]);
    }
}

// wyrzuć/dodaj (value on/off) zdjęcie do koszyka
function set_image($id, $value = 'on')
{
    $db = get_db();
    // ustaw wartość showed na off dla każdego zdjęcia w bazie
    $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['showed' => $value]]);
}

// dodaj zdjęcie do bazy danych
function add_image_to_db($title, $author, $file_name, $is_public)
{
    $db =get_db();

    // ustaw wartości zdjęcia
    $image = [
        'title' => $title,
        'author' => $author,
        'filename' => $file_name,
        'showed' => 'off',
        'count' => 1,
        'is_public' => $is_public
    ];

    //dodaj zdjęcie o wartościach
    return $db->images->insertOne($image);
}

// ustaw ilośc arkuszy zdjęcia w koszyku na podaną wartość
function set_image_count($id, $value)
{
    $db = get_db();
    $db->images->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => ['count' => $value]]);
}

// podaj maksymalną ilość stron (dla galerii zdjęć)
function get_max_pages($images_count, $size)
{
    return ceil($images_count / $size);
}

// usuwa wszystkich użytkowników z bazy danych
function delete_users()
{
    $db = get_db();
    foreach($db->users->find([]) as $item)
        $db->users->deleteOne(['_id'=>$item['_id']]);
}

// usuwa wszystkie zdjęcia z bazy danych
function delete_images()
{
    $db = get_db();
    foreach($db->images->find([]) as $item)
        $db->images->deleteOne(['_id'=>$item['_id']]);
}

function reset_counts()
{
    $db = get_db();
    // ustaw count na 1 dla każdego zdjęcia
    $db->images->updateMany([], ['$set' => ['count'=>1]]);
}