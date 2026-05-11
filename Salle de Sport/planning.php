<?php 
require_once 'includes/functions.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Mock data for planning if DB is empty
$days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
$hours = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00'];

// Fetch séances from DB
$stmt = $pdo->query("SELECT s.*, c.nom as cours_nom FROM seances s JOIN cours c ON s.cours_id = c.id");
$seances = $stmt->fetchAll();

// Organize séances by day and hour for easier display
$schedule = [];
foreach ($seances as $s) {
    $hour = substr($s['heure_debut'], 0, 2); // Get HH from HH:MM:SS
    $schedule[$s['jour_semaine']][$hour] = $s;
}
?>

<main class="main-content">
    <header class="top-bar">
        <div class="welcome-text">
            <h1>Planning Hebdomadaire</h1>
            <p style="color: var(--text-dim);">Gestion des séances et cours collectifs.</p>
        </div>
        <div class="actions">
            <button class="btn btn-primary" onclick="document.getElementById('addSeanceModal').style.display='flex'">
                <i class="fas fa-calendar-plus"></i> Ajouter une Séance
            </button>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert-box" style="background: rgba(15, 81, 50, 0.2); border-left-color: var(--success);">
        <h4 style="color: var(--success);"><i class="fas fa-check-circle"></i> Séance ajoutée au planning avec succès !</h4>
    </div>
    <?php endif; ?>

    <!-- Add Séance Modal -->
    <div id="addSeanceModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: 30px; max-width: 500px; width: 90%; border: 1px solid var(--border-color);">
            <h3 style="margin-bottom: 1.5rem;">Nouvelle Séance</h3>
            <form action="actions/ajouter_seance.php" method="POST">
                <div class="form-group">
                    <label>Cours</label>
                    <select name="cours_id" required>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM cours");
                        while($row = $stmt->fetch()) {
                            echo "<option value='{$row['id']}'>{$row['nom']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Coach</label>
                    <input type="text" name="coach_nom" placeholder="ex: Sophie L." required>
                </div>
                <div class="form-group">
                    <label>Jour de la semaine</label>
                    <select name="jour_semaine" required>
                        <?php foreach ($days as $day) echo "<option value='$day'>$day</option>"; ?>
                    </select>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Heure Début</label>
                        <select name="heure_debut" required>
                            <?php foreach ($hours as $h) echo "<option value='$h:00'>$h</option>"; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Heure Fin</label>
                        <select name="heure_fin" required>
                            <?php foreach ($hours as $h) echo "<option value='$h:00'>$h</option>"; ?>
                        </select>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Créer</button>
                    <button type="button" class="btn" style="flex: 1; justify-content: center; background: rgba(255,255,255,0.05);" onclick="document.getElementById('addSeanceModal').style.display='none'">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <div class="data-table-container" style="overflow-x: auto;">
        <table style="min-width: 800px; border-collapse: separate; border-spacing: 5px;">
            <thead>
                <tr>
                    <th style="width: 100px;">Heure</th>
                    <?php foreach ($days as $day): ?>
                        <th style="text-align: center; background: rgba(255,255,255,0.02); border-radius: 10px; padding: 1rem;"><?php echo $day; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hours as $hour): 
                    $h_key = substr($hour, 0, 2);
                ?>
                    <tr>
                        <td style="font-weight: 700; color: var(--primary); font-size: 0.9rem;"><?php echo $hour; ?></td>
                        <?php foreach ($days as $day): ?>
                            <td style="height: 80px; vertical-align: top;">
                                <?php if (isset($schedule[$day][$h_key])): ?>
                                    <div style="background: linear-gradient(135deg, var(--secondary), var(--accent)); padding: 0.8rem; border-radius: 12px; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                                        <div style="font-weight: 800;"><?php echo $schedule[$day][$h_key]['cours_nom']; ?></div>
                                        <div style="font-size: 0.7rem; opacity: 0.8;"><?php echo $schedule[$day][$h_key]['coach_nom']; ?></div>
                                        <div style="margin-top: 5px; display: flex; justify-content: space-between; align-items: center;">
                                            <span><i class="fas fa-user-friends"></i> 12/20</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <!-- Empty slot if needed -->
                                    <div style="height: 100%; border: 1px dashed rgba(255,255,255,0.05); border-radius: 12px;"></div>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

</div> <!-- End app-container -->
</body>
</html>
