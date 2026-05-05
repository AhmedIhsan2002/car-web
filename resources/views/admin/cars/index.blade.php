@extends('layouts.admin')

@section('title', 'إدارة السيارات')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">إدارة السيارات</h1>
    <p class="text-gray-600">عرض وإدارة جميع السيارات المعروضة للبيع</p>
</div>

<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السيارة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">البائع</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السعر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السنة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المشاهدات</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($cars as $car)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-600">{{ $loop->iteration }}</td>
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
                        <td class="px-6 py-4 text-blue-600">{{ number_format($car->price) }} ريال</td>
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
                            <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذه السيارة؟')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-200">
        {{ $cars->links() }}
    </div>
</div>
@endsection
