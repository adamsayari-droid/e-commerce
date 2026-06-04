<?php
header('Content-Type: application/json');
require_once 'includes/session.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté pour passer une commande.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $firstName = trim($data['firstName'] ?? '');
    $lastName = trim($data['lastName'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $email = trim($data['email'] ?? '');
    $address = trim($data['address'] ?? '');
    $note = trim($data['note'] ?? '');
    $cart = $data['cart'] ?? [];

    if (empty($firstName) || empty($lastName) || empty($phone) || empty($email) || empty($address)) {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs obligatoires.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Adresse email invalide.']);
        exit;
    }

    if (empty($cart)) {
        echo json_encode(['success' => false, 'message' => 'Votre panier est vide.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $customerId = $_SESSION['user_id'];
        
        $updateStmt = $pdo->prepare("UPDATE customers SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
        $updateStmt->execute([$firstName, $lastName, $email, $phone, $address, $customerId]);

        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['qty'];
        }

        $orderStmt = $pdo->prepare("INSERT INTO orders (customer_id, total_price, status, note) VALUES (?, ?, 'en_attente', ?)");
        $orderStmt->execute([$customerId, $totalPrice, $note]);
        $orderId = $pdo->lastInsertId();

        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, size) VALUES (?, ?, ?, ?, ?)");

        $itemsInserted = 0;
        foreach ($cart as $item) {
            $productId = $item['productId'] ?? null;
            $itemPrice = $item['price'];
            $itemQty = $item['qty'];
            $itemSize = $item['size'] ?? null;

            // Insérer l'article même si productId est null (pour les anciens articles du panier)
            $itemStmt->execute([$orderId, $productId, $itemQty, $itemPrice, $itemSize]);
            $itemsInserted++;
        }

        if ($itemsInserted === 0) {
            throw new Exception('Aucun article n\'a pu être ajouté à la commande.');
        }

        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'Commande enregistrée avec succès !', 'orderId' => $orderId, 'itemsInserted' => $itemsInserted]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
}
?>