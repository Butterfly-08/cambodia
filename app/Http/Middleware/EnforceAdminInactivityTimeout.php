<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceAdminInactivityTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isStaff() && $request->hasSession()) {
            $timeoutMinutes = config('temple.admin.inactivity_timeout_minutes', 30);
            $lastActivity = $request->session()->get('admin_last_activity_at');

            if ($lastActivity && (now()->timestamp - (int) $lastActivity) > ($timeoutMinutes * 60)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('status', __('auth.admin_session_expired'));
            }

            $request->session()->put('admin_last_activity_at', now()->timestamp);
        }

        return $next($request);
    }
}

