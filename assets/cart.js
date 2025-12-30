// Shopping cart functionality
class ShoppingCart {
    constructor() {
        this.cart = this.getCart();
        this.updateCartCount();
    }

    getCart() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : {};
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.cart));
        this.updateCartCount();
        this.syncToServer();
    }

    addToCart(productId, quantity = 1) {
        if (this.cart[productId]) {
            this.cart[productId] += quantity;
        } else {
            this.cart[productId] = quantity;
        }
        this.saveCart();
        this.showNotification('Product added to cart!');
    }

    removeFromCart(productId) {
        delete this.cart[productId];
        this.saveCart();
        this.showNotification('Product removed from cart');
    }

    updateQuantity(productId, quantity) {
        if (quantity <= 0) {
            this.removeFromCart(productId);
        } else {
            this.cart[productId] = quantity;
            this.saveCart();
        }
    }

    getCartCount() {
        return Object.values(this.cart).reduce((total, qty) => total + qty, 0);
    }

    updateCartCount() {
        const countElement = document.getElementById('cart-count');
        if (countElement) {
            countElement.textContent = `(${this.getCartCount()})`;
        }
    }

    syncToServer() {
        // Send cart data to server to sync with session
        const formData = new FormData();
        formData.append('cart_data', JSON.stringify(this.cart));

        fetch('sync-cart.php', {
            method: 'POST',
            body: formData
        }).catch(error => {
            console.log('Cart sync failed:', error);
        });
    }

    showNotification(message) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease;
        `;
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 2000);
    }

    clearCart() {
        this.cart = {};
        this.saveCart();
    }
}

// Initialize cart
const cart = new ShoppingCart();

// Add to cart button handler
function addToCart(productId, quantity = 1) {
    cart.addToCart(productId, quantity);
}

// CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);