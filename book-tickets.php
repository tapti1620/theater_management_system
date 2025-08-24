<?php
// Start session
session_start();

// Include database configuration
require_once 'config/database.php';

// Check if user is logged in
$loggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$userRole = $loggedIn ? $_SESSION['role'] : null;
$userName = $loggedIn ? $_SESSION['full_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎫 Buy Tickets - TheaterPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/dynamic-theme.css">
    <script src="assets/js/dynamic-theme.js"></script>
    <style>
        /* Theme selector for this page */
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
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center dynamic-float">
                        <span class="text-2xl font-bold dynamic-gradient-text">🎭</span>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white dynamic-bounce">TheaterPro</h1>
                        <p class="text-purple-100 text-sm">Buy Tickets Now</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if ($loggedIn): ?>
                        <span class="text-white">Welcome, <span class="font-semibold"><?php echo htmlspecialchars($userName); ?></span>!</span>
                        <a href="?logout=1" class="dynamic-btn">
                            Logout
                        </a>
                    <?php else: ?>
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

    <!-- Hero Section -->
    <section class="dynamic-bg text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">
                🎫 Buy Your Tickets
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-purple-100">
                Choose from amazing shows and book instantly
            </p>
            <?php if (!$loggedIn): ?>
                <div class="space-y-4">
                    <p class="text-lg">Please sign in or create an account to book tickets</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="?page=login" class="bg-white text-purple-600 px-8 py-3 rounded-full font-semibold hover:bg-purple-50 transition-all duration-200">
                            Sign In
                        </a>
                        <a href="?page=register" class="bg-purple-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-purple-700 transition-all duration-200">
                            Create Account
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Shows Section -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Available Shows</h2>
                <p class="text-xl text-gray-600">Select your favorite performance</p>
            </div>
            
            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="flex justify-center items-center py-12">
                <div class="dynamic-spinner"></div>
            </div>

            <!-- Shows Container -->
            <div id="showsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Shows will be loaded here -->
            </div>

            <!-- No Shows Message -->
            <div id="noShowsMessage" class="hidden text-center py-12">
                <div class="text-6xl mb-4">🎭</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">No Shows Available</h3>
                <p class="text-gray-600">Check back later for new performances.</p>
            </div>
        </div>
    </section>

    <script>
        // Load shows on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadShows();
        });

        // Load shows from API
        async function loadShows() {
            try {
                showLoading(true);
                const response = await fetch('api/getShows.php');
                const data = await response.json();
                
                if (data.success) {
                    displayShows(data.shows);
                } else {
                    console.error('Failed to load shows:', data.message);
                    showNoShowsMessage();
                }
            } catch (error) {
                console.error('Error loading shows:', error);
                showNoShowsMessage();
            } finally {
                showLoading(false);
            }
        }

        // Display shows in the container
        function displayShows(shows) {
            const container = document.getElementById('showsContainer');
            const noShowsMessage = document.getElementById('noShowsMessage');

            if (shows.length === 0) {
                container.innerHTML = '';
                noShowsMessage.classList.remove('hidden');
                return;
            }

            noShowsMessage.classList.add('hidden');
            
            container.innerHTML = shows.map(show => `
                <div class="show-card-dynamic dynamic-card rounded-2xl p-6 shadow-lg border border-gray-100">
                    <div class="relative mb-4">
                        <div class="w-full h-48 bg-gradient-to-br from-purple-400 to-pink-400 rounded-xl flex items-center justify-center">
                            <span class="text-6xl">🎭</span>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span class="dynamic-badge">
                                ${show.genre}
                            </span>
                        </div>
                        <div class="absolute bottom-4 left-4">
                            <span class="dynamic-badge">
                                ৳${show.price}
                            </span>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-800 mb-2">${show.title}</h3>
                    <p class="text-gray-600 mb-4">${show.description}</p>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-500">
                            <span class="mr-2">📅</span>
                            <span>${new Date(show.show_date).toLocaleDateString()}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <span class="mr-2">🕒</span>
                            <span>${show.show_time}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <span class="mr-2">📍</span>
                            <span>${show.venue}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <span class="dynamic-badge">
                            ${show.seats_available} seats left
                        </span>
                        <span class="text-sm text-gray-500">
                            ${show.seats_total} total seats
                        </span>
                    </div>
                    
                    <button onclick="bookShow(${show.id})" 
                            class="dynamic-btn w-full text-white py-3 rounded-xl font-semibold text-lg">
                        🎫 Book Now
                    </button>
                </div>
            `).join('');
        }

        // Book show function
        function bookShow(showId) {
            const isLoggedIn = <?php echo $loggedIn ? 'true' : 'false'; ?>;
            
            if (isLoggedIn) {
                window.location.href = `booking.html?show_id=${showId}`;
            } else {
                alert('Please sign in to book tickets!');
                window.location.href = '?page=login';
            }
        }

        // Show/hide loading spinner
        function showLoading(show) {
            const spinner = document.getElementById('loadingSpinner');
            const container = document.getElementById('showsContainer');
            
            if (show) {
                spinner.classList.remove('hidden');
                container.classList.add('hidden');
            } else {
                spinner.classList.add('hidden');
                container.classList.remove('hidden');
            }
        }

        // Show no shows message
        function showNoShowsMessage() {
            const container = document.getElementById('showsContainer');
            const noShowsMessage = document.getElementById('noShowsMessage');
            
            container.innerHTML = '';
            noShowsMessage.classList.remove('hidden');
        }
    </script>
</body>
</html>
