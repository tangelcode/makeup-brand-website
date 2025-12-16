// WISHLIST MANAGER - FINAL WORKING VERSION
(function() {
    'use strict';
    
    const STORAGE_KEY = 'aurora_wishlist';
    
    console.log('=== Wishlist Manager Loading ===');
    
    // Core Functions
    function loadWishlist() {
        try {
            const data = localStorage.getItem(STORAGE_KEY);
            const wishlist = data ? JSON.parse(data) : [];
            console.log('Loaded from localStorage:', wishlist.length, 'items');
            return wishlist;
        } catch (e) {
            console.error('Error loading wishlist:', e);
            return [];
        }
    }
    
    function saveWishlist(items) {
        try {
            console.log('Saving wishlist:', items.length, 'items');
            localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
            updateHeaderCount(items);
            window.dispatchEvent(new Event('wishlistUpdated'));
            
            // Sync to database if logged in
            if (window.userLoggedIn) {
                console.log('User logged in, syncing to database...');
                syncToDatabase(items);
            }
            return true;
        } catch (e) {
            console.error('Error saving wishlist:', e);
            return false;
        }
    }
    
    function syncToDatabase(items) {
        const url = '/aurora-beauty/api/wishlist/save-wishlist.php';
        console.log('Syncing to:', url);
        
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ wishlist: items })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('✓ Synced to database');
            } else {
                console.error('Database sync failed:', data.message);
            }
        })
        .catch(error => {
            console.error('Database sync error:', error);
        });
    }
    
    function loadFromDatabase() {
        console.log('loadFromDatabase called, userLoggedIn:', window.userLoggedIn);
        
        if (!window.userLoggedIn) {
            console.log('User not logged in, using localStorage');
            return Promise.resolve(loadWishlist());
        }
        
        const url = '/aurora-beauty/api/wishlist/get-wishlist.php';
        console.log('Loading from database:', url);
        
        return fetch(url)
            .then(response => {
                console.log('Database response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Database response:', data);
                
                if (data.success && data.wishlist) {
                    console.log('Database returned', data.wishlist.length, 'items');
                    
                    // Merge with localStorage
                    const localWishlist = loadWishlist();
                    const dbWishlist = data.wishlist;
                    
                    const mergedMap = new Map();
                    
                    // Add local items
                    localWishlist.forEach(item => {
                        mergedMap.set(item.id.toString(), item);
                    });
                    
                    // Add/update with database items
                    dbWishlist.forEach(item => {
                        mergedMap.set(item.id.toString(), item);
                    });
                    
                    const mergedWishlist = Array.from(mergedMap.values());
                    console.log('Merged wishlist:', mergedWishlist.length, 'items');
                    
                    // Save merged wishlist
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(mergedWishlist));
                    updateHeaderCount(mergedWishlist);
                    
                    return mergedWishlist;
                } else {
                    console.log('No items in database, using localStorage');
                    return loadWishlist();
                }
            })
            .catch(error => {
                console.error('Database load error:', error);
                return loadWishlist();
            });
    }
    
    function updateHeaderCount(items) {
        const countElements = document.querySelectorAll('.wishlist-count');
        console.log('Updating', countElements.length, 'count elements to:', items.length);
        countElements.forEach(el => {
            el.textContent = items.length;
            el.style.display = items.length > 0 ? 'inline-block' : 'none';
        });
    }
    
    function showToast(message, type = 'success') {
        document.querySelectorAll('.wishlist-toast').forEach(t => t.remove());
        
        const toast = document.createElement('div');
        toast.className = `wishlist-toast ${type}`;
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#4CAF50' : '#f06292'};
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            z-index: 9999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            animation: slideIn 0.3s ease;
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 2500);
    }
    
    function updateButtonState(productId, isInWishlist) {
        document.querySelectorAll(`.wishlist-btn[data-product-id="${productId}"]`).forEach(btn => {
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = isInWishlist ? 'fas fa-heart' : 'far fa-heart';
                icon.style.color = isInWishlist ? '#f06292' : '';
            }
        });
    }
    
    function initButtons() {
        const wishlist = loadWishlist();
        console.log('Initializing buttons with', wishlist.length, 'items');
        
        document.querySelectorAll('.wishlist-btn').forEach(btn => {
            const productId = btn.getAttribute('data-product-id');
            const isInWishlist = wishlist.some(item => item.id == productId);
            updateButtonState(productId, isInWishlist);
        });
        
        updateHeaderCount(wishlist);
    }
    
    // Event Delegation for Wishlist Buttons
    document.addEventListener('click', function(e) {
        let btn = e.target;
        
        // Check if clicked element is heart icon
        if (btn.tagName === 'I' && btn.classList.contains('fa-heart')) {
            btn = btn.closest('.wishlist-btn');
        }
        
        if (!btn || !btn.classList.contains('wishlist-btn')) return;
        
        e.preventDefault();
        e.stopPropagation();
        
        const productId = btn.getAttribute('data-product-id');
        const productName = btn.getAttribute('data-product-name') || 'Product';
        const productPrice = parseFloat(btn.getAttribute('data-product-price')) || 0;
        const productImage = btn.getAttribute('data-product-image') || '/aurora-beauty/public/assets/images/products/placeholder.jpg';
        
        console.log('=== WISHLIST BUTTON CLICKED ===');
        console.log('Product:', { id: productId, name: productName, price: productPrice });
        
        if (!productId) {
            console.error('Missing product ID');
            showToast('Error: Product ID not found', 'error');
            return;
        }
        
        let wishlist = loadWishlist();
        const existingIndex = wishlist.findIndex(item => item.id == productId);
        
        if (existingIndex === -1) {
            // Add to wishlist
            const newItem = {
                id: productId,
                name: productName,
                price: productPrice,
                image: productImage,
                added_at: new Date().toISOString()
            };
            
            console.log('Adding item:', newItem);
            wishlist.push(newItem);
            saveWishlist(wishlist);
            updateButtonState(productId, true);
            showToast('Added to wishlist!', 'success');
        } else {
            // Remove from wishlist
            console.log('Removing item at index:', existingIndex);
            wishlist.splice(existingIndex, 1);
            saveWishlist(wishlist);
            updateButtonState(productId, false);
            showToast('Removed from wishlist', 'info');
        }
        
        console.log('Current wishlist:', wishlist);
    });
    
    // Global API
    window.wishlistManager = {
        getAll: loadWishlist,
        loadFromDatabase: loadFromDatabase,
        add: function(product) {
            console.log('API: Adding product:', product);
            let wishlist = loadWishlist();
            if (!wishlist.some(item => item.id == product.id)) {
                wishlist.push(product);
                saveWishlist(wishlist);
                updateButtonState(product.id, true);
            }
        },
        remove: function(productId) {
            console.log('API: Removing product:', productId);
            let wishlist = loadWishlist();
            wishlist = wishlist.filter(item => item.id != productId);
            saveWishlist(wishlist);
            updateButtonState(productId, false);
            window.dispatchEvent(new Event('wishlistUpdated'));
        },
        initWishlistButtons: initButtons,
        updateHeaderCount: function() { 
            updateHeaderCount(loadWishlist()); 
        }
    };
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else {
        initialize();
    }
    
    function initialize() {
        console.log('Initializing wishlist system...');
        console.log('User logged in:', window.userLoggedIn);
        
        // Load from database if logged in
        loadFromDatabase().then(wishlist => {
            initButtons();
            console.log('=== WISHLIST SYSTEM READY ===');
            console.log('Total items:', wishlist.length);
        });
    }
    
    // Add CSS animations
    if (!document.getElementById('wishlist-animations')) {
        const style = document.createElement('style');
        style.id = 'wishlist-animations';
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(400px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(400px); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    }
    
    console.log('Wishlist Manager Loaded Successfully');
})();