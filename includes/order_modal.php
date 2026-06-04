<?php
$currentUser = getCurrentUser();
$userFirstName = $currentUser['first_name'] ?? '';
$userLastName = $currentUser['last_name'] ?? '';
$userEmail = $currentUser['email'] ?? '';
$userPhone = $currentUser['phone'] ?? '';
$userAddress = $currentUser['address'] ?? '';
$userCity = $currentUser['city'] ?? '';
$fullAddress = trim($userAddress . ($userCity ? ', ' . $userCity : ''));
?>
<!-- Fenêtre de commande -->
<div class="order-modal" id="order-modal">
    <div class="order-modal-backdrop" id="order-backdrop"></div>

    <div class="order-modal-content">
        <h2>Finaliser la commande</h2>

        <form id="order-form">
            <div class="order-row">
                <div class="order-field">
                    <label>Nom</label>
                    <input type="text" id="firstName" value="<?php echo htmlspecialchars($userLastName); ?>" required>
                </div>
                <div class="order-field">
                    <label>Prénom</label>
                    <input type="text" id="lastName" value="<?php echo htmlspecialchars($userFirstName); ?>" required>
                </div>
            </div>

            <div class="order-row">
                <div class="order-field">
                    <label>Téléphone</label>
                    <input type="tel" id="phone" placeholder="+216 ..." value="<?php echo htmlspecialchars($userPhone); ?>" required>
                </div>
                <div class="order-field">
                    <label>Email</label>
                    <input type="email" id="email" value="<?php echo htmlspecialchars($userEmail); ?>" required>
                    <div id="order-email-error" style="color: #dc3545; font-size: 14px; margin-top: 5px; display: none;"></div>
                </div>
            </div>

            <div class="order-field">
                <label>Adresse</label>
                <input type="text" id="address" placeholder="Rue, ville, code postal" value="<?php echo htmlspecialchars($fullAddress); ?>" required>
            </div>

            <div class="order-field">
                <label>Note / Commentaire</label>
                <textarea id="note" rows="4" placeholder="Informations supplémentaires..."></textarea>
            </div>

            <div class="order-actions">
                <button type="button" class="btn-cancel" id="order-cancel">Fermer</button>
                <button type="submit" class="btn-confirm">Confirmer la commande</button>
            </div>
        </form>
    </div>
</div>
