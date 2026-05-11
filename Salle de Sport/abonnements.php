<?php 
require_once 'includes/functions.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Fetch all subscription types
$stmt = $pdo->query("SELECT * FROM abonnements");
$abonnements = $stmt->fetchAll();
?>

<main class="main-content">
    <header class="top-bar">
        <div class="welcome-text">
            <h1>Offres d'Abonnement</h1>
            <p style="color: var(--text-dim);">Gérez les types d'adhésion et tarifs.</p>
        </div>
        <div class="actions">
            <button class="btn btn-primary" onclick="document.getElementById('addAbonnementModal').style.display='flex'">
                <i class="fas fa-plus"></i> Nouveau Type
            </button>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert-box" style="background: rgba(85, 98, 76, 0.2); border-left-color: var(--success);">
        <h4 style="color: var(--success);"><i class="fas fa-check-circle"></i> Type d'abonnement créé avec succès !</h4>
    </div>
    <?php endif; ?>

    <!-- Add Abonnement Modal -->
    <div id="addAbonnementModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: 30px; max-width: 400px; width: 90%; border: 1px solid var(--border-color);">
            <h3 style="margin-bottom: 1.5rem;">Nouvel Abonnement</h3>
            <form action="actions/ajouter_abonnement.php" method="POST">
                <div class="form-group">
                    <label>Nom de l'offre</label>
                    <input type="text" name="nom" placeholder="ex: Pass Etudiant" required>
                </div>
                <div class="form-group">
                    <label>Prix (MAD)</label>
                    <input type="number" name="prix" placeholder="ex: 250" required>
                </div>
                <div class="form-group">
                    <label>Durée (Mois)</label>
                    <input type="number" name="duree_mois" placeholder="ex: 1" required>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Créer l'offre</button>
                    <button type="button" class="btn" style="flex: 1; justify-content: center; background: rgba(255,255,255,0.05);" onclick="document.getElementById('addAbonnementModal').style.display='none'">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        <?php foreach ($abonnements as $a): ?>
            <div class="stat-card" style="text-align: center; padding: 3rem 2rem; border: 1px solid rgba(255,255,255,0.05);">
                <i class="fas fa-gem" style="font-size: 3rem; margin-bottom: 1.5rem; background: linear-gradient(45deg, var(--primary), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                <h2 style="margin-bottom: 0.5rem;"><?php echo $a['nom']; ?></h2>
                <div class="value" style="font-size: 3rem; margin-bottom: 1rem;">
                    <?php echo number_format($a['prix'], 0, ',', ' '); ?> <span style="font-size: 1rem; color: var(--text-dim);">MAD</span>
                </div>
                <div style="color: var(--text-dim); margin-bottom: 2rem;">
                    Durée: <strong><?php echo $a['duree_mois']; ?> Mois</strong>
                </div>
                <ul style="list-style: none; text-align: left; margin-bottom: 2rem; color: var(--text-dim); font-size: 0.9rem;">
                    <li style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i> Accès illimité à la salle</li>
                    <li style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i> Cours collectifs inclus</li>
                    <li style="margin-bottom: 0.5rem;"><i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i> Coaching personnalisé (Option)</li>
                </ul>
                <div style="display: flex; gap: 1rem;">
                    <button class="btn btn-primary" style="flex: 1; justify-content: center;">Modifier</button>
                    <button class="btn" style="background: rgba(255, 77, 77, 0.1); color: var(--danger);">Supprimer</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

</div> <!-- End app-container -->
</body>
</html>
