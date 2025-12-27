<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../static/style.css">
    <script>
        //funkcja wysyłająca zapytanie GET do serwera
        function searchFunction(searchValue) {
            if(searchValue.length === 0) {
                // jeżeli nic nie wpisane, nic nie wyświetlaj
                document.getElementById("searchResults").innerHTML = "";
                return;
            }
            else{
                const xhttp = new XMLHttpRequest();
                xhttp.onload = function() {
                    //wypisz odpowiedź w divie searchResults
                    document.getElementById("searchResults").innerHTML = this.responseText;
                }
                // wyślij zapytanie z wartością rozmiaru wyniku i wyszukiwania
                xhttp.open("GET", "/searching&searchValue=" + searchValue + "&rozmiar=5");
                xhttp.send();
            }
        }
    </script>

</head>
<body>
    <h1>Wyszukaj zdjęcia</h1>
    <div class="login-form">
        <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-search"></i></span>
            <input class="form-control" type="text" id="search" onkeyup="searchFunction(this.value)"/><br/>
        </div>
    </div>
    <div id="searchResults"></div>
</body>
</html>