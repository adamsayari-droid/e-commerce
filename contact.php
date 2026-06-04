<?php
$pageTitle = "FashionStore - Contact";
$currentPage = 'contact';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/db.php';
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : null;
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Veuillez entrer une adresse email valide.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message, rating) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message, $rating]);
            $success = true;
        } catch (PDOException $e) {
            $error = 'Une erreur est survenue. Veuillez réessayer.';
        }
    }
}

include 'includes/header.php';
?>

<main class="container py-5">
    <?php if ($success): ?>
        <div class="alert alert-success text-center mb-4" id="success-alert">
            <i class="fa-solid fa-check-circle me-2"></i>
            Votre message a été envoyé avec succès ! Nous vous répondrons bientôt.
        </div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger text-center mb-4">
            <i class="fa-solid fa-exclamation-circle me-2"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="row mb-4 text-center">
        <h1 class="fw-bold">Contactez-nous</h1>
        <p class="text-muted">Une question, une remarque ? Envoyez‑nous un message ou laissez votre avis.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="p-4 p-md-5 bg-white rounded-3 shadow-sm h-100">
                <h2 class="h4 mb-3">Écrivez-nous</h2>
                <form action="contact.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" class="form-control" name="name" placeholder="Votre nom" value="<?= $success ? '' : htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email-input" placeholder="vous@example.com" value="<?= $success ? '' : htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        <div class="invalid-feedback" id="email-error"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sujet</label>
                        <input type="text" class="form-control" name="subject" placeholder="Objet de votre message" value="<?= $success ? '' : htmlspecialchars($_POST['subject'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea rows="4" class="form-control" name="message" placeholder="Votre message..." required><?= $success ? '' : htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Votre note</label>
                        <div class="rating-stars">
                            <input type="radio" name="rating" id="star5" value="5" <?= (!$success && ($_POST['rating'] ?? '') == '5') ? 'checked' : '' ?>>
                            <label for="star5" class="fa fa-star"></label>

                            <input type="radio" name="rating" id="star4" value="4" <?= (!$success && ($_POST['rating'] ?? '') == '4') ? 'checked' : '' ?>>
                            <label for="star4" class="fa fa-star"></label>

                            <input type="radio" name="rating" id="star3" value="3" <?= (!$success && ($_POST['rating'] ?? '') == '3') ? 'checked' : '' ?>>
                            <label for="star3" class="fa fa-star"></label>

                            <input type="radio" name="rating" id="star2" value="2" <?= (!$success && ($_POST['rating'] ?? '') == '2') ? 'checked' : '' ?>>
                            <label for="star2" class="fa fa-star"></label>

                            <input type="radio" name="rating" id="star1" value="1" <?= (!$success && ($_POST['rating'] ?? '') == '1') ? 'checked' : '' ?>>
                            <label for="star1" class="fa fa-star"></label>
                        </div>
                    </div>

                    <button type="submit" class="btn primary-btn w-100 mt-2">Envoyer</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="h-100 d-flex flex-column gap-4">

                <div class="p-4 bg-white rounded-3 shadow-sm">
                    <h2 class="h4 mb-3">Nos coordonnées</h2>
                    <p><i class="fa-solid fa-location-dot me-2 text-primary"></i>Centre-ville, Tunis</p>
                    <p><i class="fa-solid fa-phone me-2 text-primary"></i>+216 00 000 000</p>
                    <p><i class="fa-solid fa-envelope me-2 text-primary"></i>contact@fashionstore.com</p>
                    <p><i class="fa-solid fa-clock me-2 text-primary"></i>Lun - Sam, 9h - 19h</p>
                </div>

                <div class="flex-grow-1">
                    <div class="rounded-3 overflow-hidden shadow-sm h-100">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345093746!2d144.9537353155042!3d-37.81627974202171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf577d6fb4d6d8b0!2sFederation%20Square!5e0!3m2!1sen!2sau!4v1614031234567!5m2!1sen!2sau"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<?php
include 'includes/cart.php';
include 'includes/order_modal.php';
include 'includes/footer.php';
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Message de succès - disparaît après 5 secondes
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
        setTimeout(function() {
            successAlert.style.transition = 'opacity 0.5s ease';
            successAlert.style.opacity = '0';
            setTimeout(function() {
                successAlert.style.display = 'none';
            }, 500);
        }, 5000);
    }

    // Validation email en temps réel
    const emailInput = document.getElementById('email-input');
    const emailError = document.getElementById('email-error');
    const form = emailInput ? emailInput.closest('form') : null;

    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    if (emailInput && emailError && form) {
        emailInput.addEventListener('blur', function() {
            const email = emailInput.value.trim();
            if (email) {
                if (!validateEmail(email)) {
                    emailInput.classList.add('is-invalid');
                    emailInput.classList.remove('is-valid');
                    emailError.textContent = 'Veuillez entrer une adresse email valide.';
                    emailError.style.display = 'block';
                    emailError.style.color = '#dc3545';
                } else {
                    emailInput.classList.remove('is-invalid');
                    emailInput.classList.add('is-valid');
                    emailError.style.display = 'none';
                }
            } else {
                emailInput.classList.remove('is-invalid', 'is-valid');
                emailError.style.display = 'none';
            }
        });

        form.addEventListener('submit', function(e) {
            const email = emailInput.value.trim();
            if (email && !validateEmail(email)) {
                e.preventDefault();
                emailInput.classList.add('is-invalid');
                emailInput.classList.remove('is-valid');
                emailError.textContent = 'Veuillez entrer une adresse email valide.';
                emailError.style.display = 'block';
                emailError.style.color = '#dc3545';
            }
        });
    }
});
</script>

