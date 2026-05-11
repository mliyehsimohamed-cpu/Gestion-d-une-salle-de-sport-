<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $abonnement_id = $_POST['abonnement_id'];

    try {
        $pdo->beginTransaction();

        // 1. Insert Member
        $stmt = $pdo->prepare("INSERT INTO membres (nom, prenom, email, telephone) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $telephone]);
        $membre_id = $pdo->lastInsertId();

        // 2. Get Subscription details
        $stmt = $pdo->prepare("SELECT duree_mois FROM abonnements WHERE id = ?");
        $stmt->execute([$abonnement_id]);
        $duree = $stmt->fetchColumn();

        // 3. Create Subscription Entry
        $date_debut = date('Y-m-d');
        $date_fin = date('Y-m-d', strtotime("+$duree months"));

        $stmt = $pdo->prepare("INSERT INTO membres_abonnements (membre_id, abonnement_id, date_debut, date_fin, statut) VALUES (?, ?, ?, ?, 'actif')");
        $stmt->execute([$membre_id, $abonnement_id, $date_debut, $date_fin]);

        $pdo->commit();
        header("Location: ../membres.php?success=1");
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erreur lors de l'ajout : " . $e->getMessage());
    }
}
?>
