<?php
// Start session
session_start();

// Include database configuration
require_once 'config/database.php';

// Get current page from URL parameter, default to 'home'
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Check if user is logged in
$loggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$userRole = $loggedIn ? $_SESSION['role'] : null;
$userName = $loggedIn ? $_SESSION['full_name'] : '';

// Function to get page title
function getPageTitle($page) {
    switch ($page) {
        case 'home':
            return 'TheaterPro - Book Your Next Show';
        case 'login':
            return 'Sign In - TheaterPro';
        case 'register':
            return 'Create Account - TheaterPro';
        case 'booking':
            return 'Book Tickets - TheaterPro';
        case 'dashboard':
            return 'Dashboard - TheaterPro';
        default:
            return 'TheaterPro - Your Entertainment Hub';
    }
}

// Function to check if user can access a page
function canAccessPage($page, $loggedIn, $userRole) {
    switch ($page) {
        case 'home':
        case 'login':
        case 'register':
            return true; // Public pages
        case 'booking':
            return $loggedIn; // Requires login
        case 'dashboard':
            return $loggedIn; // Requires login
        default:
            return true;
    }
}

// Redirect if user doesn't have access
if (!canAccessPage($page, $loggedIn, $userRole)) {
    header('Location: landingPage.php?page=login');
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: landingPage.php?page=home');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getPageTitle($page); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/dynamic-theme.css">
    <script src="assets/js/dynamic-theme.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef7ff',
                            100: '#fdeeff',
                            200: '#fcdcff',
                            300: '#fabbff',
                            400: '#f687ff',
                            500: '#ed5aff',
                            600: '#d633ff',
                            700: '#b91cff',
                            800: '#9a1ad8',
                            900: '#7c1aad',
                        },
                        secondary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        accent: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#fde047',
                            400: '#facc15',
                            500: '#eab308',
                            600: '#ca8a04',
                            700: '#a16207',
                            800: '#854d0e',
                            900: '#713f12',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'pulse-slow': 'pulse 3s infinite',
                        'dynamic-float': 'dynamicFloat 3s ease-in-out infinite',
                        'dynamic-pulse': 'dynamicPulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'dynamic-bounce': 'dynamicBounce 1s infinite',
                        'dynamic-slide-up': 'dynamicSlideUp 0.6s ease-out',
                        'dynamic-fade-in': 'dynamicFadeIn 0.5s ease-in-out',
                        'dynamic-scale-in': 'dynamicScaleIn 0.3s ease-out'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        dynamicFloat: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                        dynamicPulse: {
                            '0%, 100%': { opacity: '1' },
                            '50%': { opacity: '0.5' }
                        },
                        dynamicBounce: {
                            '0%, 20%, 53%, 80%, 100%': { transform: 'translate3d(0, 0, 0)' },
                            '40%, 43%': { transform: 'translate3d(0, -30px, 0)' },
                            '70%': { transform: 'translate3d(0, -15px, 0)' },
                            '90%': { transform: 'translate3d(0, -4px, 0)' }
                        },
                        dynamicSlideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        },
                        dynamicFadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        dynamicScaleIn: {
                            '0%': { transform: 'scale(0.8)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }
        .card-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
        .show-card {
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
        .show-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
        }
        .genre-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .price-badge {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .availability-badge {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .book-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .book-btn:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .filter-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .search-input {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid transparent;
            background-clip: padding-box;
        }
        .search-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .loading-spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .form-input {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid transparent;
            background-clip: padding-box;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        .login-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .login-btn:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .login-btn:disabled {
            background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
            transform: none;
            box-shadow: none;
        }
    </style>
    <style>
        /* Dynamic theme selector */
        .theme-selector {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 10px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .theme-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 2px solid white;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .theme-btn:hover {
            transform: scale(1.2);
        }
        
        .theme-btn[data-theme="purple"] { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .theme-btn[data-theme="pink"] { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .theme-btn[data-theme="blue"] { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .theme-btn[data-theme="green"] { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .theme-btn[data-theme="orange"] { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        
        .theme-btn.active::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen theme-purple">
    <!-- Theme Selector -->
    <div class="theme-selector">
        <div class="theme-btn active" data-theme="purple" title="Purple Theme"></div>
        <div class="theme-btn" data-theme="pink" title="Pink Theme"></div>
        <div class="theme-btn" data-theme="blue" title="Blue Theme"></div>
        <div class="theme-btn" data-theme="green" title="Green Theme"></div>
        <div class="theme-btn" data-theme="orange" title="Orange Theme"></div>
    </div>
    <!-- Navigation -->
    <nav class="dynamic-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center space-x-4">
                    <a href="?page=home" class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center dynamic-float">
                            <span class="text-2xl font-bold dynamic-gradient-text">🎭</span>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-white dynamic-bounce">TheaterPro</h1>
                            <p class="text-purple-100 text-sm">Your Entertainment Hub</p>
                        </div>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if ($loggedIn): ?>
                        <span class="text-white">Welcome, <span class="font-semibold"><?php echo htmlspecialchars($userName); ?></span>!</span>
                        <?php if ($userRole === 'admin'): ?>
                            <a href="admin/dashboard.html" class="dynamic-nav-item">
                                Admin Dashboard
                            </a>
                        <?php elseif ($userRole === 'receptionist'): ?>
                            <a href="receptionist/dashboard.html" class="dynamic-nav-item">
                                Receptionist Dashboard
                            </a>
                        <?php else: ?>
                            <a href="customer/dashboard.html" class="dynamic-nav-item">
                                My Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="?logout=1" class="dynamic-btn">
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="?page=home" class="dynamic-nav-item">
                            Home
                        </a>
                        <a href="?page=login" class="dynamic-nav-item">
                            Sign In
                        </a>
                        <a href="?page=register" class="dynamic-btn">
                            Join Now
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php
        // Include the appropriate page content
        switch ($page) {
            case 'home':
                include 'pages/home.php';
                break;
            case 'login':
                include 'pages/login.php';
                break;
            case 'register':
                include 'pages/register.php';
                break;
            case 'booking':
                include 'pages/booking.php';
                break;
            case 'dashboard':
                include 'pages/dashboard.php';
                break;
            default:
                include 'pages/home.php';
                break;
        }
        ?>
    </main>

    <!-- Footer -->
    <footer class="dynamic-bg text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center dynamic-float">
                            <span class="text-lg font-bold dynamic-gradient-text">🎭</span>
                        </div>
                        <span class="text-xl font-bold">TheaterPro</span>
                    </div>
                    <p class="text-purple-100">Your premier destination for theater entertainment.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-purple-100">
                        <li><a href="?page=home" class="hover:text-white transition-colors">Home</a></li>
                        <li><a href="?page=home#shows" class="hover:text-white transition-colors">Shows</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">About</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-purple-100">
                        <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Booking Guide</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Refund Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-colors">
                            📘
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-colors">
                            🐦
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-colors">
                            📷
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/20 mt-8 pt-8 text-center text-purple-100">
                <p>&copy; 2024 TheaterPro. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Global JavaScript functions
        function showMessage(type, title, message) {
            // Create modal for messages
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
                    <div class="text-center">
                        <div class="w-16 h-16 ${type === 'success' ? 'bg-green-100' : 'bg-red-100'} rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl">${type === 'success' ? '✅' : '❌'}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">${title}</h3>
                        <p class="text-gray-600 mb-6">${message}</p>
                        <button onclick="this.closest('.fixed').remove()" class="bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-purple-700 transition-colors">
                            Continue
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        // Auto-hide messages after 5 seconds
        setTimeout(() => {
            const messages = document.querySelectorAll('.message');
            messages.forEach(msg => {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html>
