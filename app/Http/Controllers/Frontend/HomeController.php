<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // الصفحة الرئيسية
    public function index()
    {
        // جلب آخر 6 سيارات مضافين
        $latestCars = Car::where('is_sold', false)
                        ->orderBy('created_at', 'desc')
                        ->take(6)
                        ->get();

        // جلب السيارات الأكثر مشاهدة
        $popularCars = Car::where('is_sold', false)
                         ->orderBy('views_count', 'desc')
                         ->take(6)
                         ->get();

        // جلب جميع الماركات للعرض في الفلتر
        $brands = Brand::all();

        return view("layouts.frontend.home" , compact('latestCars', 'popularCars', 'brands'));
    }

    // صفحة من نحن
    public function about()
    {
        return view('layouts.frontend.about');
    }

    // صفحة اتصل بنا
    public function contact()
    {
        return view("layouts.frontend.contact");
    }

    // معالجة نموذج اتصل بنا
    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        // سنضيف حفظ الرسالة لاحقاً
        // Contact::create($request->all());

        return redirect()->back()->with('success', 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً');
    }
}
