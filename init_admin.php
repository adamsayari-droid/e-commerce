<?php
require_once 'includes/db.php';

$email = 'adam@gmail.com';
$password = 'adam00';
$firstName = 'Adam';
$lastName = 'Admin';

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    $existingUser = $stmt->fetch();

    if ($existingUser) {
        $stmt = $pdo->prepare("UPDATE customers SET role = 'admin', first_name = ?, last_name = ?, password = ? WHERE email = ?");
        $stmt->execute([$firstName, $lastName, password_hash($password, PASSWORD_DEFAULT), $email]);
        echo "Administrateur mis à jour avec succès !<br>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, 'admin')");
        $stmt->execute([$firstName, $lastName, $email, password_hash($password, PASSWORD_DEFAULT)]);
        echo "Administrateur créé avec succès !<br>";
    }

    $pdo->commit();

    echo "<br>Identifiants de connexion :<br>";
    echo "Email : <strong>" . htmlspecialchars($email) . "</strong><br>";
    echo "Mot de passe : <strong>" . htmlspecialchars($password) . "</strong><br>";
    echo "<br><a href='login.php'>Aller à la page de connexion</a>";

} catch (PDOException $e) {
    $pdo->rollBack();
    echo "Erreur : " . $e->getMessage();
}
?>
