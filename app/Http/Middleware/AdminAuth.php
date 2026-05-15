<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $userId = $request->session()->get('admin_user_id');

        if (! $userId) {
            return redirect()->route('admin.login');
        }

        $user = User::find($userId);

        if (! $user || $user->role !== 'admin') {
            $request->session()->forget('admin_user_id');
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
