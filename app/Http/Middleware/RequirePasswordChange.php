<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class RequirePasswordChange
{
    /**
     * Handle an incoming request.
     * If the logged-in student must change password, redirect to change-password form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $userId = Session::get('Logged_id');

        if (! $userId) {
            return $next($request);
        }

        $user = User::find($userId);

        if (! $user) {
            return $next($request);
        }

        if ($user->requiresPasswordChange()) {
            return redirect()->route('password.change.form', ['user_id' => $user->id]);
        }

        return $next($request);
    }
}
