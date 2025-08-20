<?php
// dashboard.php : panneau d'administration
session_start();
require '../db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin - THE SMALL MONEY</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-black min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-black text-white p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">Panneau d'administration</h1>
    <a href="logout.php" class="bg-red-600 px-4 py-2 rounded hover:bg-red-700">Retour à l'accueil</a>
  </header>
<br><br>
  <!-- Contenu principal -->
  <main class="flex-grow px-4 py-6">

    <!-- Bouton Ajouter -->
    <div class="mb-4">
      <a href="../produits/add_product.php" class="bg-black text-white px-4 py-2 rounded hover:bg-red-600 transition">+ Ajouter un produit</a>
    </div>

    <!-- Tableau des produits -->
    <div class="overflow-x-auto">
      <table class="min-w-full bg-white border border-gray-300 rounded shadow">
        <thead class="bg-gray-100 text-left">
          <tr>
            <th class="px-4 py-2 border-b">Nom</th>
            <th class="px-4 py-2 border-b">Description</th>
            <th class="px-4 py-2 border-b">Prix</th>
            <th class="px-4 py-2 border-b">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border-b"><?= htmlspecialchars($product['name']) ?></td>
                <td class="px-4 py-2 border-b"><?= htmlspecialchars($product['description']) ?></td>
                <td class="px-4 py-2 border-b"><?= htmlspecialchars($product['price']) ?> FCFA </td>
                <td class="px-4 py-2 border-b">
                  <a href="../produits/edit_product.php?id=<?= $product['id'] ?>" class="text-blue-600 hover:underline mr-4">📝</a>
                  <a href="../produits/delete_product.php?id=<?= $product['id'] ?>" onclick="return confirm('Supprimer ce produit ?');" class="text-red-600 hover:underline">❌</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" class="text-center text-gray-500 py-4">Aucun produit trouvé.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </main>

  <!-- Footer -->
  <footer class="bg-black text-white py-6">
    <div class="max-w-5xl mx-auto px-4 text-center">
      <p class="text-sm mb-2">
        <strong>À propos de nous :</strong> LOCALSHOP est votre boutique dédiée à l’artisanat  et au savoir-faire camerounais. Nos produits sont authentiques et accessibles à tous, confectionnés avec soin pour allier qualité, prix et élégance.
 
      </p>
      <p class="text-xs text-gray-400 mt-4">&copy; 2025 LOCALSHOP by Vittoria. Tous droits réservés.</p>
    </div>
  </footer>

</body>
</html>
