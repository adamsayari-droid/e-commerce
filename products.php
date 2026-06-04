<?php
require_once 'includes/db.php';
$pageTitle = "FashionStore - Boutique";
$currentPage = 'shop';
include 'includes/header.php';
?>

<main class="container">
    <section class="shop-hero">
        <h1>Boutique de vêtements en ligne</h1>
        <p>Découvrez les meilleurs styles pour hommes, femmes et enfants.</p>
    </section>

    <!-- Filtres catégories -->
    <div class="product-filters">
        <button class="filter-btn active" data-filter="all">Tous</button>
        <button class="filter-btn" data-filter="homme">Hommes</button>
        <button class="filter-btn" data-filter="femme">Femmes</button>
        <button class="filter-btn" data-filter="enfant">Enfants</button>
    </div>

    <!-- Liste produits -->
    <section class="product-list row g-4" id="product-list">
        <?php
        try {
            // Jointure avec la table categories pour récupérer le nom de la catégorie
            $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_special = FALSE");
            $products = $stmt->fetchAll();

            foreach ($products as $product) {
                ?>
                <article class="col-12 col-md-6 col-lg-4 product-card big" data-category="<?php echo $product['category_name']; ?>" data-product-id="<?php echo $product['id']; ?>">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?php echo $product['image_url']; ?>" class="card-img-top product-img" alt="<?php echo $product['title']; ?>">
                        <div class="card-body product-content d-flex flex-column">
                            <span class="product-tag"><?php echo strtoupper($product['category_name']); ?></span>
                            <h3 class="h6 mt-1 mb-1"><?php echo $product['title']; ?></h3>
                            <p class="price-tn mb-2" data-price="<?php echo $product['price']; ?>"><?php echo number_format($product['price'], 2, '.', ''); ?> TND</p>
                            <div class="product-footer mt-auto d-flex justify-content-between align-items-center">
                                <button class="primary-btn add-to-cart">Ajouter au panier</button>
                                <span class="qty">Qté: <span class="qty-value">0</span></span>
                            </div>
                        </div>
                    </div>
                </article>
                <?php
            }
        } catch (PDOException $e) {
            echo "<p>Erreur lors du chargement des produits.</p>";
        }
        ?>
    </section>
</main>

<?php 
include 'includes/cart.php';
include 'includes/order_modal.php';
include 'includes/footer.php'; 
?>
