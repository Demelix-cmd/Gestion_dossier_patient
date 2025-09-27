<?php
require_once 'includes/auth.php';
rediriger_si_non_connecte();
if (!est_admin()) {
    header('Location: dashboard.php');
    exit();
}
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="documents.csv"');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Titre', 'Type', 'Notes', 'Tags', 'Utilisateur', 'Nom fichier', 'Date ajout']);
require_once 'includes/db.php';
$stmt = $pdo->prepare("SELECT d.*, u.prenom, u.nom FROM documents d JOIN utilisateurs u ON d.utilisateur_id = u.id ORDER BY d.created_at DESC");
$stmt->execute();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['id'],
        $row['titre'],
        $row['type'],
        $row['notes'],
        $row['tags'],
        $row['prenom'] . ' ' . $row['nom'],
        $row['nom_fichier'],
        $row['created_at']
    ]);
}
fclose($output);
exit;
