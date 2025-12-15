<?php
session_start();

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Page d'Accueil</title>
</head>
<body>
    <h2>Bienvenue, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    
    <p>Vous êtes connecté avec succès.</p>
    <p>Cette page est protégée. Seuls les utilisateurs authentifiés peuvent y accéder.</p>
    
    <h3>Menu:</h3>
    <ul>
        <li><a href="profile.php">Profil</a></li>
        <li><a href="settings.php">Paramètres</a></li>
        <li><a href="logout.php">Se déconnecter</a></li>
    </ul>
</body>
</html>