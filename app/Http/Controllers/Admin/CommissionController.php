<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    // عرض قائمة العمولات
    public function index()
    {
        $commissions = Commission::with(['car', 'seller'])
                                 ->orderBy('created_at', 'desc')
                                 ->paginate(15);

        return view('admin.commissions.index', compact('commissions'));
    }

    // تسديد عمولة
    public function pay($id)
    {
        $commission = Commission::findOrFail($id);
        $commission->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);

        return redirect()->back()->with('success', 'تم تسديد العمولة بنجاح');
    }
}
