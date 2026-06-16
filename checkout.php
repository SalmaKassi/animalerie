<?php
$page_title = 'Paiement';
session_start();
require 'includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php?redirect=checkout.php'); exit; }

$panier = $_SESSION['panier'] ?? [];
if (empty($panier)) { header('Location: panier.php'); exit; }

$sous_total = 0;
foreach ($panier as $item) $sous_total += $item['prix'] * $item['quantite'];
$livraison  = $sous_total >= 500 ? 0 : 20;
$total      = $sous_total + $livraison;
$error      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom     = trim($_POST['nom_complet']);
  $tel     = trim($_POST['telephone']);
  $adresse = trim($_POST['adresse']);

  if (!$nom || !$tel || !$adresse) {
    $error = 'Veuillez remplir tous les champs.';
  } else {
    $stmt = $pdo->prepare('INSERT INTO commandes (user_id,total,livraison,nom_complet,telephone,adresse) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$_SESSION['user_id'], $total, $livraison, $nom, $tel, $adresse]);
    $commande_id = $pdo->lastInsertId();

    foreach ($panier as $pid => $item) {
      $pdo->prepare('INSERT INTO commande_items (commande_id,produit_id,quantite,prix_unitaire) VALUES (?,?,?,?)')
          ->execute([$commande_id, $pid, $item['quantite'], $item['prix']]);
    }
    $_SESSION['panier'] = [];
    header('Location: confirmation.php?id='.$commande_id); exit;
  }
}
require 'includes/header.php';
?>

<div class="container" style="padding:30px 0">
  <h1 style="color:var(--green);margin-bottom:24px">💳 Finaliser la Commande</h1>
  <div style="display:grid;grid-template-columns:1fr 380px;gap:32px">

    <div style="background:#fff;border-radius:16px;padding:32px;box-shadow:var(--shadow)">
      <h2 style="color:var(--green);margin-bottom:20px">Vos informations</h2>
      <?php if ($error): ?><div class="form-error"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="form-group">
          <label>Nom complet *</label>
          <input type="text" name="nom_complet" placeholder="Ex: Mohammed Alami" required
            value="<?= htmlspecialchars($_POST['nom_complet'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Téléphone *</label>
          <input type="tel" name="telephone" placeholder="Ex: 06XXXXXXXX" required
            value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Adresse de livraison *</label>
          <textarea name="adresse" rows="3" placeholder="Rue, quartier, ville..." required><?= htmlspecialchars($_POST['adresse'] ?? '') ?></textarea>
        </div>
        <div style="background:var(--lgold);border-radius:10px;padding:16px;margin:20px 0">
          <p style="font-weight:700;color:#a05c00;margin-bottom:4px">📞 Paiement par téléphone</p>
          <p style="font-size:13px;color:#7a4500">Après confirmation, un agent vous contactera pour finaliser le paiement.</p>
        </div>
        <button type="submit" class="btn btn-lg btn-block">✓ Confirmer la commande</button>
      </form>
    </div>

    <div style="background:#fff;border-radius:16px;padding:24px;box-shadow:var(--shadow);height:fit-content">
      <h3 style="color:var(--green);margin-bottom:16px">Récapitulatif</h3>
      <?php foreach ($panier as $item): ?>
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e8f5e9;font-size:14px">
          <span><?= htmlspecialchars($item['nom']) ?> x<?= $item['quantite'] ?></span>
          <span><?= number_format($item['prix']*$item['quantite'],2) ?> DH</span>
        </div>
      <?php endforeach; ?>
      <div class="cart-total-row" style="margin-top:8px">
        <span>Livraison</span>
        <span><?= $livraison==0 ? 'Gratuit 🎉' : $livraison.' DH' ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:20px;font-weight:900;color:var(--green);margin-top:12px">
        <span>Total</span><span><?= number_format($total,2) ?> DH</span>
      </div>
    </div>
  </div>
</div>

<script src="js/main.js"></script>
