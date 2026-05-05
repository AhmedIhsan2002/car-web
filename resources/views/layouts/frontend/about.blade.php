@extends('layouts.app')

@section('title', 'من نحن - سوق السيارات')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">من نحن</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            نقدم لكم منصة متكاملة لبيع وشراء السيارات المستعملة بكل ثقة وأمان
        </p>
    </div>

    <!-- Our Story -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">قصتنا</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                تأسس سوق السيارات عام 2020 بهدف تسهيل عملية بيع وشراء السيارات المستعملة في العالم العربي،
                وجمعنا بين البائعين والمشترين في منصة واحدة موثوقة وآمنة.
            </p>
            <p class="text-gray-600 leading-relaxed mb-4">
                منذ انطلاقتنا ونحن نعمل على تطوير خدماتنا لتوفير أفضل تجربة للمستخدمين،
                من خلال توفير معلومات دقيقة عن السيارات، وصور واضحة، وتفاصيل كاملة.
            </p>
            <p class="text-gray-600 leading-relaxed">
                اليوم، نحن فخورون بكوننا الوجهة الأولى لبيع وشراء السيارات المستعملة،
                ونخدم آلاف المستخدمين شهرياً.
            </p>
        </div>
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg p-8 text-white text-center">
            <i class="fas fa-chart-line text-6xl mb-4"></i>
            <div class="grid grid-cols-2 gap-6 mt-6">
                <div>
                    <div class="text-3xl font-bold">+10K</div>
                    <div class="text-sm">سيارة مباعة</div>
                </div>
                <div>
                    <div class="text-3xl font-bold">+5K</div>
                    <div class="text-sm">بائع نشط</div>
                </div>
                <div>
                    <div class="text-3xl font-bold">+20K</div>
                    <div class="text-sm">مشتري سعيد</div>
                </div>
                <div>
                    <div class="text-3xl font-bold">+50</div>
                    <div class="text-sm">مدينة مغطاة</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Mission & Vision -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-gray-50 rounded-lg p-6 border-r-4 border-blue-600">
            <i class="fas fa-bullseye text-3xl text-blue-600 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-800 mb-3">رؤيتنا</h3>
            <p class="text-gray-600">
                أن نكون المنصة الأولى والأكثر ثقة في العالم العربي لبيع وشراء السيارات،
                وأن نساهم في تحويل تجربة بيع وشراء السيارات إلى تجربة رقمية سلسة وآمنة.
            </p>
        </div>
        <div class="bg-gray-50 rounded-lg p-6 border-r-4 border-green-600">
            <i class="fas fa-heart text-3xl text-green-600 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-800 mb-3">رسالتنا</h3>
            <p class="text-gray-600">
                تسهيل عملية بيع وشراء السيارات المستعملة من خلال منصة رقمية موثوقة،
                وضمان الشفافية والأمان لجميع المستخدمين.
            </p>
        </div>
    </div>

    <!-- Our Values -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">قيمنا</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-4">
                <i class="fas fa-check-circle text-4xl text-blue-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">الثقة</h3>
                <p class="text-gray-600 text-sm">نبني ثقتك معنا من خلال الشفافية والمصداقية</p>
            </div>
            <div class="text-center p-4">
                <i class="fas fa-bolt text-4xl text-blue-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">السرعة</h3>
                <p class="text-gray-600 text-sm">نسهل عملية البيع والشراء بسرعة وكفاءة</p>
            </div>
            <div class="text-center p-4">
                <i class="fas fa-handshake text-4xl text-blue-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">الالتزام</h3>
                <p class="text-gray-600 text-sm">نلتزم بتقديم أفضل الخدمات لعملائنا</p>
            </div>
        </div>
    </div>
</div>
@endsection
