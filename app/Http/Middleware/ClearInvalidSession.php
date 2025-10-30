<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClearInvalidSession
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
        // Nếu có session nhưng user không tồn tại hoặc không hợp lệ, clear session
        if ($request->hasSession() && $request->session()->has('login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d')) {
            $userId = $request->session()->get('login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d');
            
            // Kiểm tra xem user có tồn tại không
            if ($userId && !\App\Models\User::find($userId)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
        }

        return $next($request);
    }
}
