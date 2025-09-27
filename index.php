<?php
require_once 'includes/auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'inscription') {
            $prenom = trim($_POST['prenom']);
            $nom = trim($_POST['nom']);
            $email = trim($_POST['email']);
            $mot_de_passe = $_POST['mot_de_passe'];
            
            if (!empty($prenom) && !empty($nom) && !empty($email) && !empty($mot_de_passe)) {
                if (inscription($prenom, $nom, $email, $mot_de_passe)) {
                    $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                } else {
                    $message = "Erreur : Cet email est déjà utilisé.";
                }
            } else {
                $message = "Erreur : Tous les champs sont obligatoires.";
            }
        } elseif ($_POST['action'] === 'connexion') {
            $email = trim($_POST['email']);
            $mot_de_passe = $_POST['mot_de_passe'];
            
            if (connexion($email, $mot_de_passe)) {
                header('Location: dashboard.php');
                exit();
            } else {
                $message = "Erreur : Email ou mot de passe incorrect.";
            }
        }
    }
}

if (est_connecte()) {
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur SA-DOSSIER</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        body {
            background: linear-gradient(120deg, #f9c846 0%, #e94f1a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .welcome-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(233,79,26,0.12);
            padding: 2.5rem 2rem 2rem 2rem;
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        .welcome-title {
            font-size: 2rem;
            font-weight: 800;
            color: #e94f1a;
            margin-bottom: 1.2rem;
        }
        .welcome-desc {
            font-size: 1.1rem;
            color: #222;
            margin-bottom: 2rem;
        }
        .welcome-btn {
            display: block;
            width: 100%;
            background: linear-gradient(90deg, #e94f1a 0%, #f9c846 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            padding: 0.9rem 0;
            margin-bottom: 1.2rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .welcome-btn:hover {
            background: linear-gradient(90deg, #f9c846 0%, #e94f1a 100%);
        }
        .welcome-social {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 1.2rem;
        }
        .welcome-social a {
            flex: 1;
            padding: 0.7rem 0;
            border-radius: 8px;
            background: #f9c846;
            color: #e94f1a;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }
        .welcome-social a:hover {
            background: #e94f1a;
            color: #fff;
        }
        .welcome-footer {
            font-size: 0.95rem;
            color: #222;
            margin-top: 1.2rem;
        }
        .welcome-footer a {
            color: #e94f1a;
            text-decoration: none;
            font-weight: 500;
        }
        .welcome-footer a:hover {
            text-decoration: underline;
        }
        .form-switch {
            margin: 1.2rem 0 0.5rem 0;
            color: #e94f1a;
            font-weight: 600;
            cursor: pointer;
            font-size: 1rem;
        }
        .auth-form {
            margin-top: 1.2rem;
            text-align: left;
        }
        .auth-form label {
            display: block;
            margin-bottom: 0.3rem;
            color: #e94f1a;
            font-weight: 600;
        }
        .auth-form input {
            width: 100%;
            padding: 0.7rem;
            border-radius: 8px;
            border: 2px solid #f9c846;
            margin-bottom: 1rem;
            font-size: 1rem;
        }
        .auth-form button {
            width: 100%;
            background: linear-gradient(90deg, #e94f1a 0%, #f9c846 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            padding: 0.7rem 0;
            cursor: pointer;
            transition: background 0.2s;
        }
        .auth-form button:hover {
            background: linear-gradient(90deg, #f9c846 0%, #e94f1a 100%);
        }
        .error-message {
            color: #dc3545;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        .success-message {
            color: #28a745;
            font-weight: bold;
            margin-bottom: 1rem;
        }
    </style>
    <script>
        function showForm(form) {
            document.getElementById('connexion-form').style.display = (form === 'connexion') ? 'block' : 'none';
            document.getElementById('inscription-form').style.display = (form === 'inscription') ? 'block' : 'none';
        }
    </script>
</head>
<body>
    <div class="welcome-card">
        <div class="welcome-title">Bienvenue sur <span style="color:#f9c846">SA-DOSSIER</span></div>
        <div class="welcome-desc">Votre espace personnel pour gérer vos documents et informations de santé en toute sécurité.</div>
        <?php if ($message): ?>
            <div class="<?php echo strpos($message, 'Erreur') === 0 ? 'error-message' : 'success-message'; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <div class="form-switch" onclick="showForm('connexion')">Se connecter</div>
        <form id="connexion-form" class="auth-form" method="POST" style="display:block;">
            <input type="hidden" name="action" value="connexion">
            <label for="email_connexion">Email :</label>
            <input type="email" id="email_connexion" name="email" required>
            <label for="mot_de_passe_connexion">Mot de passe :</label>
            <input type="password" id="mot_de_passe_connexion" name="mot_de_passe" required>
            <button type="submit">Se connecter</button>
        </form>
        <div class="form-switch" onclick="showForm('inscription')">Créer un compte</div>
        <form id="inscription-form" class="auth-form" method="POST" style="display:none;">
            <input type="hidden" name="action" value="inscription">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>
            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            <button type="submit">S'inscrire</button>
        </form>
        <div style="margin:1.5rem 0 1rem 0;color:#e94f1a;font-weight:bold;">Ou connectez-vous avec</div>
        <div class="welcome-social">
            <a href="#" title="Google">Google</a>
            <a href="#" title="Facebook">Facebook</a>
        </div>
    </div>
</body>
</html>

