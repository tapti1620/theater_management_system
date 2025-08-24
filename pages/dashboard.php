<!-- Dashboard Redirect Page -->
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="text-center">
        <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-4xl">🎭</span>
        </div>
        <h2 class="text-4xl font-bold text-gray-800 mb-2">Redirecting...</h2>
        <p class="text-xl text-gray-600">Taking you to your dashboard</p>
        <div class="mt-8">
            <div class="loading-spinner mx-auto"></div>
        </div>
    </div>
</div>

<script>
    // Redirect to appropriate dashboard based on user role
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            const userRole = '<?php echo $userRole; ?>';
            
            switch (userRole) {
                case 'admin':
                    window.location.href = 'admin/dashboard.html';
                    break;
                case 'receptionist':
                    window.location.href = 'receptionist/dashboard.html';
                    break;
                default:
                    window.location.href = 'customer/dashboard.html';
            }
        }, 2000);
    });
</script>
