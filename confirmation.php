<?php
$page_title = 'Commande confirmée';
session_start();
require 'includes/db.php';
$id  = (int)($_GET['id'] ?? 0);
$cmd = null;
if ($id && isset($_SESSION['user_id'])) {
  $stmt = $pdo->prepare('SELECT * FROM commandes WHERE id=? AND user_id=?');
  $stmt->execute([$id, $_SESSION['user_id']]);
  $cmd = $stmt->fetch();
}
require 'includes/header.php';
?>
<div class="container" style="text-align:center;padding:60px 0">
  <div style="font-size:60px;margin-bottom:20px">🎉</div>
  <h1 style="color:var(--green);font-size:32px">Commande confirmée !</h1>
  <p style="color:#555;font-size:17px;margin:16px 0">
    Merci pour votre commande. Numéro : <strong>#<?= $id ?></strong>
  </p>
  <p style="color:#777;font-size:15px;margin-bottom:32px">
    Un agent vous contactera au <strong><?= htmlspecialchars($cmd['telephone'] ?? '') ?></strong> pour finaliser le paiement.
  </p>
  <a href="index.php" class="btn btn-lg">Continuer mes achats</a>
</div>
<script src="js/main.js"></script>
