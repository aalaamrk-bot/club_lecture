<?php
// interface mysqli et pdo pour se connecter a une bdd mysql

// l interface mysqli est specifique au mysql
// legere differnece de syntaxe entre les deux

//dns
//host : localhost /nom de domaine ou adresse ip du serveur /port


$host = 'localhost';
$dbname = 'club_lecture';
$username = 'root';
$password = '';
$charset = 'utf8mb4';


$connectionToDb = mysqli_connect($host,$username,$password,$dbname);

if (!$connectionToDb) {

   die("Connection failed: " . mysqli_connect_error());
}


echo "Connected sucessfully";
mysqli_set_charset($connectionToDb,$charset);