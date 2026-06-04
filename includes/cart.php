<!-- PANIER (slide à droite) -->
<aside class="cart-panel" id="cart-panel">
    <div class="cart-header">
        <h2>Votre panier</h2>
        <button class="cart-close" id="close-cart">✕</button>
    </div>
    <div class="cart-items" id="cart-items">
        <!-- articles ajoutés dynamiquement -->
    </div>
    <div class="cart-footer">
        <div class="cart-summary">
            <p>Total articles: <span id="cart-total-items">0</span></p>
            <p>Total à payer: <span id="cart-total-price">0.00</span> TND</p>
        </div>
        <button class="cart-checkout">Passer la commande</button>
        <button class="cart-clear" id="cart-clear" style="margin-top: 10px; padding: 8px 16px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">Vider le panier</button>
    </div>
</aside>

<!-- FOND GRIS derrière le panier -->
<div class="cart-overlay" id="cart-overlay"></div>
