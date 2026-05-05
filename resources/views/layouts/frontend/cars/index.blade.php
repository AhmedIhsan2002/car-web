@extends('layouts.app')

@section('title', 'قائمة السيارات - سوق السيارات')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">جميع السيارات</h1>
        <div class="text-gray-600">
            <i class="fas fa-car ml-1"></i> {{ $cars->total() }} سيارة
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="lg:w-1/4">
            <div class="bg-white rounded-lg shadow-lg p-4 sticky top-20">
                <h3 class="font-bold text-lg mb-4 pb-2 border-b">فلترة النتائج</h3>

                <form method="GET" action="{{ route('cars.index') }}">
                    <!-- Brand Filter -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">الماركة</label>
                        <select name="brand" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">الكل</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">نطاق السعر</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" placeholder="الحد الأدنى"
                                   value="{{ request('min_price') }}"
                                   class="px-3 py-2 border rounded-lg">
                            <input type="number" name="max_price" placeholder="الحد الأعلى"
                                   value="{{ request('max_price') }}"
                                   class="px-3 py-2 border rounded-lg">
                        </div>
                    </div>

                    <!-- Year Filter -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">سنة الإنتاج</label>
                        <select name="year" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">الكل</option>
                            @for($year = date('Y'); $year >= 2000; $year--)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <!-- Fuel Type -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">نوع الوقود</label>
                        <select name="fuel_type" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">الكل</option>
                            <option value="بنزين" {{ request('fuel_type') == 'بنزين' ? 'selected' : '' }}>بنزين</option>
                            <option value="ديزل" {{ request('fuel_type') == 'ديزل' ? 'selected' : '' }}>ديزل</option>
                            <option value="كهرباء" {{ request('fuel_type') == 'كهرباء' ? 'selected' : '' }}>كهرباء</option>
                            <option value="هايبرد" {{ request('fuel_type') == 'هايبرد' ? 'selected' : '' }}>هايبرد</option>
                        </select>
                    </div>

                    <!-- Transmission -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">ناقل الحركة</label>
                        <select name="transmission" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">الكل</option>
                            <option value="عادي" {{ request('transmission') == 'عادي' ? 'selected' : '' }}>عادي</option>
                            <option value="أوتوماتيك" {{ request('transmission') == 'أوتوماتيك' ? 'selected' : '' }}>أوتوماتيك</option>
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">ترتيب حسب</label>
                        <select name="sort" class="w-full px-3 py-2 border rounded-lg">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>الأحدث</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>السعر: من الأقل للأعلى</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>السعر: من الأعلى للأقل</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-search ml-2"></i> تطبيق الفلتر
                    </button>

                    <a href="{{ route('cars.index') }}" class="block text-center text-gray-500 text-sm mt-3 hover:text-gray-700">
                        إعادة تعيين
                    </a>
                </form>
            </div>
        </div>

        <!-- Cars Grid -->
        <div class="lg:w-3/4">
            @if($cars->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($cars as $car)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-custom">
                            <a href="{{ route('cars.show', $car->id) }}">
                                @if($car->images->where('is_primary', true)->first())
                                    <img src="{{ asset('storage/' . $car->images->where('is_primary', true)->first()->image_path) }}"
                                         alt="{{ $car->title }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-300 flex items-center justify-center">
                                        <i class="fas fa-car text-6xl text-gray-500"></i>
                                    </div>
                                @endif
                            </a>
                            <div class="p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">{{ $car->title }}</h3>
                                    @if($car->is_sold)
                                        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded">مباعة</span>
                                    @endif
                                </div>
                                <div class="text-2xl font-bold text-blue-600 mb-2"><span class="text-2xl font-bold text-blue-600">{{ App\Helpers\CurrencyHelper::formatDollar($car->price) }}</span></div>
                                <div class="flex justify-between text-gray-600 text-sm mb-3">
                                    <span><i class="fas fa-calendar ml-1"></i> {{ $car->year }}</span>
                                    <span><i class="fas fa-tachometer-alt ml-1"></i> {{ number_format($car->mileage) }} كم</span>
                                    <span><i class="fas fa-gas-pump ml-1"></i> {{ $car->fuel_type }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-500">
                                        <i class="fas fa-eye ml-1"></i> {{ $car->views_count }} مشاهدة
                                    </span>
                                    <a href="{{ route('cars.show', $car->id) }}" class="text-blue-600 hover:text-blue-800">
                                        تفاصيل <i class="fas fa-arrow-left mr-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $cars->appends(request()->query())->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                    <i class="fas fa-car-side text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-600 mb-2">لا توجد سيارات</h3>
                    <p class="text-gray-500">لم يتم العثور على سيارات تطابق معايير البحث الخاصة بك</p>
                    <a href="{{ route('cars.index') }}" class="inline-block mt-4 text-blue-600 hover:text-blue-800">
                        عرض جميع السيارات
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
