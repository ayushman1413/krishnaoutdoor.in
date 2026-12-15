<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RejectHoneypot
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->filled('website_url')) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'message' => 'Enquiry submitted successfully'], 200);
            }

            return redirect()->route('view.thankyou');
        }

        $submitted = (float) $request->input('_ts', 0);
        if ($submitted > 0 && (microtime(true) - $submitted) < 2.0) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'message' => 'Enquiry submitted successfully'], 200);
            }

            return redirect()->route('view.thankyou');
        }

        return $next($request);
    }
}
