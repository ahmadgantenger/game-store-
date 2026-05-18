<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait ResponsiveAuthView
{
    /**
     * Determine which auth view to use based on device type.
     * 
     * @param string $viewName The base view name (e.g., 'login', 'register')
     * @param Request $request The incoming request
     * @return string The view name to use
     */
    protected function getAuthView(string $viewName, Request $request): string
    {
        // Get device detection from request (set by DetectDevice middleware)
        $isMobile = $request->attributes->get('is_mobile', false);

        // If mobile device, use mobile view
        if ($isMobile) {
            return "auth.{$viewName}-mobile";
        }

        // Otherwise use standard view
        return "auth.{$viewName}";
    }

    /**
     * Determine if current request is from mobile device.
     */
    protected function isRequestFromMobile(Request $request): bool
    {
        return $request->attributes->get('is_mobile', false);
    }

    /**
     * Determine if current request is from tablet device.
     */
    protected function isRequestFromTablet(Request $request): bool
    {
        return $request->attributes->get('is_tablet', false);
    }

    /**
     * Determine if current request is from desktop device.
     */
    protected function isRequestFromDesktop(Request $request): bool
    {
        return $request->attributes->get('is_desktop', false);
    }
}
