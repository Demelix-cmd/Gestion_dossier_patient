<?php
require_once 'includes/auth.php';
rediriger_si_non_connecte();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $type = trim($_POST['type']);
    $tags = trim($_POST['tags']);
    $notes = trim($_POST['notes']);
    if (!empty($titre) && !empty($type)) {
        $nom_fichier = null;
        $chemin_fichier = null;
        if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'public/uploads/';
            $nom_fichier = $_FILES['fichier']['name'];
            $extension = pathinfo($nom_fichier, PATHINFO_EXTENSION);
            $nom_unique = uniqid() . '.' . $extension;
            $chemin_fichier = $upload_dir . $nom_unique;
            if (!move_uploaded_file($_FILES['fichier']['tmp_name'], $chemin_fichier)) {
                $message = "Erreur lors de l'upload du fichier.";
            }
        }
        if (empty($message)) {
            $stmt = $pdo->prepare("INSERT INTO documents (utilisateur_id, titre, type, tags, notes, nom_fichier, chemin_fichier) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $titre, $type, $tags, $notes, $nom_fichier, $chemin_fichier])) {
                $message = "Document ajouté avec succès !";
                // Ajout d'une notification pour renouvellement d'ordonnance ou analyse périodique
                $typeNotif = ($type === 'Ordonnance') ? 'ordonnance' : (($type === 'Analyse de sang' || $type === 'Analyse') ? 'analyse' : 'document');
                $msgNotif = '';
                if ($typeNotif === 'ordonnance') {
                    $msgNotif = "N'oubliez pas de renouveler votre ordonnance dans 30 jours.";
                } elseif ($typeNotif === 'analyse') {
                    $msgNotif = "Pensez à refaire cette analyse dans 6 mois.";
                } else {
                    $msgNotif = "Nouveau document médical ajouté : $titre.";
                }
                $dateNotif = date('Y-m-d H:i:s');
                $stmtNotif = $pdo->prepare("INSERT INTO notifications (utilisateur_id, type, message, date_notification) VALUES (?, ?, ?, ?)");
                $stmtNotif->execute([$_SESSION['user_id'], $typeNotif, $msgNotif, $dateNotif]);
            } else {
                $message = "Erreur lors de l'ajout du document.";
            }
        }
    } else {
        $message = "Erreur : Le titre et le type sont obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un document - Dossier Patient Numérique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container scroll-animate">
        <header>
            <h1>Ajouter un document médical</h1>
            <div class="user-info">
                <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?>
                <a href="logout.php" class="btn btn-logout">Déconnexion</a>
            </div>
        </header>

        <nav class="main-nav">
            <a href="dashboard.php" class="nav-link">Tableau de bord</a>
            <a href="add_document.php" class="nav-link active">Ajouter document</a>
            <a href="add_condition.php" class="nav-link">Ajouter maladie chronique</a>
            <a href="profile.php" class="nav-link">Profil</a>
            <?php if (est_admin()): ?>
                <a href="admin.php" class="nav-link">Administration</a>
            <?php endif; ?>
        </nav>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titre">Titre du document * :</label>
                    <input type="text" id="titre" name="titre" required placeholder="Ex: Résultats d'analyse sanguine">
                </div>
                <div class="form-group">
                    <label for="type">Type de document * :</label>
                    <select id="type" name="type" required>
                        <option value="">Sélectionner un type</option>
                        <option value="Analyse de sang">Analyse de sang</option>
                        <option value="Radiographie">Radiographie</option>
                        <option value="Ordonnance">Ordonnance</option>
                        <option value="Rapport d'opération">Rapport d'opération</option>
                        <option value="IRM">IRM</option>
                        <option value="Rapport médical">Rapport médical</option>
                        <option value="Certificat médical">Certificat médical</option>
                        <option value="Carnet de vaccination">Carnet de vaccination</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tags">Tags (séparés par des virgules) :</label>
                    <input type="text" id="tags" name="tags" placeholder="Ex: diabète, urgence, pédiatrie">
                </div>
                <div class="form-group">
                    <label for="notes">Notes :</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Ajouter une note ou un commentaire"></textarea>
                </div>
                <div class="form-group">
                    <label for="fichier">Fichier (optionnel) :</label>
                    <input type="file" id="fichier" name="fichier" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    <small>Formats acceptés : PDF, JPG, PNG, DOC, DOCX</small>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Ajouter le document</button>
                    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/7e2e5e6e2a.js" crossorigin="anonymous"></script>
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
    </script>
</body>
</html>