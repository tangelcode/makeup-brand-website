// aurora-beauty/public/assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    console.log('Aurora Beauty - Main JS Loaded');
    initApp();
});

function initApp() {
    initMobileMenu();
    initSearch();
    initCart();
    updateCartCount();
    // Wishlist is now handled by wishlist-manager.js
}

// Mobile Menu
function initMobileMenu() {
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    
    if (menuToggle && mobileNav) {
        menuToggle.addEventListener('click', function() {
            mobileNav.classList.toggle('active');
            this.classList.toggle('active');
        });
    }
}

// Search Functionality
function initSearch() {
    const searchToggle = document.querySelector('.search-toggle');
    const searchContainer = document.querySelector('.search-container');
    const searchInput = document.getElementById('search-input');
    
    // Toggle search box
    if (searchToggle && searchContainer) {
        searchToggle.addEventListener('click', function(e) {
            e.preventDefault();
            searchContainer.classList.toggle('active');
            if (searchContainer.classList.contains('active') && searchInput) {
                setTimeout(() => searchInput.focus(), 100);
            }
        });
    }
    
    // Handle search input
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim();
            if (searchTerm.length > 2) {
                performSearch(searchTerm);
            } else {
                clearSearchResults();
            }
        });
        
        // Close search when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-box')) {
                searchContainer.classList.remove('active');
                clearSearchResults();
            }
        });
    }
}

// Fixed search function
function performSearch(searchTerm) {
    const searchResults = document.getElementById('search-results');
    if (!searchResults) return;
    
    // Show loading
    searchResults.innerHTML = '<div class="search-loading">Searching...</div>';
    searchResults.style.display = 'block';
    
    console.log('Searching for:', searchTerm); // Debug log
    
    // Search API call with proper error handling
    fetch(`/aurora-beauty/api/search.php?q=${encodeURIComponent(searchTerm)}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Search response:', data); // Debug log
            displaySearchResults(data);
        })
        .catch(error => {
            console.error('Search error:', error);
            searchResults.innerHTML = '<div class="search-error">Search unavailable. Please try again.</div>';
        });
}

// Fixed display function - properly handles API response structure
function displaySearchResults(data) {
    const searchResults = document.getElementById('search-results');
    if (!searchResults) return;
    
    // Check if we have valid data and products array
    if (!data || !data.success) {
        searchResults.innerHTML = `<div class="search-error">${data?.message || 'Search failed'}</div>`;
        return;
    }
    
    // Get products array from response
    const products = data.products || [];
    
    console.log('Displaying', products.length, 'products'); // Debug log
    
    if (products.length > 0) {
        let html = '<div class="search-results-list">';
        products.forEach(product => {
            // Build proper product URL
            const productUrl = `/aurora-beauty/pages/shop/product-detail.php?id=${product.id}`;
            
            // Ensure image URL is correct
            let imageUrl = product.image_url || '/aurora-beauty/public/assets/images/products/placeholder.jpg';
            if (!imageUrl.startsWith('http') && !imageUrl.startsWith('/')) {
                imageUrl = '/aurora-beauty/' + imageUrl;
            }
            
            html += `
                <div class="search-result-item" onclick="window.location.href='${productUrl}'">
                    <img src="${imageUrl}" alt="${product.name}" onerror="this.src='/aurora-beauty/public/assets/images/products/placeholder.jpg'">
                    <div class="search-result-info">
                        <div class="search-result-name">${product.name}</div>
                        <div class="search-result-price">${product.formatted_price || 'Rs. ' + product.price}</div>
                        ${product.category ? `<div class="search-result-category">${product.category}</div>` : ''}
                    </div>
                </div>
            `;
        });
        html += '</div>';
        searchResults.innerHTML = html;
    } else {
        searchResults.innerHTML = '<div class="search-no-results">No products found matching your search</div>';
    }
}

function clearSearchResults() {
    const searchResults = document.getElementById('search-results');
    if (searchResults) {
        searchResults.style.display = 'none';
        searchResults.innerHTML = '';
    }
}

// Cart functionality
function initCart() {
    // Update cart count on page load
    updateCartCount();
    
    // Handle add to cart buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.add-to-cart-btn')) {
            e.preventDefault();
            const button = e.target.closest('.add-to-cart-btn');
            const productId = button.getAttribute('data-product-id');
            addToCart(productId, 1);
        }
    });
}

// Add to cart function
function addToCart(productId, quantity = 1) {
    const button = event.target.closest('.add-to-cart-btn');
    if (!button) return;
    
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    button.disabled = true;

    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch('/aurora-beauty/api/cart/add-to-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        button.innerHTML = originalText;
        button.disabled = false;
        
        if (data.success) {
            showToast('Product added to cart!', 'success');
            updateCartCount();
        } else {
            showToast(data.message || 'Error adding to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Cart error:', error);
        button.innerHTML = originalText;
        button.disabled = false;
        showToast('Network error. Please try again.', 'error');
    });
}

// Update cart count
function updateCartCount() {
    fetch('/aurora-beauty/api/cart/get-cart-count.php')
        .then(response => response.json())
        .then(data => {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount && data.count !== undefined) {
                cartCount.textContent = data.count;
                cartCount.style.display = data.count > 0 ? 'flex' : 'none';
            }
        })
        .catch(error => console.error('Cart count error:', error));
}

// Navigation function
function navigateToPage(page) {
    window.location.href = `index.php?page=${page}`;
}

// Toast notifications
function showToast(message, type = 'success') {
    // Remove existing toasts
    const existingToasts = document.querySelectorAll('.toast-notification');
    existingToasts.forEach(toast => toast.remove());
    
    const toast = document.createElement('div');
    toast.className = `toast-notification ${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(toast);
    
    // Show toast
    setTimeout(() => toast.classList.add('active'), 100);
    
    // Hide after 3 seconds
    setTimeout(() => {
        toast.classList.remove('active');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Make functions available globally
window.navigateToPage = navigateToPage;
window.addToCart = addToCart;
window.showToast = showToast;
window.updateCartCount = updateCartCount;