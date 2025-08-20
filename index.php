<?php

session_start();
require 'db.php';

// Récupération des produits
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title> BIENVENUE SUR LOCALSHOP</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    
    html {
      scroll-behavior: smooth;
    }
    body{background:#ffffff;color:#0f172a}
    a {
      text-decoration: none;
    }
    /* Style bouton retour en haut */
    #backToTopBtn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      display: none;
      background-color: #006400;
      color:white;
      padding: 10px 15px;
      border-radius: 9999px;
      cursor: pointer;
      z-index: 1000;
      transition: background-color 0.3s ease;
    }
    #backToTopBtn:hover {
      background-color: #006400; /* vert Tailwind */
    }
    
  </style>
</head>
<body class="bg-white text-black">

  <!-- Navbar -->
  <header class="bg-green-900 text-white px-6 py-6 flex flex-wrap md:flex-nowrap justify-between md:justify-center items-center shadow-md">
    <a href="index.php" class="flex items-center space-x-4 text-lg mr-auto">
      <img src="images/logo1.jpg" alt="Logo LOCALSHOP" class="h-12 w-auto" />
      <span class="text-xl font-bold text-white hover:text-green-600">LOCALSHOP</span>
    </a>
    <nav class="space-x-6 text-lg mt-4 md:mt-0 flex flex-wrap justify-center items-center">
      <a href="#catalogue" class="hover:text-green-600">Catalogue</a>
      <a href="panier/panier.php" class="relative flex items-center hover:text-red-600">
        🛒
        <span id="panier-compteur"
          class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold rounded-full px-2 <?= (!isset($_SESSION['panier']) || count($_SESSION['panier']) == 0) ? 'hidden' : '' ?>">
          <?= isset($_SESSION['panier']) ? array_sum(array_column($_SESSION['panier'], 'quantite')) : 0 ?>
        </span>
      </a>
    </nav>


  </header>

  <!-- Contenu principal -->
  <main class="max-w-7xl mx-auto p-6 mt-8">
    <h1 class="text-4xl font-bold mb-6 text-center"><span class="text-green-600">Bienvenue chez </span>LOCALSHOP</h1>
    <p class="text-center text-2xl  text-black mb-16">Découvrez l'authenticité de Nos Produits faconnés avec passion et savoir-faire</p>

    <!-- Catalogue Produits -->
    <section id="catalogue">
      <h2 class="text-3xl font-bold mb-2 text-center">Nos Articles</h2> <br>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <?php if ($products): ?>
          <?php foreach ($products as $product): ?>
            <div class="border rounded-lg overflow-hidden shadow hover:shadow-lg all-transition">
              <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-48 object-cover">
              <div class="p-4">
                <h2 class="text-lg font-bold mb-2"><?= htmlspecialchars($product['name']) ?></h2>
                <p class="text-red-600 font-semibold mb-2"><?= number_format($product['price'], 0, ',', ' ') ?> FCFA</p>
                <a href="details.php?id=<?= $product['id'] ?>" class="text-sm text-blue-600 hover:underline">Voir les détails</a>
                <div class="flex gap-2 mt-2">
                  <button onclick="openForm('<?= htmlspecialchars($product['name']) ?>', <?= $product['price'] ?>)" class="block mt-2 bg-black text-white text-center w-full py-1 rounded hover:bg-red-600">Acheter</button>
                  <button onclick="ajouterAuPanier(<?= $product['id'] ?>)" class="btn-ajout-panier block mt-2 bg-black text-white text-center w-full py-1 rounded hover:bg-red-600 w-full">Ajouter au 🛒</button>


                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center text-gray-500 col-span-4">Aucun produit disponible pour le moment.</p>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-gradient-to-t from-green-900 to-green-600 text-white py-6 mt-12">
    <div class="max-w-5xl mx-auto px-4 text-center">
      <p class="text-sm mb-2">
        <strong>À propos de nous :</strong> LOCALSHOP est votre boutique dédiée à l’artisanat  et au savoir-faire camerounais. Nos produits sont authentiques et accessibles à tous, confectionnés avec soin pour allier qualité, prix et élégance.
      </p>
      <p class="text-xs text-gray-400 mt-4">&copy; 2025 LOCALSHOP by Vittoria. Tous droits réservés.</p>
    </div>
  </footer>

  <!-- Bouton Remonter en haut -->
  <button id="backToTopBtn" aria-label="Remonter en haut">↑</button>
  <!-- Formulaire Modal WhatsApp -->
<div id="formModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50">
  <div class="bg-white p-6 rounded shadow w-full max-w-md relative">
    <button onclick="closeForm()" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-xl">&times;</button>
    <h2 class="text-xl font-bold mb-4">Commander l'article</h2>
    <form onsubmit="sendWhatsAppMessage(event)">
    <label class="block mb-2 font-medium">Produit :</label>
    <input type="text" id="product" class="border w-full p-2 mb-4 rounded bg-gray-100" readonly>

      
      <label class="block mb-2 font-medium">Nom :</label>
      <input type="text" id="name" class="border w-full p-2 mb-4 rounded" placeholder = " Veuillez saisir votre nom" required>

      <label class="block mb-2 font-medium">Adresse :</label>
      <input type="text" id="address" class="border w-full p-2 mb-4 rounded" placeholder = "Veuillez saisir l'adresse de livraison" >

      <label class="block mb-2 font-medium">Quantité :</label>
      <input type="number" id="quantity" class="border w-full p-2 mb-4 rounded" placeholder = "Veuillez saisir  la quantité" required>
      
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

  <audio id="addSound" src="sons/son2.mp3" preload="auto"></audio>
 <script>
    const backToTopBtn = document.getElementById('backToTopBtn');
    let unitPrice = 0;


    window.addEventListener('scroll', () => {
      if (window.scrollY > 100) {
        backToTopBtn.style.display = 'block';
      } else {
        backToTopBtn.style.display = 'none';
      }
    });

    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    function openForm(productName, productPrice) {
      document.getElementById('product').value = productName;
      document.getElementById('price').value = productPrice + ' FCFA';
      unitPrice = parseInt(productPrice); // enregistre pour le calcul
      document.getElementById('quantity').value = "";
      document.getElementById('total').value = "";
      document.getElementById('formModal').classList.remove('hidden');
      
    }


    function closeForm() {
      document.getElementById('formModal').classList.add('hidden');
    }

    function sendWhatsAppMessage(event) {
      event.preventDefault();

      const phoneNumber = '237698045817'; // Remplace avec TON numéro WhatsApp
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


    function ajouterAuPanier(idProduit) {
    fetch('panier/ajouter_panier_ajax.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `id=${idProduit}`
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const compteur = document.getElementById('panier-compteur');
        if (compteur) {
          compteur.textContent = data.total;
          compteur.classList.remove('hidden');
        }
      } else {
        alert('Erreur : ' + data.error);
      }
    })
    .catch(error => {
      alert('Erreur AJAX');
      console.error(error);
    });
  }

   // Fonction pour jouer le son
  function jouerSonAjout() {
    const son = document.getElementById('addSound');
    if (son) son.play();
  }

  // Attache l'événement au clic du bouton "Ajouter au panier"
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-ajout-panier').forEach(btn => {
      btn.addEventListener('click', jouerSonAjout);
    });
  });

  </script>

</body>
</html>
