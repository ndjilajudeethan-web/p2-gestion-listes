<?php require_once '../inc/config.inc.php'; 

$idElement = (int)$_GET['id_element'];
$idListe = (int)$_GET['id_liste'];

$strRequete = "DELETE FROM t_item WHERE id_item = :idElement";
$requete = $pdoConnexion->prepare($strRequete);
$requete->bindParam(':idElement', $idElement, PDO::PARAM_INT);
$requete->execute();

header("Location: ../listes/consulter/index.php?id_liste=" . $idListe);
exit();
?>
