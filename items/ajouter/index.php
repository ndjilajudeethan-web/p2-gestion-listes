<?php require_once '../../inc/config.inc.php'; 
if (isset($_GET['id_liste'])) {
    $idListe = (int) $_GET['id_liste'];
} else {
    $idListe = 1;
}
$strRequeteListe = "SELECT t_liste.nom_liste AS nom, t_couleur.hexadecimale AS code_hex FROM t_liste INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur WHERE t_liste.id_liste = :idListe";
$requeteListe = $pdoConnexion->prepare($strRequeteListe);
$requeteListe->bindParam(':idListe', $idListe, PDO::PARAM_INT);
$requeteListe->execute();
$liste = $requeteListe->fetch(PDO::FETCH_ASSOC);

$erreurs = [];
$libelle = '';
$dateEcheance = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['libelle'])) {
        $libelle = trim($_POST['libelle']);
        if (empty($libelle)) {
            $erreurs[] = "Le nom de l'item est requis.";
        } elseif (strlen($libelle) > 55) {
            $erreurs[] = "Le nom de l'item ne peut pas dépasser 55 caractères.";
        }
    } else {
        $erreurs[] = "Le nom de l'item est requis.";
    }

    $jourEcheance = !empty($_POST['jour_echeance']) ? (int)$_POST['jour_echeance'] : null;
    $moisEcheance = !empty($_POST['mois_echeance']) ? (int)$_POST['mois_echeance'] : null;
    $anneeEcheance = !empty($_POST['annee_echeance']) ? (int)$_POST['annee_echeance'] : null;

    if ($jourEcheance === null && $moisEcheance === null && $anneeEcheance === null) {
        $dateEcheance = null;
    } elseif ($jourEcheance && $moisEcheance && $anneeEcheance) {
        if (checkdate($moisEcheance, $jourEcheance, $anneeEcheance)) {
            $dateEcheance = sprintf('%04d-%02d-%02d', $anneeEcheance, $moisEcheance, $jourEcheance);
        } else {
            $erreurs[] = "La date d'échéance n'est pas valide.";
        }
    } else {
        $erreurs[] = "Veuillez remplir tous les champs de la date d'échéance.";
    }

    if (empty($erreurs)) {
        $strRequete = "INSERT INTO t_item (item, echeance, est_complete, id_liste) VALUES (:libelle, :dateEcheance, 0, :idListe)";
        $requete = $pdoConnexion->prepare($strRequete);
        $requete->bindParam(':libelle', $libelle, PDO::PARAM_STR);
        if ($dateEcheance === null) {
            $requete->bindValue(':dateEcheance', null, PDO::PARAM_NULL);
        } else {
            $requete->bindParam(':dateEcheance', $dateEcheance, PDO::PARAM_STR);
        }
        $requete->bindParam(':idListe', $idListe, PDO::PARAM_INT);
        $requete->execute();

    header("Location: ../../listes/consulter/index.php?id_liste=" . $idListe);
    exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <title>Ajouter un item</title>
</head>
<body>
    <header>
        <a href="../../listes/index.php">Mes listes</a>
        <nav>
            <ul>
                <li><a href="../../index.php">Accueil</a></li>
                <li><a aria-current="page" href="../../listes/index.php">Mes listes</a></li>
            </ul>
        </nav>
        <form action="../../listes/recherche.php" method="get">
        <label for="barre-recherche">Rechercher :</label>
        <input type="text" id="barre-recherche" name="barre-recherche" placeholder="Rechercher...">
        <button type="submit">Rechercher</button>
    </form>
    <p>Bonjour Jude Ethan <a href="../../listes/deconnexion.php">Se déconnecter</a></p>
    </header>
    <main>
        <a href="../../listes/consulter/index.php?id_liste=<?php echo $idListe; ?>">← Retour à la liste</a>
        <h1>Ajouter un item</h1>
        <p><span class="liste__couleur" style="background-color: #<?php echo $liste['code_hex']; ?>;"></span><?php echo htmlspecialchars($liste['nom']); ?></p>
        <form action="" method="post">
            <?php if (!empty($erreurs)): ?>
                <div class="erreurs">
                    <ul>
                        <?php foreach ($erreurs as $erreur): ?>
                            <li><?php echo htmlspecialchars($erreur); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <label for="nom-item">Nom de l'item*</label>
            <input type="text" id="nom-item" name="libelle" required maxlength="55" value="<?php echo htmlspecialchars($libelle); ?>">
            <input type="button" value="Ajouter une date d'échéance" id="ajouter-ech" aria-expanded="false" aria-controls="date-ech">
            <div id="date-ech" style="display: none;">

                <label id="label-jour-ech" for="jour-ech">Jour d'échéance</label>
                <select id="jour-ech" name="jour_echeance">
                    <option value="">Jour</option>
                    <?php for ($i = 1; $i <= 31; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
                <label id="label-mois-ech" for="mois-ech">Mois d'échéance</label>
                <select id="mois-ech" name="mois_echeance">
                    <option value="">Mois</option>
                    <?php $liste_mois = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre']; ?>
                    <?php foreach ($liste_mois as $index => $mois): ?> 
                        <option value="<?php echo $index + 1; ?>"><?php echo $mois; ?></option>
                    <?php endforeach; ?>

                </select>
                <label id="label-annee-ech" for="annee-ech">Année d'échéance</label>
                <select id="annee-ech" name="annee_echeance">
                    <option value="">Année</option>
                    <?php for ($i = date('Y'); $i <= date('Y') + 10; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit">Ajouter l'item</button>
            <a href="../../listes/consulter/index.php?id_liste=<?php echo $idListe; ?>">Annuler</a>
        </form>
    </main>
    <footer>
        <a href="../../listes/index.php">Mes listes</a>
        <p>Gérez vos films et séries à voir, simplement.</p>
        <a href="mailto:info@meslistes.ca">info@meslistes.ca</a>
        <nav>
            <ul>
                <li><a href="../../index.php">Accueil</a></li>
                <li><a aria-current="page" href="../../listes/index.php">Mes listes</a></li>
            </ul>
        </nav>
        <p>© 2026 Mes listes — Tous droits réservés</p>
    </footer>
    <script src="../../js/script.js"></script>
</body>
</html>