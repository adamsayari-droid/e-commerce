-- Création de la base de données
CREATE DATABASE IF NOT EXISTS fashionstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fashionstore;

-- Supprimer les tables si elles existent (pour repartir de zéro sans erreur)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS product_sizes;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS contacts;
SET FOREIGN_KEY_CHECKS = 1;

-- Table des catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

-- Table des produits
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    is_special BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Table des tailles par produit
CREATE TABLE IF NOT EXISTS product_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    size VARCHAR(10) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Table des clients
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE INDEX idx_customers_email (email)
);

-- Table des contacts (formulaire de contact)
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    rating TINYINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des commandes
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('en_attente', 'confirmee', 'expediee', 'livree', 'annulee') DEFAULT 'en_attente',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- Table des détails de commande (liaison produits/commandes)
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL, -- Prix au moment de la commande
    size VARCHAR(10),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Insertion des catégories
INSERT INTO categories (name) VALUES ('homme'), ('femme'), ('enfant');

-- Insertion des produits (Boutique)
INSERT INTO products (category_id, title, description, price, image_url) VALUES
-- HOMME (Category 1)
(1, 'T-shirt basique', 'T-shirt basique homme en coton.', 35.00, 'photo/T-shirt basique.jpg'),
(1, 'Chemise élégante', 'Chemise élégante homme pour occasions.', 79.90, 'photo/chemise1.jpg'),
(1, 'Jean slim', 'Jean slim homme bleu classique.', 99.00, 'photo/jean slim.jpg'),
(1, 'Pantalon chino', 'Pantalon chino élégant pour homme.', 89.00, 'photo/Pantalon-chino.jfif'),
(1, 'Veste casual', 'Veste décontractée pour homme.', 130.00, 'photo/Veste casual 2.jpeg'),
(1, 'Sweat à capuche', 'Sweat à capuche confortable et chaud.', 110.00, 'photo/capuche.jpg'),
-- FEMME (Category 2)
(2, 'Robe d’été', 'Robe d’été légère pour femme.', 89.90, 'photo/robe.jpg'),
(2, 'Veste en jean', 'Veste en jean classique femme.', 120.00, 'photo/veste2.jpg'),
(2, 'Pantalon tailleur', 'Pantalon tailleur élégant pour femme.', 140.00, 'photo/pantalon.avif'),
(2, 'Blouse satin', 'Blouse en satin élégante pour femme.', 75.00, 'photo/Blouse satin 2.jpg'),
(2, 'Cardigan long', 'Cardigan long pour femme, style décontracté.', 99.00, 'photo/Cardigan long.jpg'),
(2, 'Manteau en laine', 'Manteau en laine chaud pour l''hiver.', 199.00, 'photo/Manteau laine.jpg'),
-- ENFANT (Category 3)
(3 , 'T-shirt enfant', 'T-shirt enfant en coton.', 25.00, 'photo/T-shirt-enfant.webp'),
(3, 'Jogging enfant', 'Pantalon de jogging confortable.', 45.00, 'photo/Jogging enfant.jpg'),
(3, 'Pull chaud', 'Pull chaud pour enfant.', 55.00, 'photo/Pull enfant.jpg'),
(3, 'Veste légère', 'Petite veste stylée pour enfant.', 60.00, 'photo/Veste enfant.webp'),
(3, 'Short estival', 'Short léger pour l''été.', 40.00, 'photo/Short enfant.webp'),
(3, 'Pyjama coton', 'Pyjama doux pour la nuit.', 50.00, 'photo/Pyjama enfant.webp');

-- Insertion des produits spéciaux
INSERT INTO products (category_id, title, description, price, image_url, is_special) VALUES
(1, 'Costume homme classique', 'Costume 3 pièces (veste, pantalon, gilet) en tissu respirant.', 349.00, 'photo/costume1.jpg', TRUE),
(2, 'Outfit femme élégante', 'Tenue 3 pièces pour femme, tissu léger et confortable.', 279.00, 'photo/outfit.jpg', TRUE);

-- Insertion des tailles pour les produits spéciaux
-- Costume Homme (ID 19 si insertion dans l'ordre)
INSERT INTO product_sizes (product_id, size) VALUES (19, '46'), (19, '48'), (19, '50'), (19, '52');
-- Outfit Femme (ID 20 si insertion dans l'ordre)
INSERT INTO product_sizes (product_id, size) VALUES (20, '46'), (20, '48'), (20, '50'), (20, '52');
