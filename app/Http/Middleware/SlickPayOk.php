<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SlickPayOk
{
    /**
     * Handle an incoming request for tenant Slick Pay storefront checkout.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = tenant('id');
        $user = $tenantId ? get_user_data($tenantId) : null;

        if (!$user) {
            return redirect()->route('tenant.products');
        }

        if ($user->type === 'supplier') {
            if (is_supplier_aproved($tenantId) && is_slick_pay_settings_exists($tenantId)) {
                return $next($request);
            }
        } elseif ($user->type === 'seller') {
            if (is_seller_aproved($tenantId) && is_slick_pay_settings_exists($tenantId)) {
                return $next($request);
            }
        }

        return redirect()->route('tenant.products');
    }
}
