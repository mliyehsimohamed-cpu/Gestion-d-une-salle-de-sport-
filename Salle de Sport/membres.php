<?php 
require_once 'includes/functions.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$members = getAllMembersWithStatus($pdo);
?>

<main class="main-content">
    <header class="top-bar">
        <div class="welcome-text">
            <h1>Gestion des Membres</h1>
            <p style="color: var(--text-dim);">Liste complète et gestion des adhérents.</p>
        </div>
        <div class="actions">
            <button class="btn btn-primary" onclick="document.getElementById('addMemberModal').style.display='flex'">
                <i class="fas fa-plus"></i> Ajouter un Membre
            </button>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert-box" style="background: rgba(15, 81, 50, 0.2); border-left-color: var(--success);">
        <h4 style="color: var(--success);">
            <i class="fas fa-check-circle"></i> 
            <?php echo $_GET['success'] == 1 ? "Membre ajouté avec succès !" : "Informations du membre mises à jour !"; ?>
        </h4>
    </div>
    <?php endif; ?>

    <div class="data-table-container fade-in">
        <div class="filters-bar">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="memberSearch" class="search-input" placeholder="Rechercher par nom, email ou ID...">
            </div>
            <select class="filter-select" id="statusFilter">
                <option value="all">Tous les statuts</option>
                <option value="actif">Actif</option>
                <option value="expire">Expiré</option>
            </select>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Membre</th>
                    <th>Email / Tél</th>
                    <th>Abonnement</th>
                    <th>Échéance</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-dim);">
                            Aucun membre trouvé. <a href="#" style="color: var(--primary);">Ajouter le premier membre</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                $delay = 1;
                foreach ($members as $m): 
                ?>
                    <tr class="fade-in stagger-<?php echo ($delay % 4) + 1; ?>">
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.8rem; background: var(--border-color);">
                                    <?php echo strtoupper(substr($m['prenom'], 0, 1) . substr($m['nom'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--text-main);"><?php echo $m['prenom'] . ' ' . $m['nom']; ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-dim);">ID: #<?php echo str_pad($m['id'], 5, '0', STR_PAD_LEFT); ?></div>
                                </div>
                            </div>
                        </td>
                            <td>
                                <div style="font-size: 0.9rem;"><?php echo $m['email']; ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-dim);"><?php echo $m['telephone']; ?></div>
                            </td>
                            <td><?php echo $m['abonnement_nom'] ?? 'Aucun'; ?></td>
                            <td><?php echo $m['date_fin'] ? formatDate($m['date_fin']) : '-'; ?></td>
                            <td>
                                <span class="badge <?php echo ($m['statut'] == 'actif') ? 'badge-active' : 'badge-expired'; ?>">
                                    <?php echo ucfirst($m['statut'] ?? 'Inactif'); ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn" style="padding: 0.5rem; background: rgba(0, 242, 255, 0.1); color: var(--primary);" 
                                            onclick="generateQR('<?php echo $m['id']; ?>', '<?php echo $m['prenom'] . ' ' . $m['nom']; ?>')">
                                        <i class="fas fa-qrcode"></i>
                                    </button>
                                    <button class="btn" style="padding: 0.5rem; background: rgba(255, 255, 255, 0.05);" 
                                            onclick="openEditModal('<?php echo $m['id']; ?>', '<?php echo addslashes($m['prenom']); ?>', '<?php echo addslashes($m['nom']); ?>', '<?php echo $m['email']; ?>', '<?php echo $m['telephone']; ?>')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        $delay++;
                    endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Add Member Modal -->
    <div id="addMemberModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: 30px; max-width: 500px; width: 90%; border: 1px solid rgba(255,255,255,0.1);">
            <h3 style="margin-bottom: 1.5rem;">Ajouter un nouveau membre</h3>
            <form action="actions/ajouter_membre.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" required>
                    </div>
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone">
                </div>
                <div class="form-group">
                    <label>Abonnement initial</label>
                    <select name="abonnement_id" required>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM abonnements");
                        while($row = $stmt->fetch()) {
                            echo "<option value='{$row['id']}'>{$row['nom']} ({$row['prix']} MAD)</option>";
                        }
                        ?>
                    </select>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Enregistrer</button>
                    <button type="button" class="btn" style="flex: 1; justify-content: center; background: rgba(255,255,255,0.05);" onclick="document.getElementById('addMemberModal').style.display='none'">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Member Modal -->
    <div id="editMemberModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: 30px; max-width: 500px; width: 90%; border: 1px solid var(--primary);">
            <h3 style="margin-bottom: 1.5rem;">Modifier le membre</h3>
            <form action="actions/modifier_membre.php" method="POST">
                <input type="hidden" name="id" id="editMemberId">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" id="editMemberPrenom" required>
                    </div>
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" id="editMemberNom" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="editMemberEmail" required>
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" id="editMemberTel">
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Mettre à jour</button>
                    <button type="button" class="btn" style="flex: 1; justify-content: center; background: rgba(255,255,255,0.05);" onclick="document.getElementById('editMemberModal').style.display='none'">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <!-- QR Code Modal -->
    <div id="qrModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); padding: 2.5rem; border-radius: 30px; text-align: center; max-width: 400px; width: 90%; border: 1px solid var(--primary);">
            <h3 id="qrMemberName" style="margin-bottom: 1.5rem;">QR Code Membre</h3>
            <div id="qrcode" style="background: white; padding: 1.5rem; border-radius: 15px; display: inline-block; margin-bottom: 1.5rem;"></div>
            <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1.5rem;">Utilisez ce code pour le check-in rapide à l'accueil.</p>
            <button class="btn btn-primary" style="width: 100%; justify-content: center;" onclick="document.getElementById('qrModal').style.display='none'">Fermer</button>
        </div>
    </div>
</main>

<script>
function openEditModal(id, prenom, nom, email, tel) {
    document.getElementById('editMemberId').value = id;
    document.getElementById('editMemberPrenom').value = prenom;
    document.getElementById('editMemberNom').value = nom;
    document.getElementById('editMemberEmail').value = email;
    document.getElementById('editMemberTel').value = tel;
    document.getElementById('editMemberModal').style.display = 'flex';
}

function generateQR(id, name) {
    const modal = document.getElementById('qrModal');
    const qrContainer = document.getElementById('qrcode');
    const nameDisplay = document.getElementById('qrMemberName');
    
    // Clear previous QR
    qrContainer.innerHTML = "";
    nameDisplay.innerText = name;
    
    // Generate new QR
    new QRCode(qrContainer, {
        text: "MEMBER_ID:" + id,
        width: 200,
        height: 200,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
    
    modal.style.display = 'flex';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('qrModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

</div> <!-- End app-container -->
</body>
</html>
