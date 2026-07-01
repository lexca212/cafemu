<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EnsureIsCashier
{
    public function handle(Request $request, Closure $next)
    {
        $userId = $request->session()->get('admin_user_id');

        if (! $userId) {
            return redirect()->route('admin.login');
        }

        $user = User::find($userId);

        if (! $user || $user->role !== 'cashier') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Anda tidak memiliki akses ke fitur ini.');
        }

        $request->attributes->set('admin_user', $user);

        return $next($request);
    }
}
