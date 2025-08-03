<?php 
// Prevent browser caching - always get fresh content
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once 'auth.php'; 
Auth::requireLogin(); // Ensure user is logged in to access POS
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Siomai FC - Professional POS System</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="mobile-optimize.css?v=<?php echo time(); ?>" rel="stylesheet">
    
    <!-- Viewport meta tag for proper mobile rendering -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <!-- Prevent browser caching -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <style>
        :root {
            --primary-pink: #e91e63;
            --primary-green: #4caf50;
            --secondary-pink: #f8bbd9;
            --light-pink: #fce4ec;
            --dark-text: #2c3e50;
        }

        body {
            background: linear-gradient(135deg, var(--light-pink) 0%, #fff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .pos-header {
            background: linear-gradient(135deg, var(--primary-pink) 0%, #ad1457 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 20px rgba(233, 30, 99, 0.3);
        }

        .pos-header h1 {
            font-weight: 800;
            font-size: 2.5rem;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .menu-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 2px solid var(--secondary-pink);
        }

        .menu-title {
            color: var(--primary-green);
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 20px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-item {
            background: var(--light-pink);
            border: 2px solid var(--secondary-pink);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(233, 30, 99, 0.2);
            border-color: var(--primary-pink);
        }

        .menu-item:active {
            transform: translateY(-2px);
        }

        .item-name {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--dark-text);
            margin-bottom: 5px;
        }

        .item-price {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--primary-pink);
            float: right;
        }

        .order-panel {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 2px solid var(--secondary-pink);
            position: sticky;
            top: 20px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .order-title {
            color: var(--primary-pink);
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 20px;
            text-align: center;
            text-transform: uppercase;
        }

        .order-item {
            background: var(--light-pink);
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 10px;
            border: 2px solid var(--secondary-pink);
        }

        .order-item-name {
            font-weight: 600;
            color: var(--dark-text);
        }

        .order-item-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            background: var(--primary-pink);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            background: #ad1457;
            transform: scale(1.1);
        }

        .quantity-display {
            background: white;
            border: 2px solid var(--secondary-pink);
            border-radius: 8px;
            padding: 5px 12px;
            font-weight: 700;
            color: var(--dark-text);
            min-width: 40px;
            text-align: center;
        }

        .remove-btn {
            background: #f44336;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 5px 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            background: #d32f2f;
            transform: scale(1.05);
        }

        .order-total {
            background: var(--primary-green);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
        }

        .total-amount {
            font-size: 2rem;
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .checkout-btn {
            background: linear-gradient(135deg, var(--primary-green) 0%, #388e3c 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 15px;
            font-size: 1.2rem;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
        }

        .checkout-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .clear-btn {
            background: #ff5722;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .clear-btn:hover {
            background: #d84315;
            transform: translateY(-1px);
        }

        .empty-cart {
            text-align: center;
            color: #999;
            padding: 40px 20px;
        }

        .empty-cart i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .category-nav {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .category-btn {
            background: white;
            color: var(--primary-pink);
            border: 2px solid var(--secondary-pink);
            border-radius: 25px;
            padding: 12px 24px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .category-btn.active,
        .category-btn:hover {
            background: var(--primary-pink);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
        }

        /* Tablet & Mobile Optimizations */
        @media (max-width: 1200px) {
            .container-fluid {
                padding: 10px;
            }
            
            .menu-item {
                padding: 20px;
                margin-bottom: 15px;
                min-height: 80px;
            }
            
            .item-name {
                font-size: 1.2rem;
            }
            
            .item-price {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 992px) {
            .pos-header h1 {
                font-size: 2rem;
            }
            
            .order-panel {
                position: static;
                margin-top: 20px;
                max-height: none;
            }
            
            .category-nav {
                gap: 8px;
            }
            
            .category-btn {
                padding: 15px 20px;
                font-size: 1rem;
                min-width: 120px;
            }
        }

        @media (max-width: 768px) {
            .pos-header {
                padding: 15px 0;
            }
            
            .pos-header h1 {
                font-size: 1.8rem;
            }
            
            .menu-section {
                padding: 15px;
                margin-bottom: 15px;
            }
            
            .menu-title {
                font-size: 1.5rem;
            }
            
            .menu-item {
                padding: 25px 20px;
                margin-bottom: 12px;
                min-height: 90px;
                cursor: pointer;
                touch-action: manipulation;
            }
            
            .item-name {
                font-size: 1.1rem;
                margin-bottom: 8px;
            }
            
            .item-price {
                font-size: 1.3rem;
            }
            
            .category-nav {
                flex-direction: column;
                gap: 10px;
            }
            
            .category-btn {
                width: 100%;
                padding: 18px;
                font-size: 1.1rem;
                border-radius: 15px;
            }
            
            .order-panel {
                padding: 20px;
            }
            
            .order-title {
                font-size: 1.3rem;
            }
            
            .quantity-btn {
                width: 45px;
                height: 45px;
                font-size: 1.2rem;
            }
            
            .quantity-display {
                padding: 8px 15px;
                font-size: 1.1rem;
                min-width: 50px;
            }
            
            .checkout-btn {
                padding: 20px;
                font-size: 1.3rem;
            }
            
            .clear-btn {
                padding: 15px;
                font-size: 1.1rem;
            }
            
            .remove-btn {
                padding: 8px 12px;
                font-size: 1rem;
            }
            
            /* System Navigation for mobile */
            .d-flex.gap-2 {
                flex-direction: column;
                gap: 10px !important;
            }
            
            .d-flex.gap-2 a {
                width: 100%;
                text-align: center;
                padding: 12px;
            }
        }

        /* Touch-friendly improvements */
        .menu-item:active {
            transform: scale(0.98);
            background: #f5c6d6;
        }
        
        .quantity-btn:active {
            transform: scale(0.95);
        }
        
        .checkout-btn:active {
            transform: scale(0.98);
        }
        
        .category-btn:active {
            transform: scale(0.98);
        }

        /* Prevent text selection on touch */
        .menu-item,
        .quantity-btn,
        .checkout-btn,
        .category-btn {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        /* Improve touch targets */
        button, .btn, .menu-item {
            min-height: 44px;
            touch-action: manipulation;
        }

        /* Better spacing for touch */
        .btn-group .btn {
            margin: 0 2px;
        }

        /* Tablet landscape specific */
        @media (min-width: 768px) and (max-width: 1024px) and (orientation: landscape) {
            .container-fluid {
                max-width: 100%;
                padding: 15px;
            }
            
            .menu-item {
                min-height: 70px;
                padding: 18px;
            }
            
            .order-panel {
                max-height: 70vh;
                overflow-y: auto;
            }
        }

        /* Tablet portrait specific */
        @media (min-width: 768px) and (max-width: 1024px) and (orientation: portrait) {
            .menu-section {
                padding: 20px;
            }
            
            .menu-item {
                min-height: 80px;
                padding: 20px;
            }
            
            .category-nav {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .category-btn {
                min-width: 140px;
                padding: 15px 25px;
            }
        }

        /* Loading animation */
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner {
            border: 4px solid var(--secondary-pink);
            border-top: 4px solid var(--primary-pink);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="pos-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>🐰 ANA SIOMAI FC</h1>
                    <p class="mb-0 h5">Premium Siomai, Siopao & Dumplings</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-white mb-2">
                        <i class="fas fa-phone"></i> 0956-710-3416<br>
                        <i class="fab fa-facebook"></i> @anasiomaicf
                    </div>
                    <?php echo Auth::getNavigation(); ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'access_denied'): ?>
    <div class="container mt-4">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <h4 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Access Denied</h4>
            <p class="mb-0">You need admin privileges to access the analytics dashboard. Only admins and managers can view sales records and reports.</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Menu Section -->
            <div class="col-lg-8">
                <!-- System Navigation -->
                <div class="row mb-3">
                    <div class="col-md-8">
                        <!-- Category Navigation -->
                        <div class="category-nav">
                            <button class="category-btn active" onclick="showCategory('all')">All Items</button>
                            <button class="category-btn" onclick="showCategory('siomai')">Siomai</button>
                            <button class="category-btn" onclick="showCategory('siopao')">Siopao</button>
                            <button class="category-btn" onclick="showCategory('dumplings')">Dumplings</button>
                            <button class="category-btn" onclick="showCategory('drinks')">Drinks</button>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <!-- System Navigation -->
                        <div class="d-flex gap-2 justify-content-end">
                            <?php if (Auth::isAdmin()): ?>
                            <a href="track-records.php" class="btn btn-success btn-sm" title="View Analytics & Reports">
                                <i class="fas fa-chart-bar me-1"></i>Analytics
                            </a>
                            <?php endif; ?>
                            <a href="index.php" class="btn btn-info btn-sm" title="Home Page">
                                <i class="fas fa-home me-1"></i>Home
                            </a>
                            <?php if (Auth::isAdmin()): ?>
                            <a href="test-system.php" class="btn btn-warning btn-sm" title="Test System">
                                <i class="fas fa-flask me-1"></i>Test
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Menu Items -->
                <div id="menuContainer">
                    <!-- SIOMAI Section -->
                    <div class="menu-section" data-category="siomai">
                        <h2 class="menu-title">🥟 Siomai</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('beef-siomai', 'Beef Siomai', 48.00)">
                                    <div class="item-name">Beef Siomai</div>
                                    <div class="item-price">₱48.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Premium beef siomai (4 pieces)</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('pork-siomai', 'Pork Siomai', 45.00)">
                                    <div class="item-name">Pork Siomai</div>
                                    <div class="item-price">₱45.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Classic pork siomai (4 pieces)</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('chicken-siomai', 'Chicken Siomai', 42.00)">
                                    <div class="item-name">Chicken Siomai</div>
                                    <div class="item-price">₱42.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Healthy chicken siomai (4 pieces)</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('japanese-siomai', 'Japanese Siomai', 55.00)">
                                    <div class="item-name">Japanese Siomai</div>
                                    <div class="item-price">₱55.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Premium Japanese-style (4 pieces)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SIOPAO Section -->
                    <div class="menu-section" data-category="siopao">
                        <h2 class="menu-title">🥪 Siopao</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('jumbo-siopao', 'Jumbo Siopao Asado', 40.00)">
                                    <div class="item-name">Jumbo Siopao Asado</div>
                                    <div class="item-price">₱40.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Large steamed bun with asado filling</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('buy1take1-siopao', 'Buy 1 Take 1 Asado Siopao', 55.00)">
                                    <div class="item-name">Buy 1 Take 1 Asado Siopao</div>
                                    <div class="item-price">₱55.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Special combo deal (2 pieces)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DUMPLINGS Section -->
                    <div class="menu-section" data-category="dumplings">
                        <h2 class="menu-title">🥟 Dumplings</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('gyoza-white', 'Gyoza White', 40.00)">
                                    <div class="item-name">Gyoza White</div>
                                    <div class="item-price">₱40.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Pan-fried dumplings (6 pieces)</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('sharksfin-dumpling', 'Sharksfin Dumpling', 44.00)">
                                    <div class="item-name">Sharksfin Dumpling</div>
                                    <div class="item-price">₱44.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Premium sharksfin soup dumpling (4 pieces)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DRINKS Section -->
                    <div class="menu-section" data-category="drinks">
                        <h2 class="menu-title">🥤 Drinks</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="menu-item" onclick="addToCart('black-gulaman', 'Black Gulaman', 15.00)">
                                    <div class="item-name">Black Gulaman</div>
                                    <div class="item-price">₱15.00</div>
                                    <div class="clearfix"></div>
                                    <small class="text-muted">Refreshing black gulaman drink (12 oz)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Panel -->
            <div class="col-lg-4">
                <div class="order-panel">
                    <h3 class="order-title">🛒 Current Order</h3>
                    
                    <div id="orderItems">
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <p>No items in cart<br><small>Tap menu items to add</small></p>
                        </div>
                    </div>

                    <div id="orderSummary" style="display: none;">
                        <div class="order-total">
                            <div>Total Amount</div>
                            <div class="total-amount" id="totalAmount">₱0.00</div>
                        </div>

                        <button class="checkout-btn" id="checkoutBtn" onclick="processCheckout()">
                            <i class="fas fa-credit-card me-2"></i>Process Payment
                        </button>

                        <button class="clear-btn" onclick="clearCart()">
                            <i class="fas fa-trash me-2"></i>Clear All
                        </button>
                    </div>

                    <div class="loading" id="loadingIndicator">
                        <div class="spinner"></div>
                        <p>Processing...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Cart management
        let cart = [];
        let currentCategory = 'all';

        // Add item to cart
        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    quantity: 1
                });
            }
            
            updateCartDisplay();
            showNotification(`${name} added to cart!`, 'success');
        }

        // Update quantity
        function updateQuantity(id, change) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(id);
                } else {
                    updateCartDisplay();
                }
            }
        }

        // Remove item from cart
        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCartDisplay();
            showNotification('Item removed from cart', 'info');
        }

        // Update cart display
        function updateCartDisplay() {
            const orderItems = document.getElementById('orderItems');
            const orderSummary = document.getElementById('orderSummary');
            const totalAmount = document.getElementById('totalAmount');
            
            if (cart.length === 0) {
                orderItems.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <p>No items in cart<br><small>Tap menu items to add</small></p>
                    </div>
                `;
                orderSummary.style.display = 'none';
                return;
            }

            let html = '';
            let total = 0;

            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                
                html += `
                    <div class="order-item">
                        <div class="order-item-name">${item.name}</div>
                        <div class="order-item-controls">
                            <div class="quantity-controls">
                                <button class="quantity-btn" onclick="updateQuantity('${item.id}', -1)">-</button>
                                <div class="quantity-display">${item.quantity}</div>
                                <button class="quantity-btn" onclick="updateQuantity('${item.id}', 1)">+</button>
                            </div>
                            <div>
                                <strong>₱${itemTotal.toFixed(2)}</strong>
                                <button class="remove-btn ms-2" onclick="removeFromCart('${item.id}')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });

            orderItems.innerHTML = html;
            totalAmount.textContent = `₱${total.toFixed(2)}`;
            orderSummary.style.display = 'block';
        }

        // Clear cart
        function clearCart() {
            if (cart.length === 0) return;
            
            if (confirm('Clear all items from cart?')) {
                cart = [];
                updateCartDisplay();
                showNotification('Cart cleared', 'info');
            }
        }

        // Show category
        function showCategory(category) {
            currentCategory = category;
            
            // Update button states
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Show/hide sections
            document.querySelectorAll('.menu-section').forEach(section => {
                if (category === 'all' || section.dataset.category === category) {
                    section.style.display = 'block';
                } else {
                    section.style.display = 'none';
                }
            });
        }

        // Process checkout
        async function processCheckout() {
            if (cart.length === 0) {
                showNotification('Cart is empty!', 'warning');
                return;
            }

            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            // Get current tax rate
            let taxRate = 12.00; // Default tax rate
            try {
                const taxResponse = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'get_tax_rate' })
                });
                const taxData = await taxResponse.json();
                taxRate = taxData.tax_rate || 12.00;
            } catch (error) {
                console.log('Using default tax rate:', taxRate);
            }
            
            const taxAmount = subtotal * (taxRate / 100);
            const total = subtotal + taxAmount;
            
            if (confirm(`Process payment of ₱${total.toFixed(2)}?\n\nSubtotal: ₱${subtotal.toFixed(2)}\nTax (${taxRate}%): ₱${taxAmount.toFixed(2)}\nTotal: ₱${total.toFixed(2)}`)) {
                showLoading(true);
                
                try {
                    // Record transaction in database
                    const response = await fetch('database.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            action: 'record_transaction',
                            items: cart,
                            payment_method: 'Cash',
                            cashier_name: '<?php echo Auth::getUserName(); ?>'
                        })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showLoading(false);
                        showNotification(`✅ Payment successful!\nReceipt: ${result.receipt_number}\nTotal: ₱${result.total_amount.toFixed(2)}`, 'success');
                        printReceipt(result);
                        cart = [];
                        updateCartDisplay();
                        
                        // Update dashboard notification
                        showNotification('💾 Transaction recorded successfully!', 'info');
                    } else {
                        throw new Error(result.error || 'Transaction recording failed');
                    }
                    
                } catch (error) {
                    showLoading(false);
                    console.error('Transaction error:', error);
                    showNotification('⚠️ Payment processed but recording failed. Please check records manually.', 'warning');
                    
                    // Still print receipt and clear cart
                    printReceipt();
                    cart = [];
                    updateCartDisplay();
                }
            }
        }

        // Show loading
        function showLoading(show) {
            document.getElementById('loadingIndicator').style.display = show ? 'block' : 'none';
            document.getElementById('checkoutBtn').disabled = show;
        }

        // Print receipt
        function printReceipt(transactionData = null) {
            const receiptWindow = window.open('', '_blank');
            
            let subtotal, taxAmount, total, receiptNumber;
            
            if (transactionData) {
                // Use data from recorded transaction
                subtotal = transactionData.subtotal;
                taxAmount = transactionData.tax_amount;
                total = transactionData.total_amount;
                receiptNumber = transactionData.receipt_number;
            } else {
                // Fallback calculation
                subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                taxAmount = subtotal * 0.12; // Default 12%
                total = subtotal + taxAmount;
                receiptNumber = 'ASF-' + Date.now();
            }
            
            let receiptHTML = `
                <html>
                <head>
                    <title>Ana Siomai FC - Receipt</title>
                    <style>
                        body { font-family: monospace; margin: 20px; line-height: 1.4; }
                        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px dashed #000; padding-bottom: 15px; }
                        .item { display: flex; justify-content: space-between; margin: 5px 0; }
                        .subtotal { border-top: 1px dashed #000; margin-top: 10px; padding-top: 10px; }
                        .total { border-top: 2px solid #000; margin-top: 10px; padding-top: 10px; font-weight: bold; font-size: 1.2em; }
                        .footer { text-align: center; margin-top: 20px; border-top: 2px dashed #000; padding-top: 15px; }
                        .receipt-info { text-align: center; margin-bottom: 15px; font-size: 0.9em; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>🐰 ANA SIOMAI FC</h2>
                        <p>Premium Siomai, Siopao & Dumplings</p>
                        <p>📞 0956-710-3416 | @anasiomaicf</p>
                    </div>
                    
                    <div class="receipt-info">
                        <strong>Receipt #: ${receiptNumber}</strong><br>
                        Date: ${new Date().toLocaleString()}<br>
                        Cashier: POS System
                    </div>
            `;
            
            cart.forEach(item => {
                receiptHTML += `<div class="item">
                    <span>${item.name} x${item.quantity}</span>
                    <span>₱${(item.price * item.quantity).toFixed(2)}</span>
                </div>`;
            });
            
            receiptHTML += `
                    <div class="subtotal">
                        <div class="item">
                            <span>SUBTOTAL</span>
                            <span>₱${subtotal.toFixed(2)}</span>
                        </div>
                        <div class="item">
                            <span>TAX (${((taxAmount/subtotal)*100).toFixed(1)}%)</span>
                            <span>₱${taxAmount.toFixed(2)}</span>
                        </div>
                    </div>
                    <div class="total">
                        <div class="item">
                            <span>TOTAL AMOUNT</span>
                            <span>₱${total.toFixed(2)}</span>
                        </div>
                    </div>
                    <div class="footer">
                        <p><strong>Thank you for your purchase!</strong></p>
                        <p>Visit us again soon! 🥟</p>
                        <p style="font-size: 0.8em; margin-top: 15px;">
                            This receipt is an official record of your transaction.<br>
                            Keep for your records and warranty purposes.
                        </p>
                    </div>
                </body>
                </html>
            `;
            
            receiptWindow.document.write(receiptHTML);
            receiptWindow.document.close();
            receiptWindow.print();
        }

        // Show notification
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'} position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 3000);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Ana Siomai FC POS System loaded successfully!');
            showNotification('Welcome to Ana Siomai FC POS System!', 'success');
        });
    </script>
</body>
</html>