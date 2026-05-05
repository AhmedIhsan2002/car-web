<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة البائع - سوق السيارات')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Tajawal', sans-serif; }
        .sidebar-item:hover { background: #1e40af; transform: translateX(-5px); }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-100">

    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-blue-800 text-white flex-shrink-0">
            <div class="p-4 border-b border-blue-700">
                <h2 class="text-xl font-bold">🚗 سوق السيارات</h2>
                <p class="text-sm text-blue-300">مرحباً {{ Auth::user()->name }}</p>
            </div>
            <nav class="mt-4">
                <a href="{{ route('seller.dashboard') }}" class="sidebar-item block px-4 py-3 hover:bg-blue-700 transition">
                    <i class="fas fa-tachometer-alt ml-2"></i> الرئيسية
                </a>
                <a href="{{ route('seller.cars.index') }}" class="sidebar-item block px-4 py-3 hover:bg-blue-700 transition">
                    <i class="fas fa-car ml-2"></i> سياراتي
                </a>
                <a href="{{ route('seller.cars.create') }}" class="sidebar-item block px-4 py-3 hover:bg-blue-700 transition">
                    <i class="fas fa-plus-circle ml-2"></i> إضافة سيارة
                </a>
                <hr class="my-2 border-blue-700">
                <a href="{{ route('home') }}" class="sidebar-item block px-4 py-3 hover:bg-blue-700 transition">
                    <i class="fas fa-globe ml-2"></i> زيارة الموقع
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="sidebar-item w-full text-right px-4 py-3 hover:bg-red-600 transition">
                        <i class="fas fa-sign-out-alt ml-2"></i> تسجيل خروج
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-6">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex justify-between items-center">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.style.display='none'" class="text-green-700">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex justify-between items-center">
                        <span>{{ session('error') }}</span>
                        <button onclick="this.parentElement.style.display='none'" class="text-red-700">&times;</button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
