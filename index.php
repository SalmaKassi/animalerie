<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin();

$nb_produits  = $pdo->query('SELECT COUNT(*) FROM produits')->fetchColumn();
$nb_commandes = $pdo->query('SELECT COUNT(*) FROM commandes')->fetchColumn();
$nb_clients   = $pdo->query('SELECT COUNT(*) FROM users WHERE role="client"')->fetchColumn();
$ca_total     = $pdo->query('SELECT SUM(total) FROM commandes WHERE statut!="annulee"')->fetchColumn() ?? 0;

$last_orders = $pdo->query(
  'SELECT c.*, u.nom, u.prenom FROM commandes c
   JOIN users u ON c.user_id=u.id
   ORDER BY c.created_at DESC LIMIT 8'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"><head>
  <meta charset="UTF-8"><title>Dashboard Admin</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <h3>🐾 Admin</h3>
    <a href="index.php"     class="active">📊 Dashboard</a>
    <a href="produits.php">📦 Produits</a>
    <a href="commandes.php">🛒 Commandes</a>
    <a href="clients.php">  👥 Clients</a>
    <hr style="border-color:rgba(255,255,255,.2);margin:16px 0">
    <a href="../index.php">🏠 Voir le site</a>
    <a href="../logout.php">🚪 Logout</a>
  </aside>
  <main class="admin-content">
    <h1>📊 Dashboard</h1>
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-icon">📦</div><div class="stat-value"><?= $nb_produits ?></div><div class="stat-label">Produits</div></div>
      <div class="stat-card"><div class="stat-icon">🛒</div><div class="stat-value"><?= $nb_commandes ?></div><div class="stat-label">Commandes</div></div>
      <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-value"><?= $nb_clients ?></div><div class="stat-label">Clients</div></div>
      <div class="stat-card"><div class="stat-icon">💰</div><div class="stat-value"><?= number_format($ca_total,0) ?></div><div class="stat-label">CA Total (DH)</div></div>
    </div>

    <h2 style="margin-bottom:16px">Dernières Commandes</h2>
    <table class="admin-table">
      <thead><tr><th>#</th><th>Client</th><th>Total</th><th>Livraison</th><th>Statut</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($last_orders as $o):
          $badge = match($o['statut']) {
            'en_attente'=>'wait','confirmee'=>'confirm',
            'expediee'=>'ship','livree'=>'done',default=>'cancel'
          };
        ?>
        <tr>
          <td><strong>#<?= $o['id'] ?></strong></td>
          <td><?= htmlspecialchars($o['nom'].' '.$o['prenom']) ?></td>
          <td><?= number_format($o['total'],2) ?> DH</td>
          <td><?= $o['livraison']==0 ? '🎉 Gratuit' : $o['livraison'].' DH' ?></td>
          <td><span class="badge badge-<?= $badge ?>"><?= $o['statut'] ?></span></td>
          <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</div>
<script src="../js/main.js"></script>
</body></html>