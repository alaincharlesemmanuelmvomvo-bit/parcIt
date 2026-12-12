<?php 
session_start();
if(!isset($_SESSION["id_utilisateur"])){
    die("Impossible de vous déconnecter car vous n'êtes pas connectés.");
} 
$_SESSION = [];
session_destroy();
header("Location: connexion.php");
?>