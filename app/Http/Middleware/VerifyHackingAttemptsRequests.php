<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

final class VerifyHackingAttemptsRequests
{
    protected array $blackListLinks = [];

    protected array $whitelistedIps = [];

    protected array $blackListedIps = [];

    public function __construct()
    {
        $this->blackListLinks = config('security.blacklisted_links');
        $this->whitelistedIps = config('security.whitelisted_ips');
        $this->blackListedIps = config('security.blacklisted_ips');
    }

    public function handle(Request $request, Closure $next): mixed
    {
        if (blank($this->blackListLinks)) {
            return $next($request);
        }

        $linkSegments = $request->segments();
        $ipClient = $request->getClientIp();

        $accessDenied = $this->checkSegments($linkSegments) && ! $this->checkIps($ipClient);
        abort_if($accessDenied, 403, 'You are restricted to access the site.');

        return $next($request);
    }

    private function checkSegments(array $segments): bool
    {
        $exists = false;

        foreach ($segments as $segment) {
            if (in_array($segment, $this->blackListLinks, true)) {
                $exists = true;
            }
        }

        return $exists;
    }

    private function checkIps(string $ip): bool
    {
        return in_array($ip, $this->whitelistedIps, true);
    }
}
