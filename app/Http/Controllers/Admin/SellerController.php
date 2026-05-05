<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    // عرض قائمة البائعين
    public function index()
    {
        $sellers = User::where('role', 'seller')
                       ->orderBy('created_at', 'desc')
                       ->paginate(15);

        return view('admin.sellers.index', compact('sellers'));
    }

    // عرض تفاصيل بائع معين
    public function show($id)
    {
        $seller = User::where('role', 'seller')->findOrFail($id);
        $cars = $seller->cars()->paginate(10);

        return view('admin.sellers.show', compact('seller', 'cars'));
    }

    // تفعيل حساب البائع
    public function activate($id)
    {
        $seller = User::where('role', 'seller')->findOrFail($id);
        $seller->update(['is_active' => true]);

        return redirect()->back()->with('success', 'تم تفعيل حساب البائع بنجاح');
    }

    // إيقاف حساب البائع
    public function deactivate($id)
    {
        $seller = User::where('role', 'seller')->findOrFail($id);
        $seller->update(['is_active' => false]);

        return redirect()->back()->with('success', 'تم إيقاف حساب البائع بنجاح');
    }

    // حذف البائع وجميع سياراته
    public function destroy($id)
    {
        $seller = User::where('role', 'seller')->findOrFail($id);

        // حذف جميع صور السيارات أولاً
        foreach ($seller->cars as $car) {
            foreach ($car->images as $image) {
                \Storage::disk('public')->delete($image->image_path);
            }
        }

        // حذف السيارات (ستحذف تلقائياً بسبب cascade)
        $seller->delete();

        return redirect()->back()->with('success', 'تم حذف البائع وجميع سياراته بنجاح');
    }
}
