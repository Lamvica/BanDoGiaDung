<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Homio')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/chatbox.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-nav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Homio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.products.index') }}">Sản phẩm</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                                <i class="fas fa-shopping-cart"></i> Giỏ hàng
                                <span class="position-absolute top-0 translate-middle badge rounded-pill bg-danger cart-badge" id="cart-badge" style="display: none;">
                                    0
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('wishlist.index') }}">
                                <i class="fas fa-heart text-danger"></i> Yêu thích
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.orders.index') }}">
                                <i class="fas fa-list"></i> Đơn hàng
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        <i class="fas fa-user text-muted"></i>
                                    </div>
                                @endif
                                <span>{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}">
                                    <i class="fas fa-user me-2"></i>Thông tin cá nhân
                                </a></li>
                                <!-- <li><a class="dropdown-item" href="{{ route('profile.addresses') }}">
                                    <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ giao hàng
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.change-password') }}">
                                    <i class="fas fa-key me-2"></i>Đổi mật khẩu
                                </a></li> -->
                                <!-- @if(auth()->user()->role === 'admin')
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-cog me-2"></i>Quản trị
                                    </a></li>
                                @endif -->
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Đăng ký</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content-with-nav">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/chatbox.js') }}"></script>
    
    <!-- Sticky Navigation CSS -->
    <style>
        .sticky-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: box-shadow 0.3s ease;
        }
        
        .main-content-with-nav {
            padding-top: 80px; /* Điều chỉnh theo chiều cao của navbar */
        }
        
        /* Hiệu ứng khi cuộn */
        .sticky-nav.scrolled {
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        /* Responsive cho mobile */
        @media (max-width: 991.98px) {
            .main-content-with-nav {
                padding-top: 70px; /* Chiều cao nhỏ hơn cho mobile */
            }
        }
    </style>
    
    <!-- Fly to Cart Animation CSS -->
    <style>
        .fly-to-cart {
            position: fixed;
            z-index: 9999;
            pointer-events: none;
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: translateZ(0);
            will-change: transform, left, top, opacity;
        }
        
        .fly-to-cart img {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            display: block;
        }
        
        .fly-to-cart > div {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        
        .cart-badge {
            font-size: 0.7rem;
            min-width: 16px;
            height: 16px;
            line-height: 16px;
            padding: 0 4px;
            left: 20px !important;
            transform: none !important;
            z-index: 1000;
        }
        
        .nav-link.position-relative {
            position: relative !important;
        }
        
        .cart-icon {
            transition: transform 0.3s ease;
        }
        
        .cart-icon.bounce {
            animation: cartBounce 0.6s ease;
        }
        
        @keyframes cartBounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
    </style>
    
    <!-- Fly to Cart Animation JavaScript -->
    <script>
        console.log('Fly-to-cart script loading...');
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing fly-to-cart');
            
            // Initialize sticky navigation
            initStickyNav();
            
            // Update cart badge on page load
            updateCartBadge();
            
            // Handle all form submissions
            document.addEventListener('submit', function(e) {
                const form = e.target;
                console.log('Form submitted:', form.action);
                
                // Check if this is a cart add form
                if (form.action && form.action.includes('/cart/add/')) {
                    console.log('Cart add form detected, preventing default');
                    e.preventDefault();
                    handleAddToCart(form);
                }
            });
            
            // Handle button clicks for forms without quantity
            document.addEventListener('click', function(e) {
                const button = e.target.closest('button');
                if (!button) return;
                
                const form = button.closest('form');
                if (form && form.action && form.action.includes('/cart/add/')) {
                    // Only handle if no quantity input (for simple add to cart buttons)
                    if (!form.querySelector('input[name="quantity"]')) {
                        console.log('Simple cart button clicked');
                        e.preventDefault();
                        handleAddToCart(form);
                    }
                }
            });
        });
        
        function updateCartBadge() {
            fetch('/cart/count')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('cart-badge');
                    if (badge) {
                        if (data.count > 0) {
                            badge.textContent = data.count;
                            badge.style.display = 'inline-block';
                        } else {
                            badge.style.display = 'none';
                        }
                    }
                })
                .catch(error => {
                    console.log('Cart count not available:', error);
                });
        }
        
        function handleAddToCart(form) {
            console.log('Handling add to cart for form:', form.action);
            
            const formData = new FormData(form);
            const productId = form.action.split('/').pop();
            
            // Find the add to cart button for animation
            const addToCartButton = form.querySelector('button[type="submit"]') || form.querySelector('button');
            console.log('Add to cart button found:', addToCartButton);
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]') || form.querySelector('button');
            const originalText = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang thêm...';
                submitBtn.disabled = true;
            }
            
            // Make AJAX request
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Response received:', response.status);
                if (response.headers.get('content-type')?.includes('application/json')) {
                    return response.json();
                } else {
                    return { success: true, message: 'Đã thêm sản phẩm vào giỏ hàng!' };
                }
            })
            .then(data => {
                console.log('Data received:', data);
                if (data.success) {
                    // Create flying animation from button
                    if (addToCartButton) {
                        console.log('Starting fly animation from button');
                        createFlyAnimationFromButton(addToCartButton);
                    } else {
                        console.log('No button, just bouncing cart');
                        bounceCartIcon();
                    }
                    
                    // Update cart badge
                    updateCartBadge();
                    
                    // Show success message
                    showMessage('Đã thêm sản phẩm vào giỏ hàng!', 'success');
                } else {
                    showMessage(data.message || 'Có lỗi xảy ra', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Có lỗi xảy ra khi thêm sản phẩm', 'error');
            })
            .finally(() => {
                // Restore button state
                if (submitBtn) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        }
        
        function findProductImage(form) {
            // Try different selectors to find product image
            const selectors = [
                '.product-image img',
                '.product-image',
                '.card-img-top',
                'img[alt*="product"]',
                'img[src*="images"]'
            ];
            
            // First try within the form's container
            const container = form.closest('.card') || form.closest('.product-card') || form.closest('.row');
            if (container) {
                for (const selector of selectors) {
                    const img = container.querySelector(selector);
                    if (img) return img;
                }
            }
            
            // Then try document-wide
            for (const selector of selectors) {
                const img = document.querySelector(selector);
                if (img) return img;
            }
            
            return null;
        }
        
        function createFlyAnimationFromButton(button) {
            console.log('Creating fly animation from button:', button);
            
            const cartIcon = document.querySelector('.fa-shopping-cart')?.parentElement;
            if (!cartIcon) {
                console.log('Cart icon not found');
                bounceCartIcon();
                return;
            }
            
            const cartRect = cartIcon.getBoundingClientRect();
            const buttonRect = button.getBoundingClientRect();
            
            console.log('Animation from button:', buttonRect, 'to cart:', cartRect);
            
            // Create flying element that looks like a shopping cart icon
            const flyElement = document.createElement('div');
            flyElement.className = 'fly-to-cart';
            flyElement.innerHTML = '<div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.3);"><i class="fas fa-shopping-cart text-white"></i></div>';
            
            // Set initial position (center of button)
            flyElement.style.left = (buttonRect.left + buttonRect.width / 2 - 20) + 'px';
            flyElement.style.top = (buttonRect.top + buttonRect.height / 2 - 20) + 'px';
            flyElement.style.transform = 'scale(1)';
            flyElement.style.opacity = '1';
            
            document.body.appendChild(flyElement);
            
            // Force reflow
            flyElement.offsetHeight;
            
            // Start animation
            setTimeout(() => {
                flyElement.style.left = (cartRect.left + cartRect.width / 2 - 20) + 'px';
                flyElement.style.top = (cartRect.top + cartRect.height / 2 - 20) + 'px';
                flyElement.style.transform = 'scale(0.5)';
                flyElement.style.opacity = '0.8';
            }, 10);
            
            // Clean up and bounce cart
            setTimeout(() => {
                if (flyElement.parentNode) {
                    flyElement.parentNode.removeChild(flyElement);
                }
                bounceCartIcon();
            }, 800);
        }
        
        // Keep old function for backward compatibility
        function createFlyAnimation(sourceImage) {
            console.log('Creating fly animation from image:', sourceImage);
            
            const cartIcon = document.querySelector('.fa-shopping-cart')?.parentElement;
            if (!cartIcon) {
                console.log('Cart icon not found');
                bounceCartIcon();
                return;
            }
            
            const cartRect = cartIcon.getBoundingClientRect();
            const sourceRect = sourceImage.getBoundingClientRect();
            
            console.log('Animation from:', sourceRect, 'to:', cartRect);
            
            // Create flying element
            const flyElement = document.createElement('div');
            flyElement.className = 'fly-to-cart';
            
            // Copy image or create placeholder
            if (sourceImage.tagName === 'IMG') {
                flyElement.innerHTML = `<img src="${sourceImage.src}" alt="Product">`;
            } else {
                flyElement.innerHTML = '<div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-shopping-cart text-white fa-lg"></i></div>';
            }
            
            // Set initial position
            flyElement.style.left = sourceRect.left + 'px';
            flyElement.style.top = sourceRect.top + 'px';
            flyElement.style.transform = 'scale(1)';
            flyElement.style.opacity = '1';
            
            document.body.appendChild(flyElement);
            
            // Force reflow
            flyElement.offsetHeight;
            
            // Start animation
            setTimeout(() => {
                flyElement.style.left = cartRect.left + 'px';
                flyElement.style.top = cartRect.top + 'px';
                flyElement.style.transform = 'scale(0.3)';
                flyElement.style.opacity = '0.7';
            }, 10);
            
            // Clean up and bounce cart
            setTimeout(() => {
                if (flyElement.parentNode) {
                    flyElement.parentNode.removeChild(flyElement);
                }
                bounceCartIcon();
            }, 800);
        }
        
        function bounceCartIcon() {
            const cartIcon = document.querySelector('.fa-shopping-cart')?.parentElement;
            if (cartIcon) {
                cartIcon.classList.add('bounce');
                setTimeout(() => {
                    cartIcon.classList.remove('bounce');
                }, 600);
            }
        }
        
        function showMessage(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const alert = document.createElement('div');
            alert.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
            alert.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            alert.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(alert);
            
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, type === 'success' ? 3000 : 5000);
        }
        
        // Test function for debugging
        window.testFlyAnimation = function() {
            const testButton = document.querySelector('button') || document.createElement('button');
            if (!testButton.getBoundingClientRect) {
                testButton.style.position = 'fixed';
                testButton.style.left = '100px';
                testButton.style.top = '100px';
                testButton.style.width = '100px';
                testButton.style.height = '40px';
                testButton.style.background = 'blue';
                testButton.style.color = 'white';
                testButton.textContent = 'Test Button';
                document.body.appendChild(testButton);
            }
            createFlyAnimationFromButton(testButton);
        };
        
        // Test function for image animation (backward compatibility)
        window.testFlyAnimationFromImage = function() {
            const testImage = document.querySelector('img') || document.createElement('div');
            if (!testImage.getBoundingClientRect) {
                testImage.style.position = 'fixed';
                testImage.style.left = '100px';
                testImage.style.top = '100px';
                testImage.style.width = '50px';
                testImage.style.height = '50px';
                testImage.style.background = 'red';
                document.body.appendChild(testImage);
            }
            createFlyAnimation(testImage);
        };
        
        // Test function for cart badge
        window.testCartBadge = function() {
            const badge = document.getElementById('cart-badge');
            if (badge) {
                badge.textContent = '5';
                badge.style.display = 'inline-block';
                console.log('Cart badge should now be visible with number 5');
            } else {
                console.log('Cart badge not found');
            }
        };
        
        // Sticky Navigation Functions
        function initStickyNav() {
            const navbar = document.querySelector('.sticky-nav');
            if (!navbar) return;
            
            let lastScrollTop = 0;
            
            window.addEventListener('scroll', function() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // Thêm class 'scrolled' khi cuộn xuống
                if (scrollTop > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
                
                lastScrollTop = scrollTop;
            });
        }
        
        console.log('Fly-to-cart script loaded successfully');
        console.log('Test button animation: testFlyAnimation()');
        console.log('Test image animation: testFlyAnimationFromImage()');
        console.log('Test cart badge: testCartBadge()');
    </script>
</body>
</html>