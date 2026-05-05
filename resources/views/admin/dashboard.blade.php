@extends('layouts.admin')

@section('title', 'لوحة التحكم - الأدمن')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">لوحة التحكم</h1>
    <p class="text-gray-600">مرحباً بعودتك {{ Auth::user()->name }} 👋</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white card-hover transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-blue-100 text-sm">إجمالي البائعين</p>
                <p class="text-3xl font-bold mt-2">{{ $totalSellers }}</p>
            </div>
            <i class="fas fa-users text-4xl text-blue-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white card-hover transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-green-100 text-sm">إجمالي السيارات</p>
                <p class="text-3xl font-bold mt-2">{{ $totalCars }}</p>
            </div>
            <i class="fas fa-car text-4xl text-green-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white card-hover transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-yellow-100 text-sm">سيارات متاحة</p>
                <p class="text-3xl font-bold mt-2">{{ $activeCars }}</p>
            </div>
            <i class="fas fa-check-circle text-4xl text-yellow-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white card-hover transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-purple-100 text-sm">سيارات مباعة</p>
                <p class="text-3xl font-bold mt-2">{{ $soldCars }}</p>
            </div>
            <i class="fas fa-chart-line text-4xl text-purple-200"></i>
        </div>
    </div>
</div>

<!-- Commission Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">إجمالي العمولات</p>
             <p class="text-2xl font-bold text-gray-800">{{ App\Helpers\CurrencyHelper::formatDollar($totalCommissions) }}</p>
            </div>
            <i class="fas fa-money-bill-wave text-3xl text-gray-400"></i>
        </div>
    </div>

    <div class="bg-yellow-50 rounded-lg shadow-lg p-6 border-r-4 border-yellow-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-yellow-600 text-sm">عمولات معلقة</p>
               <p class="text-2xl font-bold text-yellow-700">{{ App\Helpers\CurrencyHelper::formatDollar($pendingCommissions) }}</p>
            <i class="fas fa-clock text-3xl text-yellow-500"></i>
        </div>
    </div>

    <div class="bg-green-50 rounded-lg shadow-lg p-6 border-r-4 border-green-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-green-600 text-sm">عمولات مدفوعة</p>
               <p class="text-2xl font-bold text-green-700">{{ App\Helpers\CurrencyHelper::formatDollar($paidCommissions) }}</p>
            </div>
            <i class="fas fa-check-circle text-3xl text-green-500"></i>
        </div>
    </div>
</div>

<!-- Recent Cars -->
<div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-800">آخر السيارات المضافة</h3>
        <a href="{{ route('admin.cars.index') }}" class="text-blue-600 text-sm hover:text-blue-800">عرض الكل</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السيارة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">البائع</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السعر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ الإضافة</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentCars as $car)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($car->images->first())
                                    <img src="{{ asset('storage/' . $car->images->first()->image_path) }}"
                                         alt="{{ $car->title }}" class="w-10 h-10 object-cover rounded">
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center">
                                        <i class="fas fa-car text-gray-400 text-sm"></i>
                                    </div>
                                @endif
                                <div class="mr-3">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $car->title }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $car->seller->name ?? '' }}</td>
                        <td class="px-6 py-4 text-blue-600">{{ App\Helpers\CurrencyHelper::formatDollar($car->price) }}</td>
                        <td class="px-6 py-4">
                            @if($car->is_sold)
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">مباعة</span>
                            @else
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">متاحة</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">{{ $car->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">لا توجد سيارات</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Sellers -->
<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-800">آخر البائعين المسجلين</h3>
        <a href="{{ route('admin.sellers.index') }}" class="text-blue-600 text-sm hover:text-blue-800">عرض الكل</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الاسم</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">البريد الإلكتروني</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عدد السيارات</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ التسجيل</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentSellers as $seller)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-800">{{ $seller->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $seller->email }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $seller->cars_count ?? 0 }}</td>
                        <td class="px-6 py-4">
                            @if($seller->is_active)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">نشط</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">موقوف</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">{{ $seller->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">لا يوجد بائعين</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
