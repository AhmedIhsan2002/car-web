

@extends('layouts.app')

@section('title', 'اتصل بنا - سوق السيارات')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">اتصل بنا</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            نحن هنا لمساعدتك! تواصل معنا لأي استفسار أو اقتراح
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Contact Info -->
        <div class="md:col-span-1 space-y-6">
            <div class="bg-blue-50 rounded-lg p-6 text-center">
                <i class="fas fa-phone-alt text-3xl text-blue-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">اتصل بنا</h3>
                <p class="text-gray-600">+966 12 345 6789</p>
                <p class="text-gray-600">+966 98 765 4321</p>
            </div>

            <div class="bg-green-50 rounded-lg p-6 text-center">
                <i class="fas fa-envelope text-3xl text-green-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">البريد الإلكتروني</h3>
                <p class="text-gray-600">info@cars-market.com</p>
                <p class="text-gray-600">support@cars-market.com</p>
            </div>

            <div class="bg-purple-50 rounded-lg p-6 text-center">
                <i class="fas fa-map-marker-alt text-3xl text-purple-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">العنوان</h3>
                <p class="text-gray-600">الرياض، المملكة العربية السعودية</p>
                <p class="text-gray-600">برج الأعمال، الطابق 5</p>
            </div>

            <div class="bg-yellow-50 rounded-lg p-6 text-center">
                <i class="fas fa-clock text-3xl text-yellow-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">ساعات العمل</h3>
                <p class="text-gray-600">الأحد - الخميس: 9 ص - 6 م</p>
                <p class="text-gray-600">السبت: 10 ص - 2 م</p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">أرسل لنا رسالة</h2>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="name" class="block text-gray-700 font-bold mb-2">الاسم <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                                   required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-gray-700 font-bold mb-2">البريد الإلكتروني <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                                   required>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="phone" class="block text-gray-700 font-bold mb-2">رقم الهاتف</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-6">
                        <label for="message" class="block text-gray-700 font-bold mb-2">الرسالة <span class="text-red-500">*</span></label>
                        <textarea name="message" id="message" rows="5"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('message') border-red-500 @enderror"
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition w-full md:w-auto">
                        <i class="fas fa-paper-plane ml-2"></i> إرسال الرسالة
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="mt-12">
        <div class="bg-gray-200 rounded-lg h-96 overflow-hidden">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3624.198266759941!2d46.675247!3d24.713551!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f0382c5e7e7e7%3A0x0!2zMjTCsDQyJzQ4LjgiTiA0NsKwNDAnMzAuOSJF!5e0!3m2!1sen!2ssa!4v1640000000000!5m2!1sen!2ssa"
                width="100%"
                height="100%"
                style="border:0;"
                allowfullscreen=""
                loading="lazy">
            </iframe>
        </div>
    </div>
</div>
@endsection
