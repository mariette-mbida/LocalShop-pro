<?php
// db.php : connexion à la base de données

$host = 'localhost';
$dbname = 'tcatalogue';
$username = 'root'; // à adapter si nécessaire
$password = '';     // à adapter selon ton mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connexion échouée : " . $e->getMessage());
}
?>
