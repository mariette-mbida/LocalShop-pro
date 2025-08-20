<?php
// login.php : formulaire de connexion admin
session_start();
require '../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND password = SHA2(?, 256)");
    $stmt->execute([$username, $password]);

    if ($stmt->rowCount() === 1) {
        $_SESSION['admin'] = $username;
        header('Location: admin.php');
        exit();
    } else {
        $error = 'Identifiants incorrects';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Connexion Admin - THE SMALL MONEY</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    a {
      text-decoration: none;
    }
  </style>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

  <!-- Navbar -->
  <header class="bg-black text-white px-6 py-6 flex flex-wrap md:flex-nowrap justify-between md:justify-center items-center shadow-md">
    <a href="../index.php" class="flex items-center space-x-4 mr-auto">
      <img src="../images/logo.jpeg" alt="Logo THE SMALL MONEY" class="h-12 w-auto" />
      <span class="text-xl font-bold text-white hover:text-red-600">THE SMALL MONEY</span>
    </a>
    <nav class="space-x-6 text-lg mt-4 md:mt-0 flex flex-wrap justify-center items-center">
  <!--      <a href="#catalogue" class="hover:text-red-600">Catalogue</a>
      <a href="login.php" class="hover:text-red-600">Admin</a> -->
    </nav>
  </header>

  <!-- Formulaire de connexion centré -->
  <main class="flex-grow flex items-center justify-center p-6">
    <form method="POST" class="bg-white p-8 rounded shadow-md w-full max-w-sm">
      <h2 class="text-xl font-bold mb-6 text-center">Connexion Admin</h2>
      <?php if ($error): ?>
        <p class="text-red-500 text-sm mb-4 text-center"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="username">Nom d'utilisateur</label>
        <input id="username" type="text" name="username" required class="w-full border border-gray-300 px-3 py-2 rounded" />
      </div>
      <div class="mb-6">
        <label class="block text-sm font-medium mb-1" for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required class="w-full border border-gray-300 px-3 py-2 rounded" />
      </div>
      <button type="submit" class="w-full bg-black text-white py-2 rounded hover:bg-red-600 transition">Se connecter</button>
    </form>
  </main>

  <!-- Footer -->
  <footer class="bg-black text-white py-6 mt-12">
    <div class="max-w-5xl mx-auto px-4 text-center">
      <p class="text-sm mb-2">
        <strong>À propos de nous :</strong> THE SMALL MONEY est une boutique dédiée à l’accessibilité et au style. Nos produits sont sélectionnés avec soin pour allier qualité, prix abordable et tendance.
      </p>
      <p class="text-xs text-gray-400 mt-4">&copy; 2025 THE SMALL MONEY. Tous droits réservés.</p>
    </div>
  </footer>

</body>
</html>
