<aside class="sidebar fade-in">
    <div class="sidebar-header">
        <div class="logo" style="font-family: 'Outfit', sans-serif; font-size: 2rem;">SPORT<span style="color: var(--text-main); opacity: 0.8;">SANTÉ</span></div>
    </div>
    <ul class="nav-links">
        <li>
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="membres.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'membres.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Membres</span>
            </a>
        </li>
        <li>
            <a href="abonnements.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'abonnements.php' ? 'active' : ''; ?>">
                <i class="fas fa-card-membership"></i>
                <span>Abonnements</span>
            </a>
        </li>
        <li>
            <a href="planning.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'planning.php' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i>
                <span>Planning</span>
            </a>
        </li>
        <li>
            <a href="cours.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'cours.php' ? 'active' : ''; ?>">
                <i class="fas fa-dumbbell"></i>
                <span>Cours Collectifs</span>
            </a>
        </li>
    </ul>
    
    <div style="margin-top: auto; padding: 1rem;">
        <a href="logout.php" class="btn btn-primary" style="width: 100%; justify-content: center;">
            <i class="fas fa-sign-out-alt"></i>
            <span>Déconnexion</span>
        </a>
    </div>
</aside>
