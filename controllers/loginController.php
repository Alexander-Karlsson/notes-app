<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
$errors = [];


if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Hämtar användaren som loggar in
    $statement = $pdo->prepare("SELECT * FROM Users WHERE username = ?");
    $statement->execute([$_POST['username']]);
    $user = $statement->fetch();

    if(!$user) {
        $errors[] = "Användaren hittades inte.";
    }

    if($user && !password_verify($_POST['password'], $user['password'])) {
        $errors[] = "Felaktigt lösenord.";
    }

    if(empty($errors)) {
    
        $_SESSION['user_id'] = $user['id'];
    
        header("Location: /notes-app/controllers/homeController.php");
        exit();
    }
}

require __DIR__ . '/../templates/login.php';
?> 