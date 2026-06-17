<?php

namespace App\Helpers;

use Carbon\Carbon;

class AuthHelper
{
    /**
     * Get current authenticated user dari session
     * 
     * @return array|null
     */
    public static function getUser()
    {
        return session(config('api.session.user_key'));
    }

    /**
     * Get current auth token dari session
     * 
     * @return string|null
     */
    public static function getToken()
    {
        return session(config('api.session.token_key'));
    }

    /**
     * Check if user is authenticated
     * 
     * @return bool
     */
    public static function isAuthenticated(): bool
    {
        $token = session(config('api.session.token_key'));
        
        if (!$token) {
            return false;
        }

        // Check token expiry
        $expiresAt = session(config('api.session.expires_key'));
        
        if ($expiresAt && Carbon::now()->isAfter($expiresAt)) {
            // Token expired
            session()->forget([
                config('api.session.token_key'),
                config('api.session.user_key'),
                config('api.session.expires_key')
            ]);
            
            return false;
        }

        return true;
    }

    /**
     * Get user ID
     * 
     * @return int|null
     */
    public static function getId()
    {
        $user = self::getUser();
        return $user['id'] ?? null;
    }

    /**
     * Get user name
     * 
     * @return string|null
     */
    public static function getName()
    {
        $user = self::getUser();
        return $user['name'] ?? null;
    }

    /**
     * Get user email
     * 
     * @return string|null
     */
    public static function getEmail()
    {
        $user = self::getUser();
        return $user['email'] ?? null;
    }

    /**
     * Get token expiry time
     * 
     * @return Carbon|null
     */
    public static function getTokenExpiresAt()
    {
        return session(config('api.session.expires_key'));
    }

    /**
     * Check if token is about to expire (dalam 5 menit)
     * 
     * @return bool
     */
    public static function isTokenExpiringSoon(): bool
    {
        $expiresAt = self::getTokenExpiresAt();
        
        if (!$expiresAt) {
            return false;
        }

        return Carbon::now()->addMinutes(5)->isAfter($expiresAt);
    }
}
