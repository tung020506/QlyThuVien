<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware: PreventAdminShopping
 * 
 * Ngăn chặn admin và employee users mua sắm
 * Admin và Employee chỉ được quản lý sách, không được vào giỏ hàng, checkout, v.v.
 */
class PreventAdminShopping
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Nếu user đã login và là admin hoặc employee, redirect về trang của họ
        if (auth()->check()) {
            if (auth()->user()->is_admin) {
                return redirect()->route('admin.books.index')
                    ->with('error', 'Admin không được phép mua hàng.');
            }
            if (auth()->user()->is_employee) {
                return redirect()->route('employee.dashboard')
                    ->with('error', 'Nhân viên không được phép mua hàng.');
            }
        }

        return $next($request);
    }
}
