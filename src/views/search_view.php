<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../static/style.css">
    <script>
        function searchFunction(searchValue) {
            if(searchValue.length === 0) {
                document.getElementById("searchResults").innerHTML = "";
                return;
            }
            else{
                const xhttp = new XMLHttpRequest();
                xhttp.onload = function() {
                    document.getElementById("searchResults").innerHTML = this.responseText;
                }
                xhttp.open("GET", "/searching&searchValue=" + searchValue + "&rozmiar=5");
                xhttp.send();
            }
        }
    </script>

</head>
<body>
    Wyszukaj: <input type="text" id="search" onkeyup="searchFunction(this.value)"/><br/>
    <div id="searchResults"></div>
</body>
</html>