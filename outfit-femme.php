<?php
require_once 'includes/db.php';
$pageTitle = "Outfit femme élégante";
$currentPage = 'shop';
include 'includes/header.php';

// Récupérer les détails du produit
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE title = ?");
    $stmt->execute(['Outfit femme élégante']);
    $product = $stmt->fetch();

    if ($product) {
        // Récupérer les tailles
        $stmtSize = $pdo->prepare("SELECT size FROM product_sizes WHERE product_id = ?");
        $stmtSize->execute([$product['id']]);
        $sizes = $stmtSize->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

    <main class="container py-5">
        <div class="row g-5">
            <!-- Galerie photos -->
            <div class="col-12 col-md-6">
                <div class="product-gallery">
                    <button class="pg-arrow pg-prev" id="pg-prev">&#10094;</button>
                    <img id="pg-main" src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['title']; ?>" class="product-img-large">
                    <button class="pg-arrow pg-next" id="pg-next">&#10095;</button>
                </div>

                <div class="product-thumbs mt-3">
                    <img src="<?php echo $product['image_url']; ?>"    class="product-thumb active" data-index="0" alt="">
                    <img src="photo/chemise.avif"  class="product-thumb"        data-index="1" alt="">
                    <img src="photo/pantalon cigarette.avif" class="product-thumb" data-index="2" alt="">
                </div>
            </div>

            <!-- Infos produit -->
            <div class="col-12 col-md-6">
                <div class="product-detail" data-product-id="<?php echo $product['id']; ?>">
                    <h1><?php echo $product['title']; ?></h1>
                    <p class="price-tn mb-2" data-price="<?php echo $product['price']; ?>"><?php echo number_format($product['price'], 2, '.', ''); ?> TND</p>
                    <p><?php echo $product['description']; ?></p>

                    <div class="mt-3">
                        <h5>Couleurs</h5>
                        <div class="d-flex gap-2">
                            <span class="color-dot" style="background:#111827;"></span>
                            <span class="color-dot" style="background:#374151;"></span>
                            <span class="color-dot" style="background:#6b7280;"></span>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h5>Tailles</h5>
                        <div class="d-flex gap-2 mt-1 ">
                            <?php foreach ($sizes as $size): ?>
                                <button class="size-btn"><?php echo $size; ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mt-4 d-flex align-items-center gap-3">
                        <button class="primary-btn add-to-cart"><i class="fa-solid fa-cart-plus me-2"></i>Ajouter au panier</button>
                        <span class="qty">Qté: <span class="qty-value">0</span></span>
                    </div>
                </div>
            </div>
        </div>
    </main>

<script>
    const mainImg   = document.getElementById('pg-main');
    const thumbs    = Array.from(document.querySelectorAll('.product-thumb'));
    const prevBtn   = document.getElementById('pg-prev');
    const nextBtn   = document.getElementById('pg-next');

    let currentIndex = 0;

    function showImage(index) {
        currentIndex = (index + thumbs.length) % thumbs.length;
        const img = thumbs[currentIndex];
        mainImg.src = img.src;
        thumbs.forEach(t => t.classList.remove('active'));
        img.classList.add('active');
    }

    thumbs.forEach((thumb, i) => {
        thumb.addEventListener('click', () => showImage(i));
    });

    prevBtn.addEventListener('click', () => showImage(currentIndex - 1));
    nextBtn.addEventListener('click', () => showImage(currentIndex + 1));
</script>

<?php
include 'includes/cart.php';
include 'includes/order_modal.php';
include 'includes/footer.php';
?>
