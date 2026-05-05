<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use Illuminate\Http\Request;

class CarController extends Controller
{
    // عرض قائمة جميع السيارات
    public function index(Request $request)
    {
        $query = Car::where('is_sold', false)->with(['brand', 'seller', 'images']);

        // فلترة حسب الماركة
        if ($request->has('brand') && $request->brand != '') {
            $query->where('brand_id', $request->brand);
        }

        // فلترة حسب السعر
        if ($request->has('min_price') && $request->min_price != '') {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('price', '<=', $request->max_price);
        }

        // فلترة حسب السنة
        if ($request->has('year') && $request->year != '') {
            $query->where('year', $request->year);
        }

        // فلترة حسب نوع الوقود
        if ($request->has('fuel_type') && $request->fuel_type != '') {
            $query->where('fuel_type', $request->fuel_type);
        }

        // فلترة حسب نوع القير
        if ($request->has('transmission') && $request->transmission != '') {
            $query->where('transmission', $request->transmission);
        }

        // ترتيب النتائج
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'oldest':
                $query->orderBy('year', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $cars = $query->paginate(12);
        $brands = Brand::all();

        return view('layouts.frontend.cars.index', compact('cars', 'brands'));
    }

    // عرض تفاصيل سيارة معينة
    public function show($id)
    {
        $car = Car::where('is_sold', false)
                  ->with(['brand', 'seller', 'images'])
                  ->findOrFail($id);

        // زيادة عدد المشاهدات
        $car->increment('views_count');

        // جلب سيارات مشابهة (نفس الماركة)
        $similarCars = Car::where('brand_id', $car->brand_id)
                         ->where('id', '!=', $car->id)
                         ->where('is_sold', false)
                         ->take(4)
                         ->get();

        return view('layouts.frontend.cars.show', compact('car', 'similarCars'));
    }

    // البحث المتقدم
    public function search(Request $request)
    {
        $query = Car::where('is_sold', false)->with(['brand', 'images']);

        // بحث في العنوان والوصف
        if ($request->has('keyword') && $request->keyword != '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->keyword . '%')
                  ->orWhere('description', 'like', '%' . $request->keyword . '%');
            });
        }

        // باقي الفلاتر...
        if ($request->has('brand') && $request->brand != '') {
            $query->where('brand_id', $request->brand);
        }

        $cars = $query->paginate(12);
        $brands = Brand::all();

        return view('layouts.frontend.cars.search', compact('cars', 'brands'));
    }
}
