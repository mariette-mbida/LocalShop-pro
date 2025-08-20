<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'];
  $quantite = intval($_POST['quantite']);

  if (isset($_SESSION['panier'][$id]) && $quantite > 0) {
    $_SESSION['panier'][$id]['quantite'] = $quantite;

    $totalProduit = number_format($_SESSION['panier'][$id]['prix'] * $quantite, 0, ',', ' ');
    $totalGeneral = 0;
    foreach ($_SESSION['panier'] as $item) {
      $totalGeneral += $item['prix'] * $item['quantite'];
    }
    $totalGeneral = number_format($totalGeneral, 0, ',', ' ');

    echo json_encode([
      'success' => true,
      'totalProduit' => $totalProduit,
      'totalGeneral' => $totalGeneral
    ]);
    exit;
  }
}

echo json_encode(['success' => false]);
