-- ================================================
-- CRÉATION BASE ANIMALERIE
-- ================================================
CREATE DATABASE IF NOT EXISTS animalerie_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE animalerie_db;

-- ── Table users ──────────────────────────────────
CREATE TABLE users (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  nom          VARCHAR(100) NOT NULL,
  prenom       VARCHAR(100) NOT NULL,
  email        VARCHAR(150) UNIQUE NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  telephone    VARCHAR(20),
  adresse      TEXT,
  role         ENUM('client','admin') DEFAULT 'client',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Table categories ─────────────────────────────
CREATE TABLE categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nom         VARCHAR(100) NOT NULL,
  description TEXT,
  image_url   VARCHAR(255)
);

-- ── Table produits ───────────────────────────────
CREATE TABLE produits (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  nom          VARCHAR(150) NOT NULL,
  description  TEXT NOT NULL,
  prix         DECIMAL(10,2) NOT NULL,
  image_url    VARCHAR(255),
  stock        INT DEFAULT 0,
  categorie_id INT,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ── Table commandes ──────────────────────────────
CREATE TABLE commandes (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  user_id          INT NOT NULL,
  total            DECIMAL(10,2) NOT NULL,
  livraison        DECIMAL(10,2) DEFAULT 20.00,
  statut           ENUM('en_attente','confirmee','expediee','livree','annulee') DEFAULT 'en_attente',
  methode_paiement VARCHAR(50) DEFAULT 'telephone',
  nom_complet      VARCHAR(200),
  telephone        VARCHAR(20),
  adresse          TEXT,
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ── Table commande_items ─────────────────────────
CREATE TABLE commande_items (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  commande_id   INT NOT NULL,
  produit_id    INT NOT NULL,
  quantite      INT NOT NULL,
  prix_unitaire DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
  FOREIGN KEY (produit_id)  REFERENCES produits(id)
);

-- ── Admin par défaut (mot de passe: admin123) ────
INSERT INTO users (nom,prenom,email,mot_de_passe,role) VALUES
('Admin','Super','admin@animalerie.ma',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin');

-- ── Catégories ───────────────────────────────────
INSERT INTO categories (nom, description, image_url) VALUES
('Chiens',  'Tout pour vos chiens',  'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600'),
('Chats',   'Tout pour vos chats',   'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=600'),
('Oiseaux', 'Cages et accessoires',  'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=600'),
('Poissons','Aquariums et déco',     'https://images.unsplash.com/photo-1524704654690-b56c05c78a00?w=600'),
('Rongeurs','Hamsters, lapins...',   'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=600');

-- ── Produits exemple ─────────────────────────────
INSERT INTO produits (nom,description,prix,image_url,stock,categorie_id) VALUES
('Royal Canin Chien 4kg','Nourriture premium pour chiens adultes. Riche en protéines.',189.00,'https://images.unsplash.com/photo-1568640347023-a616a30bc3bd?w=500',50,1),
('Collier Anti-Puces Chien','Collier protection 8 mois. Efficace contre puces et tiques.',95.00,'https://images.unsplash.com/photo-1601758125946-6ec2ef64daf8?w=500',30,1),
('Whiskas Chat Adulte 3kg','Nourriture délicieuse pour chats adultes. Saveur poulet.',120.00,'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=500',40,2),
('Litière Chat Premium 10L','Litière agglomérante parfumée. Neutralise les odeurs 30 jours.',75.00,'https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=500',25,2),
('Cage Oiseau Moderne','Cage design pour perruches et canaris. Inclut mangeoire.',350.00,'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=500',15,3),
('Aquarium 60 Litres','Aquarium décoratif avec filtre intégré et éclairage LED.',650.00,'https://images.unsplash.com/photo-1524704654690-b56c05c78a00?w=500',10,4),
('Hamster Ball 25cm','Boule de jeu transparente pour hamsters et petits rongeurs.',45.00,'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=500',20,5),
('Laisse Chien Extensible 5m','Laisse rétractable jusqu à 5 mètres. Poignée ergonomique.',130.00,'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=500',35,1);
