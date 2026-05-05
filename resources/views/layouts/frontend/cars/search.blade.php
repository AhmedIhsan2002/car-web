@extends('layouts.app')

@section('title', 'نتائج البحث')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">نتائج البحث</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($cars ?? [] as $car)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-4">
                    <h3 class="text-lg font-bold">{{ $car->title }}</h3>
                    <p class="text-blue-600 font-bold">{{ number_format($car->price) }} ريال</p>
                    <a href="{{ route('cars.show', $car->id) }}" class="block mt-3 text-center bg-blue-600 text-white py-2 rounded">
                        تفاصيل
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500">لا توجد نتائج مطابقة لبحثك</p>
                <a href="{{ route('cars.index') }}" class="text-blue-600 mt-2 inline-block">عرض جميع السيارات</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
