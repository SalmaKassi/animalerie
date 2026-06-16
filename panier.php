<?php
$page_title = 'Mon Panier';
session_start();
require 'includes/db.php';

// Ajouter au panier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
  $pid = (int)$_POST['produit_id'];
  $qty = max(1,(int)($_POST['quantite'] ?? 1));
  $stmt = $pdo->prepare('SELECT * FROM produits WHERE id=?');
  $stmt->execute([$pid]);
  $prod = $stmt->fetch();
  if ($prod) {
    if (isset($_SESSION['panier'][$pid]))
      $_SESSION['panier'][$pid]['quantite'] += $qty;
    else
      $_SESSION['panier'][$pid] = [
        'nom'       => $prod['nom'],
        'prix'      => $prod['prix'],
        'image_url' => $prod['image_url'],
        'quantite'  => $qty
      ];
  }
  header('Location: panier.php'); exit;
}

// Supprimer
if (isset($_GET['supprimer'])) {
  unset($_SESSION['panier'][(int)$_GET['supprimer']]);
  header('Location: panier.php'); exit;
}

// Vider
if (isset($_GET['vider'])) {
  $_SESSION['panier'] = [];
  header('Location: panier.php'); exit;
}

// Modifier quantité
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_qty'])) {
  $pid = (int)$_POST['produit_id'];
  $qty = (int)$_POST['quantite'];
  if ($qty <= 0) unset($_SESSION['panier'][$pid]);
  else $_SESSION['panier'][$pid]['quantite'] = $qty;
  header('Location: panier.php'); exit;
}

$panier     = $_SESSION['panier'] ?? [];
$sous_total = 0;
foreach ($panier as $item) $sous_total += $item['prix'] * $item['quantite'];
$livraison  = $sous_total >= 500 ? 0 : ($sous_total > 0 ? 20 : 0);
$total      = $sous_total + $livraison;

require 'includes/header.php';
?>

<div class="container" style="padding:30px 0">
  <h1 style="color:var(--green);margin-bottom:24px">🛒 Mon Panier</h1>

  <?php if (empty($panier)): ?>
    <div style="text-align:center;padding:60px 0">
      <p style="font-size:20px;color:#888">Votre panier est vide</p>
      <a href="index.php" class="btn btn-lg" style="margin-top:16px">Continuer mes achats</a>
    </div>
  <?php else: ?>

    <table class="cart-table">
      <thead>
        <tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Sous-total</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($panier as $pid => $item): ?>
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:12px">
                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="">
                <span style="font-weight:600"><?= htmlspecialchars($item['nom']) ?></span>
              </div>
            </td>
            <td><?= number_format($item['prix'],2) ?> DH</td>
            <td>
              <form method="POST" style="display:inline">
                <input type="hidden" name="produit_id" value="<?= $pid ?>">
                <div class="qty-control">
                  <button type="submit" name="update_qty"
                    onclick="this.form.quantite.value=Math.max(0,parseInt(this.form.quantite.value)-1)">−</button>
                  <input type="number" name="quantite" value="<?= $item['quantite'] ?>" min="0"
                    style="width:50px;text-align:center;border:1.5px solid #c8e6c9;border-radius:8px;padding:4px">
                  <button type="submit" name="update_qty"
                    onclick="this.form.quantite.value=parseInt(this.form.quantite.value)+1">+</button>
                </div>
              </form>
            </td>
            <td style="font-weight:700;color:var(--gold)"><?= number_format($item['prix']*$item['quantite'],2) ?> DH</td>
            <td>
              <a href="panier.php?supprimer=<?= $pid ?>" class="btn btn-red btn-delete"
                 style="padding:5px 12px;font-size:13px">✕</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="cart-total-box">
      <div class="cart-total-row">
        <span>Sous-total</span>
        <span id="sous-total-val" data-value="<?= $sous_total ?>"><?= number_format($sous_total,2) ?> DH</span>
      </div>
      <div class="cart-total-row">
        <span>Livraison</span>
        <span><?= $livraison==0 ? 'Gratuit 🎉' : $livraison.' DH' ?></span>
      </div>
      <div id="livraison-msg"></div>
      <div class="cart-total-row cart-total-final" style="margin-top:8px;border:none">
        <span>Total</span>
        <span><?= number_format($total,2) ?> DH</span>
      </div>
      <a href="checkout.php" class="btn btn-lg btn-block" style="margin-top:16px">💳 Procéder au paiement</a>
      <a href="panier.php?vider=1" style="display:block;text-align:center;margin-top:12px;color:#888;font-size:13px"
         onclick="return confirm('Vider le panier ?')">Vider le panier</a>
    </div>

  <?php endif; ?>
</div>

<script src="js/main.js"></script>
