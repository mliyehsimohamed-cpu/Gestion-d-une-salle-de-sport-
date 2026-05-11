<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    try {
        $stmt = $pdo->prepare("UPDATE membres SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE id = ?");
        $stmt->execute([$nom, $prenom, $email, $telephone, $id]);

        header("Location: ../membres.php?success=2");
    } catch (Exception $e) {
        die("Erreur lors de la modification : " . $e->getMessage());
    }
}
?>
