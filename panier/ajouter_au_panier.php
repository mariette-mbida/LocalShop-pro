<?php
session_start();
require '../db.php';

// Vérifier que l'ID est passé
if (!isset($_GET['id'])) {
  header("Location: ../index.php");
  exit;
}

$id = (int) $_GET['id'];

// Récupérer les informations du produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
  header("Location: ../index.php");
  exit;
}

// Initialiser le panier si vide
if (!isset($_SESSION['panier'])) {
  $_SESSION['panier'] = [];
}

// Ajouter ou incrémenter le produit
if (isset($_SESSION['panier'][$id])) {
  $_SESSION['panier'][$id]['quantite'] += 1;
} else {
  $_SESSION['panier'][$id] = [
    'nom' => $product['name'],
    'prix' => $product['price'],
    'quantite' => 1
  ];
}

// Redirection vers le panier
header("Location: panier.php");
exit;
