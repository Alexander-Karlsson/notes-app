<?php
ini_set('display_errors', 1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$statement = $pdo->prepare("SELECT * FROM Notes WHERE id = ? AND user_id = ?");
$statement->execute([$id, $user_id]);
$note = $statement->fetch();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['note-content'];

    $statement = $pdo->prepare("UPDATE Notes SET title = ?, content = ?, updated_at = NOW() WHERE id = ? AND user_id = ?");
    $statement->execute([$title, $content, $id, $user_id]);
    
    header('Location: /notes-app/controllers/homeController.php');
    exit();
}

require __DIR__ . '/../templates/layout/header.php';
require __DIR__ . '/../templates/edit.php';

?>