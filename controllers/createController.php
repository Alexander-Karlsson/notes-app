<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$user = $_SESSION['user_id'];
$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $content = $_POST['text-content'];


    if(empty($content)) {
        $errors[] = "Anteckningen är tom...";
    }

    if(empty($title)) {
        $title = substr($content, 0, 20) . "...";
    }

    if(empty($errors)) {
        
        $statement = $pdo->prepare("INSERT INTO Notes (user_id, title, content) VALUES (?, ?, ?)");
        $statement->execute([$user, $title, $content]);

        header('Location: /notes-app/controllers/homeController.php');
        exit();
    }
}



require __DIR__ . '/../templates/create.php';
?>