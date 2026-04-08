<?php

require '../config/db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

$nom = $_POST['nom'];
$email = $_POST['email'];
$mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

$sql = "INSERT INTO lecteurs (nom, email, mot_de_passe)
VALUES (?, ?, ?)";

$stmt = $connectionToDb->prepare($sql);

$stmt->execute([$nom, $email, $mot_de_passe]);

header("Location: ../index.php");

}

?>