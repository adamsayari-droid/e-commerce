// FILTRES (Tous / Hommes / Femmes / Enfants)
const filterButtons = document.querySelectorAll('.filter-btn');
const productCards = document.querySelectorAll('.product-card.big');

filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
    const filter = btn.dataset.filter;

    filterButtons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    productCards.forEach(card => {
        const cat = card.dataset.category;
        if (filter === 'all' || filter === cat) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
        });
    });
});

// PANIER
let cart = JSON.parse(localStorage.getItem('cart')) || {};

function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
}
const cartCount = document.getElementById('cart-count');
const cartPanel = document.getElementById('cart-panel');
const cartOverlay = document.getElementById('cart-overlay');
const openCartBtn = document.getElementById('open-cart');
const closeCartBtn = document.getElementById('close-cart');
const cartItemsContainer = document.getElementById('cart-items');
const cartTotalItems = document.getElementById('cart-total-items');
const cartTotalPrice = document.getElementById('cart-total-price');

// Sélectionner tous les éléments qui peuvent être des produits (cartes ou détails)
function getProductContainers() {
    return document.querySelectorAll('.product-card, .product-detail');
}

function openCart() {
    cartPanel.classList.add('open');
    cartOverlay.classList.add('show');
    document.body.classList.add('body-cart-open');
}

function closeCart() {
    cartPanel.classList.remove('open');
    cartOverlay.classList.remove('show');
    document.body.classList.remove('body-cart-open');
}

if (openCartBtn) openCartBtn.addEventListener('click', openCart);
if (closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
if (cartOverlay) cartOverlay.addEventListener('click', closeCart);

// Vider le panier
const clearCartBtn = document.getElementById('cart-clear');
if (clearCartBtn) {
    clearCartBtn.addEventListener('click', () => {
        if (confirm('Êtes-vous sûr de vouloir vider le panier ?')) {
            cart = {};
            saveCart();
            updateCartUI();
        }
    });
}

// Gérer la sélection des tailles
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('size-btn')) {
        const container = e.target.closest('.product-detail');
        if (container) {
            container.querySelectorAll('.size-btn').forEach(btn => btn.classList.remove('active'));
            e.target.classList.add('active');
        }
    }
});

// Ajouter au panier depuis une carte produit
document.querySelectorAll('.add-to-cart').forEach((btn) => {
    btn.addEventListener('click', () => {
        const container = btn.closest('.product-card') || btn.closest('.product-detail');
        if (!container) return;

        const titleEl = container.querySelector('h3, h1');
        const priceEl = container.querySelector('.price-tn');
        const qtySpan = container.querySelector('.qty-value');
        const productId = container.dataset.productId ? parseInt(container.dataset.productId) : null;
        
        // Récupérer la taille sélectionnée si elle existe
        const sizeBtns = container.querySelectorAll('.size-btn');
        const selectedSizeBtn = container.querySelector('.size-btn.active');
        const size = selectedSizeBtn ? selectedSizeBtn.textContent : null;

        // Si des tailles sont disponibles, l'utilisateur doit en choisir une
        if (sizeBtns.length > 0 && !size) {
            alert("Veuillez sélectionner une taille avant d'ajouter au panier.");
            return;
        }

        if (!titleEl || !priceEl || !qtySpan) return;

        const title = titleEl.textContent.trim();
        const price = parseFloat(priceEl.dataset.price);

        // Clé unique par produit et taille
        const cartKey = size ? `${title} (${size})` : title;

        if (!cart[cartKey]) {
            cart[cartKey] = { title, price, qty: 0, size: size, productId: productId };
        }
        cart[cartKey].qty += 1;
        
        saveCart();
        // Synchroniser la quantité affichée (on utilise le titre pour la synchro visuelle sur la page)
        // Note: Si on a plusieurs tailles, la quantité affichée sur la page sera le total pour ce produit
        let totalQtyForProduct = 0;
        Object.values(cart).forEach(item => {
            if (item.title === title) totalQtyForProduct += item.qty;
        });

        syncCardQty(title, totalQtyForProduct);

        updateCartUI();
    });
});

// Mettre à jour l’affichage du panier
function updateCartUI() {
    if (!cartItemsContainer) return;
    
    cartItemsContainer.innerHTML = '';
    let totalItems = 0;
    let totalPrice = 0;

    Object.keys(cart).forEach(key => {
        const item = cart[key];
        if (item.qty <= 0) return;

        totalItems += item.qty;
        totalPrice += item.price * item.qty;

        const row = document.createElement('div');
        row.className = 'cart-item';
        row.innerHTML = `
        <div class="cart-item-info">
            <h4>${item.title}</h4>
            <p>${item.price.toFixed(2)} TND ${item.size ? '<span class="cart-item-size">(Taille: ' + item.size + ')</span>' : ''}</p>
        </div>
        <div class="cart-item-actions">
            <button class="qty-btn minus">−</button>
            <span class="cart-qty">${item.qty}</span>
            <button class="qty-btn plus">+</button>
            <button class="remove-btn">Retirer</button>
        </div>
    `;

        const minusBtn = row.querySelector('.minus');
        const plusBtn = row.querySelector('.plus');
        const removeBtn = row.querySelector('.remove-btn');

        minusBtn.addEventListener('click', () => {
            item.qty = Math.max(0, item.qty - 1);
            if (item.qty === 0) delete cart[key];
            saveCart();
            updateCartUI();
        });

        plusBtn.addEventListener('click', () => {
            item.qty += 1;
            saveCart();
            updateCartUI();
        });

        removeBtn.addEventListener('click', () => {
            item.qty = 0;
            delete cart[key];
            saveCart();
            updateCartUI();
        });

        cartItemsContainer.appendChild(row);
    });

    if (cartCount) cartCount.textContent = totalItems;
    if (cartTotalItems) cartTotalItems.textContent = totalItems;
    if (cartTotalPrice) cartTotalPrice.textContent = totalPrice.toFixed(2);

    // Synchroniser toutes les cartes de la page
    syncAllCards();
}

// Synchroniser toutes les cartes de la page avec l'état du panier
function syncAllCards() {
    getProductContainers().forEach(container => {
        const titleEl = container.querySelector('h3, h1');
        const qtySpan = container.querySelector('.qty-value');
        if (titleEl && qtySpan) {
            const currentTitle = normalizeText(titleEl.textContent);
            let qty = 0;
            // Somme des quantités pour toutes les tailles de ce produit
            Object.values(cart).forEach(item => {
                if (normalizeText(item.title) === currentTitle) {
                    qty += item.qty;
                }
            });
            qtySpan.textContent = qty;
        }
    });
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', () => {
    updateCartUI();
});

// Nettoyer et normaliser le texte pour la comparaison
function normalizeText(text) {
    if (!text) return "";
    return text.trim().replace(/\s+/g, ' ').toLowerCase();
}

// synchroniser la quantité affichée sur la page
function syncCardQty(title, qty) {
    // Note: cette fonction est maintenant principalement un complément à syncAllCards
    const normalizedTitle = normalizeText(title);
    
    getProductContainers().forEach(container => {
        const titleEl = container.querySelector('h3, h1');
        if (titleEl) {
            const currentTitle = normalizeText(titleEl.textContent);
            if (currentTitle === normalizedTitle) {
                const qtySpan = container.querySelector('.qty-value');
                if (qtySpan) {
                    qtySpan.textContent = qty;
                }
            }
        }
    });
}

// ---------- MODAL COMMANDE ----------//
const orderModal = document.getElementById('order-modal');
const orderBackdrop = document.getElementById('order-backdrop');
const orderCancel = document.getElementById('order-cancel');
const orderForm = document.getElementById('order-form');

// Bouton "Passer la commande" dans le panier
const checkoutBtn = document.querySelector('.cart-checkout');

function isCartEmpty() {
    return Object.values(cart).every(item => item.qty <= 0);
}

function openOrderModal() {
    if (!isUserLoggedIn) {
        if (confirm("Vous devez faire une inscription d'abord pour passer une commande.\nVoulez-vous vous inscrire maintenant ?")) {
            window.location.href = 'register.php';
        }
        return;
    }
    
    if (isCartEmpty()) {
        alert("Votre panier est vide. Veuillez ajouter des articles avant de passer commande.");
        return;
    }
    if (orderModal) orderModal.classList.add('show');
}

function closeOrderModal() {
    if (orderModal) orderModal.classList.remove('show');
}

if (checkoutBtn) {
    checkoutBtn.addEventListener('click', openOrderModal);
}

if (orderCancel) orderCancel.addEventListener('click', closeOrderModal);
if (orderBackdrop) orderBackdrop.addEventListener('click', closeOrderModal);

// Validation email pour le formulaire de commande
const orderEmailInput = document.getElementById('email');
const orderEmailError = document.getElementById('order-email-error');

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

if (orderEmailInput && orderEmailError) {
    orderEmailInput.addEventListener('blur', function() {
        const email = orderEmailInput.value.trim();
        if (email) {
            if (!validateEmail(email)) {
                orderEmailError.textContent = 'Veuillez entrer une adresse email valide.';
                orderEmailError.style.display = 'block';
            } else {
                orderEmailError.style.display = 'none';
            }
        } else {
            orderEmailError.style.display = 'none';
        }
    });
}

// Soumission du formulaire de commande via AJAX
if (orderForm) {
    orderForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const firstName = document.getElementById('firstName');
        const lastName = document.getElementById('lastName');
        const phone = document.getElementById('phone');
        const email = document.getElementById('email');
        const address = document.getElementById('address');
        const note = document.getElementById('note');

        const firstNameVal = firstName ? firstName.value.trim() : '';
        const lastNameVal = lastName ? lastName.value.trim() : '';
        const phoneVal = phone ? phone.value.trim() : '';
        const emailVal = email ? email.value.trim() : '';
        const addressVal = address ? address.value.trim() : '';
        const noteVal = note ? note.value.trim() : '';

        if (!firstNameVal || !lastNameVal || !phoneVal || !emailVal || !addressVal) {
            alert('Veuillez remplir tous les champs obligatoires.');
            return;
        }

        if (emailVal && !validateEmail(emailVal)) {
            if (orderEmailError) {
                orderEmailError.textContent = 'Veuillez entrer une adresse email valide.';
                orderEmailError.style.display = 'block';
            }
            return;
        }

        if (!isCartEmpty()) {
            const cartData = Object.values(cart).filter(item => item.qty > 0);

            console.log('Contenu du panier:', cartData); // Pour voir dans la console du navigateur

            const orderData = {
                firstName: firstNameVal,
                lastName: lastNameVal,
                phone: phoneVal,
                email: emailVal,
                address: addressVal,
                note: noteVal,
                cart: cartData
            };

            fetch('save_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Commande enregistrée avec succès !\nNuméro de commande: ' + data.orderId);
                    cart = {};
                    saveCart();
                    updateCartUI();
                    closeOrderModal();
                    orderForm.reset();
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de l\'envoi de la commande.');
            });
        } else {
            alert("Votre panier est vide.");
        }
    });
}
