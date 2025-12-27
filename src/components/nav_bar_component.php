<nav class="navbar bg-primary" data-bs-theme="dark">
    <ul class="nav-list" for="burger">
        <li class="nav-item"><a class="nav-link" href="/gallery">Galeria</a></li>
        <li class="nav-item"><a class="nav-link" href="/login"><?= isset($_SESSION['id']) ?  "Profil" : "Logowanie" ?></a></li>
        <li class="nav-item"><a class="nav-link" href="/upload">Prześlij zdjęcie</a></li>
        <li class="nav-item"><a class="nav-link" href="/search">Znajdź zdjęcie</a></li>
        <li class="nav-item">
            <a class="nav-link" href="/cart">
                <div class="liczba translate-middle badge"><?= get_number_from_cart() ?></div>
                <img 
                    class="img-fluid img-rounded cart_icon icon" 
                    src="https://img.icons8.com/?size=100&id=QVQY51sDgy1I&format=png&color=FFFFFF" 
                />
            </a>
        </li>
    </ul>
</nav>