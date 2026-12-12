<?php 
session_start();
require_once "index.php";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $email = htmlspecialchars(trim($_POST["email"]));
    $password = trim($_POST["password"]);
    $rolesAutorisés = ["direction", "administrateur"];
    $sql = "SELECT * FROM utilisateurs WHERE email = :email ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":email" => $email,
    ]);
    $nombreDeLigne = $stmt->rowCount();
    if($nombreDeLigne <= 0){
        echo "<script>alert(\"Aucun compte qui possède ces informations existent. Créez en un.\")</script>";
        header("Location: inscription.php");
        exit();
    }
    $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($resultat as $r){
        $mot_de_passe = $r["mot_de_passe"];
        $id_utilisateur = $r["id"];
        $role = $r["role"];
    }
    if(!in_array($role, $rolesAutorisés)){
        die("Ce rôle n'est pas autorisé.");
    }
    if(password_verify($password, $mot_de_passe)){
        $_SESSION["id_utilisateur"] = $id_utilisateur;
        if($role === "administrateur"){
            header("Location: dashboard/dashboard.php?success=connexion-=_reussie");
            exit();
        } else {
            header("Location: dashboard/dashboard.php?success=connexion_reussie" );
            exit();
        }
    } else {
        echo "<script>alert(\"Mot de passe incorrect\")</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
 <?php require_once "include.php"; ?>
    <header>
        <div class="encadreur">
            <form action="connexion.php" method="post">
                <div class="title">
                    <h1>Connexion</h1>
                </div>
                <div class="input-container">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"  placeholder="example@domaine.com" required>
                    <label for="password">Mot de passe</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" placeholder="Mot de passe" required>
                        <span class="toggle-password">👁️</span>
                    </div>
                </div>
                <div class="button-container">
                    <input type="submit" value="Se connecter">
                </div>
                <div class="register-link">
                    <p><a href="inscription.php">Créer un compte ?</a>/</p>
                    <p><a href="passwordReset.php">Mot de passe oublié ?</a></p>
                </div>
            </form>
        </div>
    </header>
</body>
</html>