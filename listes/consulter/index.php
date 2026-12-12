<?php require_once '../../inc/config.inc.php';
if (isset($_GET['id_liste'])) {
    $idListe = (int) $_GET['id_liste'];
}else {
    $idListe = 1;
}
$strRequete = "SELECT id_item AS id_element, item AS libelle, echeance AS date_echeance, est_complete AS complete FROM t_item WHERE id_liste = :idListe ORDER BY id_item DESC";

$requeteElements = $pdoConnexion->prepare($strRequete);
$requeteElements->bindParam(':idListe', $idListe, PDO::PARAM_INT);
$requeteElements->execute();
$elements = $requeteElements->fetchAll(PDO::FETCH_ASSOC);

$strRequeteListe = "SELECT t_liste.nom_liste AS nom, t_couleur.hexadecimale AS code_hex FROM t_liste INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur WHERE t_liste.id_liste = :idListe";
$requeteListe = $pdoConnexion->prepare($strRequeteListe);
$requeteListe->bindParam(':idListe', $idListe, PDO::PARAM_INT);
$requeteListe->execute();
$liste = $requeteListe->fetch(PDO::FETCH_ASSOC);

$moisAbreges = ['Janv.', 'Févr.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <title>Listes</title>
</head>
<body>
    <header>
        <a href="../index.php">Mes listes</a>
        <nav>
            <ul>
                <li><a href="../../index.php">Accueil</a></li>
                <li><a aria-current="page" href="../index.php">Mes listes</a></li>
            </ul>
        </nav>
        <form action="recherche.php" method="get">
        <label for="barre-recherche">Rechercher :</label>
        <input type="text" id="barre-recherche" name="barre-recherche" placeholder="Rechercher...">
        <button type="submit">Rechercher</button>
    </form>
    <p>Bonjour Jude Ethan <a href="../deconnexion.php">Se déconnecter</a></p>
    </header>
    <main>
        <a href="../index.php">Retour à mes listes</a>
        <h1><span class="liste__couleur" style="background-color: #<?php echo $liste['code_hex']; ?>;"></span><?php echo htmlspecialchars($liste['nom']); ?></h1>
        <p><?php echo count($elements); ?> éléments · Liste de films et séries</p>
        <a href="../../items/ajouter/index.php?id_liste=<?php echo $idListe; ?>">+ Ajouter un item</a>
        <section class="liste__elements">
            <h2 class="liste__titre">Éléments — du plus récent au plus ancien</h2>
            <p> TRI : DATE DE CRÉATION ↓ </p>
            <ul>
                <?php foreach ($elements as $element): ?>
                <li class="tuile">
                    <h3 class="tuile__titre"><?php echo htmlspecialchars($element['libelle']); ?></h3>
                    <?php if ($element['complete'] == 1): ?>
                        <span class="tuile__etat">✓ Complété</span>
                    <?php else: ?>
                        <span class="tuile__etat">Initial</span>
                    <?php endif; ?>
                    <?php if ($element['date_echeance'] !== null): ?>
                        <p class="tuile__meta">Film · Ajouté en dernier, donc en premier · Échéance : <?php echo date('j', strtotime($element['date_echeance'])) . ' ' . $moisAbreges[(int)date('n', strtotime($element['date_echeance'])) - 1] . ' ' . date('Y', strtotime($element['date_echeance'])); ?></p>
                    <?php else: ?>
                        <p class="tuile__meta">Film · Ajouté en dernier, donc en premier · Sans échéance</p>
                    <?php endif; ?>
                    <a href="../../items/editer/index.php?id_element=<?php echo $element['id_element']; ?>">Modifier</a>
                    <?php if ($element['complete'] == 0): ?>
                        <a href="../../items/basculer-etat.php?id_element=<?php echo $element['id_element']; ?>&amp;id_liste=<?php echo $idListe; ?>">Marquer comme complété</a>
                    <?php else: ?>
                        <a href="../../items/basculer-etat.php?id_element=<?php echo $element['id_element']; ?>&amp;id_liste=<?php echo $idListe; ?>">Marquer comme initial</a>
                    <?php endif; ?>
                    <a href="../../items/supprimer.php?id_element=<?php echo $element['id_element']; ?>&amp;id_liste=<?php echo $idListe; ?>">Supprimer</a>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
    <footer>
        <a href="../index.php">Mes listes</a>
        <p>Gérez vos films et séries à voir, simplement.</p>
        <a href="mailto:info@meslistes.ca">info@meslistes.ca</a>
        <nav>
            <ul>
                <li><a href="../../index.php">Accueil</a></li>
                <li><a aria-current="page" href="../index.php">Mes listes</a></li>
            </ul>
        </nav>
        <p>© 2026 Mes listes — Tous droits réservés</p>
    </footer>

</body>
</html>