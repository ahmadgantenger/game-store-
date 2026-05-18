<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DetectDevice
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Detect if the request is from a mobile device
        $isMobile = $this->isMobileDevice($request->header('User-Agent'));
        $isTablet = $this->isTabletDevice($request->header('User-Agent'));

        // Store detection results in request
        $request->attributes->add([
            'is_mobile' => $isMobile,
            'is_tablet' => $isTablet,
            'is_desktop' => !$isMobile && !$isTablet,
        ]);

        return $next($request);
    }

    /**
     * Check if user agent belongs to a mobile device.
     */
    private function isMobileDevice(string $userAgent = ''): bool
    {
        return (bool) preg_match(
            '/android|webos|iphone|ipod|blackberry|iemobile|opera mini/i',
            strtolower($userAgent)
        );
    }

    /**
     * Check if user agent belongs to a tablet device.
     */
    private function isTabletDevice(string $userAgent = ''): bool
    {
        return (bool) preg_match(
            '/ipad|android(?!.*mobile)|kindle|playbook|silk/i',
            strtolower($userAgent)
        );
    }
}
