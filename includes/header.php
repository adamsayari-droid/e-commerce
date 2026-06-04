<?php require_once 'includes/session.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'FashionStore'; ?></title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        const isUserLoggedIn = <?php echo isLoggedIn() ? 'true' : 'false'; ?>;
    </script>
</head>
<body>
    <header>
        <div class="logo">FashionStore</div>
        <nav>
            <a href="index.php" class="<?php echo ($currentPage == 'home') ? 'active' : ''; ?>">Accueil</a>
            <a href="products.php" class="<?php echo ($currentPage == 'shop') ? 'active' : ''; ?>">Boutique</a>
            <a href="contact.php" class="<?php echo ($currentPage == 'contact') ? 'active' : ''; ?>">Contact</a>
        </nav>
        <div class="header-right">
            <div class="user-section">
                <?php if (isLoggedIn()): ?>
                    <span class="user-greeting">Bonjour, <?php echo htmlspecialchars($_SESSION['user_first_name']); ?></span>
                    <?php if (isAdmin()): ?>
                        <a href="admin.php" class="auth-link admin-link <?php echo ($currentPage == 'admin') ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Admin</a>
                    <?php endif; ?>
                    <a href="logout.php" class="auth-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="auth-link <?php echo ($currentPage == 'login') ? 'active' : ''; ?>"><i class="fas fa-sign-in-alt"></i> Connexion</a>
                    <a href="register.php" class="auth-link <?php echo ($currentPage == 'register') ? 'active' : ''; ?>"><i class="fas fa-user-plus"></i> Inscription</a>
                <?php endif; ?>
            </div>
            <button class="cart-header-btn" id="open-cart">
                🛒 Panier <span id="cart-count">0</span>
            </button>
        </div>
    </header>
