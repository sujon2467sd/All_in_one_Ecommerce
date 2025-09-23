
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Multi-vendor E-commerce Platform">
    <title>Admin Login | Dot Valley</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="../../assets/images/favicon.png" type="image/x-icon">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('backend/') }}/css/vendor/all.min.css">
    <link rel="stylesheet" href="{{ asset('backend/') }}/css/vendor/bootstrap.min.css">
     
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('backend/auth') }}/authintication.css">
</head>
<body>
    <header class="main-header login-header">
        <div class="container">
            <a href="../index.html" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-shopping-cart fa-sm"></i>
                </div>
                <span>Dotvalley</span>
            </a>
        </div>
    </header>

    <main class="login-section back-login">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                
                <!-- Illustration Column -->
                <div class="col-lg-7">
                    <div class="illustration-container">
                        <img src="{{ asset('backend/') }}/images/auth/login.png" alt="Login">
                    </div>
                    <h2 class="text-center">Manage Your Store Easily</h2>
                </div>

                <!-- Form Column -->
                <div class="col-lg-5">
                    <div class="form-container">
                        <h1>Login</h1>
                        <p>Welcome back to Admin Login</p>
                        <form method="POST" action="{{ route('admin.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Your email</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="email@address.com" required>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="password-wrapper">
                                    <input type="password" class="form-control" name="password" id="password" placeholder="8+ Characters required" required>
                                    <i class="fas fa-eye-slash password-toggle-icon" id="password-toggle"></i>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>
                            </div>
                            <div class="captcha-wrapper">
                                <div class="captcha-area" id="captchaArea">
                                    <!-- Initial State -->
                                    <div class="captcha-state" id="captchaInitial">
                                        <div class="captcha-box"></div>
                                        <span>I'm not a robot</span>
                                    </div>
                                    <!-- Loading State -->
                                    <div class="captcha-state hidden" id="captchaLoading">
                                        <i class="fa-solid fa-spinner"></i>
                                        <span>Verifying...</span>
                                    </div>
                                    <!-- Verified State -->
                                    <div class="captcha-state state-verified hidden" id="captchaVerified">
                                        <i class="fa-solid fa-check"></i>
                                        <span>You are verified</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-arrows-rotate captcha-refresh-icon" id="captchaRefresh"></i>
                            </div>
                            <div class="mb-4 form-check ms-1">
                                <input type="checkbox" class="form-check-input" id="remember_me"  name="remember">
                                <label class="form-check-label" for="remember_me">Remember me</label>
                            </div>
                            
                            <button type="submit" class="btn btn-login w-100" id="actionButton" disabled>Login</button>
                        </form>
                        
                        <div class="credential-helper">
                            <div>
                                <strong>Email:</strong> admin@admin.com<br>
                                <strong>Password:</strong> 123456789
                            </div>
                            <i title="Copy Credentials" class="fa-solid fa-copy copy-icon" id="copyCredentials"></i>
                        </div>
                        <!-- Feedback pop-up element -->
                        <div id="copiedFeedback" class="copied-feedback">Credentials Copied!</div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- JS Libraries -->
    <script src="{{ asset('backend/') }}/js/vendor/jquery-3.7.1.min.js"></script>
    <!-- <script src="{{ asset('backend/') }}/js/vendor/all.min.js"></script> -->
    <script src="{{ asset('backend/') }}/js/vendor/bootstrap.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- Element Selection ---
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');
        const copyCredentialsBtn = document.getElementById('copyCredentials');
        const copiedFeedback = document.getElementById('copiedFeedback');
        const actionButton = document.getElementById('actionButton');
        const captchaArea = document.getElementById('captchaArea');
        const captchaInitial = document.getElementById('captchaInitial');
        const captchaLoading = document.getElementById('captchaLoading');
        const captchaVerified = document.getElementById('captchaVerified');
        const captchaRefresh = document.getElementById('captchaRefresh');

        // --- State Variable ---
        let isVerified = false;
        actionButton.disabled = true;

        // --- Helper Function to update UI based on verification state ---
        function setVerifiedState() {
            captchaInitial.classList.add('hidden');
            captchaLoading.classList.add('hidden');
            captchaVerified.classList.remove('hidden');
            captchaRefresh.classList.add('hidden');
            actionButton.disabled = false;
            isVerified = true;
        }

        function setInitialState() {
            captchaInitial.classList.remove('hidden');
            captchaLoading.classList.add('hidden');
            captchaVerified.classList.add('hidden');
            actionButton.disabled = true;
            isVerified = false;
        }


        // --- ON PAGE LOAD: Check for persistent state ---
        if (sessionStorage.getItem('captchaVerified') === 'true') {
            setVerifiedState(); // If already verified in this session, set the UI accordingly
        }


        // --- Functionality ---

        // 1. Password Toggle
        if (passwordToggle) {
            passwordToggle.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }

        // 2. Copy Credentials
        if (copyCredentialsBtn) {
            const CORRECT_EMAIL = 'admin@admin.com';
            const CORRECT_PASSWORD = '12345678';
            
            copyCredentialsBtn.addEventListener('click', () => {
                emailInput.value = CORRECT_EMAIL;
                passwordInput.value = CORRECT_PASSWORD;
                const textToCopy = `Email: ${CORRECT_EMAIL}\nPassword: ${CORRECT_PASSWORD}`;
                navigator.clipboard.writeText(textToCopy).then(() => {
                    copiedFeedback.classList.add('show');
                    setTimeout(() => {
                        copiedFeedback.classList.remove('show');
                    }, 2000);
                }).catch(err => {
                    console.error('Failed to copy credentials: ', err);
                });
            });
        }

        // --- CAPTCHA LOGIC (with sessionStorage) ---

        // 3. Start Verification on Click
        if (captchaArea) {
            captchaArea.addEventListener('click', () => {
                if (isVerified || !captchaLoading.classList.contains('hidden')) {
                    return;
                }

                captchaInitial.classList.add('hidden');
                captchaLoading.classList.remove('hidden');
                captchaRefresh.classList.add('hidden');

                setTimeout(() => {
                    captchaLoading.classList.add('hidden');
                    captchaVerified.classList.remove('hidden');
                    captchaRefresh.classList.add('hidden');
                    isVerified = true;
                    actionButton.disabled = false;
                }, 2000);
            });
        }

        // 4. Reset CAPTCHA on Refresh Icon Click
        if (captchaRefresh) {
            captchaRefresh.addEventListener('click', (e) => {
                e.stopPropagation();
                
                captchaLoading.classList.add('hidden');
                captchaVerified.classList.add('hidden');
                captchaInitial.classList.remove('hidden');
                isVerified = false;
                actionButton.disabled = true;
            });
        }
    });
</script>
    
</body>
</html>
