<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{


    public function index()
    {
        $sellerId = Auth::id();

        // إحصائيات البائع
        $totalCars = Car::where('seller_id', $sellerId)->count();
        $activeCars = Car::where('seller_id', $sellerId)->where('is_sold', false)->count();
        $soldCars = Car::where('seller_id', $sellerId)->where('is_sold', true)->count();
        $totalViews = Car::where('seller_id', $sellerId)->sum('views_count');

        // آخر السيارات المضافة
        $recentCars = Car::where('seller_id', $sellerId)
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();

        // العمولات المستحقة
        $pendingCommissions = Commission::where('seller_id', $sellerId)
                                    ->where('status', 'pending')
                                    ->sum('amount');

    return view('seller.dashboard', compact(
        'totalCars', 'activeCars', 'soldCars',
        'totalViews', 'recentCars', 'pendingCommissions'
    ));
    }
}
