@extends('layouts.seller')

@section('title', 'لوحة التحكم - البائع')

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
                <p class="text-blue-100 text-sm">إجمالي السيارات</p>
                <p class="text-3xl font-bold mt-2">{{ $totalCars }}</p>
            </div>
            <i class="fas fa-car text-4xl text-blue-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white card-hover transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-green-100 text-sm">سيارات متاحة</p>
                <p class="text-3xl font-bold mt-2">{{ $activeCars }}</p>
            </div>
            <i class="fas fa-check-circle text-4xl text-green-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white card-hover transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-orange-100 text-sm">سيارات مباعة</p>
                <p class="text-3xl font-bold mt-2">{{ $soldCars }}</p>
            </div>
            <i class="fas fa-chart-line text-4xl text-orange-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white card-hover transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-purple-100 text-sm">إجمالي المشاهدات</p>
                <p class="text-3xl font-bold mt-2">{{ number_format($totalViews) }}</p>
            </div>
            <i class="fas fa-eye text-4xl text-purple-200"></i>
        </div>
    </div>
</div>

<!-- Pending Commission -->
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8">
    <div class="flex justify-between items-center">
        <div>
            <i class="fas fa-money-bill-wave text-yellow-600 text-2xl ml-3"></i>
            <span class="text-yellow-800 font-semibold">العمولات المستحقة:</span>
            <span class="text-yellow-900 font-bold text-xl mr-2">
                {{ \App\Helpers\CurrencyHelper::formatDollar($pendingCommissions) }}
            </span>
        </div>
        <i class="fas fa-info-circle text-yellow-600" title="العمولة 5% من سعر السيارة"></i>
    </div>
</div>

<!-- Recent Cars -->
<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-bold text-gray-800">آخر السيارات المضافة</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السيارة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السعر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السنة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المشاهدات</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentCars as $car)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($car->images->first())
                                    <img src="{{ asset('storage/' . $car->images->first()->image_path) }}"
                                         alt="{{ $car->title }}" class="w-12 h-12 object-cover rounded">
                                @else
                                    <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                        <i class="fas fa-car text-gray-400"></i>
                                    </div>
                                @endif
                                <div class="mr-3">
                                    <p class="font-semibold text-gray-800">{{ $car->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $car->brand->name ?? '' }}</p>
                                </div>
                            </div>
                        </td>
                       <span class="text-yellow-900 font-bold text-xl mr-2">{{ App\Helpers\CurrencyHelper::formatDollar($pendingCommissions) }}</span>
                        <td class="px-6 py-4 text-gray-600">{{ $car->year }}</td>
                        <td class="px-6 py-4">
                            @if($car->is_sold)
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">مباعة</span>
                            @else
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">متاحة</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ number_format($car->views_count) }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('seller.cars.edit', $car->id) }}" class="text-blue-600 hover:text-blue-800 ml-3">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-car-side text-4xl mb-2 block"></i>
                            لا توجد سيارات مضافة بعد
                            <a href="{{ route('seller.cars.create') }}" class="block text-blue-600 mt-2">أضف سيارة الآن</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
