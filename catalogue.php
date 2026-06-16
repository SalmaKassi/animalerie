<?php
require 'includes/db.php';
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$cats   = $pdo->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$cat    = null;
if ($cat_id > 0) {
  $stmt = $pdo->prepare('SELECT * FROM categories WHERE id=?');
  $stmt->execute([$cat_id]);
  $cat = $stmt->fetch();
}
if ($cat_id > 0) {
  $stmt = $pdo->prepare('SELECT * FROM produits WHERE categorie_id=? ORDER BY id DESC');
  $stmt->execute([$cat_id]);
} else {
  $stmt = $pdo->query('SELECT * FROM produits ORDER BY id DESC');
}
$produits   = $stmt->fetchAll();
$page_title = $cat ? $cat['nom'] : 'Catalogue';
require 'includes/header.php';
?>

<div class="container" style="padding-top:30px">
  <h1 style="color:var(--green);margin-bottom:20px">
    <?= $cat ? htmlspecialchars($cat['nom']) : 'Tous les produits' ?>
    <span style="font-size:16px;color:#888;font-weight:400">(<?= count($produits) ?> articles)</span>
  </h1>

  <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:24px">
    <a href="catalogue.php" class="btn <?= !$cat_id ? '' : 'btn-outline' ?>">Tous</a>
    <?php foreach ($cats as $c): ?>
      <a href="catalogue.php?cat=<?= $c['id'] ?>" class="btn <?= $c['id']==$cat_id ? '' : 'btn-outline' ?>">
        <?= htmlspecialchars($c['nom']) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="grid-4">
    <?php foreach ($produits as $p): ?>
      <div class="product-card">
        <a href="produit.php?id=<?= $p['id'] ?>">
          <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
        </a>
        <div class="product-card-body">
          <div class="product-card-title"><?= htmlspecialchars($p['nom']) ?></div>
          <div class="product-card-desc"><?= htmlspecialchars($p['description']) ?></div>
          <div class="product-card-footer">
            <span class="product-price"><?= $p['prix'] ?> DH</span>
            <form method="POST" action="panier.php">
              <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
              <input type="hidden" name="quantite"   value="1">
              <button type="submit" name="ajouter" class="btn">+ Panier</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script src="js/main.js"></script>
