<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCarController extends Controller
{
    public function index()
    {
        $cars = Car::with(['brand', 'seller', 'images'])
                   ->orderBy('created_at', 'desc')
                   ->paginate(15);

        return view('admin.cars.index', compact('cars'));
    }

    public function destroy($id)
    {
        $car = Car::findOrFail($id);

        foreach ($car->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $car->delete();

        return redirect()->back()->with('success', 'تم حذف السيارة بنجاح');
    }
}
