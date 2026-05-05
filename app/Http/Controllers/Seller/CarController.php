<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{




    // عرض سيارات البائع
    public function index()
    {
        $cars = Car::where('seller_id', Auth::id())
                   ->with(['brand', 'images'])
                   ->orderBy('created_at', 'desc')
                   ->paginate(10);

        return view('seller.cars.index', compact('cars'));
    }

    // عرض نموذج إضافة سيارة جديدة
    public function create()
    {
        $brands = Brand::all();
        return view('seller.cars.create', compact('brands'));
    }

    // حفظ سيارة جديدة
    public function store(Request $request)
    {
            \Log::info('Store method called');
            \Log::info('User: ' . Auth::id());
            \Log::info('User role: ' . Auth::user()->role);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'mileage' => 'required|integer|min:0',
            'fuel_type' => 'required|in:بنزين,ديزل,كهرباء,هايبرد',
            'transmission' => 'required|in:عادي,أوتوماتيك',
            'color' => 'required|string|max:50',
            'condition' => 'required|in:جديد,مستعمل',
            'brand_id' => 'required|exists:brands,id',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

         $priceInSar = $request->price * 3.75;

        // إنشاء السيارة
        $car = Car::create([
            'title' => $request->title,
            'description' => $request->description,
              'price' => $priceInSar,
            'year' => $request->year,
            'mileage' => $request->mileage,
            'fuel_type' => $request->fuel_type,
            'transmission' => $request->transmission,
            'color' => $request->color,
            'condition' => $request->condition,
            'brand_id' => $request->brand_id,
            'seller_id' => Auth::id(),
            'is_sold' => false,
            'views_count' => 0,
        ]);

        // رفع الصور
        $isPrimary = true;
        foreach ($request->file('images') as $image) {
            $path = $image->store('cars', 'public');

            CarImage::create([
                'car_id' => $car->id,
                'image_path' => $path,
                'is_primary' => $isPrimary,
            ]);

            $isPrimary = false;
        }

        return redirect()->route('seller.cars.index')
                         ->with('success', 'تم إضافة السيارة بنجاح');
    }

    // عرض نموذج تعديل السيارة
    public function edit($id)
    {
        // للتجربة
    \Log::info('Edit method called for car ID: ' . $id);
    \Log::info('User ID: ' . Auth::id());
    \Log::info('User Role: ' . Auth::user()->role);
        $car = Car::where('seller_id', Auth::id())->findOrFail($id);
        $brands = Brand::all();

        return view('seller.cars.edit', compact('car', 'brands'));
    }

    // تحديث بيانات السيارة
    public function update(Request $request, $id)
    {
        $car = Car::where('seller_id', Auth::id())->findOrFail($id);
          $priceInSar = $request->price * 3.75;
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'mileage' => 'required|integer|min:0',
            'fuel_type' => 'required|in:بنزين,ديزل,كهرباء,هايبرد',
            'transmission' => 'required|in:عادي,أوتوماتيك',
            'color' => 'required|string|max:50',
            'condition' => 'required|in:جديد,مستعمل',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $car->update($request->all() + ['price' => $priceInSar]);

        return redirect()->route('seller.cars.index')
                         ->with('success', 'تم تحديث السيارة بنجاح');
    }

    // حذف السيارة
    public function destroy($id)
    {
        $car = Car::where('seller_id', Auth::id())->findOrFail($id);

        // حذف الصور المرتبطة
        foreach ($car->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $car->delete();

        return redirect()->route('seller.cars.index')
                         ->with('success', 'تم حذف السيارة بنجاح');
    }

    // تعليم السيارة كمباعة
    public function markAsSold($id)
    {
        $car = Car::where('seller_id', Auth::id())->findOrFail($id);

        if ($car->is_sold) {
            return back()->with('error', 'السيارة مباعة بالفعل');
        }

        $car->update(['is_sold' => true]);

        $commissionAmount = $car->price * 0.05;  // العمولة بالريال
    $commissionInDollar = $commissionAmount / 3.75;  // تحويل إلى دولار

        // تسجيل العمولة
        \App\Models\Commission::create([
            'car_id' => $car->id,
            'seller_id' => Auth::id(),
            'amount' => $commissionAmount,
            'status' => 'pending',
        ]);

          return redirect()->route('seller.cars.index')
                     ->with('success', 'تم تعليم السيارة كمباعة، العمولة المستحقة: $ ' . number_format($commissionInDollar, 2));
    }
}
