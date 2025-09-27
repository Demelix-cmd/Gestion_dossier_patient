<?php
require_once 'includes/auth.php';
rediriger_si_non_connecte();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $groupe_sanguin = trim($_POST['groupe_sanguin']);
    $allergies = trim($_POST['allergies']);
    $antecedents_familiaux = trim($_POST['antecedents_familiaux']);

    if (!empty($prenom) && !empty($nom) && !empty($email)) {
        // Vérifier si l'email est déjà utilisé par un autre utilisateur
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $message = "Erreur : Cet email est déjà utilisé par un autre utilisateur.";
        } else {
            $stmt = $pdo->prepare("UPDATE utilisateurs SET prenom = ?, nom = ?, email = ?, groupe_sanguin = ?, allergies = ?, antecedents_familiaux = ? WHERE id = ?");
            if ($stmt->execute([$prenom, $nom, $email, $groupe_sanguin, $allergies, $antecedents_familiaux, $_SESSION['user_id']])) {
                $_SESSION['prenom'] = $prenom;
                $_SESSION['nom'] = $nom;
                $_SESSION['email'] = $email;
                $_SESSION['groupe_sanguin'] = $groupe_sanguin;
                $_SESSION['allergies'] = $allergies;
                $_SESSION['antecedents_familiaux'] = $antecedents_familiaux;
                $message = "Profil mis à jour avec succès !";
            } else {
                $message = "Erreur lors de la mise à jour du profil.";
            }
        }
    } else {
        $message = "Erreur : Tous les champs sont obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Dossier Patient Numérique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Mon profil</h1>
            <div class="user-info">
                <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?>
                <a href="logout.php" class="btn btn-logout">Déconnexion</a>
            </div>
        </header>

        <nav class="main-nav">
            <a href="dashboard.php" class="nav-link">Tableau de bord</a>
            <a href="add_document.php" class="nav-link">Ajouter document</a>
            <a href="add_condition.php" class="nav-link">Ajouter maladie chronique</a>
            <a href="profile.php" class="nav-link active">Profil</a>
            <?php if (est_admin()): ?>
                <a href="admin.php" class="nav-link">Administration</a>
            <?php endif; ?>
        </nav>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <h2>Modifier mes informations</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($_SESSION['prenom']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($_SESSION['nom']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="groupe_sanguin">Groupe sanguin :</label>
                    <input type="text" id="groupe_sanguin" name="groupe_sanguin" value="<?php echo isset($_SESSION['groupe_sanguin']) ? htmlspecialchars($_SESSION['groupe_sanguin']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="allergies">Allergies :</label>
                    <textarea id="allergies" name="allergies" rows="2"><?php echo isset($_SESSION['allergies']) ? htmlspecialchars($_SESSION['allergies']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="antecedents_familiaux">Antécédents familiaux :</label>
                    <textarea id="antecedents_familiaux" name="antecedents_familiaux" rows="2"><?php echo isset($_SESSION['antecedents_familiaux']) ? htmlspecialchars($_SESSION['antecedents_familiaux']) : ''; ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>

        <div class="profile-stats">
            <h3>Statistiques de mon compte</h3>
            <?php
            // Récupérer les statistiques
            $stmt = $pdo->prepare("SELECT COUNT(*) as nb_documents FROM documents WHERE utilisateur_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $nb_documents = $stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COUNT(*) as nb_maladies FROM maladies_chroniques WHERE utilisateur_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $nb_maladies = $stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT created_at FROM utilisateurs WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $date_inscription = $stmt->fetchColumn();
            ?>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <strong><?php echo $nb_documents; ?></strong>
                    <span>Documents médicaux</span>
                </div>
                <div class="stat-item">
                    <strong><?php echo $nb_maladies; ?></strong>
                    <span>Maladies chroniques</span>
                </div>
                <div class="stat-item">
                    <strong><?php echo date('d/m/Y', strtotime($date_inscription)); ?></strong>
                    <span>Date d'inscription</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

