<?php
require_once 'includes/auth.php';
rediriger_si_non_connecte();

// Récupérer les documents de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM documents WHERE utilisateur_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$documents = $stmt->fetchAll();

// Récupérer les maladies chroniques de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM maladies_chroniques WHERE utilisateur_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$maladies = $stmt->fetchAll();

// Compter les documents et maladies
$nb_documents = count($documents);
$nb_maladies = count($maladies);
// Récupérer les notifications non lues
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE utilisateur_id = ? AND lu = 0 ORDER BY date_notification DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$notifications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Dossier Patient Numérique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <header class="header scroll-animate dashboard-header">
            <div style="display:flex;align-items:center;gap:1rem;">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['prenom'].' '.$_SESSION['nom']); ?>&background=f9c846&color=1a7f5e&size=64" alt="Avatar" class="avatar">
                <div>
                    <h1 style="margin:0;">Tableau de bord</h1>
                    <span style="font-size:1.1rem;">Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn btn-logout">Déconnexion</a>
        </header>

        <nav class="navbar scroll-animate">
            <a href="dashboard.php" class="nav-link active"><i class="fas fa-home"></i> Tableau de bord</a>
            <a href="add_document.php" class="nav-link"><i class="fas fa-file-medical"></i> Ajouter document</a>
            <a href="add_condition.php" class="nav-link"><i class="fas fa-heartbeat"></i> Ajouter maladie chronique</a>
            <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> Profil</a>
            <?php if (est_admin()): ?>
                <a href="admin.php" class="nav-link"><i class="fas fa-tools"></i> Administration</a>
            <?php endif; ?>
        </nav>

        <div class="dashboard-stats scroll-animate" style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;margin-bottom:2rem;">
            <div class="card" style="display:flex;align-items:center;gap:1rem;">
                <i class="fas fa-file-medical fa-2x" style="color:var(--sen-green);"></i>
                <div>
                    <h3 style="margin:0;font-size:2rem;"><?php echo $nb_documents; ?></h3>
                    <p style="margin:0;">Documents médicaux</p>
                </div>
            </div>
            <div class="card" style="display:flex;align-items:center;gap:1rem;">
                <i class="fas fa-heartbeat fa-2x" style="color:var(--sen-red);"></i>
                <div>
                    <h3 style="margin:0;font-size:2rem;"><?php echo $nb_maladies; ?></h3>
                    <p style="margin:0;">Maladies chroniques</p>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
        <?php if (!empty($notifications)): ?>
        <div class="section card scroll-animate" style="background:#fffbe6;border:2px solid #f9c846;margin-bottom:2rem;">
            <h2 style="color:#e94f1a;"><i class="fas fa-bell"></i> Notifications importantes</h2>
            <ul style="list-style:none;padding:0;">
                <?php foreach ($notifications as $notif): ?>
                    <li style="margin-bottom:1rem;">
                        <span style="font-weight:bold;color:#1a7f5e;"><?php echo htmlspecialchars($notif['type']); ?> :</span>
                        <?php echo htmlspecialchars($notif['message']); ?>
                        <span style="color:#888;font-size:0.9rem;">(<?php echo date('d/m/Y', strtotime($notif['date_notification'])); ?>)</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
            <div class="section card scroll-animate">
                <h2><i class="fas fa-file-medical"></i> Mes documents médicaux</h2>
                <div class="search-container">
                    <input type="text" id="search-documents" placeholder="Rechercher par titre ou type...">
                </div>
                <div class="search-container">
                    <input type="text" id="search-tags" placeholder="Rechercher par tag...">
                </div>
                <?php if (empty($documents)): ?>
                    <p class="no-data">Aucun document enregistré. <a href="add_document.php">Ajouter un document</a></p>
                <?php else: ?>
                    <div class="documents-list" id="documents-list">
                        <?php foreach ($documents as $doc): ?>
                            <div class="document-item card" data-titre="<?php echo strtolower($doc['titre'] ?? ''); ?>" data-type="<?php echo strtolower($doc['type'] ?? ''); ?>" data-tags="<?php echo strtolower($doc['tags'] ?? ''); ?>">
                                <div class="document-info" style="display:flex;align-items:center;gap:1rem;">
                                    <i class="fas fa-notes-medical fa-lg" style="color:var(--sen-earth);"></i>
                                    <div>
                                        <h4 style="margin:0;"><?php echo htmlspecialchars($doc['titre']); ?></h4>
                                        <span class="document-type" style="color:var(--sen-green);font-weight:bold;"><?php echo htmlspecialchars($doc['type']); ?></span>
                                        <span class="document-date" style="color:var(--sen-red);font-size:0.9rem;"><?php echo date('d/m/Y', strtotime($doc['created_at'])); ?></span>
                                        <?php if (!empty($doc['tags'])): ?>
                                            <span class="document-tags" style="color:var(--sen-yellow);font-size:0.95rem;">Tags : <?php echo htmlspecialchars($doc['tags']); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($doc['notes'])): ?>
                                            <p class="document-notes" style="margin:0.2rem 0 0 0;color:var(--sen-earth);font-size:0.95rem;"><strong>Note :</strong> <?php echo htmlspecialchars($doc['notes']); ?></p>
                                        <?php endif; ?>
                                        <?php if ($doc['chemin_fichier']): ?>
                                            <div style="margin-top:0.5rem;display:flex;gap:1rem;align-items:center;">
                                                <a href="<?php echo htmlspecialchars($doc['chemin_fichier']); ?>" target="_blank" class="btn btn-primary" style="padding:0.3rem 0.8rem;font-size:0.95rem;">Consulter</a>
                                                <a href="<?php echo htmlspecialchars($doc['chemin_fichier']); ?>" download class="btn btn-secondary" style="padding:0.3rem 0.8rem;font-size:0.95rem;">Télécharger</a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if ($doc['nom_fichier']): ?>
                                    <div class="document-file" style="margin-top:0.5rem;">
                                        <span class="file-icon"><i class="fas fa-file-pdf" style="color:var(--sen-yellow);"></i></span>
                                        <span><?php echo htmlspecialchars($doc['nom_fichier']); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="section card scroll-animate">
                <h2><i class="fas fa-heartbeat"></i> Mes maladies chroniques</h2>
                <?php if (empty($maladies)): ?>
                    <p class="no-data">Aucune maladie chronique enregistrée. <a href="add_condition.php">Ajouter une maladie chronique</a></p>
                <?php else: ?>
                    <div class="conditions-list">
                        <?php foreach ($maladies as $maladie): ?>
                            <div class="condition-item card" style="margin-bottom:1rem;">
                                <div style="display:flex;align-items:center;gap:1rem;">
                                    <i class="fas fa-stethoscope fa-lg" style="color:var(--sen-green);"></i>
                                    <div>
                                        <h4 style="margin:0;"><?php echo htmlspecialchars($maladie['nom_maladie']); ?></h4>
                                        <?php if ($maladie['notes']): ?>
                                            <p class="condition-notes" style="margin:0;color:var(--sen-earth);font-size:0.95rem;"><?php echo htmlspecialchars($maladie['notes']); ?></p>
                                        <?php endif; ?>
                                        <span class="condition-date" style="color:var(--sen-red);font-size:0.9rem;">Ajouté le <?php echo date('d/m/Y', strtotime($maladie['created_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- FontAwesome for icons -->
    <script src="https://kit.fontawesome.com/7e2e5e6e2a.js" crossorigin="anonymous"></script>
    <!-- Chart.js for future stats -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="public/js/dashboard.js"></script>
        <script>
        // Animation on scroll
        const scrollEls = document.querySelectorAll('.scroll-animate');
        const onScroll = () => {
            scrollEls.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight - 60) {
                    el.classList.add('visible');
                }
            });
        };
        window.addEventListener('scroll', onScroll);
        window.addEventListener('DOMContentLoaded', onScroll);

        // Recherche par titre/type
        document.getElementById('search-documents').addEventListener('input', function() {
            const val = this.value.toLowerCase();
            document.querySelectorAll('.document-item').forEach(function(item) {
                const titre = item.getAttribute('data-titre');
                const type = item.getAttribute('data-type');
                item.style.display = (titre.includes(val) || type.includes(val)) ? '' : 'none';
            });
        });
        // Recherche par tags
        document.getElementById('search-tags').addEventListener('input', function() {
            const val = this.value.toLowerCase();
            document.querySelectorAll('.document-item').forEach(function(item) {
                const tags = item.getAttribute('data-tags') || '';
                item.style.display = tags.includes(val) ? '' : 'none';
            });
        });
        </script>
</body>
</html>

