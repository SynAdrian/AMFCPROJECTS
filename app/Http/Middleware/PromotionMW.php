<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PromotionMW
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //position on the right side of the screen and fixed
        echo '<div style="position:fixed;top:10px;right:10px;z-index:9999;background:#fff3cd;color:#7a4b00;border:1px solid #090e41;padding:8px 12px;border-radius:6px;font-family:Arial,sans-serif;font-size:13px;box-shadow:0 2px 8px rgba(0,0,0,0.12);">50% off on all items! Use code PROMO50 at checkout.</div>';
        return $next($request);
    }
}
