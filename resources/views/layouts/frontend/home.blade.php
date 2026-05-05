@extends('layouts.app')

@section('title', 'سوق السيارات')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">مرحباً بك في سوق السيارات</h1>
        <p class="text-xl text-gray-600">أكبر سوق لبيع وشراء السيارات المستعملة</p>
    </div>

    <div class="bg-blue-50 rounded-lg p-8 text-center mb-12">
        <h2 class="text-2xl font-bold text-blue-800 mb-4">ابحث عن سيارتك المثالية</h2>
        <form action="{{ route('cars.search') }}" method="GET" class="max-w-2xl mx-auto">
            <div class="flex gap-4">
                <input type="text" name="keyword" placeholder="ابحث بالماركة، الموديل..."
                       class="flex-1 px-4 py-3 rounded-lg border border-gray-300">
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search ml-2"></i> بحث
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($latestCars ?? [] as $car)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-4">
                    <h3 class="text-lg font-bold">{{ $car->title }}</h3>
                    <span class="text-2xl font-bold text-blue-600">{{ App\Helpers\CurrencyHelper::formatDollar($car->price) }}</span>
                    <p class="text-gray-600 text-sm">{{ $car->year }} • {{ $car->mileage }} كم</p>
                    <a href="{{ route('cars.show', $car->id) }}" class="block mt-3 text-center bg-blue-600 text-white py-2 rounded">
                        تفاصيل
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500">لا توجد سيارات حالياً</p>
                <a href="{{ route('register') }}" class="text-blue-600 mt-2 inline-block">سجل كبائع وأضف سيارتك</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
