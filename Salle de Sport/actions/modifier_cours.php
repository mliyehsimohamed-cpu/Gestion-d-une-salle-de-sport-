<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $capacite_max = $_POST['capacite_max'];

    try {
        $stmt = $pdo->prepare("UPDATE cours SET nom = ?, description = ?, capacite_max = ? WHERE id = ?");
        $stmt->execute([$nom, $description, $capacite_max, $id]);

        header("Location: ../cours.php?success=2");
    } catch (Exception $e) {
        die("Erreur lors de la modification : " . $e->getMessage());
    }
}
?>
