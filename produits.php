<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin();

$cats = $pdo->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$msg  = '';

if ($_POST['action'] ?? '' === 'ajouter') {
  $pdo->prepare('INSERT INTO produits (nom,description,prix,image_url,stock,categorie_id) VALUES (?,?,?,?,?,?)')
      ->execute([$_POST['nom'],$_POST['description'],(float)$_POST['prix'],$_POST['image_url'],(int)$_POST['stock'],(int)$_POST['categorie_id']]);
  $msg = 'Produit ajouté !';
}
if ($_POST['action'] ?? '' === 'modifier') {
  $pdo->prepare('UPDATE produits SET nom=?,description=?,prix=?,image_url=?,stock=?,categorie_id=? WHERE id=?')
      ->execute([$_POST['nom'],$_POST['description'],(float)$_POST['prix'],$_POST['image_url'],(int)$_POST['stock'],(int)$_POST['categorie_id'],(int)$_POST['id']]);
  $msg = 'Produit modifié !';
}
if (isset($_GET['supprimer'])) {
  $pdo->prepare('DELETE FROM produits WHERE id=?')->execute([(int)$_GET['supprimer']]);
  $msg = 'Produit supprimé.';
}

$produits = $pdo->query('SELECT p.*, c.nom AS cat FROM produits p LEFT JOIN categories c ON p.categorie_id=c.id ORDER BY p.id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"><head>
  <meta charset="UTF-8"><title>Admin — Produits</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <h3>🐾 Admin</h3>
    <a href="index.php">📊 Dashboard</a>
    <a href="produits.php"  class="active">📦 Produits</a>
    <a href="commandes.php">🛒 Commandes</a>
    <a href="clients.php">  👥 Clients</a>
    <hr style="border-color:rgba(255,255,255,.2);margin:16px 0">
<a href="../index.php">🏠 Voir le site</a>
<a href="../logout.php">🚪 Logout</a>
  </aside>
  <main class="admin-content">
    <h1>📦 Produits</h1>
    <?php if ($msg): ?><div class="form-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <button class="btn" onclick="openModal('modal-add')" style="margin-bottom:20px">+ Ajouter un produit</button>

    <table class="admin-table">
      <thead><tr><th>#</th><th>Image</th><th>Nom</th><th>Prix</th><th>Stock</th><th>Catégorie</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($produits as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><img src="<?= htmlspecialchars($p['image_url']) ?>" alt=""></td>
          <td>
            <strong><?= htmlspecialchars($p['nom']) ?></strong><br>
            <small style="color:#888"><?= mb_substr(htmlspecialchars($p['description']),0,60) ?>...</small>
          </td>
          <td><strong><?= $p['prix'] ?> DH</strong></td>
          <td><?= $p['stock'] ?></td>
          <td><?= htmlspecialchars($p['cat'] ?? '—') ?></td>
          <td>
            <button class="btn btn-blue btn-edit" style="padding:5px 12px;font-size:12px"
              data-id="<?= $p['id'] ?>"
              data-nom="<?= htmlspecialchars($p['nom']) ?>"
              data-description="<?= htmlspecialchars($p['description']) ?>"
              data-prix="<?= $p['prix'] ?>"
              data-stock="<?= $p['stock'] ?>"
              data-categorie="<?= $p['categorie_id'] ?>"
              data-image="<?= htmlspecialchars($p['image_url']) ?>">
              ✏️ Modifier
            </button>
            <a href="?supprimer=<?= $p['id'] ?>" class="btn btn-red btn-delete" style="padding:5px 12px;font-size:12px">🗑 Supprimer</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</div>

<!-- MODAL AJOUTER -->
<div class="modal-overlay" id="modal-add">
  <div class="modal">
    <h3>+ Ajouter un Produit</h3>
    <form method="POST">
      <input type="hidden" name="action" value="ajouter">
      <div class="form-group"><label>Nom *</label><input type="text" name="nom" required></div>
      <div class="form-group"><label>Description *</label><textarea name="description" rows="3" required></textarea></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="form-group"><label>Prix (DH) *</label><input type="number" name="prix" step="0.01" min="0" required></div>
        <div class="form-group"><label>Stock *</label><input type="number" name="stock" min="0" value="0" required></div>
      </div>
      <div class="form-group">
        <label>Catégorie</label>
        <select name="categorie_id">
          <option value="">— Aucune —</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>URL Image</label>
        <input type="url" name="image_url" id="image_url" placeholder="https://...">
        <img id="img-preview" src="" alt="" style="max-width:100%;margin-top:8px;border-radius:8px;display:none">
      </div>
      <div style="display:flex;gap:12px">
        <button type="submit" class="btn">Ajouter</button>
        <button type="button" class="btn btn-outline" onclick="closeModal('modal-add')">Annuler</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL MODIFIER -->
<div class="modal-overlay" id="modal-edit">
  <div class="modal">
    <h3>✏️ Modifier le Produit</h3>
    <form method="POST">
      <input type="hidden" name="action" value="modifier">
      <input type="hidden" name="id"     id="edit-id">
      <div class="form-group"><label>Nom *</label><input type="text" name="nom" id="edit-nom" required></div>
      <div class="form-group"><label>Description *</label><textarea name="description" id="edit-description" rows="3" required></textarea></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="form-group"><label>Prix (DH) *</label><input type="number" name="prix" id="edit-prix" step="0.01" min="0" required></div>
        <div class="form-group"><label>Stock *</label><input type="number" name="stock" id="edit-stock" min="0" required></div>
      </div>
      <div class="form-group">
        <label>Catégorie</label>
        <select name="categorie_id" id="edit-categorie">
          <option value="">— Aucune —</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>URL Image</label>
        <input type="url" name="image_url" id="edit-image">
        <img id="edit-img-preview" src="" alt="" style="max-width:100%;margin-top:8px;border-radius:8px;display:none">
      </div>
      <div style="display:flex;gap:12px">
        <button type="submit" class="btn">Enregistrer</button>
        <button type="button" class="btn btn-outline" onclick="closeModal('modal-edit')">Annuler</button>
      </div>
    </form>
  </div>
</div>

<script src="../js/main.js"></script>
</body></html>