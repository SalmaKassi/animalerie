<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin();

if ($_POST['action'] ?? '' === 'statut') {
  $statuts = ['en_attente','confirmee','expediee','livree','annulee'];
  if (in_array($_POST['statut'], $statuts))
    $pdo->prepare('UPDATE commandes SET statut=? WHERE id=?')
        ->execute([$_POST['statut'], (int)$_POST['commande_id']]);
  header('Location: commandes.php'); exit;
}

$commandes = $pdo->query(
  'SELECT c.*, u.nom, u.prenom, u.email FROM commandes c
   JOIN users u ON c.user_id=u.id
   ORDER BY c.created_at DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"><head>
  <meta charset="UTF-8"><title>Admin — Commandes</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <h3>🐾 Admin</h3>
    <a href="index.php">📊 Dashboard</a>
    <a href="produits.php">📦 Produits</a>
    <a href="commandes.php" class="active">🛒 Commandes</a>
    <a href="clients.php">  👥 Clients</a>
    <hr style="border-color:rgba(255,255,255,.2);margin:16px 0">
    <a href="../index.php">🏠 Voir le site</a>
    <a href="../logout.php">🚪 Logout</a>
  </aside>
  <main class="admin-content">
    <h1>🛒 Commandes (<?= count($commandes) ?>)</h1>
    <table class="admin-table">
      <thead><tr><th>#</th><th>Client</th><th>Contact</th><th>Total</th><th>Livraison</th><th>Statut</th><th>Date</th><th>Changer statut</th></tr></thead>
      <tbody>
        <?php foreach ($commandes as $o):
          $badge = match($o['statut']) {
            'en_attente'=>'wait','confirmee'=>'confirm',
            'expediee'=>'ship','livree'=>'done',default=>'cancel'
          };
        ?>
        <tr>
          <td><strong>#<?= $o['id'] ?></strong></td>
          <td><?= htmlspecialchars($o['nom'].' '.$o['prenom']) ?><br><small style="color:#888"><?= htmlspecialchars($o['email']) ?></small></td>
          <td><?= htmlspecialchars($o['nom_complet']) ?><br><small>📞 <?= htmlspecialchars($o['telephone']) ?></small><br><small>📍 <?= htmlspecialchars($o['adresse']) ?></small></td>
          <td><strong><?= number_format($o['total'],2) ?> DH</strong></td>
          <td><?= $o['livraison']==0 ? '🎉 Gratuit' : $o['livraison'].' DH' ?></td>
          <td><span class="badge badge-<?= $badge ?>"><?= $o['statut'] ?></span></td>
          <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
          <td>
            <form method="POST" style="display:flex;gap:6px">
              <input type="hidden" name="action"      value="statut">
              <input type="hidden" name="commande_id" value="<?= $o['id'] ?>">
              <select name="statut" style="padding:4px 8px;border:1.5px solid #c8e6c9;border-radius:8px;font-size:13px">
                <?php foreach(['en_attente','confirmee','expediee','livree','annulee'] as $s): ?>
                  <option value="<?= $s ?>" <?= $s==$o['statut']?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn" style="padding:5px 10px;font-size:12px">OK</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</div>
<script src="../js/main.js"></script>
</body></html>