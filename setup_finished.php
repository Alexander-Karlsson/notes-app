<?php
require_once 'includes/db.php';

$sqlUsers = "CREATE TABLE IF NOT EXISTS Users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

$sqlNotes = "CREATE TABLE IF NOT EXISTS Notes(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(50) NOT NULL,
    content TEXT NULL, /* TEXT istället för VARCHAR då text inte har en fin gräns på antal tecken*/
    is_pinned TINYINT(1) NOT NULL DEFAULT 0, /* nya anteckningar blir automatisk (0) opinnade */
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, /* Uppdaterat skrivdatum vid redigering av antecking */
    deleted_at DATETIME NULL DEFAULT NULL, /* Soft delete funktion så att man har chansen atyt återställa en 'borttagen' antecking */
    FOREIGN KEY (user_id) REFERENCES Users(id)
)";

$pdo->exec($sqlUsers);
$pdo->exec($sqlNotes);


echo "SQL kördes utan problem!";
?>