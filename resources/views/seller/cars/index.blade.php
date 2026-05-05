@extends('layouts.seller')

@section('title', 'سياراتي - لوحة البائع')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">سياراتي</h1>
        <p class="text-gray-600">إدارة جميع سياراتك المعروضة للبيع</p>
    </div>
    <a href="{{ route('seller.cars.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-plus ml-2"></i> إضافة سيارة جديدة
    </a>
</div>

<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السيارة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السعر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السنة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المشاهدات</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($cars as $car)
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
                       <td class="px-6 py-4 text-blue-600 font-semibold">{{ App\Helpers\CurrencyHelper::formatDollar($car->price) }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $car->year }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ number_format($car->views_count) }}</td>
                        <td class="px-6 py-4">
                            @if($car->is_sold)
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">مباعة</span>
                            @else
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">متاحة</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('cars.show', $car->id) }}" target="_blank" class="text-green-600 hover:text-green-800 ml-3" title="عرض">
                                <i class="fas fa-eye"></i>
                            </a>
<a href="{{ route('seller.cars.edit', $car->id) }}" class="text-blue-600 hover:text-blue-800 ml-3" title="تعديل">
    <i class="fas fa-edit"></i>
</a>
                            @if(!$car->is_sold)
                                <form action="{{ route('seller.cars.markAsSold', $car->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-800 ml-3" title="تعليم كمباعة" onclick="return confirm('هل أنت متأكد من تعليم هذه السيارة كمباعة؟')">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('seller.cars.destroy', $car->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذه السيارة؟')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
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

    <div class="px-6 py-4 border-t border-gray-200">
        {{ $cars->links() }}
    </div>
</div>
@endsection
