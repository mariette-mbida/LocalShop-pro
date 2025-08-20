<?php
session_start();

// Initialiser le panier si vide
if (!isset($_SESSION['panier'])) {
  $_SESSION['panier'] = [];
}

// Supprimer un article du panier
if (isset($_GET['remove'])) {
  $removeId = $_GET['remove'];
  unset($_SESSION['panier'][$removeId]);
  header("Location: panier.php");
  exit;
}

// Calcul total
function calculerTotal() {
  $total = 0;
  foreach ($_SESSION['panier'] as $item) {
    $total += $item['prix'] * $item['quantite'];
  }
  return $total;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon panier - THE SMALL MONEY</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
  .flash {
    animation: flashHighlight 0.5s ease;
  }

  @keyframes flashHighlight {
    0% { background-color: #fef08a; }
    100% { background-color: transparent; }
  }

  .bounce {
    animation: bounceText 0.4s ease;
  }

  @keyframes bounceText {
    0%   { transform: scale(1); }
    50%  { transform: scale(1.2); }
    100% { transform: scale(1); }
  }
</style>

</head>
<body class="bg-white text-black">
  <header class="bg-black text-white px-8 py-8">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
      <a href="../index.php" class="text-2xl font-bold hover:text-red-600">← Retour au catalogue</a>
      <h1 class="text-xl">🛒 Mon Panier</h1>
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-4 py-8">
    <?php if (empty($_SESSION['panier'])): ?>
      <p class="text-center text-gray-500">Votre panier est vide.</p>
    <?php else: ?>
      <table class="w-full text-left border mb-6">
        <thead>
          <tr class="bg-gray-100">
            <th class="p-2">Produit</th>
            <th class="p-2">Prix unitaire</th>
            <th class="p-2">Quantité</th>
            <th class="p-2">Total</th>
            <th class="p-2">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($_SESSION['panier'] as $id => $item): ?>
            <tr class="border-t">
              <td class="p-2"><?= htmlspecialchars($item['nom']) ?></td>
              <td class="p-2"><?= number_format($item['prix'], 0, ',', ' ') ?> FCFA</td>
              <td class="p-2">
                <input type="number" min="1" value="<?= $item['quantite'] ?>" class="w-16 border p-1 rounded"
                  onchange="mettreAJourQuantite(<?= $id ?>, this.value)">
              </td>
              <td class="p-2" id="total_<?= $id ?>"><?= number_format($item['prix'] * $item['quantite'], 0, ',', ' ') ?> FCFA</td>
              <td class="p-2">
                 <a href="?remove=<?= $id ?>" class="text-red-600 hover:scale-110 transition-transform" title="Supprimer"> Supprimer </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="flex justify-between items-center mb-4">
        &nbsp;<span class="font-bold text-lg">Total : <span id="total_general"><?= number_format(calculerTotal(), 0, ',', ' ') ?></span> FCFA</span>
      </div>

      <?php
      // Message WhatsApp
      $msg = "Bonjour, je souhaite commander les produits suivants :%0A";
      foreach ($_SESSION['panier'] as $item) {
        $msg .= "- " . $item['nom'] . " × " . $item['quantite'] . " = " . number_format($item['prix'] * $item['quantite'], 0, ',', ' ') . " FCFA%0A";
      }
      $msg .= "Total : " . number_format(calculerTotal(), 0, ',', ' ') . " FCFA";
      $whatsapp = "https://wa.me/237677828653?text=" . $msg;
      ?>

      <div class="text-right mt-6">
        <a href="<?= $whatsapp ?>" target="_blank" class="mt-4 bg-black text-white px-4 py-2 rounded hover:bg-red-600">
          Commander via WhatsApp
        </a>
      </div>
    <?php endif; ?>
  </main>

  <!-- Script JavaScript pour mise à jour AJAX -->
  <script>
  function mettreAJourQuantite(id, quantite) {
    const input = event.target;
    fetch('mettre_a_jour_quantite.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `id=${id}&quantite=${quantite}`
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const totalProduitElem = document.getElementById(`total_${id}`);
        const totalGeneralElem = document.getElementById('total_general');

        // Mettre à jour les valeurs
        totalProduitElem.textContent = data.totalProduit + ' FCFA';
        totalGeneralElem.textContent = data.totalGeneral + ' FCFA';

        // Appliquer l'animation
        input.classList.add('flash');
        totalProduitElem.classList.add('bounce');

        // Nettoyer les classes après animation
        setTimeout(() => {
          input.classList.remove('flash');
          totalProduitElem.classList.remove('bounce');
        }, 500);
      }
    });
  }
  </script>
</body>
</html>
