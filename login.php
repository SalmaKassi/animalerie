<?php
$page_title = 'Connexion';
session_start();
require 'includes/db.php';
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $pass  = $_POST['mot_de_passe'];
  $stmt  = $pdo->prepare('SELECT * FROM users WHERE email=?');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if ($user && password_verify($pass, $user['mot_de_passe'])) {
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_nom']  = $user['nom'];
    $_SESSION['user_role'] = $user['role'];
    $redirect = $_GET['redirect'] ?? null;
    if ($user['role'] === 'admin') header('Location: admin/index.php');
    elseif ($redirect)            header('Location: ' . $redirect);
    else                          header('Location: index.php');
    exit;
  }
  $error = 'Email ou mot de passe incorrect.';
}
require 'includes/header.php';
?>

<div class="form-box">
  <h2>Connexion</h2>
  <?php if (isset($_GET['registered'])): ?>
    <div class="form-success">Compte créé ! Vous pouvez vous connecter.</div>
  <?php endif; ?>
  <?php if ($error): ?><div class="form-error"><?= $error ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Email *</label>
      <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus></div>
    <div class="form-group"><label>Mot de passe *</label>
      <input type="password" name="mot_de_passe" required></div>
    <button type="submit" class="btn btn-lg btn-block">Se connecter</button>
    <p style="text-align:center;margin-top:16px;font-size:14px;color:#555">
      Pas encore inscrit ? <a href="register.php" style="color:var(--green);font-weight:700">Créer un compte</a>
    </p>
  </form>
</div>
<script src="js/main.js"></script>
