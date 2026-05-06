<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Tom array för eventuella errors i valideringen
$errors = [];
$title = "Registrera konto";

// Samlat valideringsblock för mina POST requests
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    //var_dump($_POST); användes för att säkerställa att alla formulärfält tog emot korrekt data

    // CHECK om användarnamn är tomt
    if(empty($_POST['username'])) {
        $errors[] = "Användarnamn kan inte vara tomt.";
    }

    // CHECK om Epost innehåller något
    if(empty($_POST['email'])) {
        $errors[] = "Epostadress kan inte vara tomt.";
    }

    // CHECK om email redan finns registrerad och kolla med DB
    if(!empty($_POST['email'])) {
        // skickar statement med '?' som placeholder
        $statement = $pdo->prepare("SELECT id FROM Users WHERE email = ?");
        $statement->execute([$_POST['email']]); // skickar värdet som ska checkas separat från SQL-strängen
        $exists = $statement->fetch();

        if($exists) {
            $errors[] = "Epostadressen är redan registrerad.";
        }
    }
    
    // CHECK om lösenord är kortare än 8 tecken
    if(strlen($_POST['password']) < 8) {
        $errors[] = "Lösenord måste vara minst 8 tecken.";
    }

    // CHECK om lösenord matchar
    if($_POST['password'] !== $_POST['confirm-password']) {
        $errors[] = "Lösenorden matchar inte!";
    }

    // BCRYPT HASH på lösenord och insertion av data i userstabellen 
    if(empty($errors)) {
        $hashedPassword = password_hash($_POST['password'], PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("INSERT INTO Users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['username'], $_POST['email'], $hashedPassword]);
    
        // Skicka vidare till login.php
        header('Location: login.php');
        exit();
    }
}

include __DIR__ . '/../templates/register.php'
?>