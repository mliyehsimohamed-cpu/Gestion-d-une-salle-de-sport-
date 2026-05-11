<?php 
require_once 'includes/functions.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$totalMembers = getTotalMembers($pdo);
$activeSubs = getActiveSubscriptionsCount($pdo);
$expiringSubs = getExpiringSubscriptions($pdo);
?>

<main class="main-content">
    <header class="top-bar fade-in">
        <div class="welcome-text">
            <h1>Tableau de bord</h1>
            <p style="color: var(--text-dim);">Bienvenue sur votre espace de gestion SportSanté.</p>
        </div>
        <div class="user-profile">
            <span style="font-weight: 700;">Admin</span>
            <div class="user-avatar">A</div>
        </div>
    </header>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card fade-in stagger-1">
            <h3>Membres Totaux</h3>
            <div class="value"><?php echo $totalMembers; ?></div>
            <div class="trend up"><i class="fas fa-arrow-up"></i> +5% ce mois</div>
        </div>
        <div class="stat-card fade-in stagger-2">
            <h3>Abonnements Actifs</h3>
            <div class="value"><?php echo $activeSubs; ?></div>
            <div class="trend up"><i class="fas fa-arrow-up"></i> +2% ce mois</div>
        </div>
        <div class="stat-card fade-in stagger-3">
            <h3>Cours aujourd'hui</h3>
            <div class="value">8</div>
            <div class="trend"><i class="fas fa-clock"></i> Prochain: Crossfit (18:00)</div>
        </div>
        <div class="stat-card fade-in stagger-4">
            <h3>Alertes Expiration</h3>
            <div class="value" style="color: var(--primary);"><?php echo count($expiringSubs); ?></div>
            <div class="trend"><i class="fas fa-exclamation-triangle"></i> Prochains 7 jours</div>
        </div>
    </div>

    <!-- Alerts Section -->
    <?php if (count($expiringSubs) > 0): ?>
    <div class="alert-box fade-in" style="background: rgba(140, 98, 57, 0.1); border-left: 4px solid var(--primary); border-radius: 20px; padding: 1.5rem; margin-bottom: 3rem;">
        <h4 style="color: var(--primary); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-bell"></i> Attention : Adhésions arrivant à échéance
        </h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
            <?php foreach ($expiringSubs as $sub): ?>
                <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                    <strong style="color: var(--text-main);"><?php echo $sub['prenom'] . ' ' . $sub['nom']; ?></strong><br>
                    <span style="font-size: 0.8rem; color: var(--text-dim);"><?php echo $sub['abonnement_nom']; ?> (Expire le <?php echo formatDate($sub['date_fin']); ?>)</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Activity / Upcoming Classes -->
    <div class="grid-layout" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div class="data-table-container fade-in" style="animation-delay: 0.5s;">
            <h3 style="margin-bottom: 2rem; font-size: 1.2rem; letter-spacing: 1px;">Prochains Cours Collectifs</h3>
            <table>
                <thead>
                    <tr>
                        <th>Cours</th>
                        <th>Coach</th>
                        <th>Heure</th>
                        <th>Capacité</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Yoga Flow</strong></td>
                        <td>Sophie L.</td>
                        <td><span style="color: var(--primary);">17:30 - 18:30</span></td>
                        <td><span class="badge badge-active">12/20</span></td>
                        <td><button class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem;">Gérer</button></td>
                    </tr>
                    <tr>
                        <td><strong>HIIT Cardio</strong></td>
                        <td>Marc D.</td>
                        <td><span style="color: var(--primary);">18:45 - 19:45</span></td>
                        <td><span class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-dim);">Complet</span></td>
                        <td><button class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem; opacity: 0.5;">Complet</button></td>
                    </tr>
                    <tr>
                        <td><strong>Pilates</strong></td>
                        <td>Julie R.</td>
                        <td><span style="color: var(--primary);">20:00 - 21:00</span></td>
                        <td><span class="badge badge-active">5/15</span></td>
                        <td><button class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem;">Gérer</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="data-table-container fade-in" style="animation-delay: 0.6s; background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, transparent 100%);">
            <h3 style="margin-bottom: 2rem; font-size: 1.2rem; letter-spacing: 1px;">Actions Rapides</h3>
            <div style="display: flex; flex-direction: column; gap: 1.2rem;">
                <a href="membres.php" class="btn btn-primary" style="justify-content: center; padding: 1.2rem;">
                    <i class="fas fa-user-plus"></i> Nouveau Membre
                </a>
                <a href="planning.php" class="btn" style="background: rgba(255,255,255,0.05); color: white; justify-content: center; padding: 1.2rem; border: 1px solid rgba(255,255,255,0.1);">
                    <i class="fas fa-calendar-plus"></i> Créer une Séance
                </a>
                <a href="rapports.php" class="btn" style="background: rgba(255,255,255,0.05); color: white; justify-content: center; padding: 1.2rem; border: 1px solid rgba(255,255,255,0.1);">
                    <i class="fas fa-file-invoice-dollar"></i> Rapport de Revenus
                </a>
            </div>
            
            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05);">
                <p style="font-size: 0.8rem; color: var(--text-dim); text-align: center;">
                    <i class="fas fa-shield-alt"></i> Système SportSanté v2.0 <br>
                    Mode Admin Sécurisé
                </p>
            </div>
        </div>
    </div>
</main>

</div> <!-- End app-container -->
</body>
</html>
