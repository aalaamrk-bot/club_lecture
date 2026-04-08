<?php

session_start();

require 'config/db.php';

if(!isset($_SESSION['utilisateur_id'])){

header("Location: index.php");
exit();

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Tableau de bord</title>
</head>

<body>

<h1>Tableau de bord</h1>

<a href="auth/logout.php">Se déconnecter</a>

<hr>

<h2>Livres disponibles</h2>

<?php

$sql = "SELECT * FROM livres";

$stmt = $pdo->query($sql);

$livres = $stmt->fetchAll();

foreach($livres as $livre){

echo "<h3>".$livre['titre']."</h3>";
echo "<p>Auteur : ".$livre['auteur']."</p>";
echo "<p>".$livre['description']."</p>";
echo "<p>ID du livre : ".$livre['id']."</p>";
echo "<hr>";

}

?>

<h2>Ajouter un livre</h2>

<form action="livres/ajouter.php" method="POST">

<label>Titre :</label><br>
<input type="text" name="titre"><br><br>

<label>Auteur :</label><br>
<input type="text" name="auteur"><br><br>

<label>Description :</label><br>
<textarea name="description"></textarea><br><br>

<button type="submit">Ajouter</button>

</form>

<hr>

<h2>Ajouter un document (PDF)</h2>

<form action="documents/televerser.php" method="POST" enctype="multipart/form-data">

<label>ID du livre :</label><br>
<input type="number" name="livre_id" required><br><br>

<label>Choisir un fichier :</label><br>
<input type="file" name="fichier" required><br><br>

<button type="submit">Téléverser le document</button>

</form>

</body>
</html>