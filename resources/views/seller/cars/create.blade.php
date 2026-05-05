@extends('layouts.seller')

@section('title', 'إضافة سيارة جديدة')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">إضافة سيارة جديدة</h1>
    <p class="text-gray-600">أدخل بيانات السيارة التي تريد بيعها</p>
</div>

<div class="bg-white rounded-lg shadow-lg p-6">
    <form action="{{ route('seller.cars.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- عنوان الإعلان -->
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-bold mb-2">عنوان الإعلان <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                       placeholder="مثال: تويوتا كامري 2020">
                @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- الوصف -->
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-bold mb-2">وصف السيارة <span class="text-red-500">*</span></label>
                <textarea name="description" rows="5"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                          placeholder="اكتب وصفاً مفصلاً عن السيارة...">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- السعر -->
            <div>
               <label class="block text-gray-700 font-bold mb-2">السعر ($) <span class="text-red-500">*</span></label>
<input type="number" name="price" value="{{ old('price') }}"
       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
       placeholder="مثال: 25000">
<p class="text-gray-500 text-sm mt-1">السعر بالدولار الأمريكي ($)</p>
                @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- الماركة -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">الماركة <span class="text-red-500">*</span></label>
                <select name="brand_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">اختر الماركة</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
                @error('brand_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- سنة الإنتاج -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">سنة الإنتاج <span class="text-red-500">*</span></label>
                <select name="year" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">اختر السنة</option>
                    @for($year = date('Y'); $year >= 1990; $year--)
                        <option value="{{ $year }}" {{ old('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>
                @error('year') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- عدد الكيلومترات -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">عدد الكيلومترات <span class="text-red-500">*</span></label>
                <input type="number" name="mileage" value="{{ old('mileage') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="مثال: 50000">
                @error('mileage') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- نوع الوقود -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">نوع الوقود <span class="text-red-500">*</span></label>
                <select name="fuel_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">اختر نوع الوقود</option>
                    <option value="بنزين" {{ old('fuel_type') == 'بنزين' ? 'selected' : '' }}>بنزين</option>
                    <option value="ديزل" {{ old('fuel_type') == 'ديزل' ? 'selected' : '' }}>ديزل</option>
                    <option value="كهرباء" {{ old('fuel_type') == 'كهرباء' ? 'selected' : '' }}>كهرباء</option>
                    <option value="هايبرد" {{ old('fuel_type') == 'هايبرد' ? 'selected' : '' }}>هايبرد</option>
                </select>
                @error('fuel_type') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- ناقل الحركة -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">ناقل الحركة <span class="text-red-500">*</span></label>
                <select name="transmission" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">اختر ناقل الحركة</option>
                    <option value="عادي" {{ old('transmission') == 'عادي' ? 'selected' : '' }}>عادي</option>
                    <option value="أوتوماتيك" {{ old('transmission') == 'أوتوماتيك' ? 'selected' : '' }}>أوتوماتيك</option>
                </select>
                @error('transmission') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- اللون -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">اللون <span class="text-red-500">*</span></label>
                <input type="text" name="color" value="{{ old('color') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="مثال: أبيض، أسود، فضي">
                @error('color') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- الحالة -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">الحالة <span class="text-red-500">*</span></label>
                <select name="condition" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">اختر الحالة</option>
                    <option value="جديد" {{ old('condition') == 'جديد' ? 'selected' : '' }}>جديد</option>
                    <option value="مستعمل" {{ old('condition') == 'مستعمل' ? 'selected' : '' }}>مستعمل</option>
                </select>
                @error('condition') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- الصور -->
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-bold mb-2">صور السيارة <span class="text-red-500">*</span></label>
                <input type="file" name="images[]" multiple accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-gray-500 text-sm mt-1">يمكنك اختيار عدة صور (أول صورة ستكون الرئيسية)</p>
                @error('images.*') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('seller.cars.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition ml-3">
                إلغاء
            </a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save ml-2"></i> إضافة السيارة
            </button>
        </div>
    </form>
</div>
@endsection
