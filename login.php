<?php
$pageTitle = 'Connexion - FashionStore';
$currentPage = 'login';

require_once 'includes/session.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) $errors[] = 'L\'email est requis.';
    if (empty($password)) $errors[] = 'Le mot de passe est requis.';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, password, role FROM customers WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user) {
                $errors[] = 'Cet email n\'est pas enregistré. Veuillez faire une inscription d\'abord.';
            } elseif (!password_verify($password, $user['password'])) {
                $errors[] = 'Mot de passe incorrect.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_first_name'] = $user['first_name'];
                $_SESSION['user_last_name'] = $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                header('Location: index.php');
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = 'Erreur lors de la connexion : ' . $e->getMessage();
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<main class="auth-page">
    <div class="container">
        <div class="auth-container">
            <h1 class="auth-title">Se connecter</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe *</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Se connecter</button>
            </form>
            
            <div class="auth-footer">
                <p>Vous n'avez pas de compte ? <a href="register.php">S'inscrire</a></p>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
