@extends('layouts.app')

@section('title', $car->title . ' - سوق السيارات')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600">الرئيسية</a> /
        <a href="{{ route('cars.index') }}" class="hover:text-blue-600">السيارات</a> /
        <span>{{ $car->title }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Images Gallery -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                @if($car->images->count() > 0)
                    <div class="relative">
                        <img id="mainImage" src="{{ asset('storage/' . $car->images->first()->image_path) }}"
                             alt="{{ $car->title }}" class="w-full h-96 object-cover">
                    </div>
                    @if($car->images->count() > 1)
                        <div class="grid grid-cols-4 gap-2 p-4">
                            @foreach($car->images as $image)
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                     alt="{{ $car->title }}"
                                     class="w-full h-24 object-cover rounded cursor-pointer hover:opacity-75 transition"
                                     onclick="document.getElementById('mainImage').src = this.src">
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="w-full h-96 bg-gray-300 flex items-center justify-center">
                        <i class="fas fa-car text-8xl text-gray-500"></i>
                    </div>
                @endif
            </div>
        </div>

        <!-- Car Info -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-20">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $car->title }}</h1>
             <div class="text-3xl font-bold text-blue-600 mb-4">{{ App\Helpers\CurrencyHelper::formatDollar($car->price) }}</div>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">الماركة:</span>
                        <span class="font-semibold">{{ $car->brand->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">سنة الإنتاج:</span>
                        <span class="font-semibold">{{ $car->year }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">عدد الكيلومترات:</span>
                        <span class="font-semibold">{{ number_format($car->mileage) }} كم</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">نوع الوقود:</span>
                        <span class="font-semibold">{{ $car->fuel_type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">ناقل الحركة:</span>
                        <span class="font-semibold">{{ $car->transmission }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">اللون:</span>
                        <span class="font-semibold">{{ $car->color }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">الحالة:</span>
                        <span class="font-semibold">{{ $car->condition }}</span>
                    </div>
                </div>

                @if(!$car->is_sold)
                    <div class="border-t pt-4 mb-4">
                        <h3 class="font-bold text-gray-800 mb-2">معلومات البائع</h3>
                        <div class="space-y-2 text-sm">
                            <div>
                                <i class="fas fa-user text-gray-500 ml-2"></i>
                                <span>{{ $car->seller->name }}</span>
                            </div>
                            @if($car->seller->phone)
                                <div>
                                    <i class="fas fa-phone text-gray-500 ml-2"></i>
                                    <span dir="ltr">{{ $car->seller->phone }}</span>
                                </div>
                            @endif
                            <div>
                                <i class="fas fa-envelope text-gray-500 ml-2"></i>
                                <span>{{ $car->seller->email }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <button onclick="showPhoneNumber()"
                                class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-phone ml-2"></i> إظهار رقم الهاتف
                        </button>
                        <button onclick="copyPhoneNumber()"
                                class="w-full bg-gray-600 text-white py-3 rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-copy ml-2"></i> نسخ رقم الهاتف
                        </button>
                    </div>
                @else
                    <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded-lg text-center">
                        <i class="fas fa-check-circle ml-2"></i>
                        هذه السيارة تم بيعها
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Description -->
    <div class="mt-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">وصف السيارة</h2>
            <p class="text-gray-600 leading-relaxed">{{ $car->description }}</p>
        </div>
    </div>

    <!-- Similar Cars -->
    @if($similarCars->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">سيارات مشابهة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($similarCars as $similarCar)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                        <a href="{{ route('cars.show', $similarCar->id) }}">
                            @if($similarCar->images->where('is_primary', true)->first())
                                <img src="{{ asset('storage/' . $similarCar->images->where('is_primary', true)->first()->image_path) }}"
                                     alt="{{ $similarCar->title }}" class="w-full h-40 object-cover">
                            @else
                                <div class="w-full h-40 bg-gray-300 flex items-center justify-center">
                                    <i class="fas fa-car text-4xl text-gray-500"></i>
                                </div>
                            @endif
                        </a>
                        <div class="p-3">
                            <h3 class="font-bold text-gray-800 text-sm">{{ $similarCar->title }}</h3>
                            <div class="text-blue-600 font-bold">{{ number_format($similarCar->price) }} ريال</div>
                            <div class="text-gray-500 text-xs">{{ $similarCar->year }} • {{ $similarCar->mileage }} كم</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    var phoneNumber = "{{ $car->seller->phone ?? 'غير متوفر' }}";

    function showPhoneNumber() {
        if(phoneNumber !== 'غير متوفر') {
            alert('رقم الهاتف: ' + phoneNumber);
        } else {
            alert('رقم الهاتف غير متوفر');
        }
    }

    function copyPhoneNumber() {
        if(phoneNumber !== 'غير متوفر') {
            navigator.clipboard.writeText(phoneNumber);
            alert('تم نسخ رقم الهاتف');
        } else {
            alert('رقم الهاتف غير متوفر');
        }
    }
</script>
@endsection
