<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($this->shouldTrack($request, $response)) {
                $ua = (string) $request->userAgent();
                $ref = $request->headers->get('referer');
                $refHost = $ref ? parse_url($ref, PHP_URL_HOST) : null;

                SiteVisit::create([
                    'session_id' => $request->hasSession() ? $request->session()->getId() : sha1($request->ip() . $ua),
                    'ip'         => $request->ip(),
                    'path'       => mb_substr(trim($request->path(), '/') ?: '/', 0, 500),
                    'referrer'   => ($refHost && $refHost !== $request->getHost()) ? mb_substr($refHost, 0, 255) : null,
                    'browser'    => $this->browser($ua),
                    'os'         => $this->os($ua),
                    'device'     => $this->device($ua),
                    'country'    => $request->headers->get('CF-IPCountry') ?: 'Unknown',
                ]);
            }
        } catch (\Throwable $e) {
            // never break the site for analytics
        }

        return $response;
    }

    protected function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) return false;
        if ($response->getStatusCode() !== 200) return false;
        if ($request->is('admin', 'admin/*', 'clear-cache', 'up', 'storage/*', 'livewire/*')) return false;
        if (preg_match('/bot|crawl|spider|slurp|curl|wget|python|headless/i', (string) $request->userAgent())) return false;

        return str_contains((string) $response->headers->get('Content-Type'), 'text/html');
    }

    protected function browser(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/Edg\//i', $ua)            => 'Edge',
            (bool) preg_match('/OPR\/|Opera/i', $ua)      => 'Opera',
            (bool) preg_match('/SamsungBrowser/i', $ua)   => 'Samsung',
            (bool) preg_match('/Firefox|FxiOS/i', $ua)    => 'Firefox',
            (bool) preg_match('/Chrome|CriOS/i', $ua)     => 'Chrome',
            (bool) preg_match('/Safari/i', $ua)           => 'Safari',
            default                                        => 'Unknown',
        };
    }

    protected function os(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/Windows NT 10/i', $ua)        => 'Windows 10',
            (bool) preg_match('/Windows NT 6\.1/i', $ua)      => 'Windows 7',
            (bool) preg_match('/Windows/i', $ua)              => 'Windows',
            (bool) preg_match('/Android/i', $ua)              => 'Android',
            (bool) preg_match('/iPhone|iPad|iPod/i', $ua)     => 'iOS',
            (bool) preg_match('/Mac OS X|Macintosh/i', $ua)   => 'Mac OS X',
            (bool) preg_match('/Linux/i', $ua)                => 'Linux',
            default                                            => 'Unknown',
        };
    }

    protected function device(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/iPad|Tablet/i', $ua)              => 'Tablet',
            (bool) preg_match('/iPhone/i', $ua)                   => 'iPhone',
            (bool) preg_match('/Android.*Mobile|Mobile/i', $ua)   => 'Android',
            (bool) preg_match('/Windows|Macintosh|Linux/i', $ua)  => 'Desktop',
            default                                                => 'Unknown',
        };
    }
}
