<?php
require_once 'includes/db.php';
$pageTitle = "FashionStore - Accueil";
$currentPage = 'home';
include 'includes/header.php';
?>

    <section class="hero">
        <div class="hero-content">
            <h1>Nouvelle collection vêtements</h1>
            <p>Découvrez des pièces modernes pour homme et femme.</p>
            <a href="products.php" class=" hero-btn">Voir la boutique</a>
        </div>
    </section>

    <section class="categories">
        <h2>Catégories</h2>
        <div class="grid-3">
            <div class="card">
                <h3>Homme</h3>
                <p>Vestes, t‑shirts, pantalons.</p>
            </div>
            <div class="card">
                <h3>Femme</h3>
                <p>Robes, tops, jeans.</p>
            </div>
            <div class="card">
                <h3>Accessoires</h3>
                <p>Sacs, ceintures, casquettes.</p>
            </div>
        </div>
    </section>


<section class="special-outfits container my-5">
    <h2 class="mb-4">Tenues spéciales</h2>

    <?php
    // Récupérer les tenues spéciales depuis la base de données
    try {
        $stmt = $pdo->query("SELECT * FROM products WHERE is_special = TRUE");
        $specials = $stmt->fetchAll();

        foreach ($specials as $product) {
            // Déterminer le lien vers la page de détail
            // Pour l'instant on garde les pages spécifiques, mais on pourrait avoir une page generic product.php?id=...
            $link = ($product['category_id'] == 1) ? "costume-homme.php" : "outfit-femme.php";
            ?>
            <div class="row g-4 mt-4">
                <div class="col-12 ">
                <a href="<?php echo $link; ?>" class="special-card d-flex flex-column text-decoration-none">
                    <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['title']; ?>" class="special-img">
                    <div class="special-body">
                        <h3><?php echo $product['title']; ?></h3>
                        <p><?php echo $product['description']; ?></p>
                    </div>
                </a>
                </div>
            </div>
            <?php
        }
    } catch (PDOException $e) {
        echo "<p>Erreur lors du chargement des tenues spéciales.</p>";
    }
    ?>

</section>

<?php
include 'includes/cart.php';
include 'includes/order_modal.php';
include 'includes/footer.php';
?>
