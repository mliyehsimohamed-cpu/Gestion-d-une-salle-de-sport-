<?php 
require_once 'includes/functions.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$totalRevenue = getTotalRevenue($pdo);

// Get revenue breakdown by subscription type
$stmt = $pdo->query("
    SELECT a.nom, COUNT(ma.id) as count, SUM(a.prix) as total_prix
    FROM abonnements a
    LEFT JOIN membres_abonnements ma ON a.id = ma.abonnement_id AND ma.statut = 'actif'
    GROUP BY a.id
");
$breakdown = $stmt->fetchAll();
?>

<main class="main-content">
    <header class="top-bar">
        <div class="welcome-text">
            <h1>Rapport des Revenus</h1>
            <p style="color: var(--text-dim);">Analyse financière des adhésions actives.</p>
        </div>
        <div class="actions">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Imprimer le Rapport
            </button>
        </div>
    </header>

    <div class="stats-grid">
        <div class="stat-card" style="background: linear-gradient(135deg, rgba(0, 242, 255, 0.1), rgba(112, 0, 255, 0.1)); border-color: var(--primary);">
            <h3>Revenu Mensuel Estimé</h3>
            <div class="value" style="color: var(--primary);"><?php echo number_format($totalRevenue, 2, ',', ' '); ?> MAD</div>
            <div class="trend">Basé sur les abonnements actifs</div>
        </div>
        <div class="stat-card">
            <h3>Nombre de Paiements</h3>
            <div class="value"><?php echo getActiveSubscriptionsCount($pdo); ?></div>
            <div class="trend">Transactions actives</div>
        </div>
    </div>

    <div class="data-table-container">
        <h3 style="margin-bottom: 1.5rem;">Répartition par Type d'Abonnement</h3>
        <table>
            <thead>
                <tr>
                    <th>Type d'Abonnement</th>
                    <th>Nombre d'Adhérents</th>
                    <th>Prix Unitaire</th>
                    <th>Total Revenu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($breakdown as $row): ?>
                    <tr>
                        <td><strong><?php echo $row['nom']; ?></strong></td>
                        <td><?php echo $row['count']; ?></td>
                        <td><?php echo number_format($row['total_prix'] / max(1, $row['count']), 2, ',', ' '); ?> MAD</td>
                        <td style="color: var(--success); font-weight: 700;"><?php echo number_format($row['total_prix'] ?? 0, 2, ',', ' '); ?> MAD</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="border-top: 2px solid rgba(255,255,255,0.1);">
                    <td colspan="3" style="text-align: right; font-weight: 700; padding: 1.5rem;">TOTAL GÉNÉRAL</td>
                    <td style="font-size: 1.2rem; font-weight: 800; color: var(--primary); padding: 1.5rem;">
                        <?php echo number_format($totalRevenue, 2, ',', ' '); ?> MAD
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</main>

</div> <!-- End app-container -->
</body>
</html>
