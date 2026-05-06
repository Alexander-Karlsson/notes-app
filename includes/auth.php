<?php
session_start();
// funktion som checkar att användare faktiskt är inloggad i aktuell session (behövs genom hela sessionen)
// Annars skickar den tillbaka besökaren till login.php
function requireLogin() { 
    if(empty($_SESSION['user_id']))
        {
            header("Location: login.php");
            exit();
        }
}
?>