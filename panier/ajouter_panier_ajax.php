<?php
session_start();
require '../db.php';

if (!isset($_POST['id'])) {
  http_response_code(400);
  echo json_encode(['error' => 'ID manquant']);
  exit;
}

$id = (int) $_POST['id'];

// Récupérer le produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
  http_response_code(404);
  echo json_encode(['error' => 'Produit introuvable']);
  exit;
}

// Initialiser le panier si vide
if (!isset($_SESSION['panier'])) {
  $_SESSION['panier'] = [];
}

// Ajouter ou incrémenter
if (isset($_SESSION['panier'][$id])) {
  $_SESSION['panier'][$id]['quantite'] += 1;
} else {
  $_SESSION['panier'][$id] = [
    'nom' => $product['name'],
    'prix' => $product['price'],
    'quantite' => 1
  ];
}

// Calculer total
$total = array_sum(array_column($_SESSION['panier'], 'quantite'));

echo json_encode(['success' => true, 'total' => $total]);
exit;
