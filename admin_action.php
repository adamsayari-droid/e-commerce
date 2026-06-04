<?php
require_once 'includes/session.php';
requireAdmin();

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'add_product':
            $title = $_POST['title'];
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            $is_special = isset($_POST['is_special']) ? 1 : 0;
            
            $image_url = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'photo/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                $uploadFile = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                    $image_url = $uploadFile;
                } else {
                    throw new Exception('Erreur lors de l\'upload de l\'image');
                }
            } else {
                throw new Exception('Veuillez sélectionner une image');
            }
            
            $stmt = $pdo->prepare("INSERT INTO products (title, description, price, category_id, image_url, is_special) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $price, $category_id, $image_url, $is_special]);
            
            echo json_encode(['success' => true, 'message' => 'Produit ajouté avec succès']);
            break;

        case 'update_product':
            $id = $_POST['id'];
            $title = $_POST['title'];
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            
            $stmt = $pdo->prepare("UPDATE products SET title = ?, description = ?, price = ?, category_id = ? WHERE id = ?");
            $stmt->execute([$title, $description, $price, $category_id, $id]);
            echo json_encode(['success' => true, 'message' => 'Produit mis à jour']);
            break;

        case 'delete_product':
            $id = $_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Produit supprimé']);
            break;

        case 'update_user':
            $id = $_POST['id'];
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];
            $email = $_POST['email'];
            $role = $_POST['role'];
            $phone = $_POST['phone'] ?? null;
            $city = $_POST['city'] ?? null;
            
            $stmt = $pdo->prepare("UPDATE customers SET first_name = ?, last_name = ?, email = ?, role = ?, phone = ?, city = ? WHERE id = ?");
            $stmt->execute([$first_name, $last_name, $email, $role, $phone, $city, $id]);
            echo json_encode(['success' => true, 'message' => 'Utilisateur mis à jour']);
            break;

        case 'delete_user':
            $id = $_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Utilisateur supprimé']);
            break;

        case 'update_order_status':
            $id = $_POST['id'];
            $status = $_POST['status'];
            
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            echo json_encode(['success' => true, 'message' => 'Statut mis à jour']);
            break;

        case 'delete_order':
            $id = $_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Commande supprimée']);
            break;

        case 'delete_contact':
            $id = $_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Message supprimé']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Action invalide']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}
?>
