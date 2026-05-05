<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // التحقق من تسجيل الدخول
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        // السماح للمستخدمين الذين دورهم seller أو admin
        if (Auth::user()->role === 'seller' || Auth::user()->role === 'admin') {
            return $next($request);
        }
        
        return redirect('/')->with('error', 'ليس لديك صلاحية للوصول إلى هذه الصفحة');
    }
}