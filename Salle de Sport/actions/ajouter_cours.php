<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $capacite_max = $_POST['capacite_max'];

    try {
        $stmt = $pdo->prepare("INSERT INTO cours (nom, description, capacite_max) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $description, $capacite_max]);

        header("Location: ../cours.php?success=1");
    } catch (Exception $e) {
        die("Erreur lors de la création du cours : " . $e->getMessage());
    }
}
?>
