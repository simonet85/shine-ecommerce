<?php

if (!function_exists('hasRole')) {
    /**
     * Check if the authenticated user has a specific role
     */
    function hasRole($role): bool
    {
        return auth()->check() && auth()->user()->hasRole($role);
    }
}

if (!function_exists('hasPermission')) {
    /**
     * Check if the authenticated user has a specific permission
     */
    function hasPermission($permission): bool
    {
        return auth()->check() && auth()->user()->hasPermissionTo($permission);
    }
}

if (!function_exists('isAdmin')) {
    /**
     * Check if the authenticated user is an admin
     */
    function isAdmin(): bool
    {
        return hasRole('admin');
    }
}

if (!function_exists('isCustomer')) {
    /**
     * Check if the authenticated user is a customer
     */
    function isCustomer(): bool
    {
        return hasRole('customer');
    }
}

if (!function_exists('formatPrice')) {
    /**
     * Format price in FCFA with proper formatting
     */
    function formatPrice($price, $decimals = 0): string
    {
        return number_format($price, $decimals, ',', '.') . ' FCFA';
    }
}

if (!function_exists('getSetting')) {
    /**
     * Get a setting value by key
     */
    function getSetting($key, $default = null)
    {
        $setting = \App\Models\Setting::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}

if (!function_exists('getPage')) {
    /**
     * Get a page by slug
     */
    function getPage($slug)
    {
        return \App\Models\Page::where('slug', $slug)->where('active', true)->first();
    }
}
