<!-- Booking Redirect Page -->
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="text-center">
        <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-4xl">🎫</span>
        </div>
        <h2 class="text-4xl font-bold text-gray-800 mb-2">Preparing Booking...</h2>
        <p class="text-xl text-gray-600">Loading show details and booking form</p>
        <div class="mt-8">
            <div class="loading-spinner mx-auto"></div>
        </div>
    </div>
</div>

<script>
    // Redirect to booking page with show ID
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            const urlParams = new URLSearchParams(window.location.search);
            const showId = urlParams.get('show_id');
            
            if (showId) {
                window.location.href = `booking.html?show_id=${showId}`;
            } else {
                window.location.href = '?page=home';
            }
        }, 2000);
    });
</script>
