<?php 
require_once 'includes/functions.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Fetch all courses
$stmt = $pdo->query("SELECT * FROM cours");
$cours = $stmt->fetchAll();
?>

<main class="main-content">
    <header class="top-bar">
        <div class="welcome-text">
            <h1>Cours Collectifs</h1>
            <p style="color: var(--text-dim);">Définition des types d'activités et capacités.</p>
        </div>
        <div class="actions">
            <button class="btn btn-primary" onclick="document.getElementById('addCoursModal').style.display='flex'">
                <i class="fas fa-plus"></i> Nouveau Cours
            </button>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert-box" style="background: rgba(15, 81, 50, 0.2); border-left-color: var(--success);">
        <h4 style="color: var(--success);">
            <i class="fas fa-check-circle"></i> 
            <?php echo $_GET['success'] == 1 ? "Nouveau cours créé avec succès !" : "Cours mis à jour avec succès !"; ?>
        </h4>
    </div>
    <?php endif; ?>

    <!-- Add Cours Modal -->
    <div id="addCoursModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: 30px; max-width: 450px; width: 90%; border: 1px solid var(--border-color);">
            <h3 style="margin-bottom: 1.5rem;">Nouveau Cours Collectif</h3>
            <form action="actions/ajouter_cours.php" method="POST">
                <div class="form-group">
                    <label>Nom du cours</label>
                    <input type="text" name="nom" placeholder="ex: Zumba" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Description du cours..."></textarea>
                </div>
                <div class="form-group">
                    <label>Capacité maximale</label>
                    <input type="number" name="capacite_max" placeholder="ex: 20" required>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Créer le cours</button>
                    <button type="button" class="btn" style="flex: 1; justify-content: center; background: rgba(255,255,255,0.05);" onclick="document.getElementById('addCoursModal').style.display='none'">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Cours Modal -->
    <div id="editCoursModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: 30px; max-width: 450px; width: 90%; border: 1px solid var(--primary);">
            <h3 style="margin-bottom: 1.5rem;">Modifier le cours</h3>
            <form action="actions/modifier_cours.php" method="POST">
                <input type="hidden" name="id" id="editCoursId">
                <div class="form-group">
                    <label>Nom du cours</label>
                    <input type="text" name="nom" id="editCoursNom" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="editCoursDesc" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Capacité maximale</label>
                    <input type="number" name="capacite_max" id="editCoursCap" required>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Mettre à jour</button>
                    <button type="button" class="btn" style="flex: 1; justify-content: center; background: rgba(255,255,255,0.05);" onclick="document.getElementById('editCoursModal').style.display='none'">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <div class="stats-grid">
        <?php foreach ($cours as $c): ?>
            <div class="stat-card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div style="background: rgba(212, 175, 55, 0.1); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                        <i class="fas fa-dumbbell" style="font-size: 1.5rem;"></i>
                    </div>
                    <span class="badge badge-active"><?php echo $c['capacite_max']; ?> places</span>
                </div>
                <h3 style="color: var(--text-main); font-size: 1.2rem; margin-bottom: 0.5rem; text-transform: none;"><?php echo $c['nom']; ?></h3>
                <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1.5rem; height: 3.6rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                    <?php echo $c['description']; ?>
                </p>
                <div style="display: flex; gap: 0.5rem;">
                    <button class="btn btn-primary" style="flex: 1; padding: 0.6rem; font-size: 0.8rem; justify-content: center;" 
                            onclick="openEditCoursModal('<?php echo $c['id']; ?>', '<?php echo addslashes($c['nom']); ?>', '<?php echo addslashes($c['description']); ?>', '<?php echo $c['capacite_max']; ?>')">
                        Modifier
                    </button>
                    <button class="btn" style="padding: 0.6rem; font-size: 0.8rem; background: rgba(255,255,255,0.05);">Détails</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<script>
function openEditCoursModal(id, nom, desc, cap) {
    document.getElementById('editCoursId').value = id;
    document.getElementById('editCoursNom').value = nom;
    document.getElementById('editCoursDesc').value = desc;
    document.getElementById('editCoursCap').value = cap;
    document.getElementById('editCoursModal').style.display = 'flex';
}
</script>

</div> <!-- End app-container -->
</body>
</html>
