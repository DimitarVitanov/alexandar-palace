<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Support\Locales;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $requested = $request->query('locale');

        if (Locales::isSupported($requested)) {
            // Explicit ?locale=xx (hreflang alternate links, shared links) wins
            $locale = $requested;
            session(['locale' => $locale, 'locale_set_by_user' => true, 'locale_detected' => true]);
        } elseif (session()->has('locale_set_by_user') && session('locale_set_by_user') === true) {
            // Language chosen with the switcher
            $locale = session('locale', Locales::fallback());
        } elseif (! session()->has('locale_detected')) {
            // First visit: crawlers get the default language; visitors are matched
            // by browser language first, then by country
            $locale = $this->isCrawler($request)
                ? Locales::fallback()
                : ($this->detectFromBrowser($request) ?? $this->detectLocaleFromIp($request));
            session(['locale' => $locale, 'locale_detected' => true]);
        } else {
            $locale = session('locale', Locales::fallback());
        }

        if (Locales::isSupported($locale)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }

    /**
     * Search engines, AI assistants fetching a page for a user (ChatGPT-User, Claude-User,
     * Perplexity-User, …) and speed tests (Google PageSpeed / Lighthouse) shouldn't trigger
     * a country lookup; they see the default language.
     */
    protected function isCrawler(Request $request): bool
    {
        return (bool) preg_match('/bot|crawl|spider|slurp|lighthouse|pagespeed|headless|preview|chatgpt-user|claude-user|perplexity-user|mistralai-user|meta-externalfetcher/i', (string) $request->userAgent());
    }

    /**
     * Primary browser language when it is one of the site's languages other than
     * English (English browsers still get the country check, so visitors in
     * Macedonia with an English browser see Macedonian as before).
     */
    protected function detectFromBrowser(Request $request): ?string
    {
        $primary = strtolower(substr((string) $request->getPreferredLanguage(), 0, 2));

        return $primary !== Locales::fallback() && Locales::isSupported($primary) ? $primary : null;
    }

    protected function detectLocaleFromIp(Request $request): string
    {
        // Try to get real IP from various headers (for proxies/load balancers)
        $ip = $request->header('CF-Connecting-IP') // Cloudflare
            ?? $request->header('X-Real-IP')
            ?? $request->header('X-Forwarded-For')
            ?? $request->ip();
        
        // If X-Forwarded-For contains multiple IPs, get the first one
        if (str_contains($ip, ',')) {
            $ip = trim(explode(',', $ip)[0]);
        }
        
        // For localhost, try to detect using external service with our public IP
        if (in_array($ip, ['127.0.0.1', '::1', 'localhost'])) {
            // Get public IP for local development
            $ip = $this->getPublicIp();
            if (!$ip) {
                return config('app.locale', 'en');
            }
        }

        // Cache the result for this IP for 24 hours
        $cacheKey = 'ip_country_' . md5($ip);
        
        $countryCode = Cache::remember($cacheKey, 86400, function () use ($ip) {
            return $this->getCountryFromIp($ip);
        });

        // If Macedonian IP, return 'mk', otherwise 'en'
        return $countryCode === 'MK' ? 'mk' : 'en';
    }

    protected function getPublicIp(): ?string
    {
        try {
            $response = @file_get_contents('https://api.ipify.org?format=json', false, stream_context_create([
                'http' => ['timeout' => 1]
            ]));
            
            if ($response) {
                $data = json_decode($response, true);
                return $data['ip'] ?? null;
            }
        } catch (\Exception $e) {
            // Silently fail
        }
        
        return null;
    }

    protected function getCountryFromIp(string $ip): ?string
    {
        try {
            // Using ip-api.com (free, no API key needed, 45 requests/minute limit)
            $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=countryCode", false, stream_context_create([
                'http' => ['timeout' => 1]
            ]));
            
            if ($response) {
                $data = json_decode($response, true);
                return $data['countryCode'] ?? null;
            }
        } catch (\Exception $e) {
            // Silently fail and return null
        }

        return null;
    }
}
