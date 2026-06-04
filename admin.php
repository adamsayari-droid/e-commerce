<?php
$pageTitle = 'Administration - FashionStore';
$currentPage = 'admin';

require_once 'includes/session.php';
requireAdmin();

$users = $pdo->query("SELECT * FROM customers ORDER BY created_at DESC")->fetchAll();
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$ordersStmt = $pdo->query("
    SELECT o.*, c.first_name, c.last_name, c.email
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    ORDER BY o.created_at DESC
");
$orders = $ordersStmt->fetchAll();

$orderItems = [];
foreach ($orders as $order) {
    $stmt = $pdo->prepare("
        SELECT oi.*, p.title as product_title, p.image_url
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$order['id']]);
    $orderItems[$order['id']] = $stmt->fetchAll();
}

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<main class="admin-page">
    <div class="container">
        <div class="admin-header">
            <h1><i class="fas fa-cog"></i> Tableau de bord Administration</h1>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-home"></i> Retour à l'accueil</a>
        </div>

        <ul class="nav nav-tabs admin-tabs" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">
                    <i class="fas fa-tshirt"></i> Produits (<?php echo count($products); ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">
                    <i class="fas fa-users"></i> Utilisateurs (<?php echo count($users); ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                    <i class="fas fa-shopping-cart"></i> Commandes (<?php echo count($orders); ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="contacts-tab" data-bs-toggle="tab" data-bs-target="#contacts" type="button" role="tab">
                    <i class="fas fa-envelope"></i> Messages (<?php echo count($contacts); ?>)
                </button>
            </li>
        </ul>

        <div class="tab-content admin-tab-content" id="adminTabsContent">
            
            <!-- PRODUITS -->
            <div class="tab-pane fade show active" id="products" role="tabpanel">
                
                <!-- Tableau des produits -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Photo</th>
                                <th>Titre</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Spécial</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                            <tr data-product-id="<?php echo $product['id']; ?>">
                                <td><?php echo $product['id']; ?></td>
                                <td><img src="<?php echo htmlspecialchars($product['image_url']); ?>" style="width: 60px; height: 60px; object-fit: cover;" alt=""></td>
                                <td><input type="text" class="form-control product-title" value="<?php echo htmlspecialchars($product['title']); ?>"></td>
                                <td>
                                    <select class="form-select product-category">
                                        <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td><input type="number" step="0.01" class="form-control product-price" value="<?php echo $product['price']; ?>"></td>
                                <td>
                                    <input type="checkbox" class="form-check-input product-special" <?php echo $product['is_special'] ? 'checked' : ''; ?>>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success save-product"><i class="fas fa-save"></i></button>
                                    <button class="btn btn-sm btn-danger delete-product"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Formulaire d'ajout de produit -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-plus"></i> Ajouter un nouveau produit</h5>
                    </div>
                    <div class="card-body">
                        <form id="add-product-form" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Titre *</label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Catégorie *</label>
                                    <select class="form-select" name="category_id" required>
                                        <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Prix (TND) *</label>
                                    <input type="number" step="0.01" class="form-control" name="price" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Image *</label>
                                    <input type="file" class="form-control" name="image" accept="image/*" required>
                                </div>
                                <div class="col-md-4 mb-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_special" id="is_special">
                                        <label class="form-check-label" for="is_special">Produit spécial</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter le produit</button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- UTILISATEURS -->
            <div class="tab-pane fade" id="users" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Prénom</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Téléphone</th>
                                <th>Ville</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr data-user-id="<?php echo $user['id']; ?>">
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td><input type="text" class="form-control user-firstname" value="<?php echo htmlspecialchars($user['first_name']); ?>"></td>
                                <td><input type="text" class="form-control user-lastname" value="<?php echo htmlspecialchars($user['last_name']); ?>"></td>
                                <td><input type="email" class="form-control user-email" value="<?php echo htmlspecialchars($user['email']); ?>"></td>
                                <td>
                                    <select class="form-select user-role">
                                        <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                                        <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                </td>
                                <td><input type="text" class="form-control user-phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"></td>
                                <td><input type="text" class="form-control user-city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>"></td>
                                <td>
                                    <button class="btn btn-sm btn-success save-user"><i class="fas fa-save"></i></button>
                                    <button class="btn btn-sm btn-danger delete-user"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- COMMANDES -->
            <div class="tab-pane fade" id="orders" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Email</th>
                                <th>Articles</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr data-order-id="<?php echo $order['id']; ?>">
                                <td>#<?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($order['email']); ?></td>
                                <td>
                                    <?php 
                                    $items = $orderItems[$order['id']] ?? [];
                                    if (!empty($items)) {
                                        echo '<ul class="mb-0 ps-3" style="font-size: 0.85rem;">';
                                        foreach ($items as $item) {
                                            $productTitle = $item['product_title'] ?? 'Article inconnu';
                                            $productId = $item['product_id'] ? ' (ID: ' . $item['product_id'] . ')' : '';
                                            $size = $item['size'] ? ' - Taille: ' . $item['size'] : '';
                                            echo '<li>' . htmlspecialchars($productTitle) . $productId . ' × ' . $item['quantity'] . $size . '</li>';
                                        }
                                        echo '</ul>';
                                    } else {
                                        echo '<span class="text-muted">Aucun article</span>';
                                    }
                                    ?>
                                </td>
                                <td><strong><?php echo number_format($order['total_price'], 2); ?> TND</strong></td>
                                <td>
                                    <select class="form-select order-status">
                                        <?php 
                                        $statuses = ['en_attente', 'confirmee', 'expediee', 'livree', 'annulee'];
                                        $statusLabels = [
                                            'en_attente' => 'En attente',
                                            'confirmee' => 'Confirmée',
                                            'expediee' => 'Expédiée',
                                            'livree' => 'Livrée',
                                            'annulee' => 'Annulée'
                                        ];
                                        foreach ($statuses as $s): ?>
                                        <option value="<?php echo $s; ?>" <?php echo $order['status'] === $s ? 'selected' : ''; ?>>
                                            <?php echo $statusLabels[$s]; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success save-order-status"><i class="fas fa-save"></i></button>
                                    <button class="btn btn-sm btn-danger delete-order"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CONTACTS -->
            <div class="tab-pane fade" id="contacts" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Sujet</th>
                                <th>Message</th>
                                <th>Note</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contacts as $contact): ?>
                            <tr data-contact-id="<?php echo $contact['id']; ?>">
                                <td><?php echo htmlspecialchars($contact['id']); ?></td>
                                <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                <td><?php echo htmlspecialchars($contact['subject'] ?? '-'); ?></td>
                                <td class="text-truncate" style="max-width: 300px;" title="<?php echo htmlspecialchars($contact['message']); ?>">
                                    <?php echo htmlspecialchars(substr($contact['message'], 0, 100)) . (strlen($contact['message']) > 100 ? '...' : ''); ?>
                                </td>
                                <td>
                                    <?php if ($contact['rating']): ?>
                                        <div class="rating-display">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $contact['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-danger delete-contact"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    function handleAction(action, data, isFormData = false) {
        const options = {
            method: 'POST',
            body: isFormData ? data : new URLSearchParams({ action, ...data })
        };
        
        if (!isFormData) {
            options.headers = { 'Content-Type': 'application/x-www-form-urlencoded' };
        }
        
        return fetch('admin_action.php', options)
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert(result.message);
                location.reload();
            } else {
                alert('Erreur: ' + result.message);
            }
        })
        .catch(error => alert('Erreur: ' + error));
    }

    // Ajouter un produit
    const addProductForm = document.getElementById('add-product-form');
    if (addProductForm) {
        addProductForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'add_product');
            
            handleAction('add_product', formData, true);
        });
    }

    // Produits
    document.querySelectorAll('.save-product').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const id = row.dataset.productId;
            const title = row.querySelector('.product-title').value;
            const price = row.querySelector('.product-price').value;
            const category_id = row.querySelector('.product-category').value;
            
            handleAction('update_product', { id, title, description: '', price, category_id });
        });
    });

    document.querySelectorAll('.delete-product').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')) {
                const id = this.closest('tr').dataset.productId;
                handleAction('delete_product', { id });
            }
        });
    });

    // Utilisateurs
    document.querySelectorAll('.save-user').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const id = row.dataset.userId;
            const first_name = row.querySelector('.user-firstname').value;
            const last_name = row.querySelector('.user-lastname').value;
            const email = row.querySelector('.user-email').value;
            const role = row.querySelector('.user-role').value;
            const phone = row.querySelector('.user-phone').value;
            const city = row.querySelector('.user-city').value;
            
            handleAction('update_user', { id, first_name, last_name, email, role, phone, city });
        });
    });

    document.querySelectorAll('.delete-user').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')) {
                const id = this.closest('tr').dataset.userId;
                handleAction('delete_user', { id });
            }
        });
    });

    // Commandes
    document.querySelectorAll('.save-order-status').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const id = row.dataset.orderId;
            const status = row.querySelector('.order-status').value;
            handleAction('update_order_status', { id, status });
        });
    });

    document.querySelectorAll('.delete-order').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')) {
                const id = this.closest('tr').dataset.orderId;
                handleAction('delete_order', { id });
            }
        });
    });

    // Contacts
    document.querySelectorAll('.delete-contact').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce message ?')) {
                const id = this.closest('tr').dataset.contactId;
                handleAction('delete_contact', { id });
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
