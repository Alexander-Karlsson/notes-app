<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$userid = $_SESSION['user_id'];

$statement = $pdo->prepare("SELECT * FROM Notes where user_id = ? AND deleted_at IS NULL");
$statement->execute([$userid]);
$notes = $statement->fetchAll(PDO::FETCH_ASSOC); // Varje rad Indexerat på kolumnnamn

// echo "<pre>";
// var_dump($notes[0]);
// echo "</pre>";
// die();


require __DIR__ . '/../templates/home.php';
?>

