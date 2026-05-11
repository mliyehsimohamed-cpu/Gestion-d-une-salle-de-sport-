<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cours_id = $_POST['cours_id'];
    $coach_nom = $_POST['coach_nom'];
    $jour_semaine = $_POST['jour_semaine'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];

    try {
        $stmt = $pdo->prepare("INSERT INTO seances (cours_id, coach_nom, jour_semaine, heure_debut, heure_fin) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$cours_id, $coach_nom, $jour_semaine, $heure_debut, $heure_fin]);

        header("Location: ../planning.php?success=1");
    } catch (Exception $e) {
        die("Erreur lors de la création de la séance : " . $e->getMessage());
    }
}
?>
