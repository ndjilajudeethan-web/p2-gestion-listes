<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Listes</title>
</head>
<body>
    <header>
        <a href="index.php">Mes listes</a>
        <nav>
            <ul>
                <li><a href="index.php" aria-current="page">Accueil</a></li>
                <li><a href="listes/index.php">Mes listes</a></li>
            </ul>
        </nav>
        <form action="listes/recherche.php" method="get">
        <label for="barre-recherche">Rechercher :</label>
        <input type="text" id="barre-recherche" name="barre-recherche" placeholder="Rechercher...">
        <button type="submit">Rechercher</button>
    </form>
    <p>Bonjour Jude Ethan <a href="listes/deconnexion.php">Se déconnecter</a></p>
    </header>
    <main>
        <h1>Mes listes</h1>
        <p>films et séries à voir</p>
        <a href="listes/index.php">Voir mes listes</a>
    </main>

    <footer>
        <a href="index.php">Mes listes</a>
        <p>Gérez vos films et séries à voir, simplement.</p>
        <a href="mailto:info@meslistes.ca">info@meslistes.ca</a>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a aria-current="page" href="listes/index.php">Mes listes</a></li>
            </ul>
        </nav>
        <p>© 2026 Mes listes — Tous droits réservés</p>
    </footer>
</body>