<?php
require_once 'includes/auth.php';
rediriger_si_non_connecte();

if (!est_admin()) {
    header('Location: dashboard.php');
    exit();
}

// Récupérer tous les utilisateurs
$stmt = $pdo->prepare("SELECT id, prenom, nom, email, role, created_at FROM utilisateurs ORDER BY created_at DESC");
$stmt->execute();
$utilisateurs = $stmt->fetchAll();

// Récupérer tous les documents
$stmt = $pdo->prepare("
    SELECT d.*, u.prenom, u.nom 
    FROM documents d 
    JOIN utilisateurs u ON d.utilisateur_id = u.id 
    ORDER BY d.created_at DESC
");
$stmt->execute();
$tous_documents = $stmt->fetchAll();

// Statistiques générales
$stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs");
$stmt->execute();
$total_utilisateurs = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM documents");
$stmt->execute();
$total_documents = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM maladies_chroniques");
$stmt->execute();
$total_maladies = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Dossier Patient Numérique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Administration</h1>
            <div class="user-info">
                <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?> (Admin)
                <a href="logout.php" class="btn btn-logout">Déconnexion</a>
            </div>
        </header>

        <nav class="main-nav">
            <a href="dashboard.php" class="nav-link">Tableau de bord</a>
            <a href="add_document.php" class="nav-link">Ajouter document</a>
            <a href="add_condition.php" class="nav-link">Ajouter maladie chronique</a>
            <a href="profile.php" class="nav-link">Profil</a>
            <a href="admin.php" class="nav-link active">Administration</a>
        </nav>

        <div class="admin-stats">
            <div class="stat-card">
                <h3><?php echo $total_utilisateurs; ?></h3>
                <p>Utilisateurs inscrits</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_documents; ?></h3>
                <p>Documents au total</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_maladies; ?></h3>
                <p>Maladies chroniques</p>
            </div>
        </div>

        <div class="admin-section">
        <h2>Maladies chroniques de tous les utilisateurs</h2>
        <div class="search-container" style="margin-bottom:1rem;">
            <input type="text" id="search-maladies" placeholder="Rechercher par maladie ou utilisateur..." style="width:100%;padding:0.7rem;border-radius:8px;border:1px solid #e94f1a;">
        </div>
        <div class="table-container">
            <div class="maladies-cards-list" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:1.5rem;">
                <?php
                $stmt = $pdo->prepare("SELECT m.*, u.prenom, u.nom FROM maladies_chroniques m JOIN utilisateurs u ON m.utilisateur_id = u.id ORDER BY m.created_at DESC");
                $stmt->execute();
                $maladies_admin = $stmt->fetchAll();
                foreach ($maladies_admin as $maladie): ?>
                    <div class="maladie-card" style="background:#fff8e1;border:2px solid #f9c846;border-radius:16px;padding:1.2rem;box-shadow:0 2px 8px rgba(249,200,70,0.08);position:relative;">
                        <div style="display:flex;align-items:center;gap:1rem;">
                            <span style="font-size:2rem;color:#e94f1a;"><i class="fas fa-heartbeat"></i></span>
                            <div>
                                <span class="badge" style="background:#1a7f5e;color:#fff;padding:0.3rem 0.8rem;border-radius:8px;font-size:1rem;font-weight:bold;">ID #<?php echo $maladie['id']; ?></span>
                                <h4 style="margin:0;color:#e94f1a;font-size:1.2rem;font-weight:bold;"><?php echo htmlspecialchars($maladie['nom_maladie']); ?></h4>
                                <span style="color:#a67c52;font-size:0.95rem;">Ajouté le <?php echo date('d/m/Y', strtotime($maladie['created_at'])); ?></span>
                            </div>
                        </div>
                        <div style="margin-top:0.7rem;">
                            <span style="color:#1a7f5e;font-weight:bold;"><i class="fas fa-user"></i> <?php echo htmlspecialchars($maladie['prenom'] . ' ' . $maladie['nom']); ?></span>
                        </div>
                        <?php if ($maladie['notes']): ?>
                            <div style="margin-top:0.5rem;color:#a67c52;font-style:italic;">Notes : <?php echo htmlspecialchars($maladie['notes']); ?></div>
                        <?php endif; ?>
                        <form method="post" action="delete_maladie.php" style="position:absolute;top:1rem;right:1rem;">
                            <input type="hidden" name="id" value="<?php echo $maladie['id']; ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cette maladie chronique ?');"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div style="margin-top:2rem;">
            <h3>Statistiques maladies chroniques</h3>
            <canvas id="maladiesChart" height="120"></canvas>
        </div>
        <script src="https://kit.fontawesome.com/7e2e5e6e2a.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        // Filtre maladies
        document.getElementById('search-maladies').addEventListener('input', function() {
            const val = this.value.toLowerCase();
            document.querySelectorAll('#maladies-table tbody tr').forEach(tr => {
                const maladie = tr.children[1].textContent.toLowerCase();
                const user = tr.children[3].textContent.toLowerCase();
                tr.style.display = (maladie.includes(val) || user.includes(val)) ? '' : 'none';
            });
        });
        // Statistiques maladies
        const maladiesData = <?php
            $stats = [];
            foreach ($maladies_admin as $m) {
                $stats[$m['nom_maladie']] = isset($stats[$m['nom_maladie']]) ? $stats[$m['nom_maladie']] + 1 : 1;
            }
            echo json_encode([
                'labels' => array_keys($stats),
                'data' => array_values($stats)
            ]);
        ?>;
        new Chart(document.getElementById('maladiesChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: maladiesData.labels,
                datasets: [{
                    label: 'Nombre de cas',
                    data: maladiesData.data,
                    backgroundColor: '#e94f1a',
                    borderRadius: 8
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
        </script>
            <h2>Utilisateurs inscrits</h2>
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Date d'inscription</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($utilisateurs as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="role-badge <?php echo $user['role']; ?>">
                                        <?php echo $user['role'] === 'admin' ? 'Administrateur' : 'Utilisateur'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-section">
            <h2>Tous les documents</h2>
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Type</th>
                            <th>Propriétaire</th>
                            <th>Fichier</th>
                            <th>Date d'ajout</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tous_documents as $doc): ?>
                            <tr>
                                <td><?php echo $doc['id']; ?></td>
                                <td><?php echo htmlspecialchars($doc['titre']); ?></td>
                                <td><?php echo htmlspecialchars($doc['type']); ?></td>
                                <td><?php echo htmlspecialchars($doc['prenom'] . ' ' . $doc['nom']); ?></td>
                                <td>
                                    <?php if ($doc['nom_fichier']): ?>
                                        <span class="file-indicator">📄 <?php echo htmlspecialchars($doc['nom_fichier']); ?></span>
                                    <?php else: ?>
                                        <span class="no-file">Aucun fichier</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($doc['created_at'])); ?></td>
                                <td>
                                    <form method="post" action="delete_document.php" style="display:inline;">
                                        <input type="hidden" name="id" value="<?php echo $doc['id']; ?>">
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer ce document ?');"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-section">
            <h2>Télécharger toutes les maladies chroniques</h2>
            <form method="post" action="export_maladies.php">
                <button type="submit" class="btn btn-secondary">Télécharger (CSV)</button>
            </form>
        </div>
        <div class="admin-section">
            <h2>Télécharger tous les documents</h2>
            <form method="post" action="export_documents.php">
                <button type="submit" class="btn btn-primary">Télécharger (CSV)</button>
            </form>
        </div>
    </div>
</body>
</html>

