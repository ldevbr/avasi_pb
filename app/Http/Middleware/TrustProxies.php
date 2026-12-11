<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Middleware\TrustProxies as BaseTrustProxies;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;

final class TrustProxies extends BaseTrustProxies
{
    protected $headers = Request::HEADER_X_FORWARDED_FOR
        | Request::HEADER_X_FORWARDED_PROTO
        | Request::HEADER_X_FORWARDED_PORT;

    public function handle(Request $request, Closure $next): mixed
    {
        $peer = $request->server->get('REMOTE_ADDR');
        $visitor = $request->headers->get('CF-Connecting-IP');

        if (is_string($peer) && is_string($visitor)
            && IpUtils::checkIp($peer, config('trustedproxy.cloudflare'))
            && filter_var($visitor, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE) !== false) {
            $request->headers->set('X-Forwarded-For', $visitor);
        }

        return parent::handle($request, $next);
    }

    /** @return list<string> */
    protected function proxies(): array
    {
        return array_merge(config('trustedproxy.proxies'), config('trustedproxy.cloudflare'));
    }
}
