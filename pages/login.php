<!-- Main Content -->
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="max-w-md w-full space-y-8 animate-bounce-in">
        <!-- Header -->
        <div class="text-center">
            <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-4xl">🎭</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-800 mb-2">Welcome Back</h2>
            <p class="text-xl text-gray-600">Sign in to your TheaterPro account</p>
        </div>

        <!-- Login Form -->
        <div class="card-gradient rounded-3xl p-8 shadow-2xl border border-gray-100">
            <form id="loginForm" class="space-y-6">
                <!-- Username/Email Field -->
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        Username or Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-lg">👤</span>
                        </div>
                        <input id="username" name="username" type="text" required 
                               class="form-input block w-full pl-12 pr-3 py-4 rounded-xl text-gray-900 placeholder-gray-500"
                               placeholder="Enter your username or email">
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-lg">🔒</span>
                        </div>
                        <input id="password" name="password" type="password" required 
                               class="form-input block w-full pl-12 pr-3 py-4 rounded-xl text-gray-900 placeholder-gray-500"
                               placeholder="Enter your password">
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" 
                               class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-700">
                            Remember me
                        </label>
                    </div>
                    <div class="text-sm">
                        <a href="#" class="font-medium text-purple-600 hover:text-purple-500 transition-colors">
                            Forgot password?
                        </a>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="loginBtn" 
                            class="login-btn group relative w-full flex justify-center py-4 px-4 border border-transparent text-lg font-semibold rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <span class="text-white text-lg">🚀</span>
                        </span>
                        Sign In
                    </button>
                </div>

                <!-- Divider -->
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Or continue with</span>
                    </div>
                </div>

                <!-- Social Login Buttons -->
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" class="w-full inline-flex justify-center py-3 px-4 border border-gray-300 rounded-xl shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 transition-colors">
                        <span class="text-lg mr-2">📘</span>
                        Facebook
                    </button>
                    <button type="button" class="w-full inline-flex justify-center py-3 px-4 border border-gray-300 rounded-xl shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 transition-colors">
                        <span class="text-lg mr-2">📧</span>
                        Google
                    </button>
                </div>
            </form>

            <!-- Sign Up Link -->
            <div class="mt-8 text-center">
                <p class="text-gray-600">
                    Don't have an account? 
                    <a href="?page=register" class="font-semibold text-purple-600 hover:text-purple-500 transition-colors">
                        Sign up here
                    </a>
                </p>
            </div>
        </div>

        <!-- Features Preview -->
        <div class="text-center space-y-4">
            <h3 class="text-lg font-semibold text-gray-800">Why sign in?</h3>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl">🎫</span>
                    </div>
                    <p class="text-xs text-gray-600">Book Tickets</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl">📱</span>
                    </div>
                    <p class="text-xs text-gray-600">Manage Bookings</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl">⭐</span>
                    </div>
                    <p class="text-xs text-gray-600">Get Rewards</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 0;
    }
    .shape {
        position: absolute;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }
    .shape:nth-child(1) {
        width: 80px;
        height: 80px;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }
    .shape:nth-child(2) {
        width: 120px;
        height: 120px;
        top: 60%;
        right: 10%;
        animation-delay: 2s;
    }
    .shape:nth-child(3) {
        width: 60px;
        height: 60px;
        bottom: 20%;
        left: 20%;
        animation-delay: 4s;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
</style>

<script>
    const form = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const username = formData.get('username');
        const password = formData.get('password');

        // Disable button and show loading state
        loginBtn.disabled = true;
        loginBtn.innerHTML = `
            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
            </span>
            Signing In...
        `;

        try {
            const response = await fetch('api/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    username: username,
                    password: password
                })
            });

            const data = await response.json();

            if (data.success) {
                showMessage('success', 'Welcome Back!', 'Login successful! Redirecting to your dashboard...');
                
                // Redirect based on user role
                setTimeout(() => {
                    const redirectUrl = sessionStorage.getItem('redirectAfterLogin');
                    if (redirectUrl) {
                        sessionStorage.removeItem('redirectAfterLogin');
                        window.location.href = redirectUrl;
                    } else {
                        switch (data.user.role) {
                            case 'admin':
                                window.location.href = 'admin/dashboard.html';
                                break;
                            case 'receptionist':
                                window.location.href = 'receptionist/dashboard.html';
                                break;
                            default:
                                window.location.href = 'customer/dashboard.html';
                        }
                    }
                }, 2000);
            } else {
                showMessage('error', 'Login Failed', data.message || 'Invalid username or password');
            }
        } catch (error) {
            console.error('Login error:', error);
            showMessage('error', 'Connection Error', 'Unable to connect to the server. Please try again.');
        } finally {
            // Reset button state
            loginBtn.disabled = false;
            loginBtn.innerHTML = `
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <span class="text-white text-lg">🚀</span>
                </span>
                Sign In
            `;
        }
    });

    // Add some interactive effects
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-purple-500', 'ring-opacity-50');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-purple-500', 'ring-opacity-50');
        });
    });
</script>
