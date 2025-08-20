<?php
session_start();
require 'db.php';

// Vérification de l'id passé en GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = intval($_GET['id']);

// Récupérer les infos du produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    // Produit non trouvé
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Détails article - <?= htmlspecialchars($product['name']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-black min-h-screen flex flex-col">

  <!-- Navbar -->
  <header class="bg-black text-white px-8 py-8 flex justify-between items-center shadow-md text-xl">
    <a href="index.php" class="text-white hover:text-red-600 font-semibold">← Retour à l'accueil</a>
    <h1 class="text-xl font-bold">Détails article</h1>
    <div></div> <!-- Pour équilibrer la flex -->
  </header>

  <!-- Contenu principal -->
  <main class="flex-grow max-w-4xl mx-auto p-6">

    <div class="border rounded-lg overflow-hidden shadow-lg">
      <img src="images/<?= htmlspecialchars($product['image'] ?? 'images/default-product.jpg') ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-96 object-cover">
      <div class="p-6">
        <h2 class="text-3xl font-bold mb-4"><?= htmlspecialchars($product['name']) ?></h2>
        <p class="text-red-600 font-semibold text-xl mb-4"><?= htmlspecialchars($product['price']) ?> FCFA</p>
        <p class="mb-6"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <center>
          <button onclick="openForm('<?= htmlspecialchars($product['name']) ?>', <?= $product['price'] ?>)" class="mt-4 bg-black text-white px-4 py-2 rounded hover:bg-red-600">
            Commander via WhatsApp
          </button>
        </center>
      </div>
    </div>

  </main>

  <!-- Footer -->
  <footer class="bg-black text-white py-6 mt-12 text-center">
    <p class="text-sm">&copy; 2025 LOCALSHOP by Vittoria. Tous droits réservés.</p>
  </footer>
  <!-- Formulaire Modal WhatsApp -->
<div id="formModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50">
  <div class="bg-white p-6 rounded shadow w-full max-w-md relative">
    <button onclick="closeForm()" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-xl">&times;</button>
    <h2 class="text-xl font-bold mb-4">Commander le produit</h2>
    <form onsubmit="sendWhatsAppMessage(event)">
      <label class="block mb-2 font-medium">Produit :</label>
      <input type="text" id="product" class="border w-full p-2 mb-4 rounded bg-gray-100" readonly>

      <label class="block mb-2 font-medium">Nom :</label>
      <input type="text" id="name" class="border w-full p-2 mb-4 rounded" placeholder="Votre nom" required>

      <label class="block mb-2 font-medium">Adresse :</label>
      <input type="text" id="address" class="border w-full p-2 mb-4 rounded" placeholder="Adresse de livraison">

      <label class="block mb-2 font-medium">Quantité :</label>
      <input type="number" id="quantity" class="border w-full p-2 mb-4 rounded" placeholder="Quantité" required>

      <label class="block mb-2 font-medium">Prix :</label>
      <input type="text" id="price" class="border w-full p-2 mb-4 rounded bg-gray-100" readonly>

      <label class="block mb-2 font-medium">Total :</label>
      <input type="text" id="total" class="border w-full p-2 mb-4 rounded bg-gray-100" readonly>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeForm()" class="bg-gray-500 text-white px-4 py-2 rounded">Annuler</button>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Envoyer</button>
      </div>
    </form>
  </div>
</div>

<script>
  let unitPrice = 0;

  function openForm(productName, productPrice) {
    document.getElementById('product').value = productName;
    document.getElementById('price').value = productPrice + ' FCFA';
    unitPrice = parseInt(productPrice);
    document.getElementById('quantity').value = "";
    document.getElementById('total').value = "";
    document.getElementById('formModal').classList.remove('hidden');
  }

  function closeForm() {
    document.getElementById('formModal').classList.add('hidden');
  }

  function sendWhatsAppMessage(event) {
    event.preventDefault();
    const phoneNumber = '237698045817'; // Ton numéro WhatsApp
    const product = document.getElementById('product').value;
    const name = document.getElementById('name').value;
    const address = document.getElementById('address').value;
    const quantity = document.getElementById('quantity').value;
    const price = document.getElementById('price').value;
    const total = document.getElementById('total').value;

    const message = `Bonjour, je souhaite commander le(s) produit(s) suivant(s) : *${product}*
Prix unitaire : ${price}
Quantité : ${quantity}
Total : ${total}
Nom : ${name}
Adresse : ${address}`;

    const url = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
    window.open(url, '_blank');
    closeForm();
  }

  document.getElementById('quantity').addEventListener('input', function () {
    const qty = parseInt(this.value);
    if (!isNaN(qty) && unitPrice > 0) {
      const total = qty * unitPrice;
      document.getElementById('total').value = total.toLocaleString() + ' FCFA';
    } else {
      document.getElementById('total').value = '';
    }
  });
</script>

</body>
</html>
