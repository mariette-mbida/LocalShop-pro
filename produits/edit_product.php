<?php
// edit_product.php : modification d'un produit
session_start();
require '../db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../admin/login.php');
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ../admin/admin.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: ../admin/admin.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $image = $_POST['image'] ?? '';

    if ($name && $description && $price && $image) {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ? WHERE id = ?");
        $stmt->execute([$name, $description, $price, $image, $id]);
        header('Location: ../admin/admin.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Modifier un produit - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Navbar admin -->
  <header class="bg-black text-white p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">Panneau d'administration</h1>
    <a href="../admin/admin.php" class="bg-red-600 px-4 py-2 rounded hover:bg-red-700 transition">Retour au dashboard</a>
  </header>

  <!-- Contenu principal -->
  <main class="flex-grow flex items-center justify-center p-6">
    <div class="max-w-xl w-full bg-white p-8 rounded shadow">
      <h2 class="text-2xl font-bold mb-6 text-center">Modifier le produit</h2>
      <form method="POST" class="space-y-6">
        <div>
          <label class="block text-sm font-medium mb-1" for="name">Nom</label>
          <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required class="w-full border border-gray-300 px-3 py-2 rounded" />
        </div>
        <div>
          <label class="block text-sm font-medium mb-1" for="description">Description</label>
          <textarea id="description" name="description" required class="w-full border border-gray-300 px-3 py-2 rounded" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1" for="price">Prix (FCFA)</label>
          <input id="price" type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($product['price']); ?>" required class="w-full border border-gray-300 px-3 py-2 rounded" />
        </div>
        <div>
          <label class="block text-sm font-medium mb-1" for="image">URL de l'image</label>
          <input id="image" type="file" name="image" value="<?php echo htmlspecialchars($product['image']); ?>" required class="w-full border border-gray-300 px-3 py-2 rounded" />
        </div>
        <div class="flex justify-between items-center">
          <a href="../admin/admin.php" class="text-sm text-gray-600 hover:underline">Annuler</a>
          <button type="submit" class="bg-black text-white px-6 py-2 rounded hover:bg-red-600 transition">Enregistrer</button>
        </div>
      </form>
    </div>
  </main>

  <!-- Footer admin -->
  <footer class="bg-black text-white py-6 mt-12 text-center">
    <p class="text-sm">&copy; 2025 LOCALSHOP by Vittoria. Tous droits réservés.</p>
  </footer>

</body>
</html>
