<?php 
require_once "../util.php";
require_once "../index.php";
// recupération des informations de l'utilisateur connecté
$id = $_SESSION['id_utilisateur'];
$user = $pdo->query("SELECT * FROM utilisateurs WHERE id = $id");
$infoUser = $user->fetch(PDO::FETCH_ASSOC);
$nom = $infoUser['nom'];
$prenom = $infoUser['prenom'];
$email = $infoUser['email'];
$role = $infoUser['role'];
$initiales = mb_strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1), 'UTF-8');
$presentation = $nom . " " . $prenom;
$active = "Profil";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../materialsFonts/fonts.css">
    <link rel="stylesheet" href="profil.css">
    <script src="../script.js" defer></script>
</head>
<body>
    <?php require_once "../includes/layout.php" ?>
    <main class="main-content">
        <h1>Profil de l'utilisateur</h1>
        <div class="profil-initials">
            <div class="initials-circle"><?= $initiales ?></div>
            <h5><?= $prenom ?></h5>
        </div>
        <div class="profil-info">
            <div class="profil-info-item">
                <span class="material-symbols-outlined">person</span>
                <span class="profil-info-label">Adresse e-mail :</span>
                <span class="profil-info-value"><?= $email ?></span>
            </div>
            <div class="profil-info-item">
                <span class="material-symbols-outlined">badge</span>
                <span class="profil-info-label">Rôle :</span>
                <span class="profil-info-value"><?= $role ?></span>
            </div>
            <div class="profil-info-item">
                <span class="material-symbols-outlined">person</span>
                <span class="profil-info-label">Présentation :</span>
                <span class="profil-info-value"><?= $presentation ?></span>
            </div>
            <div class="deconnexion">
                <button class="btn-deconnexion">
                    <span class="material-symbols-outlined">logout</span>
                    <a href="../deconnexion.php">Se déconnecter</a>
                </button>
            </div>
        </div>
    </main>
</body>
</html>