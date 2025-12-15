<?php
session_start();

// Définir les identifiants (dans un cas réel, utiliser une base de données)
$valid_username = "admin";
$valid_password = "password123";

// Vérifier si l'utilisateur est déjà connecté
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: welcome.php");
    exit;
}

// Traitement du formulaire de connexion
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if($username === $valid_username && $password === $valid_password) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: welcome.php");
        exit;
    } else {
        $error = "Identifiants incorrects!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Page de Connexion</title>
</head>
<body>
    <h2>Connexion</h2>
    
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="post" action="">
        <label>Identifiant: </label>
        <input type="text" name="username" required><br><br>
        
        <label>Mot de passe: </label>
        <input type="password" name="password" required><br><br>
        
        <input type="submit" value="Se connecter">
    </form>
    
    <p><em>Utilisez: admin / password123</em></p>
</body>
</html>