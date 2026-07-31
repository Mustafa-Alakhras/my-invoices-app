<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckIfUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user && $user->status !== 'مفعل') {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'حسابك غير مفعل. يرجى التواصل مع الدعم الفني.'
            ]);
        }
        return $next($request);
    }
}
