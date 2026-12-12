<?php 
require_once "index.php";
if($_SERVER["REQUEST_METHOD"] === "POST"){
$nom = trim($_POST["nom"]);
$prenom = trim($_POST["prenom"]);
$email = trim($_POST["email"]);
$password = trim($_POST["password"]);
$motDePasse = password_hash($password, PASSWORD_DEFAULT);
$rolesAutorisés = ['direction', 'administrateur'];
$role = trim($_POST["role"]); 
if(!in_array($role, $rolesAutorisés, true)){
    die("Ce rôle n'est pas autorisé.");
}
if(empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($role)){
    die("Veuillez remplir les cases manquantes.");
}
// vérification qu'un compte qui ne porte pas ces informations existe
$stmt1 = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
$stmt1->execute([
    ':email' => $email
]);
$nombreDeLigne = $stmt1->rowCount();
if($nombreDeLigne > 0){
    die("Cette address email est déjà utilisée");
}
// insertion et création du compte
$stmt2 = $pdo->prepare("INSERT INTO utilisateurs(nom, prenom, email, mot_de_passe, role) VALUES(:nom, :prenom ,:email, :password, :role)");
$stmt2->execute([
    ':nom' => $nom,
    ':prenom' => $prenom,
    ':email' => $email, 
    ':password' => $motDePasse,
    ':role' => $role
]);
header("Location: connexion.php");
exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <?php 
    $page_title = "Inscription";
    require_once "include.php" 
    ?>
    <header>
        <div class="conteneur">
            <form action="inscription.php" method = "post">
                <div class="title">
                    <h1>Créer un compte</h1>
                </div>
                <div class="input-container">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" placeholder="Entrer votre nom" required>
                    <label for="prenom">Prenom</label>
                    <input type="text" name="prenom" id="prenom" placeholder="Entrer votre prénom" required>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="example@domaine.com" required>
                    <label for="password">Mot de passe</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" placeholder="Mot de passe" required>
                        <span class="toggle-password">👁️</span>
                    </div>
                    <label for="role">Rôle dans l'entreprise</label>
                    <select id="role" name="role" required>
                        <option value="administrateur">Administrateur</option>
                        <option value="direction">Membre de la direction</option>
                    </select>
                </div>
                <div class="button-container">
                    <input type="submit" value="Créer un compte">
                </div>
                <div class="register-link">
                    <p><a href="connexion.php">Déjà un compte ? Connectez-vous</a></p>
                </div>
            </form>
        </div>
    </header>
</body>
</html>