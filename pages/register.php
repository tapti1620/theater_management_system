<!-- Main Content -->
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="max-w-2xl w-full space-y-8 animate-bounce-in">
        <!-- Header -->
        <div class="text-center">
            <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-4xl">🌟</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-800 mb-2">Join TheaterPro</h2>
            <p class="text-xl text-gray-600">Create your account and start booking amazing shows</p>
        </div>

        <!-- Registration Form -->
        <div class="card-gradient rounded-3xl p-8 shadow-2xl border border-gray-100">
            <form id="registerForm" class="space-y-6">
                <!-- Progress Bar -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Account Setup Progress</span>
                        <span class="text-sm text-gray-500" id="progressText">0%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="progress-bar h-2 rounded-full" id="progressBar" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Full Name -->
                <div>
                    <label for="fullName" class="block text-sm font-semibold text-gray-700 mb-2">
                        Full Name
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-lg">👤</span>
                        </div>
                        <input id="fullName" name="fullName" type="text" required 
                               class="form-input block w-full pl-12 pr-3 py-4 rounded-xl text-gray-900 placeholder-gray-500"
                               placeholder="Enter your full name">
                    </div>
                </div>

                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-lg">🎭</span>
                        </div>
                        <input id="username" name="username" type="text" required 
                               class="form-input block w-full pl-12 pr-3 py-4 rounded-xl text-gray-900 placeholder-gray-500"
                               placeholder="Choose a unique username">
                    </div>
                    <p id="usernameStatus" class="mt-1 text-sm"></p>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-lg">📧</span>
                        </div>
                        <input id="email" name="email" type="email" required 
                               class="form-input block w-full pl-12 pr-3 py-4 rounded-xl text-gray-900 placeholder-gray-500"
                               placeholder="Enter your email address">
                    </div>
                    <p id="emailStatus" class="mt-1 text-sm"></p>
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                        Phone Number
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-lg">📱</span>
                        </div>
                        <input id="phone" name="phone" type="tel" 
                               class="form-input block w-full pl-12 pr-3 py-4 rounded-xl text-gray-900 placeholder-gray-500"
                               placeholder="Enter your phone number (optional)">
                    </div>
                </div>

                <!-- Password -->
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
                               placeholder="Create a strong password">
                    </div>
                    <div class="mt-2">
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>Password Strength:</span>
                            <span id="strengthText">Weak</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="strength-weak h-2 rounded-full transition-all duration-300" id="strengthBar" style="width: 0%"></div>
                        </div>
                        <p id="passwordStrength" class="mt-1 text-sm"></p>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="confirmPassword" class="block text-sm font-semibold text-gray-700 mb-2">
                        Confirm Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-lg">🔐</span>
                        </div>
                        <input id="confirmPassword" name="confirmPassword" type="password" required 
                               class="form-input block w-full pl-12 pr-3 py-4 rounded-xl text-gray-900 placeholder-gray-500"
                               placeholder="Confirm your password">
                    </div>
                    <p id="passwordMatch" class="mt-1 text-sm"></p>
                </div>

                <!-- Terms and Conditions -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                               class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="text-gray-700">
                            I agree to the 
                            <a href="#" class="font-medium text-purple-600 hover:text-purple-500 transition-colors">
                                Terms of Service
                            </a> 
                            and 
                            <a href="#" class="font-medium text-purple-600 hover:text-purple-500 transition-colors">
                                Privacy Policy
                            </a>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="registerBtn" 
                            class="register-btn group relative w-full flex justify-center py-4 px-4 border border-transparent text-lg font-semibold rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <span class="text-white text-lg">🚀</span>
                        </span>
                        Create Account
                    </button>
                </div>
            </form>

            <!-- Sign In Link -->
            <div class="mt-8 text-center">
                <p class="text-gray-600">
                    Already have an account? 
                    <a href="?page=login" class="font-semibold text-purple-600 hover:text-purple-500 transition-colors">
                        Sign in here
                    </a>
                </p>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="card-gradient rounded-2xl p-6 shadow-lg text-center">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">🎫</span>
                </div>
                <h3 class="font-semibold text-gray-800 mb-2">Instant Booking</h3>
                <p class="text-sm text-gray-600">Book tickets instantly with our streamlined process</p>
            </div>
            <div class="card-gradient rounded-2xl p-6 shadow-lg text-center">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">💎</span>
                </div>
                <h3 class="font-semibold text-gray-800 mb-2">Premium Access</h3>
                <p class="text-sm text-gray-600">Get early access to new shows and exclusive events</p>
            </div>
            <div class="card-gradient rounded-2xl p-6 shadow-lg text-center">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">🎁</span>
                </div>
                <h3 class="font-semibold text-gray-800 mb-2">Rewards Program</h3>
                <p class="text-sm text-gray-600">Earn points and get discounts on future bookings</p>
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
    .progress-bar {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        transition: width 0.3s ease;
    }
    .strength-weak { background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%); }
    .strength-medium { background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%); }
    .strength-strong { background: linear-gradient(90deg, #10b981 0%, #059669 100%); }
    .status-success { color: #10b981; }
    .status-error { color: #ef4444; }
    .status-warning { color: #f59e0b; }
    .register-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }
    .register-btn:hover {
        background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }
    .register-btn:disabled {
        background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
        transform: none;
        box-shadow: none;
    }
</style>

<script>
    const form = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');

    // Form fields
    const usernameInput = document.getElementById('username');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const fullNameInput = document.getElementById('fullName');
    const phoneInput = document.getElementById('phone');

    // Status elements
    const usernameStatus = document.getElementById('usernameStatus');
    const emailStatus = document.getElementById('emailStatus');
    const passwordStrength = document.getElementById('passwordStrength');
    const passwordMatch = document.getElementById('passwordMatch');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    // Real-time validation
    usernameInput.addEventListener('input', checkUsername);
    emailInput.addEventListener('input', checkEmail);
    passwordInput.addEventListener('input', checkPasswordStrength);
    confirmPasswordInput.addEventListener('input', checkPasswordMatch);
    
    // Update progress bar
    [fullNameInput, usernameInput, emailInput, passwordInput, confirmPasswordInput].forEach(input => {
        input.addEventListener('input', updateProgress);
    });

    function updateProgress() {
        const fields = [fullNameInput, usernameInput, emailInput, passwordInput, confirmPasswordInput];
        const filledFields = fields.filter(field => field.value.trim() !== '').length;
        const progress = (filledFields / fields.length) * 100;
        
        progressBar.style.width = `${progress}%`;
        progressText.textContent = `${Math.round(progress)}%`;
    }

    async function checkUsername() {
        const username = usernameInput.value.trim();
        
        if (username.length < 3) {
            showFieldStatus(usernameInput, usernameStatus, 'Username must be at least 3 characters long', 'error');
            return;
        }

        if (username.length > 20) {
            showFieldStatus(usernameInput, usernameStatus, 'Username must be less than 20 characters', 'error');
            return;
        }

        try {
            const response = await fetch('api/checkUsername.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username: username })
            });
            
            const data = await response.json();
            
            if (data.success && data.available) {
                showFieldStatus(usernameInput, usernameStatus, 'Username is available!', 'success');
            } else {
                showFieldStatus(usernameInput, usernameStatus, 'Username is already taken', 'error');
            }
        } catch (error) {
            showFieldStatus(usernameInput, usernameStatus, 'Error checking username', 'error');
        }
    }

    async function checkEmail() {
        const email = emailInput.value.trim();
        
        if (!email) {
            showFieldStatus(emailInput, emailStatus, '', '');
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showFieldStatus(emailInput, emailStatus, 'Please enter a valid email address', 'error');
            return;
        }

        try {
            const response = await fetch('api/checkEmail.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email: email })
            });
            
            const data = await response.json();
            
            if (data.success && data.available) {
                showFieldStatus(emailInput, emailStatus, 'Email is available!', 'success');
            } else {
                showFieldStatus(emailInput, emailStatus, 'Email is already registered', 'error');
            }
        } catch (error) {
            showFieldStatus(emailInput, emailStatus, 'Error checking email', 'error');
        }
    }

    function checkPasswordStrength() {
        const password = passwordInput.value;
        let strength = 0;
        let feedback = [];

        if (password.length >= 8) strength += 25;
        else feedback.push('At least 8 characters');

        if (/[a-z]/.test(password)) strength += 25;
        else feedback.push('Lowercase letter');

        if (/[A-Z]/.test(password)) strength += 25;
        else feedback.push('Uppercase letter');

        if (/[0-9]/.test(password)) strength += 25;
        else feedback.push('Number');

        // Update strength bar
        strengthBar.style.width = `${strength}%`;
        strengthBar.className = `h-2 rounded-full transition-all duration-300 `;
        
        if (strength <= 25) {
            strengthBar.classList.add('strength-weak');
            strengthText.textContent = 'Weak';
            strengthText.className = 'text-red-500';
        } else if (strength <= 75) {
            strengthBar.classList.add('strength-medium');
            strengthText.textContent = 'Medium';
            strengthText.className = 'text-yellow-500';
        } else {
            strengthBar.classList.add('strength-strong');
            strengthText.textContent = 'Strong';
            strengthText.className = 'text-green-500';
        }

        if (feedback.length > 0) {
            passwordStrength.textContent = `Add: ${feedback.join(', ')}`;
            passwordStrength.className = 'mt-1 text-sm status-warning';
        } else {
            passwordStrength.textContent = 'Password is strong!';
            passwordStrength.className = 'mt-1 text-sm status-success';
        }
    }

    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (!confirmPassword) {
            showFieldStatus(confirmPasswordInput, passwordMatch, '', '');
            return;
        }

        if (password === confirmPassword) {
            showFieldStatus(confirmPasswordInput, passwordMatch, 'Passwords match!', 'success');
        } else {
            showFieldStatus(confirmPasswordInput, passwordMatch, 'Passwords do not match', 'error');
        }
    }

    function showFieldStatus(input, statusElement, message, type) {
        input.className = 'form-input block w-full pl-12 pr-3 py-4 rounded-xl text-gray-900 placeholder-gray-500';
        
        if (type === 'success') {
            input.classList.add('success');
            statusElement.className = 'mt-1 text-sm status-success';
        } else if (type === 'error') {
            input.classList.add('error');
            statusElement.className = 'mt-1 text-sm status-error';
        } else {
            statusElement.className = 'mt-1 text-sm';
        }
        
        statusElement.textContent = message;
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const data = {
            username: formData.get('username'),
            email: formData.get('email'),
            password: formData.get('password'),
            fullName: formData.get('fullName'),
            phone: formData.get('phone')
        };

        // Validate all fields
        if (!data.username || !data.email || !data.password || !data.fullName) {
            showMessage('error', 'Missing Information', 'Please fill in all required fields');
            return;
        }

        // Disable button and show loading state
        registerBtn.disabled = true;
        registerBtn.innerHTML = `
            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
            </span>
            Creating Account...
        `;

        try {
            const response = await fetch('api/register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                showMessage('success', 'Account Created!', 'Welcome to TheaterPro! Redirecting to login...');
                
                setTimeout(() => {
                    window.location.href = '?page=login';
                }, 2000);
            } else {
                showMessage('error', 'Registration Failed', result.message || 'Failed to create account');
            }
        } catch (error) {
            console.error('Registration error:', error);
            showMessage('error', 'Connection Error', 'Unable to connect to the server. Please try again.');
        } finally {
            // Reset button state
            registerBtn.disabled = false;
            registerBtn.innerHTML = `
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <span class="text-white text-lg">🚀</span>
                </span>
                Create Account
            `;
        }
    });

    // Add interactive effects
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('focus', function() {
            if (!this.classList.contains('error') && !this.classList.contains('success')) {
                this.parentElement.classList.add('ring-2', 'ring-purple-500', 'ring-opacity-50');
            }
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-purple-500', 'ring-opacity-50');
        });
    });
</script>
