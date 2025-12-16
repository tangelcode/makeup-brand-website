<?php
// aurora-beauty/includes/navbar.php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<header class="header">
    <div class="container">
        <div class="header-inner">
            <div class="logo">
                <a href="?page=home">
                    <span class="logo-icon">✦</span>
                    <span class="logo-text">Aurora Beauty</span>
                </a>
            </div>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="?page=home" class="<?php echo $current_page == 'home' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="?page=shop" class="<?php echo $current_page == 'shop' ? 'active' : ''; ?>">Shop</a></li>
                    <li><a href="?page=about" class="<?php echo $current_page == 'about' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="?page=contact" class="<?php echo $current_page == 'contact' ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </nav>
            
            <div class="header-actions">
                <div class="search-box">
                    <button class="search-toggle" onclick="toggleSearch()"><i class="fas fa-search"></i></button>
                    <div class="search-container">
                        <input type="text" placeholder="Search products..." id="search-input">
                        <div class="search-results" id="search-results"></div>
                    </div>
                </div>
                
                <div class="user-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- User is logged in - show profile link -->
                        <a href="?page=profile" class="user-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    <?php else: ?>
                        <!-- User is not logged in - show login link -->
                        <a href="?page=login" class="user-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    <?php endif; ?>
                    
                    <a href="?page=wishlist" class="wishlist-icon">
                        <i class="fas fa-heart"></i>
                    </a>
                    
                    <div class="cart-icon-container">
                        <a href="?page=cart" class="cart-icon">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="cart-count">0</span>
                        </a>
                    </div>
                </div>
                
                <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
    
<script>
function testSearch() {
    document.getElementById('debug-status').innerHTML = 'Status: Testing...';
    
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');
    
    let message = 'Elements: ';
    message += searchInput ? '✅ Input ' : '❌ Input ';
    message += searchResults ? '✅ Results ' : '❌ Results ';
    
    document.getElementById('debug-status').innerHTML = message;
    
    // TEST TYPING FUNCTIONALITY
    if (searchInput && searchResults) {
        // Clear any previous test
        searchInput.value = '';
        searchResults.innerHTML = '';
        
        // Simulate typing "serum"
        console.log('Starting typing test...');
        searchInput.value = 'serum';
        
        // Trigger the input event manually
        const inputEvent = new Event('input', {
            bubbles: true,
            cancelable: true,
        });
        searchInput.dispatchEvent(inputEvent);
        
        // Check if results appear after 1 second
        setTimeout(() => {
            if (searchResults.innerHTML.includes('serum') || searchResults.innerHTML.includes('TEST')) {
                document.getElementById('debug-status').innerHTML += ' | ✅ Typing works!';
            } else {
                document.getElementById('debug-status').innerHTML += ' | ❌ No results shown';
                
                // Force show manual results
                searchResults.innerHTML = '<div style="color: orange;">🔄 Manual test: Should show Crystal Glow Serum</div>';
                searchResults.style.display = 'block';
            }
        }, 1000);
    }
}
</header>

<div class="mobile-nav">
    <ul>
        <li><a href="?page=home" class="<?php echo $current_page == 'home' ? 'active' : ''; ?>">Home</a></li>
        <li><a href="?page=shop" class="<?php echo $current_page == 'shop' ? 'active' : ''; ?>">Shop</a></li>
        <li><a href="?page=about" class="<?php echo $current_page == 'about' ? 'active' : ''; ?>">About</a></li>
        <li><a href="?page=contact" class="<?php echo $current_page == 'contact' ? 'active' : ''; ?>">Contact</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="?page=profile">My Profile</a></li>
            <li><a href="?page=logout">Logout</a></li>
        <?php else: ?>
            <li><a href="?page=login">Login</a></li>
            <li><a href="?page=register">Register</a></li>
        <?php endif; ?>
    </ul>
</div>


<script>
// Simple navigation function
function navigateToPage(page) {
    window.location.href = `index.php?page=${page}`;
}

// Simple mobile menu toggle
function toggleMobileMenu() {
    const mobileNav = document.querySelector('.mobile-nav');
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    
    if (mobileNav && menuToggle) {
        mobileNav.classList.toggle('active');
        menuToggle.classList.toggle('active');
    }
}

// Search functionality
let searchTimeout;

function toggleSearch() {
    const searchContainer = document.querySelector('.search-container');
    if (searchContainer) {
        searchContainer.classList.toggle('active');
        
        if (searchContainer.classList.contains('active')) {
            const searchInput = document.getElementById('search-input');
            if (searchInput) {
                setTimeout(() => searchInput.focus(), 100);
            }
        } else {
            // Clear results when closing
            const results = document.getElementById('search-results');
            if (results) {
                results.innerHTML = '';
                results.classList.remove('active');
            }
        }
    }
}

// Initialize search input event listener
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    performSearch(query);
                }, 500);
            } else {
                const results = document.getElementById('search-results');
                if (results) {
                    results.innerHTML = '';
                    results.classList.remove('active');
                }
            }
        });
        
        // Close search when clicking outside
        document.addEventListener('click', function(e) {
            const searchBox = document.querySelector('.search-box');
            if (searchBox && !searchBox.contains(e.target)) {
                const searchContainer = document.querySelector('.search-container');
                if (searchContainer) {
                    searchContainer.classList.remove('active');
                    const results = document.getElementById('search-results');
                    if (results) {
                        results.innerHTML = '';
                        results.classList.remove('active');
                    }
                }
            }
        });
    }
});

// Perform search
function performSearch(query) {
    const resultsContainer = document.getElementById('search-results');
    if (!resultsContainer) return;
    
    // Show loading
    resultsContainer.innerHTML = '<div class="no-results">Searching...</div>';
    resultsContainer.classList.add('active');
    
    fetch(`/aurora-beauty/api/search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.products.length > 0) {
                displaySearchResults(data.products);
            } else {
                resultsContainer.innerHTML = '<div class="no-results">No products found</div>';
            }
        })
        .catch(error => {
            console.error('Search error:', error);
            resultsContainer.innerHTML = '<div class="no-results">Search unavailable</div>';
        });
}

// Display search results
function displaySearchResults(products) {
    const resultsContainer = document.getElementById('search-results');
    if (!resultsContainer) return;
    
    resultsContainer.innerHTML = '';
    
    products.forEach(product => {
        const resultItem = document.createElement('a');
        resultItem.href = `/aurora-beauty/?page=product-detail&id=${product.id}`;
        resultItem.className = 'search-result-item';
        
        resultItem.innerHTML = `
            <img src="${product.image_url}" alt="${product.name}" onerror="this.src='/aurora-beauty/public/assets/images/products/placeholder.jpg'">
            <div class="search-result-info">
                <div class="search-result-name">${product.name}</div>
                <div class="search-result-price">${product.price}</div>
            </div>
        `;
        
        resultsContainer.appendChild(resultItem);
    });
    
    resultsContainer.classList.add('active');
}
/* Search Box Styles */
.search-box {
    position: relative;
    margin-right: 1rem;
}

.search-toggle {
    background: none;
    border: none;
    color: var(--text-dark);
    font-size: 1.2rem;
    cursor: pointer;
    padding: 0.5rem;
    transition: color 0.3s ease;
}

.search-toggle:hover {
    color: var(--pastel-purple);
}

.search-container {
    position: absolute;
    top: 100%;
    right: 0;
    width: 300px;
    background: var(--soft-white);
    border-radius: var(--border-radius-sm);
    box-shadow: var(--shadow-hover);
    padding: 1rem;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 1000;
}

.search-container.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

#search-input {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 1px solid var(--pastel-mint);
    border-radius: var(--border-radius-sm);
    font-size: 0.9rem;
    background: white;
    outline: none;
    transition: border-color 0.3s ease;
}

#search-input:focus {
    border-color: var(--pastel-purple);
}

.search-results {
    max-height: 300px;
    overflow-y: auto;
    margin-top: 0.5rem;
    display: none;
}

.search-results.active {
    display: block;
}

.search-result-item {
    display: flex;
    align-items: center;
    padding: 0.8rem;
    border-bottom: 1px solid var(--pastel-mint);
    text-decoration: none;
    color: var(--text-dark);
    transition: background 0.3s ease;
}

.search-result-item:hover {
    background: var(--pastel-mint);
}

.search-result-item img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 1rem;
}

.search-result-info {
    flex: 1;
}

.search-result-name {
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.2rem;
}

.search-result-price {
    color: var(--pastel-purple);
    font-weight: 600;
    font-size: 0.8rem;
}

.no-results {
    padding: 1rem;
    text-align: center;
    color: var(--text-muted);
    font-style: italic;
}
</script>