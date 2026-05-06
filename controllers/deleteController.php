<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$statement = $pdo->prepare("UPDATE Notes SET deleted_at = NOW() WHERE id = ? AND User_id = ?");
$statement->execute([$id, $user_id]);

header('Location: /notes-app/controllers/homeController.php');
exit();
?>