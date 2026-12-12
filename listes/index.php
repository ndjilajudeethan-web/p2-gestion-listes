<?php require_once '../inc/config.inc.php'; 
$strRequete = "SELECT t_liste.nom_liste, t_liste.id_liste, t_couleur.hexadecimale AS code_hex, COUNT(t_item.id_item) AS nb_elements FROM t_liste INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur LEFT JOIN t_item ON t_liste.id_liste = t_item.id_liste GROUP BY t_liste.id_liste ORDER BY t_liste.nom_liste ASC";
$requete = $pdoConnexion->prepare($strRequete);
$requete->execute();
$listes = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Listes</title>
</head>
<body>
    <header>
        <a href="../index.php">Mes listes</a>
        <nav>
            <ul>
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="index.php"  aria-current="page">Mes listes</a></li>
            </ul>
        </nav>
        <form action="../listes/recherche.php" method="get">
        <label for="barre-recherche">Rechercher :</label>
        <input type="text" id="barre-recherche" name="barre-recherche" placeholder="Rechercher...">
        <button type="submit">Rechercher</button>
    </form>
    <p>Bonjour Jude Ethan <a href="../listes/deconnexion.php">Se déconnecter</a></p>
    </header>
    <main>
        <h1>Mes listes</h1>
        <ul>
            <?php foreach ($listes as $liste): ?>
                <li>
                    <span class="liste__couleur" style="background-color: #<?php echo $liste['code_hex']; ?>;"></span>
                    <a href="consulter/index.php?id_liste=<?php echo $liste['id_liste']; ?>">
                        <?php echo htmlspecialchars($liste['nom_liste']); ?>
                    </a>
                    <span>(<?php echo $liste['nb_elements']; ?> éléments)</span>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
    <footer>
        <a href="../index.php">Mes listes</a>
        <p>Gérez vos films et séries à voir, simplement.</p>
        <a href="mailto:info@meslistes.ca">info@meslistes.ca</a>
        <nav>
            <ul>
                <li><a href="../index.php">Accueil</a></li>
                <li><a aria-current="page" href="../listes/index.php">Mes listes</a></li>
            </ul>
        </nav>
        <p>© 2026 Mes listes — Tous droits réservés</p>
    </footer>
</body>
</html>