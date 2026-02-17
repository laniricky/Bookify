<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Book Marketplace')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-primary-50 font-sans text-gray-800" x-data="{ mobileMenuOpen: false }">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-2xl font-bold font-serif text-primary-800">
                        📚 Bookify
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex md:items-center md:space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition">Home</a>
                    <a href="{{ route('marketplace.index') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition">Browse Books</a>
                    <a href="{{ route('stores.index') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition">Bookstores</a>
                    
                    @auth
                        <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition relative">
                            🛒 Cart
                            @if(auth()->user()->cart && auth()->user()->cart->items->count() > 0)
                                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-2 -translate-y-1 bg-primary-600 rounded-full">
                                    {{ auth()->user()->cart->item_count }}
                                </span>
                            @endif
                        </a>
                        
                        @if(auth()->user()->isSeller())
                            <a href="{{ route('seller.dashboard') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition">Seller Dashboard</a>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition">Admin Panel</a>
                        @else
                            <a href="{{ route('buyer.profile') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition">Profile</a>
                        @endif
                        
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition">Sign Up</a>
                        <a href="{{ route('seller.register') }}" class="border border-primary-600 text-primary-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-50 transition">Sell Books</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 hover:text-primary-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden bg-white border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Home</a>
                <a href="{{ route('marketplace.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Browse Books</a>
                <a href="{{ route('stores.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Bookstores</a>
                
                @auth
                    <a href="{{ route('cart.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Cart</a>
                    
                    @if(auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Seller Dashboard</a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Admin Panel</a>
                    @else
                        <a href="{{ route('buyer.profile') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Profile</a>
                    @endif
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Login</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Sign Up</a>
                    <a href="{{ route('seller.register') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Sell Books</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('success') }}</span>
                <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <span class="text-2xl">&times;</span>
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('error') }}</span>
                <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <span class="text-2xl">&times;</span>
                </button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Bookify</h3>
                    <p class="text-gray-400">Your trusted multi-vendor book marketplace</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('marketplace.index') }}" class="hover:text-white transition">Browse Books</a></li>
                        <li><a href="{{ route('seller.register') }}" class="hover:text-white transition">Become a Seller</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">For Sellers</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('seller.register') }}" class="hover:text-white transition">Register</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Seller Login</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Important Note</h4>
                    <p class="text-gray-400 text-sm">No payment processing. Sellers contact buyers directly to arrange payment and delivery.</p>
                </div>
            </div>
           <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Bookify. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
