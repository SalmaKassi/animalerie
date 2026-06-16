<?php
require 'includes/db.php';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT p.*, c.nom AS cat_nom FROM produits p LEFT JOIN categories c ON p.categorie_id=c.id WHERE p.id=?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { header('Location: index.php'); exit; }
$page_title = $p['nom'];
require 'includes/header.php';
?>

<div class="container">
  <div class="product-detail">
    <div>
      <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
    </div>
    <div class="product-detail-info">
      <p style="color:#888;font-size:13px;margin-bottom:8px">
        <a href="catalogue.php?cat=<?= $p['categorie_id'] ?>" style="color:var(--green)">
          ← <?= htmlspecialchars($p['cat_nom']) ?>
        </a>
      </p>
      <h1><?= htmlspecialchars($p['nom']) ?></h1>
      <p style="color:#555;line-height:1.7;margin-bottom:16px"><?= htmlspecialchars($p['description']) ?></p>
      <div class="product-detail-price"><?= $p['prix'] ?> DH</div>
      <?php if ($p['stock'] > 0): ?>
        <p style="color:var(--green);font-weight:600;margin-bottom:20px">✓ En stock (<?= $p['stock'] ?> disponibles)</p>
        <form method="POST" action="panier.php">
          <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
          <div style="display:flex;gap:12px;align-items:center;margin-bottom:20px">
            <label style="font-weight:700">Quantité :</label>
            <input type="number" name="quantite" value="1" min="1" max="<?= $p['stock'] ?>"
              style="width:70px;padding:8px;border:1.5px solid #c8e6c9;border-radius:8px">
          </div>
          <button type="submit" name="ajouter" class="btn btn-lg">🛒 Ajouter au panier</button>
        </form>
      <?php else: ?>
        <p style="color:#e53e3e;font-weight:700">Rupture de stock</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="js/main.js"></script>
