<?php require_once '../../inc/config.inc.php'; 
$idElement = (int)$_GET['id_element'];
$strRequete = "SELECT t_item.id_item AS id_element, t_item.item AS libelle, t_item.echeance AS date_echeance, t_item.id_liste, t_liste.nom_liste AS nom, t_couleur.hexadecimale AS code_hex FROM t_item 
                INNER JOIN t_liste ON t_item.id_liste = t_liste.id_liste 
                INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur 
                WHERE t_item.id_item = :idElement";
$requete = $pdoConnexion->prepare($strRequete);
$requete->bindParam(':idElement', $idElement, PDO::PARAM_INT);
$requete->execute();
$element = $requete->fetch(PDO::FETCH_ASSOC);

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
        $strRequete = "UPDATE t_item SET item = :libelle, echeance = :dateEcheance WHERE id_item = :idElement";
        $requete = $pdoConnexion->prepare($strRequete);
        $requete->bindParam(':libelle', $libelle, PDO::PARAM_STR);
        if ($dateEcheance === null) {
            $requete->bindValue(':dateEcheance', null, PDO::PARAM_NULL);
        } else {
            $requete->bindParam(':dateEcheance', $dateEcheance, PDO::PARAM_STR);
        }
        $requete->bindParam(':idElement', $idElement, PDO::PARAM_INT);
        $requete->execute();

    header("Location: ../../listes/consulter/index.php?id_liste=" . $element['id_liste']);
    exit();
    }}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <title>Éditer un item</title>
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
        <a href="../../listes/consulter/index.php?id_liste=<?php echo $element['id_liste']; ?>">← Retour à la liste</a>
        <h1>Éditer un item</h1>
        <p><span class="liste__couleur" style="background-color: #<?php echo $element['code_hex']; ?>;"></span><?php echo htmlspecialchars($element['nom']); ?></p>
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
            <input type="text" id="nom-item" name="libelle" required maxlength="55" value="<?php echo htmlspecialchars($element['libelle']); ?>">
            <input type="button" value="Ajouter une date d'échéance" id="ajouter-ech" aria-expanded="false" aria-controls="date-ech">
            <div id="date-ech" style="display: none;">

                <label id="label-jour-ech" for="jour-ech">Jour d'échéance</label>
                <select id="jour-ech" name="jour_echeance">
                    <?php 
                        $jourEcheance = null;
                        $moisEcheance = null;
                        $anneeEcheance = null; 
                        if ($element['date_echeance'] != null) { 
                        $jourEcheance = (int)date('j', strtotime($element['date_echeance']));
                        $moisEcheance = (int)date('n', strtotime($element['date_echeance']));
                        $anneeEcheance = (int)date('Y', strtotime($element['date_echeance']));
                        }?>
                    <option value="">Jour</option>
                    <?php for ($i = 1; $i <= 31; $i++):
                        if ($i == $jourEcheance) {
                            echo '<option value="' . $i . '" selected>' . $i . '</option>';
                        } else {
                            echo '<option value="' . $i . '">' . $i . '</option>';
                        }
                     endfor; ?>
                </select>
                <label id="label-mois-ech" for="mois-ech">Mois d'échéance</label>
                <select id="mois-ech" name="mois_echeance">
                    <option value="">Mois</option>
                    <?php $liste_mois = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre']; ?>
                    <?php for ($i = 1; $i <= 12; $i++):
                        if ($i == $moisEcheance) {
                            echo '<option value="' . $i . '" selected>' . $liste_mois[$i - 1] . '</option>';
                        } else {
                            echo '<option value="' . $i . '">' . $liste_mois[$i - 1] . '</option>';
                        }
                     endfor; ?>
                </select>
                <label id="label-annee-ech" for="annee-ech">Année d'échéance</label>
                <select id="annee-ech" name="annee_echeance">
                    <option value="">Année</option>
                    <?php for ($i = date('Y'); $i <= date('Y') + 10; $i++): 
                        if ($i == $anneeEcheance) {
                            echo '<option value="' . $i . '" selected>' . $i . '</option>';
                        } else {
                            echo '<option value="' . $i . '">' . $i . '</option>';
                        }
                     endfor; ?>
                </select>
            </div>
            <button type="submit">Enregistrer les modifications</button>
            <a href="../../listes/consulter/index.php?id_liste=<?php echo $element['id_liste']; ?>">Annuler</a>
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