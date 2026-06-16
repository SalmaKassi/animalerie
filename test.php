<?php
// Generate correct bcrypt hash for admin123
$password = 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Correct hash for 'admin123':<br>";
echo "<code>" . htmlspecialchars($hash) . "</code><br><br>";

// Test database connection and check admin user
require 'includes/db.php';

echo "<strong>Database test:</strong><br>";
try {
  $stmt = $pdo->query('SELECT COUNT(*) FROM users');
  $count = $stmt->fetchColumn();
  echo "✅ Database connected. Users in database: " . $count . "<br>";
  
  $admin = $pdo->query('SELECT id, email, rol FROM users WHERE email="admin@animalerie.ma"')->fetch();
  if ($admin) {
    echo "✅ Admin user found: " . htmlspecialchars($admin['email']) . "<br>";
  } else {
    echo "❌ Admin user NOT found<br>";
    echo "Creating admin user now...<br>";
    $pdo->prepare('INSERT INTO users (nom,prenom,email,mot_de_passe,role) VALUES (?,?,?,?,?)')
        ->execute(['Admin', 'Super', 'admin@animalerie.ma', $hash, 'admin']);
    echo "✅ Admin user created with password: admin123<br>";
  }
} catch (Exception $e) {
  echo "❌ Database error: " . htmlspecialchars($e->getMessage());
}
?>
<hr>
<p><a href="login.php">Go to Login</a></p>
