<!-- Hero Section -->
<section class="hero-gradient text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6 animate-fade-in">
            Discover Amazing Shows
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-purple-100 animate-slide-up">
            Book tickets for the best theater performances in town
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-slide-up">
            <div class="flex items-center space-x-2 bg-white/20 backdrop-blur-sm rounded-full px-6 py-3">
                <span class="text-2xl">🎫</span>
                <span class="font-semibold">Instant Booking</span>
            </div>
            <div class="flex items-center space-x-2 bg-white/20 backdrop-blur-sm rounded-full px-6 py-3">
                <span class="text-2xl">⭐</span>
                <span class="font-semibold">Premium Seats</span>
            </div>
            <div class="flex items-center space-x-2 bg-white/20 backdrop-blur-sm rounded-full px-6 py-3">
                <span class="text-2xl">🎭</span>
                <span class="font-semibold">Live Shows</span>
            </div>
        </div>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="filter-card rounded-2xl p-8 shadow-xl">
            <h2 class="text-2xl font-bold text-white mb-6 text-center">Find Your Perfect Show</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label for="searchInput" class="block text-white font-medium mb-2">Search Shows</label>
                    <input type="text" id="searchInput" name="searchInput" placeholder="Search by title..." 
                           class="search-input w-full px-4 py-3 rounded-lg focus:outline-none transition-all duration-200">
                </div>
                <div>
                    <label for="genreFilter" class="block text-white font-medium mb-2">Genre</label>
                    <select id="genreFilter" name="genreFilter" aria-label="Filter by genre" 
                            class="search-input w-full px-4 py-3 rounded-lg focus:outline-none transition-all duration-200">
                        <option value="">All Genres</option>
                        <option value="Drama">Drama</option>
                        <option value="Comedy">Comedy</option>
                        <option value="Musical">Musical</option>
                        <option value="Thriller">Thriller</option>
                        <option value="Romance">Romance</option>
                    </select>
                </div>
                <div>
                    <label for="dateFilter" class="block text-white font-medium mb-2">Date</label>
                    <input type="date" id="dateFilter" name="dateFilter" aria-label="Filter by date" 
                           class="search-input w-full px-4 py-3 rounded-lg focus:outline-none transition-all duration-200">
                </div>
                <div>
                    <label for="priceFilter" class="block text-white font-medium mb-2">Price Range</label>
                    <select id="priceFilter" name="priceFilter" aria-label="Filter by price range" 
                            class="search-input w-full px-4 py-3 rounded-lg focus:outline-none transition-all duration-200">
                        <option value="">All Prices</option>
                        <option value="0-25">৳0 - ৳25</option>
                        <option value="25-50">৳25 - ৳50</option>
                        <option value="50-100">৳50 - ৳100</option>
                        <option value="100+">৳100+</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shows Section -->
<section class="py-12" id="shows">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Available Shows</h2>
            <p class="text-xl text-gray-600">Choose from our amazing selection of performances</p>
        </div>
        
        <!-- Loading Spinner -->
        <div id="loadingSpinner" class="flex justify-center items-center py-12">
            <div class="loading-spinner"></div>
        </div>

        <!-- Shows Container -->
        <div id="showsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Shows will be loaded here -->
        </div>

        <!-- No Shows Message -->
        <div id="noShowsMessage" class="hidden text-center py-12">
            <div class="text-6xl mb-4">🎭</div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">No Shows Found</h3>
            <p class="text-gray-600">Try adjusting your search criteria or check back later for new shows.</p>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gradient-to-r from-purple-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose TheaterPro?</h2>
            <p class="text-xl text-gray-600">Experience the best in theater management</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="card-gradient rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-3xl">🎫</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Easy Booking</h3>
                <p class="text-gray-600">Book your tickets in seconds with our streamlined booking process.</p>
            </div>
            <div class="card-gradient rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-3xl">💺</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Best Seats</h3>
                <p class="text-gray-600">Choose from premium seating options for the ultimate viewing experience.</p>
            </div>
            <div class="card-gradient rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-3xl">🔄</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Real-time Updates</h3>
                <p class="text-gray-600">Get instant updates on show availability and booking confirmations.</p>
            </div>
        </div>
    </div>
</section>

<script>
    // Global variables
    let allShows = [];
    let filteredShows = [];

    // Load shows on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadShows();
        setupEventListeners();
    });

    // Setup event listeners for filters
    function setupEventListeners() {
        const searchInput = document.getElementById('searchInput');
        const genreFilter = document.getElementById('genreFilter');
        const dateFilter = document.getElementById('dateFilter');
        const priceFilter = document.getElementById('priceFilter');

        searchInput.addEventListener('input', filterShows);
        genreFilter.addEventListener('change', filterShows);
        dateFilter.addEventListener('change', filterShows);
        priceFilter.addEventListener('change', filterShows);
    }

    // Load shows from API
    async function loadShows() {
        try {
            showLoading(true);
            const response = await fetch('api/getShows.php');
            const data = await response.json();
            
            if (data.success) {
                allShows = data.shows;
                filteredShows = [...allShows];
                displayShows(filteredShows);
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
            <div class="show-card rounded-2xl p-6 shadow-lg border border-gray-100">
                <div class="relative mb-4">
                    <div class="w-full h-48 bg-gradient-to-br from-purple-400 to-pink-400 rounded-xl overflow-hidden">
                        ${show.image_url ? 
                            `<img src="${show.image_url}" alt="${show.title}" class="w-full h-full object-cover">` :
                            `<div class="w-full h-full flex items-center justify-center">
                                <span class="text-6xl">🎭</span>
                            </div>`
                        }
                    </div>
                    <div class="absolute top-4 right-4">
                        <span class="genre-badge text-white px-3 py-1 rounded-full text-sm font-semibold">
                            ${show.genre}
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <span class="price-badge text-white px-3 py-1 rounded-full text-sm font-semibold">
                            ৳${show.price}
                        </span>
                    </div>
                </div>
                
                <h3 class="text-xl font-bold text-gray-800 mb-2">${show.title}</h3>
                <p class="text-gray-600 mb-4 line-clamp-2">${show.description}</p>
                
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
                    <span class="availability-badge text-white px-3 py-1 rounded-full text-sm font-semibold">
                        ${show.seats_available} seats left
                    </span>
                    <span class="text-sm text-gray-500">
                        ${show.seats_total} total seats
                    </span>
                </div>
                
                <button onclick="bookShow(${show.id})" 
                        class="book-btn w-full text-white py-3 rounded-xl font-semibold text-lg">
                    Book Now
                </button>
            </div>
        `).join('');
    }

    // Filter shows based on search criteria
    function filterShows() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const genreFilter = document.getElementById('genreFilter').value;
        const dateFilter = document.getElementById('dateFilter').value;
        const priceFilter = document.getElementById('priceFilter').value;

        filteredShows = allShows.filter(show => {
            // Search filter
            const matchesSearch = show.title.toLowerCase().includes(searchTerm) ||
                                show.description.toLowerCase().includes(searchTerm);

            // Genre filter
            const matchesGenre = !genreFilter || show.genre === genreFilter;

            // Date filter
            const matchesDate = !dateFilter || show.show_date === dateFilter;

            // Price filter
            let matchesPrice = true;
            if (priceFilter) {
                const price = parseFloat(show.price);
                switch (priceFilter) {
                    case '0-25':
                        matchesPrice = price >= 0 && price <= 25;
                        break;
                    case '25-50':
                        matchesPrice = price > 25 && price <= 50;
                        break;
                    case '50-100':
                        matchesPrice = price > 50 && price <= 100;
                        break;
                    case '100+':
                        matchesPrice = price > 100;
                        break;
                }
            }

            return matchesSearch && matchesGenre && matchesDate && matchesPrice;
        });

        displayShows(filteredShows);
    }

    // Book show function
    function bookShow(showId) {
        // Check if user is logged in
        fetch('api/checkAuth.php')
            .then(response => response.json())
            .then(data => {
                if (data.loggedIn) {
                    window.location.href = `?page=booking&show_id=${showId}`;
                } else {
                    // Store the show ID in sessionStorage and redirect to login
                    sessionStorage.setItem('redirectAfterLogin', `?page=booking&show_id=${showId}`);
                    window.location.href = '?page=login';
                }
            })
            .catch(error => {
                console.error('Error checking auth:', error);
                // Fallback to login page
                sessionStorage.setItem('redirectAfterLogin', `?page=booking&show_id=${showId}`);
                window.location.href = '?page=login';
            });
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

    // Auto-refresh shows every 30 seconds
    setInterval(loadShows, 30000);
</script>
