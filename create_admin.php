<?php
$pageTitle = 'Créer un administrateur';
$currentPage = 'create_admin';

require_once 'includes/session.php';

$success = false;
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($firstName)) $errors[] = 'Le prénom est requis.';
    if (empty($lastName)) $errors[] = 'Le nom est requis.';
    if (empty($email)) {
        $errors[] = 'L\'email est requis.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L\'email n\'est pas valide.';
    }
    if (empty($password)) {
        $errors[] = 'Le mot de passe est requis.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $stmt = $pdo->prepare("UPDATE customers SET role = 'admin', first_name = ?, last_name = ?, password = ? WHERE email = ?");
                $stmt->execute([$firstName, $lastName, password_hash($password, PASSWORD_DEFAULT), $email]);
                $message = 'Utilisateur existant mis à jour en administrateur !';
            } else {
                $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, 'admin')");
                $stmt->execute([$firstName, $lastName, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $message = 'Administrateur créé avec succès !';
            }
            $success = true;
        } catch (PDOException $e) {
            $errors[] = 'Erreur : ' . $e->getMessage();
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<main class="auth-page">
    <div class="container">
        <div class="auth-container">
            <h1 class="auth-title">👑 Créer un administrateur</h1>
            
            <?php if ($message): ?>
                <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?>" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                </div>
                <?php if ($success): ?>
                    <div class="alert alert-info" role="alert">
                        Vous pouvez maintenant vous connecter avec cet email et aller sur <a href="admin.php">la page admin</a>.
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="mb-3">
                    <label for="first_name" class="form-label">Prénom *</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                </div>
                
                <div class="mb-3">
                    <label for="last_name" class="form-label">Nom *</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe *</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Créer l'administrateur</button>
            </form>
            
            <div class="auth-footer">
                <p><a href="index.php">← Retour à l'accueil</a></p>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
