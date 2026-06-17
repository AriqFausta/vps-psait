<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class ApiService
{
    /**
     * Base URL dari backend API
     */
    protected string $baseUrl;

    /**
     * Timeout untuk request
     */
    protected int $timeout;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->baseUrl = rtrim(config('api.base_url'), '/');
        $this->timeout = config('api.timeout', 30);
    }

    /**
     * Login ke backend API
     * 
     * @param string $email
     * @param string $password
     * @return array
     * @throws Exception
     */
    public function login(string $email, string $password): array
    {
        $endpoint = config('api.endpoints.login');
        $url = $this->baseUrl . $endpoint;

        try {
            $response = Http::timeout($this->timeout)
                ->post($url, [
                    'email' => $email,
                    'password' => $password,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success'] ?? false) {
                    return [
                        'success' => true,
                        'data' => $data['data'] ?? [],
                        'message' => $data['message'] ?? 'Login berhasil'
                    ];
                }
                
                throw new Exception($data['message'] ?? 'Login gagal');
            }

            throw new Exception('API returned status ' . $response->status());
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Logout dari backend API
     * 
     * @param string $token
     * @return array
     */
    public function logout(string $token): array
    {
        $endpoint = config('api.endpoints.logout');
        $url = $this->baseUrl . $endpoint;

        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->post($url);

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => $data['success'] ?? false,
                    'message' => $data['message'] ?? 'Logout berhasil'
                ];
            }

            return [
                'success' => true,
                'message' => 'Logout berhasil'
            ];
        } catch (Exception $e) {
            // Tetap menganggap logout berhasil meski API error
            return [
                'success' => true,
                'message' => 'Logout berhasil'
            ];
        }
    }

    /**
     * Refresh token
     * 
     * @param string $token
     * @return array
     */
    public function refreshToken(string $token): array
    {
        $endpoint = config('api.endpoints.refresh_token');
        $url = $this->baseUrl . $endpoint;

        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->post($url);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success'] ?? false) {
                    return [
                        'success' => true,
                        'data' => $data['data'] ?? [],
                        'message' => $data['message'] ?? 'Token berhasil diperbarui'
                    ];
                }
            }

            throw new Exception('Token refresh failed');
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Get current user dari API
     * 
     * @param string $token
     * @return array
     */
    public function getUser(string $token): array
    {
        $endpoint = config('api.endpoints.get_user');
        $url = $this->baseUrl . $endpoint;

        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->get($url);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success'] ?? false) {
                    return [
                        'success' => true,
                        'data' => $data['data'] ?? [],
                    ];
                }
            }

            throw new Exception('Failed to get user data');
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Change password
     * 
     * @param string $token
     * @param string $currentPassword
     * @param string $newPassword
     * @return array
     */
    public function changePassword(string $token, string $currentPassword, string $newPassword): array
    {
        $endpoint = config('api.endpoints.change_password');
        $url = $this->baseUrl . $endpoint;

        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->post($url, [
                    'current_password' => $currentPassword,
                    'password' => $newPassword,
                    'password_confirmation' => $newPassword,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => $data['success'] ?? false,
                    'message' => $data['message'] ?? 'Password berhasil diubah'
                ];
            }

            $data = $response->json();
            throw new Exception($data['message'] ?? 'Failed to change password');
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
