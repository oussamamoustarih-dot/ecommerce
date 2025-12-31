<?php 
//connexion a la base de données 
$servername = "localhost"; 
$usernamebd = "root"; 
$password= ""; 
$dbname= "oussama_store"; 
$conn= mysqli_connect($servername,$usernamebd,$password,$dbname); 
if (!$conn){ 
      die("connection impossible"); 
}
?>