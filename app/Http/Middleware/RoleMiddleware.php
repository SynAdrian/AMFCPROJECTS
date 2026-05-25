<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $loggedId = (int) Session::get('Logged_id', 0);
        $sessionRole = (string) Session::get('Logged_role', '');

        if (! $loggedId || empty($roles)) {
            return $this->withNoStoreHeaders(redirect()->route('login'));
        }

        $user = User::find($loggedId);
        if (! $user || (isset($user->is_active) && ! $user->is_active)) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->withNoStoreHeaders(redirect()->route('login')->withErrors([
                'credentials' => 'Your session has expired. Please log in again.',
            ]));
        }

        if ($sessionRole !== (string) $user->role) {
            Session::put('Logged_role', $user->role);
            $sessionRole = (string) $user->role;
        }

        if (! in_array($sessionRole, $roles, true)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }

    private function withNoStoreHeaders(Response $response): Response
    {
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
