<?php
require_once 'includes/auth.php';
rediriger_si_non_connecte();
if (!est_admin()) {
    header('Location: dashboard.php');
    exit();
}
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="maladies_chroniques.csv"');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Nom maladie', 'Notes', 'Utilisateur', 'Date ajout']);
require_once 'includes/db.php';
$stmt = $pdo->prepare("SELECT m.*, u.prenom, u.nom FROM maladies_chroniques m JOIN utilisateurs u ON m.utilisateur_id = u.id ORDER BY m.created_at DESC");
$stmt->execute();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['id'],
        $row['nom_maladie'],
        $row['notes'],
        $row['prenom'] . ' ' . $row['nom'],
        $row['created_at']
    ]);
}
fclose($output);
exit;
