<?php

session_start();

require '../config/db.php';

$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];

$sql = "SELECT * FROM lecteurs WHERE email = ?";

$stmt = $connectionToDb->prepare($sql);
$stmt->execute([$email]);

$lecteurs = $stmt->fetch();

if($lecteurs && password_verify($mot_de_passe, $lecteurs['mot_de_passe'])){

$_SESSION['id'] = $lecteurs['id'];
$_SESSION['role'] = $lecteurs['role'];

header("Location: ../tableau_bord.php");

}else{

echo "Email ou mot de passe incorrect";

}

?>