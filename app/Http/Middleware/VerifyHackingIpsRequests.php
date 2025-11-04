<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class VerifyHackingIpsRequests
{
    protected array $blackListedIps = [];

    public function __construct()
    {
        $this->blackListedIps = config('security.blacklisted_ips');
    }

    public function handle(Request $request, Closure $next): mixed
    {
        if (blank($this->blackListedIps)) {
            return $next($request);
        }

        $this->checkIps($request->getClientIp()) &&
        abort(Response::HTTP_FORBIDDEN, 'You are restricted to access the site.');

        return $next($request);
    }

    private function checkIps(string $ip): bool
    {
        return in_array($ip, $this->blackListedIps, true);
    }
}
