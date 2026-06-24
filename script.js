// script.js
document.addEventListener('DOMContentLoaded', () => {
    const cartItemsContainer = document.querySelector('.cart-items');
    const suggestedItemsContainer = document.querySelector('.suggested-items');
    const subtotalDisplay = document.getElementById('subtotal');
    const freeShippingThresholdDisplay = document.getElementById('free-shipping-threshold');
    const proceedToBuyButton = document.getElementById('proceed-to-buy');

    let cartItems = []; // Array to hold cart items (replace with actual data fetching)
    let suggestedItems = []; // Array to hold suggested items

    // Sample Data (Replace with API call)
    cartItems = [
        { id: 1, name: 'Teddy Bear', image: 'teddy_bear.jpg', price: 335.00, quantity: 1, style: 'Teddy Bear' }
    ];
    suggestedItems = [
        { id: 2, name: 'Another Teddy Bear', image: 'teddy_bear.jpg', price: 335.00 }
    ];

    function updateCartDisplay() {
        cartItemsContainer.innerHTML = ''; // Clear existing items
        let subtotal = 0;

        cartItems.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.classList.add('item');
            itemDiv.innerHTML = `
                <img src="${item.image}" alt="${item.name}">
                <div class="item-details">
                    <h2>${item.name}</h2>
                    <p>Style Name: ${item.style}</p>
                    <div class="quantity">
                        <button onclick="decrementQuantity(${item.id})">-</button>
                        <input type="text" value="${item.quantity}" id="quantity-${item.id}" readonly>
                        <button onclick="incrementQuantity(${item.id})">+</button>
                    </div>
                    <button class="delete" onclick="removeItem(${item.id})">Delete</button>
                </div>
                <div class="item-price">
                    <p>₹${item.price.toFixed(2)}</p>
                </div>
            `;
            cartItemsContainer.appendChild(itemDiv);
            subtotal += item.price * item.quantity;
        });

        subtotalDisplay.textContent = subtotal.toFixed(2);
    }

    function updateSuggestedItemsDisplay() {
        suggestedItemsContainer.innerHTML = ''; // Clear existing items

        suggestedItems.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.classList.add('item');
            itemDiv.innerHTML = `
                <img src="${item.image}" alt="${item.name}">
                <div class="item-details">
                    <h2>${item.name}</h2>
                </div>
                <div class="item-price">
                    <p>₹${item.price.toFixed(2)}</p>
                </div>
            `;
            suggestedItemsContainer.appendChild(itemDiv);
        });
    }

    window.incrementQuantity = (itemId) => {
        const item = cartItems.find(i => i.id === itemId);
        if (item) {
            item.quantity++;
            updateCartDisplay();
        }
    };

    window.decrementQuantity = (itemId) => {
        const item = cartItems.find(i => i.id === itemId);
        if (item && item.quantity > 1) {
            item.quantity--;
            updateCartDisplay();
        }
    };

    window.removeItem = (itemId) => {
        cartItems = cartItems.filter(item => item.id !== itemId);
        updateCartDisplay();
    };

    updateCartDisplay();
    updateSuggestedItemsDisplay();
});