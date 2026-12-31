<?php

namespace App\Http\Middleware;

use App\Models\StoreSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ApplyStoreSettings
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $settings = StoreSetting::current();

        if ($settings !== null) {
            config([
                'app.name' => $settings->store_name,
                'app.currency_code' => $settings->currency_code,
                'app.currency_symbol' => $settings->currency_symbol,
            ]);
        }

        View::share('storeSettings', $settings);

        return $next($request);
    }
}
