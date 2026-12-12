<?php 
session_start();
if(!isset($_SESSION["id_utilisateur"])){
    echo '<script>alert("Veuillez vous connectez.");</script>';
    header("Location: ../connexion.php");
    exit();
}
?>