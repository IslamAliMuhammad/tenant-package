<?php

namespace Covac\Tenant\Middleware;

use Closure;
use Covac\Tenant\Models\Tenant;
use Illuminate\Http\Request;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $domain = $request->getHost();
        
        $tenant = Tenant::where('domain', $domain)
                       ->where('status', 'active')
                       ->first();

        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $tenant->use();

        return $next($request);
    }
}
