<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'سوق السيارات - بيع وشراء السيارات المستعملة')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- روابط الـ Theme -->
<link rel="stylesheet" href="{{ asset('themes/default/css/theme.css') }}">
<script src="{{ asset('themes/default/js/theme.js') }}" defer></script>

    <!-- Custom CSS -->
    <style>
        /* تخصيص إضافي */
        body {
            font-family: 'Tajawal', system-ui, sans-serif;
        }
        .transition-custom {
            transition: all 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
    </style>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Font - Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    @stack('styles')
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                        🚗 سوق السيارات
                    </a>
                </div>

                <!-- Search Bar - Desktop -->
                <div class="hidden md:block flex-1 max-w-md mx-8">
                    <form action="{{ route('cars.search') }}" method="GET" class="relative">
                        <input type="text" name="keyword" placeholder="ابحث عن سيارة..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="absolute left-3 top-2 text-gray-400">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8 space-x-reverse">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition">الرئيسية</a>
                    <a href="{{ route('cars.index') }}" class="text-gray-700 hover:text-blue-600 transition">السيارات</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 transition">من نحن</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 transition">اتصل بنا</a>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4 space-x-reverse">
                    @auth
                        <div class="relative group">
                            <button class="flex items-center space-x-2 space-x-reverse text-gray-700 hover:text-blue-600">
                                <i class="fas fa-user-circle text-2xl"></i>
                                <span>{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-xl hidden group-hover:block z-50">
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-tachometer-alt ml-2"></i> لوحة التحكم
                                    </a>
                                @elseif(Auth::user()->role === 'seller')
                                    <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-tachometer-alt ml-2"></i> لوحة التحكم
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-right px-4 py-2 text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt ml-2"></i> تسجيل خروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">دخول</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            حساب جديد
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="fixed top-20 right-4 z-50 animate-bounce" id="flash-message">
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
                <i class="fas fa-check-circle ml-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-20 right-4 z-50 animate-bounce" id="flash-message">
            <div class="bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
                <i class="fas fa-exclamation-circle ml-2"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">🚗 سوق السيارات</h3>
                    <p class="text-gray-400">أكبر سوق لبيع وشراء السيارات المستعملة في العالم العربي</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">روابط سريعة</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white">الرئيسية</a></li>
                        <li><a href="{{ route('cars.index') }}" class="hover:text-white">السيارات</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white">من نحن</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">اتصل بنا</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">للبيع</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">كيف تبيع سيارتك؟</a></li>
                        <li><a href="#" class="hover:text-white">شروط البيع</a></li>
                        <li><a href="#" class="hover:text-white">العمولات</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">تابعنا</h4>
                    <div class="flex space-x-4 space-x-reverse">
                        <a href="#" class="text-gray-400 hover:text-white text-2xl"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white text-2xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white text-2xl"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white text-2xl"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} سوق السيارات. جميع الحقوق محفوظة</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // إخفاء رسالة الفلاش بعد 3 ثواني
        setTimeout(function() {
            let flash = document.getElementById('flash-message');
            if(flash) {
                flash.style.display = 'none';
            }
        }, 3000);
    </script>

    @stack('scripts')
</body>
</html>
