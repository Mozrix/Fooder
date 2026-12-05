<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return redirect()->guest(route('login'));
        }

        abort_unless($request->user()->role === 'seller', 403);

        if (!$request->user()->is_active && !$request->isMethodSafe()) {
            $message = 'Akun Anda sedang dinonaktifkan oleh admin dan tidak dapat melakukan perubahan data.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            return redirect()->back()->with('error', $message);
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}

