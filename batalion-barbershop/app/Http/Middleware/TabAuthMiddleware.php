<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TabAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->query('tab_token')
            ?? $request->input('tab_token')
            ?? $request->header('X-Tab-Token');

        if (!is_string($token) || $token === '') {
            abort(401, 'Sesi tab tidak ditemukan. Silakan login kembali.');
        }

        $cacheKey = 'tab_auth:' . $token;
        $userId = Cache::get($cacheKey);

        if (!$userId) {
            abort(401, 'Sesi tab sudah berakhir. Silakan login kembali.');
        }

        $user = User::where('id', $userId)
            ->where('is_active', true)
            ->first();

        if (!$user) {
            Cache::forget($cacheKey);
            abort(401, 'Akun tidak aktif atau tidak ditemukan.');
        }

        Cache::put($cacheKey, $user->id, now()->addDays(12));

        Auth::setUser($user);

        $request->attributes->set('tab_token', $token);

        $response = $next($request);

        // Bawa token ketika controller melakukan redirect.
        if ($response->isRedirect()) {
            $location = $response->headers->get('Location');

            if ($location) {
                $parts = parse_url($location);

                if (
                    !isset($parts['host']) ||
                    $parts['host'] === $request->getHost()
                ) {
                    $query = [];
                    parse_str($parts['query'] ?? '', $query);
                    $query['tab_token'] = $token;

                    $newLocation =
                        ($parts['scheme'] ?? '')
                        . (isset($parts['scheme']) ? '://' : '')
                        . ($parts['host'] ?? '')
                        . (isset($parts['port']) ? ':' . $parts['port'] : '')
                        . ($parts['path'] ?? '')
                        . '?' . http_build_query($query)
                        . (isset($parts['fragment']) ? '#' . $parts['fragment'] : '');

                    $response->headers->set('Location', $newLocation);
                }
            }
        }

        return $response;
    }
}
