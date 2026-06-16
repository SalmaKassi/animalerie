<?php
require 'includes/db.php';

// Generate correct hash for admin123
$hash = password_hash('admin123', PASSWORD_BCRYPT);

// Delete old admin if exists
try {
  $pdo->prepare('DELETE FROM users WHERE email=?')->execute(['admin@animalerie.ma']);
} catch (Exception $e) {}

// Create new admin
try {
  $pdo->prepare('INSERT INTO users (nom,prenom,email,mot_de_passe,role) VALUES (?,?,?,?,?)')
      ->execute(['Admin', 'Super', 'admin@animalerie.ma', $hash, 'admin']);
  
  echo '<div style="background:#d4edda;padding:20px;border-radius:5px;margin:20px;color:#155724;border:1px solid #c3e6cb">';
  echo '<h2>✅ Admin Account Created!</h2>';
  echo '<p><strong>Email:</strong> admin@animalerie.ma</p>';
  echo '<p><strong>Password:</strong> admin123</p>';
  echo '<p><a href="login.php" style="color:#155724;font-weight:bold;text-decoration:none">➜ Go to Login</a></p>';
  echo '</div>';
} catch (Exception $e) {
  echo '<div style="background:#f8d7da;padding:20px;border-radius:5px;margin:20px;color:#721c24;border:1px solid #f5c6cb">';
  echo '<h2>❌ Error: ' . htmlspecialchars($e->getMessage()) . '</h2>';
  echo '</div>';
}
?>
