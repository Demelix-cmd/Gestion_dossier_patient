<?php
require_once 'includes/db.php';

// Paramètres de l'admin à créer
$prenom = 'Admin';
$nom = 'Principal';
$email = 'admin@exemple.com';
$mot_de_passe = 'admin123'; // Change ce mot de passe après création

// Hachage du mot de passe
$mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

// Vérifier si l'admin existe déjà
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo "L'administrateur existe déjà.";
    exit();
}

// Création de l'admin
$stmt = $pdo->prepare("INSERT INTO utilisateurs (prenom, nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'admin')");
if ($stmt->execute([$prenom, $nom, $email, $mot_de_passe_hache])) {
    echo "Administrateur créé avec succès.";
} else {
    echo "Erreur lors de la création de l'administrateur.";
}
?>
