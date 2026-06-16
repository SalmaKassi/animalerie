<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$nb_panier = 0;
if (!empty($_SESSION['panier'])) {
  foreach ($_SESSION['panier'] as $item)
    $nb_panier += $item['quantite'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $page_title ?? 'Animalerie' ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="navbar-logo">
  <div class="nav-links">
    <?php if (isset($_SESSION['user_id'])): ?>
      <span class="nav-user">Bonjour, <?= htmlspecialchars($_SESSION['user_nom']) ?></span>
      <?php if ($_SESSION['user_role'] === 'admin'): ?>
        <a href="admin/index.php" class="btn btn-gold">Dashboard</a>
      <?php endif; ?>
      <a href="logout.php" class="btn btn-outline">Logout</a>
    <?php else: ?>
      <a href="login.php"    class="btn btn-outline">Connexion</a>
      <a href="register.php" class="btn">S'inscrire</a>
    <?php endif; ?>
    <a href="panier.php" class="cart-icon">
      🛒
      <?php if ($nb_panier > 0): ?>
        <span class="cart-badge"><?= $nb_panier ?></span>
      <?php endif; ?>
    </a>
  </div>
</nav>