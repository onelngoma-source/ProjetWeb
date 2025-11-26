<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Projet Web</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

    <div class="form-container">
        <input type="checkbox" id="switch">
        
        <div class="signup form">
            <h2>Créer un compte</h2>

            <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {
                $nom = htmlspecialchars($_POST["nom"]);
                $email = htmlspecialchars($_POST["email"]);
                echo "<div class='alert success'>Inscription réussie pour <b>$nom</b> !</div>";
            }
            ?>

            <form method="POST" action="">
                <input type="hidden" name="register">
                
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

        <label for="switch" class="toggle">Déjà un compte ? Se connecter</label>

        <div class="login form">
            <h2>Connexion</h2>

            <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
                $email = htmlspecialchars($_POST["email"]);
                echo "<div class='alert success'>Connexion réussie pour <b>$email</b> !</div>";
            }
            ?>

            <form method="POST" action="">
                <input type="hidden" name="login">

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="mdp" required>
                </div>

                <button type="submit">Se connecter</button>
            </form>
        </div>

        <label for="switch" class="toggle">Créer un compte</label>
    </div>
</div>

</body>
</html>
