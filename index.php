<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
<title>Connexion - Club de lecture</title>
</head>

<body>

<div class="login-container">

<h2>Connexion</h2>

<form action="auth/login.php" method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="mot_de_passe" placeholder="Mot de passe" required>

<button type="submit">Se connecter</button>

</form>

<hr>

<h2>Inscription</h2>

<form action="auth/register.php" method="POST">

<input type="text" name="nom" placeholder="Nom" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="mot_de_passe" placeholder="Mot de passe" required>

<button type="submit">Créer un compte</button>

</form>

</div>

</body>
</html>