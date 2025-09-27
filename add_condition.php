<?php
require_once 'includes/auth.php';
rediriger_si_non_connecte();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_maladie = trim($_POST['nom_maladie']);
    $notes = trim($_POST['notes']);
    
    if (!empty($nom_maladie)) {
        $stmt = $pdo->prepare("INSERT INTO maladies_chroniques (utilisateur_id, nom_maladie, notes) VALUES (?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $nom_maladie, $notes])) {
            $message = "Maladie chronique ajoutée avec succès !";
        } else {
            $message = "Erreur lors de l'ajout de la maladie chronique.";
        }
    } else {
        $message = "Erreur : Le nom de la maladie est obligatoire.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une maladie chronique - Dossier Patient Numérique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Ajouter une maladie chronique</h1>
            <div class="user-info">
                <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?>
                <a href="logout.php" class="btn btn-logout">Déconnexion</a>
            </div>
        </header>

        <nav class="main-nav">
            <a href="dashboard.php" class="nav-link">Tableau de bord</a>
            <a href="add_document.php" class="nav-link">Ajouter document</a>
            <a href="add_condition.php" class="nav-link active">Ajouter maladie chronique</a>
            <a href="profile.php" class="nav-link">Profil</a>
            <?php if (est_admin()): ?>
                <a href="admin.php" class="nav-link">Administration</a>
            <?php endif; ?>
        </nav>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="nom_maladie">Nom de la maladie * :</label>
                    <input type="text" id="nom_maladie" name="nom_maladie" required placeholder="Ex: Diabète de type 2">
                </div>

                <div class="form-group">
                    <label for="notes">Notes (optionnel) :</label>
                    <textarea id="notes" name="notes" rows="4" placeholder="Informations supplémentaires, traitements, recommandations..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Ajouter la maladie chronique</button>
                    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>

        <div class="info-section">
            <h3>Exemples de maladies chroniques courantes :</h3>
            <ul>
                <li>Diabète (type 1 ou 2)</li>
                <li>Hypertension artérielle</li>
                <li>Asthme</li>
                <li>Arthrite</li>
                <li>Maladie cardiaque</li>
                <li>Insuffisance rénale chronique</li>
                <li>Épilepsie</li>
                <li>Dépression</li>
            </ul>
        </div>
    </div>
</body>
</html>

