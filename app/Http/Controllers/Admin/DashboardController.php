<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Car;
use App\Models\Commission;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    

    public function index()
    {
        // إحصائيات عامة
        $totalSellers = User::where('role', 'seller')->count();
        $totalCars = Car::count();
        $activeCars = Car::where('is_sold', false)->count();
        $soldCars = Car::where('is_sold', true)->count();
        $totalCommissions = Commission::sum('amount');
        $pendingCommissions = Commission::where('status', 'pending')->sum('amount');
        $paidCommissions = Commission::where('status', 'paid')->sum('amount');

        // آخر السيارات المضافة
        $recentCars = Car::with(['brand', 'seller'])
                        ->orderBy('created_at', 'desc')
                        ->take(10)
                        ->get();

        // آخر البائعين المسجلين
        $recentSellers = User::where('role', 'seller')
                             ->orderBy('created_at', 'desc')
                             ->take(10)
                             ->get();

        return view('admin.dashboard', compact(
            'totalSellers', 'totalCars', 'activeCars', 'soldCars',
            'totalCommissions', 'pendingCommissions', 'paidCommissions',
            'recentCars', 'recentSellers'
        ));
    }
}
