<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PromotionMW
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldInjectBanner($request, $response)) {
            return $response;
        }

        $content = $response->getContent();

        if (! is_string($content) || stripos($content, '</body>') === false) {
            return $response;
        }

        $content = preg_replace('/<\/body>/i', $this->bannerHtml() . '</body>', $content, 1);

        if (is_string($content)) {
            $response->setContent($content);
        }

        return $response;
    }

    private function shouldInjectBanner(Request $request, Response $response): bool
    {
        if ($request->ajax() || $request->expectsJson() || $request->wantsJson()) {
            return false;
        }

        if ($response instanceof JsonResponse
            || $response instanceof BinaryFileResponse
            || $response instanceof StreamedResponse
            || $response->isRedirection()
            || ! $response->isSuccessful()
        ) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');

        return $contentType === '' || str_contains(strtolower($contentType), 'text/html');
    }

    private function bannerHtml(): string
    {
        return '<div style="position:fixed;top:10px;right:10px;z-index:9999;background:#fff3cd;color:#7a4b00;border:1px solid #090e41;padding:8px 12px;border-radius:6px;font-family:Arial,sans-serif;font-size:13px;box-shadow:0 2px 8px rgba(0,0,0,0.12);">50% off on all items! Use code PROMO50 at checkout.</div>';
    }
}
