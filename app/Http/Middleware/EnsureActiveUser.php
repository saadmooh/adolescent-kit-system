<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    /**
     * طرد المستخدم المسجّل فوراً في حال تم تعطيل أو تعليق حسابه أثناء الجلسة النشطة.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !Auth::user()->isApproved()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                abort(403, 'تم تعطيل حسابك من طرف إدارة المنظومة.');
            }

            return redirect()->route('login')
                ->withErrors(['email' => 'تم تعطيل حسابك حالياً من طرف إدارة المنظومة. يرجى مراجعة مدير النظام.']);
        }

        return $next($request);
    }
}
