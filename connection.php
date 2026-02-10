<?php
$servername = "localhost";  // Changed from "db" to "localhost"
$username = "root";
$password = "";
$dbname = "medicare";

$database = new mysqli($servername, $username, $password, $dbname);  // Fixed: mysqli not mysql1

if ($database->connect_error) {
    die("Échec de la connexion : ". $database->connect_error);
}
?>