<?php
require_once 'config/db.php';

/**
 * Get total count of members
 */
function getTotalMembers($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM membres");
    return $stmt->fetchColumn();
}

/**
 * Get count of active subscriptions
 */
function getActiveSubscriptionsCount($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM membres_abonnements WHERE statut = 'actif' AND date_fin >= CURDATE()");
    return $stmt->fetchColumn();
}

/**
 * Get subscriptions expiring within 7 days
 */
function getExpiringSubscriptions($pdo, $days = 7) {
    $stmt = $pdo->prepare("
        SELECT m.nom, m.prenom, ma.date_fin, a.nom as abonnement_nom 
        FROM membres_abonnements ma
        JOIN membres m ON ma.membre_id = m.id
        JOIN abonnements a ON ma.abonnement_id = a.id
        WHERE ma.statut = 'actif' 
        AND ma.date_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
        ORDER BY ma.date_fin ASC
    ");
    $stmt->execute([$days]);
    return $stmt->fetchAll();
}

/**
 * Get all members with their latest subscription status
 */
function getAllMembersWithStatus($pdo) {
    $stmt = $pdo->query("
        SELECT m.*, ma.statut, ma.date_fin, a.nom as abonnement_nom
        FROM membres m
        LEFT JOIN (
            SELECT membre_id, MAX(id) as max_id 
            FROM membres_abonnements 
            GROUP BY membre_id
        ) latest ON m.id = latest.membre_id
        LEFT JOIN membres_abonnements ma ON latest.max_id = ma.id
        LEFT JOIN abonnements a ON ma.abonnement_id = a.id
        ORDER BY m.date_inscription DESC
    ");
    return $stmt->fetchAll();
}

/**
 * Calculate total revenue from active subscriptions
 */
function getTotalRevenue($pdo) {
    $stmt = $pdo->query("
        SELECT SUM(a.prix) 
        FROM membres_abonnements ma
        JOIN abonnements a ON ma.abonnement_id = a.id
        WHERE ma.statut = 'actif'
    ");
    return $stmt->fetchColumn() ?? 0;
}

/**
 * Format date to French
 */
function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}
?>
