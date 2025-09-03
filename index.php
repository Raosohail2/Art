<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Art Gallery - Exhibition Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .slide-in { animation: slideIn 0.3s ease-out; }
        @keyframes slideIn { from { transform: translateX(-100%); } to { transform: translateX(0); } }
        .page { display: none; }
        .page.active { display: block; }
        .nav-link.active { background-color: rgba(147, 51, 234, 0.1); color: #7c3aed; }
        .auth-required { display: none; }
        .auth-required.show { display: block; }
        .guest-only { display: block; }
        .guest-only.hide { display: none; }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-indigo-100 min-h-screen">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg border-b-4 border-purple-500 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">Community Art Gallery</h1>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-1">
                    <button onclick="showPage('home')" class="nav-link px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50 active">
                        Home
                    </button>
                    <button onclick="showPage('artists')" class="nav-link px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50">
                        Artists
                    </button>
                    <button onclick="showPage('about')" class="nav-link px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50">
                        About
                    </button>
                    <button onclick="showPage('contact')" class="nav-link px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50">
                        Contact
                    </button>
                    
                    <!-- Guest Navigation -->
                    <div id="guestNav" class="guest-only flex items-center space-x-2 ml-4">
                        <button onclick="showPage('login')" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                            Login
                        </button>
                        <button onclick="showPage('signup')" class="border border-purple-600 text-purple-600 hover:bg-purple-50 px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                            Sign Up
                        </button>
                    </div>
                    
                    <!-- Authenticated Navigation -->
                    <div id="authNav" class="auth-required flex items-center space-x-4 ml-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <span id="userWelcome" class="text-gray-700 font-medium"></span>
                        </div>
                        <button onclick="logout()" class="text-gray-600 hover:text-red-600 px-3 py-2 rounded-lg font-medium transition-colors duration-200">
                            Logout
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-gray-600 hover:text-purple-600 p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden hidden border-t border-gray-200 py-4">
                <div class="flex flex-col space-y-2">
                    <button onclick="showPage('home'); toggleMobileMenu()" class="nav-link-mobile text-left px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50">
                        Home
                    </button>
                    <button onclick="showPage('artists'); toggleMobileMenu()" class="nav-link-mobile text-left px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50">
                        Artists
                    </button>
                    <button onclick="showPage('about'); toggleMobileMenu()" class="nav-link-mobile text-left px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50">
                        About
                    </button>
                    <button onclick="showPage('contact'); toggleMobileMenu()" class="nav-link-mobile text-left px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50">
                        Contact
                    </button>
                    
                    <!-- Mobile Guest Navigation -->
                    <div id="mobileGuestNav" class="guest-only border-t border-gray-200 pt-4 mt-4">
                        <button onclick="showPage('login'); toggleMobileMenu()" class="w-full text-left px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50 text-purple-600">
                            Login
                        </button>
                        <button onclick="showPage('signup'); toggleMobileMenu()" class="w-full text-left px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-purple-50 text-purple-600">
                            Sign Up
                        </button>
                    </div>
                    
                    <!-- Mobile Authenticated Navigation -->
                    <div id="mobileAuthNav" class="auth-required border-t border-gray-200 pt-4 mt-4">
                        <div class="px-4 py-2 text-gray-700 font-medium" id="mobileUserWelcome"></div>
                        <button onclick="logout(); toggleMobileMenu()" class="w-full text-left px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:bg-red-50 text-red-600">
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- LOGIN PAGE -->
    <div id="loginPage" class="page">
        <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-full mx-auto mb-6 flex items-center justify-center">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h2>
                    <p class="text-gray-600">Sign in to manage your gallery</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-8">
                    <form onsubmit="handleLogin(event)" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="loginEmail" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Enter your email">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input type="password" id="loginPassword" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Enter your password">
                                <button type="button" onclick="togglePasswordVisibility('loginPassword')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="rememberMe" class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                <label for="rememberMe" class="ml-2 block text-sm text-gray-700">Remember me</label>
                            </div>
                            <button type="button" class="text-sm text-purple-600 hover:text-purple-500">Forgot password?</button>
                        </div>

                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            <span>Sign In</span>
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-gray-600">Don't have an account? 
                            <button onclick="showPage('signup')" class="text-purple-600 hover:text-purple-500 font-medium">Sign up here</button>
                        </p>
                    </div>
                </div>

                <!-- Demo Credentials -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center space-x-2 mb-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h4 class="text-sm font-medium text-blue-800">Demo Credentials</h4>
                    </div>
                    <p class="text-sm text-blue-700 mb-2">Use these credentials to test the system:</p>
                    <div class="text-sm text-blue-600 space-y-1">
                        <p><strong>Email:</strong> demo@gallery.com</p>
                        <p><strong>Password:</strong> demo123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SIGNUP PAGE -->
    <div id="signupPage" class="page">
        <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full mx-auto mb-6 flex items-center justify-center">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h2>
                    <p class="text-gray-600">Join our community of art enthusiasts</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-8">
                    <form onsubmit="handleSignup(event)" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" id="signupFirstName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="First name">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" id="signupLastName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Last name">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="signupEmail" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Enter your email">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input type="password" id="signupPassword" required minlength="6" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Create a password">
                                <button type="button" onclick="togglePasswordVisibility('signupPassword')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Password must be at least 6 characters long</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                            <div class="relative">
                                <input type="password" id="signupConfirmPassword" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Confirm your password">
                                <button type="button" onclick="togglePasswordVisibility('signupConfirmPassword')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Account Type</label>
                            <select id="accountType" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                                <option value="">Select account type</option>
                                <option value="artist">Artist</option>
                                <option value="curator">Gallery Curator</option>
                                <option value="visitor">Art Enthusiast</option>
                            </select>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="agreeTerms" required class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                            <label for="agreeTerms" class="ml-2 block text-sm text-gray-700">
                                I agree to the <button type="button" class="text-purple-600 hover:text-purple-500">Terms of Service</button> and <button type="button" class="text-purple-600 hover:text-purple-500">Privacy Policy</button>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            <span>Create Account</span>
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-gray-600">Already have an account? 
                            <button onclick="showPage('login')" class="text-purple-600 hover:text-purple-500 font-medium">Sign in here</button>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- HOME PAGE -->
    <div id="homePage" class="page active">
        <!-- Hero Section -->
        <section class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="text-center">
                    <h2 class="text-5xl font-bold mb-6">Welcome to Our Community Art Gallery</h2>
                    <p class="text-xl text-purple-100 mb-8 max-w-3xl mx-auto">Discover extraordinary artworks from talented local artists. Experience creativity, inspiration, and the power of community through art.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <button onclick="showFeaturedArtworks()" class="bg-white text-purple-600 hover:bg-purple-50 px-8 py-4 rounded-lg font-semibold transition-colors duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>Explore Gallery</span>
                        </button>
                        <button onclick="checkAuthAndShowManagement()" class="auth-required bg-purple-700 hover:bg-purple-800 text-white px-8 py-4 rounded-lg font-semibold transition-colors duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Manage Exhibition</span>
                        </button>
                        <button onclick="showPage('login')" class="guest-only bg-purple-700 hover:bg-purple-800 text-white px-8 py-4 rounded-lg font-semibold transition-colors duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            <span>Login to Manage</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Artworks Section -->
        <section id="featuredSection" class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">Featured Artworks</h3>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Discover some of the most captivating pieces currently on display in our gallery</p>
                </div>
                
                <div id="featuredArtworks" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    <!-- Featured artworks will be displayed here -->
                </div>

                <div class="text-center">
                    <button onclick="checkAuthAndShowManagement()" class="auth-required bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200">
                        View All Artworks
                    </button>
                    <button onclick="showPage('login')" class="guest-only bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200">
                        Login to View All
                    </button>
                </div>
            </div>
        </section>

        <!-- Gallery Stats Section -->
        <section class="py-16 bg-gradient-to-r from-purple-50 to-indigo-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">Gallery at a Glance</h3>
                    <p class="text-lg text-gray-600">Our community's creative hub in numbers</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-purple-600 mb-2" id="totalArtworks">0</div>
                        <div class="text-gray-600">Artworks on Display</div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                        <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-indigo-600 mb-2" id="totalArtists">0</div>
                        <div class="text-gray-600">Featured Artists</div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-green-600 mb-2" id="totalValue">$0</div>
                        <div class="text-gray-600">Collection Value</div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                        <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-orange-600 mb-2" id="totalMediums">0</div>
                        <div class="text-gray-600">Art Mediums</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action Section -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl shadow-xl overflow-hidden">
                    <div class="px-8 py-12 text-center text-white">
                        <h3 class="text-3xl font-bold mb-4">Ready to Share Your Art?</h3>
                        <p class="text-xl text-purple-100 mb-8 max-w-2xl mx-auto">Join our community of talented artists and showcase your creativity to art lovers in our area.</p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <button onclick="checkAuthAndShowManagement()" class="auth-required bg-white text-purple-600 hover:bg-purple-50 px-8 py-3 rounded-lg font-semibold transition-colors duration-200">
                                Add Your Artwork
                            </button>
                            <button onclick="showPage('signup')" class="guest-only bg-white text-purple-600 hover:bg-purple-50 px-8 py-3 rounded-lg font-semibold transition-colors duration-200">
                                Join Our Community
                            </button>
                            <button onclick="showPage('contact')" class="bg-purple-700 hover:bg-purple-800 text-white px-8 py-3 rounded-lg font-semibold transition-colors duration-200">
                                Contact Us
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Management Section Header (Auth Required) -->
        <section id="managementSection" class="auth-required bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900">Exhibition Manager</h3>
                        <p class="text-gray-600">Manage your community art exhibition</p>
                    </div>
                    <div class="flex space-x-3">
                        <button onclick="showAddForm()" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <span>Add Artwork</span>
                        </button>
                        <button onclick="showAllArtworks()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                            </svg>
                            <span>View All</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content (Auth Required) -->
        <main class="auth-required max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Add Artwork Form -->
            <div id="addForm" class="bg-white rounded-xl shadow-lg p-8 mb-8 fade-in">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Add New Artwork</h3>
                </div>
                
                <form onsubmit="addArtwork(event)" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Artwork Title</label>
                        <input type="text" id="title" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Enter artwork title">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Artist Name</label>
                        <input type="text" id="artist" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Enter artist name">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Year Created</label>
                        <input type="number" id="year" required min="1000" max="2024" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="e.g., 2021">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Medium</label>
                        <select id="medium" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select medium</option>
                            <option value="oil painting">Oil Painting</option>
                            <option value="acrylic painting">Acrylic Painting</option>
                            <option value="watercolor">Watercolor</option>
                            <option value="sculpture">Sculpture</option>
                            <option value="digital art">Digital Art</option>
                            <option value="photography">Photography</option>
                            <option value="mixed media">Mixed Media</option>
                            <option value="charcoal">Charcoal</option>
                            <option value="pencil">Pencil</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price ($)</label>
                        <input type="number" id="price" required min="0" step="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Enter price (e.g., 500.00)">
                    </div>
                    
                    <div class="md:col-span-2 flex space-x-4">
                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Add Artwork</span>
                        </button>
                        <button type="button" onclick="clearForm()" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200">
                            Clear Form
                        </button>
                    </div>
                </form>
            </div>

            <!-- Edit Form (Hidden by default) -->
            <div id="editForm" class="bg-white rounded-xl shadow-lg p-8 mb-8 fade-in hidden">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Edit Artwork</h3>
                </div>
                
                <form onsubmit="updateArtwork(event)" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="hidden" id="editId">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Artwork Title</label>
                        <input type="text" id="editTitle" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Artist Name</label>
                        <input type="text" id="editArtist" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Year Created</label>
                        <input type="number" id="editYear" required min="1000" max="2024" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Medium</label>
                        <select id="editMedium" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                            <option value="oil painting">Oil Painting</option>
                            <option value="acrylic painting">Acrylic Painting</option>
                            <option value="watercolor">Watercolor</option>
                            <option value="sculpture">Sculpture</option>
                            <option value="digital art">Digital Art</option>
                            <option value="photography">Photography</option>
                            <option value="mixed media">Mixed Media</option>
                            <option value="charcoal">Charcoal</option>
                            <option value="pencil">Pencil</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price ($)</label>
                        <input type="number" id="editPrice" required min="0" step="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                    </div>
                    
                    <div class="md:col-span-2 flex space-x-4">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Update Artwork</span>
                        </button>
                        <button type="button" onclick="cancelEdit()" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>

            <!-- Artworks List -->
            <div id="artworksList" class="bg-white rounded-xl shadow-lg overflow-hidden fade-in">
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-8 py-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Exhibition Artworks</h3>
                            <p class="text-purple-100">Manage your gallery collection</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-8">
                    <div id="artworksContainer">
                        <!-- Artworks will be displayed here -->
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- ARTISTS PAGE -->
    <div id="artistsPage" class="page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Featured Artists</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Meet the talented artists who bring our gallery to life with their unique visions and creative expressions</p>
            </div>

            <!-- Artist Profiles -->
            <div id="artistProfiles" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                <!-- Artist profiles will be displayed here -->
            </div>

            <!-- Artist Statistics -->
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-lg p-8 text-white mb-16">
                <h3 class="text-2xl font-bold text-center mb-8">Artist Community Stats</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                    <div>
                        <div class="text-3xl font-bold mb-2" id="totalFeaturedArtists">0</div>
                        <div class="text-purple-100">Featured Artists</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-2" id="totalArtistArtworks">0</div>
                        <div class="text-purple-100">Total Artworks</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-2" id="averageArtworkPrice">$0</div>
                        <div class="text-purple-100">Average Price</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-2" id="mostPopularMedium">-</div>
                        <div class="text-purple-100">Popular Medium</div>
                    </div>
                </div>
            </div>

            <!-- Become an Artist Section -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="md:flex">
                    <div class="md:w-1/2 bg-gradient-to-br from-purple-100 to-indigo-100 p-8 flex items-center justify-center">
                        <div class="text-center">
                            <div class="w-24 h-24 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-full mx-auto mb-6 flex items-center justify-center">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Join Our Artist Community</h3>
                            <p class="text-gray-600 mb-6">Share your artistic vision with our community and connect with art lovers in your area.</p>
                        </div>
                    </div>
                    <div class="md:w-1/2 p-8">
                        <h4 class="text-xl font-bold text-gray-900 mb-4">Why Join Us?</h4>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-700">Showcase your work to local art enthusiasts</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-700">Connect with other artists and collaborators</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-700">Participate in community exhibitions</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-700">Sell your artwork directly to collectors</span>
                            </li>
                        </ul>
                        <div class="flex space-x-4">
                            <button onclick="showPage('signup')" class="guest-only bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                                Join as Artist
                            </button>
                            <button onclick="checkAuthAndShowManagement()" class="auth-required bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                                Add Your Artwork
                            </button>
                            <button onclick="showPage('contact')" class="border border-purple-600 text-purple-600 hover:bg-purple-50 px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                                Learn More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ABOUT PAGE -->
    <div id="aboutPage" class="page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">About Our Gallery</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Celebrating local artists and fostering community connections through the power of art</p>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
                <!-- Story Section -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Our Story</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Founded in 2018, the Community Art Gallery has been a cornerstone of our local arts scene. We believe that art has the power to bring people together, spark conversations, and inspire positive change in our community.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Our gallery showcases works from emerging and established local artists, providing a platform for creative expression and cultural exchange. From traditional paintings to contemporary digital art, we celebrate all forms of artistic expression.
                    </p>
                </div>

                <!-- Mission Section -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Our Mission</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        To create an inclusive space where artists can share their vision, community members can discover new perspectives, and meaningful connections are formed through the appreciation of art.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Support local artists and their creative journey</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Make art accessible to everyone in our community</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Foster cultural dialogue and understanding</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-lg p-8 text-white mb-16">
                <h3 class="text-2xl font-bold text-center mb-8">Gallery Impact</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                    <div>
                        <div class="text-3xl font-bold mb-2">150+</div>
                        <div class="text-purple-100">Artists Featured</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-2">50+</div>
                        <div class="text-purple-100">Exhibitions Hosted</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-2">10,000+</div>
                        <div class="text-purple-100">Visitors Welcomed</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-2">6</div>
                        <div class="text-purple-100">Years of Service</div>
                    </div>
                </div>
            </div>

            <!-- Team Section -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-900 text-center mb-8">Meet Our Team</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-24 h-24 bg-gradient-to-r from-purple-400 to-pink-400 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">SJ</span>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Sarah Johnson</h4>
                        <p class="text-purple-600 font-medium">Gallery Director</p>
                        <p class="text-gray-600 text-sm mt-2">Passionate about connecting artists with the community</p>
                    </div>
                    <div class="text-center">
                        <div class="w-24 h-24 bg-gradient-to-r from-indigo-400 to-blue-400 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">MC</span>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Michael Chen</h4>
                        <p class="text-indigo-600 font-medium">Curator</p>
                        <p class="text-gray-600 text-sm mt-2">Expert in contemporary and traditional art forms</p>
                    </div>
                    <div class="text-center">
                        <div class="w-24 h-24 bg-gradient-to-r from-green-400 to-teal-400 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">ER</span>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Emma Rodriguez</h4>
                        <p class="text-green-600 font-medium">Community Outreach</p>
                        <p class="text-gray-600 text-sm mt-2">Building bridges between art and community</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTACT PAGE -->
    <div id="contactPage" class="page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Get In Touch</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">We'd love to hear from you! Whether you're an artist, visitor, or community partner, reach out to us.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Send us a Message</h3>
                    </div>

                    <form onsubmit="submitContactForm(event)" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" id="firstName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Your first name">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" id="lastName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Your last name">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="your.email@example.com">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                            <select id="subject" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                                <option value="">Select a subject</option>
                                <option value="exhibition">Exhibition Inquiry</option>
                                <option value="artist">Artist Submission</option>
                                <option value="visit">Visit Information</option>
                                <option value="partnership">Partnership Opportunity</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <textarea id="message" required rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200" placeholder="Tell us how we can help you..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="space-y-8">
                    <!-- Location -->
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900">Visit Us</h4>
                        </div>
                        <div class="text-gray-600 space-y-2">
                            <p>123 Art Street</p>
                            <p>Creative District</p>
                            <p>Artville, AV 12345</p>
                        </div>
                    </div>

                    <!-- Hours -->
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900">Gallery Hours</h4>
                        </div>
                        <div class="text-gray-600 space-y-2">
                            <div class="flex justify-between">
                                <span>Tuesday - Friday</span>
                                <span>10:00 AM - 6:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Saturday - Sunday</span>
                                <span>12:00 PM - 8:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Monday</span>
                                <span class="text-red-600">Closed</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900">Contact Info</h4>
                        </div>
                        <div class="text-gray-600 space-y-3">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span>(555) 123-4567</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>info@communityartgallery.com</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                                </svg>
                                <span>www.communityartgallery.com</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <div id="messageContainer" class="fixed top-20 right-4 z-50"></div>

    <script>
        /*
        ENHANCED DATABASE SCHEMA FOR PHP/MySQL IMPLEMENTATION:
        
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            account_type ENUM('artist', 'curator', 'visitor') NOT NULL,
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        );
        
        CREATE TABLE artworks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            artist VARCHAR(255) NOT NULL,
            year INT NOT NULL,
            medium VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            user_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        );
        
        CREATE TABLE contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status ENUM('new', 'read', 'replied') DEFAULT 'new'
        );
        
        CREATE TABLE user_sessions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            session_token VARCHAR(255) UNIQUE NOT NULL,
            expires_at TIMESTAMP NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        );
        */
        
        // Authentication state
        let currentUser = null;
        let isAuthenticated = false;

        // Sample data storage (simulating database - replace with PHP/MySQL)
        let users = [
            {
                id: 1,
                firstName: "Demo",
                lastName: "User",
                email: "demo@gallery.com",
                password: "demo123", // In real app, this would be hashed
                accountType: "curator",
                isActive: true,
                createdAt: "2024-01-01"
            }
        ];

        let artworks = [
            {
                id: 1,
                title: "Sunset Dream",
                artist: "Emily Stone",
                year: 2021,
                medium: "oil painting",
                price: 500.00,
                userId: 1,
                created_at: "2024-01-15",
                updated_at: "2024-01-15"
            },
            {
                id: 2,
                title: "Urban Reflections",
                artist: "Marcus Chen",
                year: 2023,
                medium: "digital art",
                price: 750.00,
                userId: 1,
                created_at: "2024-01-16",
                updated_at: "2024-01-16"
            },
            {
                id: 3,
                title: "Whispers of Nature",
                artist: "Sarah Williams",
                year: 2022,
                medium: "watercolor",
                price: 350.00,
                userId: 1,
                created_at: "2024-01-17",
                updated_at: "2024-01-17"
            }
        ];
        let nextId = 4;
        let nextUserId = 2;

        // Database API endpoints (to be implemented in PHP)
        const API_ENDPOINTS = {
            LOGIN: 'api/auth/login.php',
            SIGNUP: 'api/auth/signup.php',
            LOGOUT: 'api/auth/logout.php',
            GET_ARTWORKS: 'api/artworks.php',
            ADD_ARTWORK: 'api/add_artwork.php',
            UPDATE_ARTWORK: 'api/update_artwork.php',
            DELETE_ARTWORK: 'api/delete_artwork.php',
            CONTACT_FORM: 'api/contact.php'
        };

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            checkAuthenticationStatus();
            loadArtworksFromDatabase();
        });

        // Authentication functions
        function checkAuthenticationStatus() {
            // In PHP version, this would check session/token
            const savedUser = localStorage.getItem('gallery_user');
            if (savedUser) {
                currentUser = JSON.parse(savedUser);
                isAuthenticated = true;
                updateUIForAuthenticatedUser();
            } else {
                updateUIForGuestUser();
            }
        }

        function updateUIForAuthenticatedUser() {
            // Show authenticated elements
            document.querySelectorAll('.auth-required').forEach(el => {
                el.classList.add('show');
            });
            
            // Hide guest elements
            document.querySelectorAll('.guest-only').forEach(el => {
                el.classList.add('hide');
            });

            // Update welcome messages
            const welcomeText = `Welcome, ${currentUser.firstName}!`;
            document.getElementById('userWelcome').textContent = welcomeText;
            document.getElementById('mobileUserWelcome').textContent = welcomeText;
        }

        function updateUIForGuestUser() {
            // Hide authenticated elements
            document.querySelectorAll('.auth-required').forEach(el => {
                el.classList.remove('show');
            });
            
            // Show guest elements
            document.querySelectorAll('.guest-only').forEach(el => {
                el.classList.remove('hide');
            });
        }

        async function handleLogin(event) {
            event.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            const rememberMe = document.getElementById('rememberMe').checked;

            try {
                // In PHP version, this would authenticate against database
                // const response = await fetch(API_ENDPOINTS.LOGIN, {
                //     method: 'POST',
                //     headers: { 'Content-Type': 'application/json' },
                //     body: JSON.stringify({ email, password, rememberMe })
                // });
                // const result = await response.json();

                // For demo, check against sample users
                const user = users.find(u => u.email === email && u.password === password);
                
                if (user) {
                    currentUser = user;
                    isAuthenticated = true;
                    
                    // Save to localStorage (in PHP, this would be session/token)
                    localStorage.setItem('gallery_user', JSON.stringify(user));
                    
                    updateUIForAuthenticatedUser();
                    showMessage('Login successful! Welcome back.', 'success');
                    showPage('home');
                    
                    // Clear form
                    document.getElementById('loginEmail').value = '';
                    document.getElementById('loginPassword').value = '';
                    document.getElementById('rememberMe').checked = false;
                } else {
                    showMessage('Invalid email or password. Please try again.', 'error');
                }
            } catch (error) {
                console.error('Login error:', error);
                showMessage('Login failed. Please try again.', 'error');
            }
        }

        async function handleSignup(event) {
            event.preventDefault();
            
            const firstName = document.getElementById('signupFirstName').value;
            const lastName = document.getElementById('signupLastName').value;
            const email = document.getElementById('signupEmail').value;
            const password = document.getElementById('signupPassword').value;
            const confirmPassword = document.getElementById('signupConfirmPassword').value;
            const accountType = document.getElementById('accountType').value;

            // Validation
            if (password !== confirmPassword) {
                showMessage('Passwords do not match.', 'error');
                return;
            }

            if (password.length < 6) {
                showMessage('Password must be at least 6 characters long.', 'error');
                return;
            }

            // Check if email already exists
            if (users.find(u => u.email === email)) {
                showMessage('An account with this email already exists.', 'error');
                return;
            }

            try {
                // In PHP version, this would hash password and save to database
                // const response = await fetch(API_ENDPOINTS.SIGNUP, {
                //     method: 'POST',
                //     headers: { 'Content-Type': 'application/json' },
                //     body: JSON.stringify({ firstName, lastName, email, password, accountType })
                // });
                // const result = await response.json();

                // For demo, create new user
                const newUser = {
                    id: nextUserId++,
                    firstName,
                    lastName,
                    email,
                    password, // In real app, this would be hashed
                    accountType,
                    isActive: true,
                    createdAt: new Date().toISOString().split('T')[0]
                };

                users.push(newUser);
                localStorage.setItem('gallery_users', JSON.stringify(users));

                showMessage('Account created successfully! You can now log in.', 'success');
                showPage('login');
                
                // Clear form
                document.getElementById('signupFirstName').value = '';
                document.getElementById('signupLastName').value = '';
                document.getElementById('signupEmail').value = '';
                document.getElementById('signupPassword').value = '';
                document.getElementById('signupConfirmPassword').value = '';
                document.getElementById('accountType').value = '';
                document.getElementById('agreeTerms').checked = false;
                
            } catch (error) {
                console.error('Signup error:', error);
                showMessage('Account creation failed. Please try again.', 'error');
            }
        }

        async function logout() {
            try {
                // In PHP version, this would destroy session/token
                // await fetch(API_ENDPOINTS.LOGOUT, { method: 'POST' });

                currentUser = null;
                isAuthenticated = false;
                localStorage.removeItem('gallery_user');
                
                updateUIForGuestUser();
                showMessage('You have been logged out successfully.', 'success');
                showPage('home');
            } catch (error) {
                console.error('Logout error:', error);
                showMessage('Logout failed. Please try again.', 'error');
            }
        }

        // Utility functions
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
        }

        function checkAuthAndShowManagement() {
            if (isAuthenticated) {
                showManagementSection();
            } else {
                showMessage('Please log in to access the management features.', 'error');
                showPage('login');
            }
        }

        // Database functions (ready for PHP integration)
        async function loadArtworksFromDatabase() {
            try {
                // In PHP version, this would fetch from MySQL database
                // const response = await fetch(API_ENDPOINTS.GET_ARTWORKS);
                // const data = await response.json();
                // artworks = data.artworks;
                
                // For now, using local storage as fallback
                const savedArtworks = localStorage.getItem('gallery_artworks');
                const savedUsers = localStorage.getItem('gallery_users');
                
                if (savedArtworks) {
                    artworks = JSON.parse(savedArtworks);
                    nextId = Math.max(...artworks.map(a => a.id)) + 1;
                }
                
                if (savedUsers) {
                    users = JSON.parse(savedUsers);
                    nextUserId = Math.max(...users.map(u => u.id)) + 1;
                }
                
                displayArtworks();
                displayFeaturedArtworks();
                updateGalleryStats();
                displayArtistProfiles();
                updateArtistStats();
            } catch (error) {
                console.error('Error loading artworks:', error);
                showMessage('Error loading artworks from database', 'error');
            }
        }

        async function saveArtworkToDatabase(artworkData, isUpdate = false) {
            try {
                // In PHP version, this would save to MySQL database
                // const endpoint = isUpdate ? API_ENDPOINTS.UPDATE_ARTWORK : API_ENDPOINTS.ADD_ARTWORK;
                // const response = await fetch(endpoint, {
                //     method: 'POST',
                //     headers: { 'Content-Type': 'application/json' },
                //     body: JSON.stringify(artworkData)
                // });
                // const result = await response.json();
                
                // For now, using local storage as fallback
                localStorage.setItem('gallery_artworks', JSON.stringify(artworks));
                return { success: true };
            } catch (error) {
                console.error('Error saving artwork:', error);
                throw error;
            }
        }

        async function deleteArtworkFromDatabase(artworkId) {
            try {
                // In PHP version, this would delete from MySQL database
                // const response = await fetch(`${API_ENDPOINTS.DELETE_ARTWORK}?id=${artworkId}`, {
                //     method: 'DELETE'
                // });
                // const result = await response.json();
                
                // For now, using local storage as fallback
                localStorage.setItem('gallery_artworks', JSON.stringify(artworks));
                return { success: true };
            } catch (error) {
                console.error('Error deleting artwork:', error);
                throw error;
            }
        }

        // Page navigation
        function showPage(pageName) {
            // Hide all pages
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            
            // Show selected page
            document.getElementById(pageName + 'Page').classList.add('active');
            
            // Update navigation
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            
            // Find and activate the correct nav link
            const navButtons = document.querySelectorAll('.nav-link');
            navButtons.forEach(button => {
                if (button.textContent.toLowerCase().includes(pageName.toLowerCase())) {
                    button.classList.add('active');
                }
            });
            
            // Scroll to top
            window.scrollTo(0, 0);
        }

        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('hidden');
        }

        // Show add form
        function showAddForm() {
            if (!isAuthenticated) {
                showMessage('Please log in to add artworks.', 'error');
                showPage('login');
                return;
            }
            document.getElementById('addForm').scrollIntoView({ behavior: 'smooth' });
        }

        // Show all artworks
        function showAllArtworks() {
            if (!isAuthenticated) {
                showMessage('Please log in to view all artworks.', 'error');
                showPage('login');
                return;
            }
            document.getElementById('artworksList').scrollIntoView({ behavior: 'smooth' });
        }

        // Show featured artworks section
        function showFeaturedArtworks() {
            document.getElementById('featuredSection').scrollIntoView({ behavior: 'smooth' });
        }

        // Show management section
        function showManagementSection() {
            if (!isAuthenticated) {
                showMessage('Please log in to access management features.', 'error');
                showPage('login');
                return;
            }
            document.getElementById('managementSection').scrollIntoView({ behavior: 'smooth' });
        }

        // Add new artwork
        async function addArtwork(event) {
            event.preventDefault();
            
            if (!isAuthenticated) {
                showMessage('Please log in to add artworks.', 'error');
                showPage('login');
                return;
            }
            
            const title = document.getElementById('title').value;
            const artist = document.getElementById('artist').value;
            const year = parseInt(document.getElementById('year').value);
            const medium = document.getElementById('medium').value;
            const price = parseFloat(document.getElementById('price').value);

            const newArtwork = {
                id: nextId++,
                title,
                artist,
                year,
                medium,
                price,
                userId: currentUser.id,
                created_at: new Date().toISOString().split('T')[0],
                updated_at: new Date().toISOString().split('T')[0]
            };

            try {
                artworks.push(newArtwork);
                await saveArtworkToDatabase(newArtwork);
                
                displayArtworks();
                displayFeaturedArtworks();
                updateGalleryStats();
                displayArtistProfiles();
                updateArtistStats();
                clearForm();
                showMessage('Artwork added successfully!', 'success');
            } catch (error) {
                // Remove from local array if database save failed
                artworks.pop();
                nextId--;
                showMessage('Error adding artwork to database', 'error');
            }
        }

        // Clear form
        function clearForm() {
            document.getElementById('title').value = '';
            document.getElementById('artist').value = '';
            document.getElementById('year').value = '';
            document.getElementById('medium').value = '';
            document.getElementById('price').value = '';
        }

        // Display all artworks
        function displayArtworks() {
            const container = document.getElementById('artworksContainer');
            
            if (artworks.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h4 class="text-xl font-medium text-gray-900 mb-2">No artworks yet</h4>
                        <p class="text-gray-600">Add your first artwork to get started!</p>
                    </div>
                `;
                return;
            }

            const artworksHtml = artworks.map(artwork => `
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 hover:shadow-md transition-shadow duration-200 slide-in">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <h4 class="text-xl font-bold text-gray-900 mb-2">${artwork.title}</h4>
                            <div class="space-y-1 text-gray-600">
                                <p><span class="font-medium">Artist:</span> ${artwork.artist}</p>
                                <p><span class="font-medium">Year:</span> ${artwork.year}</p>
                                <p><span class="font-medium">Medium:</span> ${artwork.medium}</p>
                                <p class="text-lg font-bold text-purple-600">$${artwork.price.toFixed(2)}</p>
                            </div>
                        </div>
                        <div class="flex space-x-2 ml-4">
                            <button onclick="editArtwork(${artwork.id})" class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 p-2 rounded-lg transition-colors duration-200" title="Edit artwork">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button onclick="deleteArtwork(${artwork.id})" class="bg-red-100 hover:bg-red-200 text-red-700 p-2 rounded-lg transition-colors duration-200" title="Delete artwork">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');

            container.innerHTML = `
                <div class="mb-6 flex justify-between items-center">
                    <p class="text-gray-600">Total artworks: <span class="font-bold text-purple-600">${artworks.length}</span></p>
                    <p class="text-gray-600">Total value: <span class="font-bold text-purple-600">$${artworks.reduce((sum, artwork) => sum + artwork.price, 0).toFixed(2)}</span></p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    ${artworksHtml}
                </div>
            `;
        }

        // Display featured artworks (first 3)
        function displayFeaturedArtworks() {
            const container = document.getElementById('featuredArtworks');
            const featuredArtworks = artworks.slice(0, 3);
            
            if (featuredArtworks.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h4 class="text-xl font-medium text-gray-900 mb-2">No artworks to display</h4>
                        <p class="text-gray-600">Add some artworks to see them featured here!</p>
                    </div>
                `;
                return;
            }

            const featuredHtml = featuredArtworks.map(artwork => `
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="h-48 bg-gradient-to-br from-purple-100 to-indigo-100 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-16 h-16 text-purple-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-purple-600 font-medium">${artwork.medium}</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-900 mb-2">${artwork.title}</h4>
                        <p class="text-gray-600 mb-3">by ${artwork.artist}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">${artwork.year}</span>
                            <span class="text-lg font-bold text-purple-600">$${artwork.price.toFixed(2)}</span>
                        </div>
                    </div>
                </div>
            `).join('');

            container.innerHTML = featuredHtml;
        }

        // Update gallery statistics
        function updateGalleryStats() {
            const totalArtworks = artworks.length;
            const uniqueArtists = [...new Set(artworks.map(artwork => artwork.artist))].length;
            const totalValue = artworks.reduce((sum, artwork) => sum + artwork.price, 0);
            const uniqueMediums = [...new Set(artworks.map(artwork => artwork.medium))].length;

            document.getElementById('totalArtworks').textContent = totalArtworks;
            document.getElementById('totalArtists').textContent = uniqueArtists;
            document.getElementById('totalValue').textContent = `$${totalValue.toFixed(2)}`;
            document.getElementById('totalMediums').textContent = uniqueMediums;
        }

        // Edit artwork
        function editArtwork(id) {
            if (!isAuthenticated) {
                showMessage('Please log in to edit artworks.', 'error');
                showPage('login');
                return;
            }

            const artwork = artworks.find(a => a.id === id);
            if (!artwork) return;

            document.getElementById('editId').value = artwork.id;
            document.getElementById('editTitle').value = artwork.title;
            document.getElementById('editArtist').value = artwork.artist;
            document.getElementById('editYear').value = artwork.year;
            document.getElementById('editMedium').value = artwork.medium;
            document.getElementById('editPrice').value = artwork.price;

            document.getElementById('addForm').classList.add('hidden');
            document.getElementById('editForm').classList.remove('hidden');
            document.getElementById('editForm').scrollIntoView({ behavior: 'smooth' });
        }

        // Update artwork
        async function updateArtwork(event) {
            event.preventDefault();
            
            if (!isAuthenticated) {
                showMessage('Please log in to update artworks.', 'error');
                showPage('login');
                return;
            }
            
            const id = parseInt(document.getElementById('editId').value);
            const title = document.getElementById('editTitle').value;
            const artist = document.getElementById('editArtist').value;
            const year = parseInt(document.getElementById('editYear').value);
            const medium = document.getElementById('editMedium').value;
            const price = parseFloat(document.getElementById('editPrice').value);

            const artworkIndex = artworks.findIndex(a => a.id === id);
            if (artworkIndex !== -1) {
                const originalArtwork = { ...artworks[artworkIndex] };
                const updatedArtwork = { 
                    id, 
                    title, 
                    artist, 
                    year, 
                    medium, 
                    price,
                    userId: originalArtwork.userId,
                    created_at: originalArtwork.created_at,
                    updated_at: new Date().toISOString().split('T')[0]
                };

                try {
                    artworks[artworkIndex] = updatedArtwork;
                    await saveArtworkToDatabase(updatedArtwork, true);
                    
                    displayArtworks();
                    displayFeaturedArtworks();
                    updateGalleryStats();
                    displayArtistProfiles();
                    updateArtistStats();
                    cancelEdit();
                    showMessage('Artwork updated successfully!', 'success');
                } catch (error) {
                    // Restore original artwork if database save failed
                    artworks[artworkIndex] = originalArtwork;
                    showMessage('Error updating artwork in database', 'error');
                }
            }
        }

        // Cancel edit
        function cancelEdit() {
            document.getElementById('editForm').classList.add('hidden');
            document.getElementById('addForm').classList.remove('hidden');
        }

        // Delete artwork
        async function deleteArtwork(id) {
            if (!isAuthenticated) {
                showMessage('Please log in to delete artworks.', 'error');
                showPage('login');
                return;
            }

            const artwork = artworks.find(a => a.id === id);
            if (!artwork) return;

            if (confirm(`Are you sure you want to delete "${artwork.title}" by ${artwork.artist}?`)) {
                const originalArtworks = [...artworks];
                
                try {
                    artworks = artworks.filter(a => a.id !== id);
                    await deleteArtworkFromDatabase(id);
                    
                    displayArtworks();
                    displayFeaturedArtworks();
                    updateGalleryStats();
                    displayArtistProfiles();
                    updateArtistStats();
                    showMessage('Artwork deleted successfully!', 'success');
                } catch (error) {
                    // Restore original artworks if database delete failed
                    artworks = originalArtworks;
                    showMessage('Error deleting artwork from database', 'error');
                }
            }
        }

        // Submit contact form
        async function submitContactForm(event) {
            event.preventDefault();
            
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;

            const contactData = {
                firstName,
                lastName,
                email,
                subject,
                message,
                submitted_at: new Date().toISOString()
            };

            try {
                // In PHP version, this would send email and save to database
                // const response = await fetch(API_ENDPOINTS.CONTACT_FORM, {
                //     method: 'POST',
                //     headers: { 'Content-Type': 'application/json' },
                //     body: JSON.stringify(contactData)
                // });
                // const result = await response.json();

                // For now, just save to local storage as demo
                const savedContacts = JSON.parse(localStorage.getItem('gallery_contacts') || '[]');
                savedContacts.push(contactData);
                localStorage.setItem('gallery_contacts', JSON.stringify(savedContacts));

                // Clear form
                document.getElementById('firstName').value = '';
                document.getElementById('lastName').value = '';
                document.getElementById('email').value = '';
                document.getElementById('subject').value = '';
                document.getElementById('message').value = '';

                showMessage('Thank you for your message! We\'ll get back to you soon.', 'success');
            } catch (error) {
                console.error('Error submitting contact form:', error);
                showMessage('Error sending message. Please try again.', 'error');
            }
        }

        // Display artist profiles
        function displayArtistProfiles() {
            const container = document.getElementById('artistProfiles');
            
            // Group artworks by artist
            const artistsMap = new Map();
            artworks.forEach(artwork => {
                if (!artistsMap.has(artwork.artist)) {
                    artistsMap.set(artwork.artist, {
                        name: artwork.artist,
                        artworks: [],
                        totalValue: 0,
                        mediums: new Set()
                    });
                }
                const artist = artistsMap.get(artwork.artist);
                artist.artworks.push(artwork);
                artist.totalValue += artwork.price;
                artist.mediums.add(artwork.medium);
            });

            const artists = Array.from(artistsMap.values());
            
            if (artists.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h4 class="text-xl font-medium text-gray-900 mb-2">No artists to display</h4>
                        <p class="text-gray-600">Add some artworks to see artist profiles here!</p>
                    </div>
                `;
                return;
            }

            const artistsHtml = artists.map(artist => {
                const initials = artist.name.split(' ').map(n => n[0]).join('').toUpperCase();
                const averagePrice = artist.totalValue / artist.artworks.length;
                const mediumsList = Array.from(artist.mediums).slice(0, 3).join(', ');
                const latestArtwork = artist.artworks.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))[0];
                
                return `
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="bg-gradient-to-br from-purple-100 to-indigo-100 p-8 text-center">
                            <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                <span class="text-2xl font-bold text-white">${initials}</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">${artist.name}</h3>
                            <p class="text-purple-600 font-medium">${artist.artworks.length} artwork${artist.artworks.length !== 1 ? 's' : ''}</p>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Total Value:</span>
                                    <span class="font-bold text-purple-600">$${artist.totalValue.toFixed(2)}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Avg. Price:</span>
                                    <span class="font-medium text-gray-900">$${averagePrice.toFixed(2)}</span>
                                </div>
                                <div class="flex justify-between items-start">
                                    <span class="text-gray-600">Mediums:</span>
                                    <span class="font-medium text-gray-900 text-right text-sm">${mediumsList}</span>
                                </div>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-4">
                                <h4 class="text-sm font-medium text-gray-900 mb-2">Latest Work:</h4>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="font-medium text-gray-900 text-sm">${latestArtwork.title}</p>
                                    <p class="text-gray-600 text-xs">${latestArtwork.year} • ${latestArtwork.medium}</p>
                                    <p class="text-purple-600 font-bold text-sm mt-1">$${latestArtwork.price.toFixed(2)}</p>
                                </div>
                            </div>
                            
                            <div class="mt-4 flex space-x-2">
                                <button onclick="viewArtistWorks('${artist.name}')" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                                    View Works
                                </button>
                                <button onclick="showPage('contact')" class="flex-1 border border-purple-600 text-purple-600 hover:bg-purple-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                                    Contact
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            container.innerHTML = artistsHtml;
        }

        // Update artist statistics
        function updateArtistStats() {
            const artistsMap = new Map();
            const mediumCount = new Map();
            
            artworks.forEach(artwork => {
                artistsMap.set(artwork.artist, true);
                mediumCount.set(artwork.medium, (mediumCount.get(artwork.medium) || 0) + 1);
            });

            const totalFeaturedArtists = artistsMap.size;
            const totalArtistArtworks = artworks.length;
            const averagePrice = artworks.length > 0 ? artworks.reduce((sum, artwork) => sum + artwork.price, 0) / artworks.length : 0;
            
            // Find most popular medium
            let mostPopularMedium = '-';
            let maxCount = 0;
            mediumCount.forEach((count, medium) => {
                if (count > maxCount) {
                    maxCount = count;
                    mostPopularMedium = medium;
                }
            });

            document.getElementById('totalFeaturedArtists').textContent = totalFeaturedArtists;
            document.getElementById('totalArtistArtworks').textContent = totalArtistArtworks;
            document.getElementById('averageArtworkPrice').textContent = `$${averagePrice.toFixed(2)}`;
            document.getElementById('mostPopularMedium').textContent = mostPopularMedium;
        }

        // View specific artist's works
        function viewArtistWorks(artistName) {
            if (!isAuthenticated) {
                showMessage('Please log in to view detailed artist information.', 'error');
                showPage('login');
                return;
            }
            
            // Filter artworks by artist and scroll to management section
            showPage('home');
            setTimeout(() => {
                checkAuthAndShowManagement();
                // You could add filtering functionality here
                showMessage(`Showing all works by ${artistName}`, 'success');
            }, 500);
        }

        // Show message
        function showMessage(message, type) {
            const container = document.getElementById('messageContainer');
            const messageDiv = document.createElement('div');
            
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            
            messageDiv.className = `${bgColor} text-white px-6 py-3 rounded-lg shadow-lg mb-4 fade-in`;
            messageDiv.innerHTML = `
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>${message}</span>
                </div>
            `;
            
            container.appendChild(messageDiv);
            
            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        }
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'96839d3944fcd051',t:'MTc1NDAzMzI1OS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>

