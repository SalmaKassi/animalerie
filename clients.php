<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin();

$clients = $pdo->query(
  'SELECT u.*,
    (SELECT COUNT(*) FROM commandes c WHERE c.user_id=u.id) AS nb_commandes,
    (SELECT SUM(total) FROM commandes c WHERE c.user_id=u.id AND statut!="annulee") AS ca
   FROM users u
   WHERE u.role = "client"
   ORDER BY u.created_at DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"><head>
  <meta charset="UTF-8"><title>Admin — Clients</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <h3>🐾 Admin</h3>
    <a href="index.php">📊 Dashboard</a>
    <a href="produits.php">📦 Produits</a>
    <a href="commandes.php">🛒 Commandes</a>
    <a href="clients.php"  class="active">👥 Clients</a>
    <hr style="border-color:rgba(255,255,255,.2);margin:16px 0">
    <a href="../index.php">🏠 Voir le site</a>
    <a href="../logout.php">🚪 Logout</a>
  </aside>
  <main class="admin-content">
    <h1>👥 Clients inscrits (<?= count($clients) ?>)</h1>
    <table class="admin-table">
      <thead><tr><th>#</th><th>Nom</th><th>Email</th><th>Téléphone</th><th>Commandes</th><th>CA Total</th><th>Inscrit le</th></tr></thead>
      <tbody>
        <?php foreach ($clients as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><strong><?= htmlspecialchars($u['nom'].' '.$u['prenom']) ?></strong></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['telephone'] ?? '—') ?></td>
          <td><span class="badge badge-confirm"><?= $u['nb_commandes'] ?></span></td>
          <td><strong><?= number_format($u['ca'] ?? 0, 2) ?> DH</strong></td>
          <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</div>
<script src="../js/main.js"></script>
</body></html>
