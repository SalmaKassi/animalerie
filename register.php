<?php
$page_title = 'Inscription';
session_start();
require 'includes/db.php';
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom    = trim($_POST['nom']);
  $prenom = trim($_POST['prenom']);
  $email  = trim($_POST['email']);
  $pass   = $_POST['mot_de_passe'];
  $pass2  = $_POST['confirm'];
  $tel    = trim($_POST['telephone']);

  if (!$nom || !$prenom || !$email || !$pass) {
    $error = 'Tous les champs sont obligatoires.';
  } elseif ($pass !== $pass2) {
    $error = 'Les mots de passe ne correspondent pas.';
  } elseif (strlen($pass) < 6) {
    $error = 'Mot de passe minimum 6 caractères.';
  } else {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      $error = 'Cet email est déjà utilisé.';
    } else {
      $hash = password_hash($pass, PASSWORD_BCRYPT);
      $pdo->prepare('INSERT INTO users (nom,prenom,email,mot_de_passe,telephone) VALUES (?,?,?,?,?)')
          ->execute([$nom, $prenom, $email, $hash, $tel]);
      header('Location: login.php?registered=1'); exit;
    }
  }
}
require 'includes/header.php';
?>

<div class="form-box">
  <h2>Créer un compte</h2>
  <?php if ($error): ?><div class="form-error"><?= $error ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Nom *</label>
      <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required></div>
    <div class="form-group"><label>Prénom *</label>
      <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required></div>
    <div class="form-group"><label>Email *</label>
      <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></div>
    <div class="form-group"><label>Téléphone</label>
      <input type="tel" name="telephone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>"></div>
    <div class="form-group"><label>Mot de passe *</label>
      <input type="password" name="mot_de_passe" required></div>
    <div class="form-group"><label>Confirmer *</label>
      <input type="password" name="confirm" required></div>
    <button type="submit" class="btn btn-lg btn-block">Créer mon compte</button>
    <p style="text-align:center;margin-top:16px;font-size:14px;color:#555">
      Déjà inscrit ? <a href="login.php" style="color:var(--green);font-weight:700">Connexion</a>
    </p>
  </form>
</div>
<script src="js/main.js"></script>
