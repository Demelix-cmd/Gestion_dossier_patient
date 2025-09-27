<?php
require_once 'includes/auth.php';
rediriger_si_non_connecte();
if (!est_admin()) {
    header('Location: dashboard.php');
    exit();
}
require_once 'includes/db.php';
if (!empty($_POST['id'])) {
    $id = intval($_POST['id']);
    $stmt = $pdo->prepare("DELETE FROM maladies_chroniques WHERE id = ?");
    $stmt->execute([$id]);
}
header('Location: admin.php');
exit;
