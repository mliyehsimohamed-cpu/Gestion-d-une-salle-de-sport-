<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $duree_mois = $_POST['duree_mois'];

    try {
        $stmt = $pdo->prepare("INSERT INTO abonnements (nom, prix, duree_mois) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $prix, $duree_mois]);

        header("Location: ../abonnements.php?success=1");
    } catch (Exception $e) {
        die("Erreur lors de la création de l'abonnement : " . $e->getMessage());
    }
}
?>
