<?php
session_start();
require 'includes/db.php';

echo "<h2>🔍 Diagnostic Complet</h2>";

// 1. Check database connection
echo "<h3>1️⃣ Connexion Base de Données</h3>";
try {
  $pdo->query('SELECT 1');
  echo "✅ Connexion OK<br>";
} catch (Exception $e) {
  echo "❌ Erreur: " . htmlspecialchars($e->getMessage()) . "<br>";
  exit;
}

// 2. Check if tables exist
echo "<h3>2️⃣ Vérification des Tables</h3>";
$tables = ['users', 'categories', 'produits', 'commandes', 'commande_items'];
foreach ($tables as $table) {
  $result = $pdo->query("SHOW TABLES LIKE '$table'")->fetch();
  echo ($result ? "✅" : "❌") . " Table: $table<br>";
}

// 3. Check users in database
echo "<h3>3️⃣ Utilisateurs en Base</h3>";
$users = $pdo->query('SELECT id, email, role FROM users')->fetchAll();
if (count($users) > 0) {
  echo "Utilisateurs trouvés: " . count($users) . "<br>";
  foreach ($users as $u) {
    echo "  - " . htmlspecialchars($u['email']) . " (role: " . htmlspecialchars($u['role']) . ")<br>";
  }
} else {
  echo "❌ Aucun utilisateur en base<br>";
}

// 4. Create admin if needed
echo "<h3>4️⃣ Création Admin</h3>";
$hash = password_hash('admin123', PASSWORD_BCRYPT);
echo "Hash générée pour 'admin123':<br>";
echo "<code>" . $hash . "</code><br><br>";

try {
  $pdo->prepare('DELETE FROM users WHERE email=?')->execute(['admin@animalerie.ma']);
  echo "🧹 Admin ancien supprimé<br>";
} catch (Exception $e) {}

try {
  $pdo->prepare('INSERT INTO users (nom,prenom,email,mot_de_passe,role) VALUES (?,?,?,?,?)')
      ->execute(['Admin', 'Super', 'admin@animalerie.ma', $hash, 'admin']);
  echo "✅ Admin créé avec:<br>";
  echo "  📧 Email: <strong>admin@animalerie.ma</strong><br>";
  echo "  🔑 Password: <strong>admin123</strong><br>";
} catch (Exception $e) {
  echo "❌ Erreur création admin: " . htmlspecialchars($e->getMessage()) . "<br>";
}

// 5. Verify login works
echo "<h3>5️⃣ Test Login</h3>";
$stmt = $pdo->prepare('SELECT * FROM users WHERE email=?');
$stmt->execute(['admin@animalerie.ma']);
$user = $stmt->fetch();

if ($user) {
  $verify = password_verify('admin123', $user['mot_de_passe']);
  echo ($verify ? "✅" : "❌") . " Vérification mot de passe: " . ($verify ? "OK" : "ÉCHOUÉ") . "<br>";
  echo "  Hash en base: " . substr($user['mot_de_passe'], 0, 20) . "...<br>";
  echo "  Role en base: " . htmlspecialchars($user['role']) . "<br>";
} else {
  echo "❌ Utilisateur admin non trouvé<br>";
}

echo "<hr>";
echo "<p><a href='login.php'>➜ Aller au login et essayer</a></p>";
?>
