<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Projet Web</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Créer un compte</h2>

    <?php
    // Simulation basique (pas de base de données pour l’instant)
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nom = htmlspecialchars($_POST["nom"]);
        $email = htmlspecialchars($_POST["email"]);
        $mdp = htmlspecialchars($_POST["mdp"]);

        echo "<div class='success'>Inscription réussie pour <b>$nom</b> !</div>";
    }
    ?>

    <form method="POST" action="">
        <div class="input-group">
            <label>Nom complet</label>
            <input type="text" name="nom" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Mot de passe</label>
            <input type="password" name="mdp" required>
        </div>

        <button type="submit">S'inscrire</button>
    </form>
</div>

</body>
</html>
