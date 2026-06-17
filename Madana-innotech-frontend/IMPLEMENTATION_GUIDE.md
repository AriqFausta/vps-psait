# Laravel Frontend Authentication Refactoring - Complete Implementation

## 📋 Files Summary

### ✅ Files Modified/Created

| # | File | Status | Description |
|---|------|--------|-------------|
| 1 | `config/api.php` | NEW | API configuration untuk backend komunikasi |
| 2 | `app/Services/ApiService.php` | NEW | Service class untuk API calls |
| 3 | `app/Helpers/AuthHelper.php` | NEW | Helper utilities untuk auth data access |
| 4 | `app/Http/Controllers/AdminController.php` | MODIFIED | Login & logout dengan API |
| 5 | `app/Http/Middleware/AdminAuth.php` | MODIFIED | Session token validation |
| 6 | `.env.example` | MODIFIED | Tambah BACKEND_API_URL & API_REQUEST_TIMEOUT |
| 7 | `bootstrap/app.php` | NO CHANGE | Middleware alias sudah ada |
| 8 | `routes/web.php` | NO CHANGE | Routes sudah protect dengan middleware |

---

## 🔑 Key Dependencies Removed

- ❌ `auth()->attempt()` 
- ❌ `auth()->check()`
- ❌ `auth()->logout()`
- ❌ Local `users` table
- ❌ `User::where()->first()` 
- ❌ `Hash::check()` di frontend

---

## 📝 Complete Code Files

### 1️⃣ config/api.php (NEW)

```php
<?php

return [
    'base_url' => env('BACKEND_API_URL', 'http://localhost:8000'),
    'timeout' => env('API_REQUEST_TIMEOUT', 30),
    'retry' => [
        'times' => 2,
        'delay' => 1000,
    ],
    'endpoints' => [
        'login' => '/api/auth/login',
        'logout' => '/api/auth/logout',
        'refresh_token' => '/api/auth/refresh-token',
        'get_user' => '/api/auth/user',
        'change_password' => '/api/auth/change-password',
    ],
    'session' => [
        'token_key' => 'auth_token',
        'user_key' => 'auth_user',
        'expires_key' => 'auth_expires_at',
    ],
];
```

---

### 2️⃣ app/Services/ApiService.php (NEW)

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class ApiService
{
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('api.base_url'), '/');
        $this->timeout = config('api.timeout', 30);
    }

    /**
     * Login ke backend API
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
            return [
                'success' => true,
                'message' => 'Logout berhasil'
            ];
        }
    }

    /**
     * Refresh token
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
```

---

### 3️⃣ app/Helpers/AuthHelper.php (NEW)

```php
<?php

namespace App\Helpers;

use Carbon\Carbon;

class AuthHelper
{
    public static function getUser()
    {
        return session(config('api.session.user_key'));
    }

    public static function getToken()
    {
        return session(config('api.session.token_key'));
    }

    public static function isAuthenticated(): bool
    {
        $token = session(config('api.session.token_key'));
        
        if (!$token) {
            return false;
        }

        $expiresAt = session(config('api.session.expires_key'));
        
        if ($expiresAt && Carbon::now()->isAfter($expiresAt)) {
            session()->forget([
                config('api.session.token_key'),
                config('api.session.user_key'),
                config('api.session.expires_key')
            ]);
            
            return false;
        }

        return true;
    }

    public static function getId()
    {
        $user = self::getUser();
        return $user['id'] ?? null;
    }

    public static function getName()
    {
        $user = self::getUser();
        return $user['name'] ?? null;
    }

    public static function getEmail()
    {
        $user = self::getUser();
        return $user['email'] ?? null;
    }

    public static function getTokenExpiresAt()
    {
        return session(config('api.session.expires_key'));
    }

    public static function isTokenExpiringSoon(): bool
    {
        $expiresAt = self::getTokenExpiresAt();
        
        if (!$expiresAt) {
            return false;
        }

        return Carbon::now()->addMinutes(5)->isAfter($expiresAt);
    }
}
```

---

### 4️⃣ app/Http/Controllers/AdminController.php (MODIFIED)

**Bagian yang berubah (authenticate & logout methods):**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ApiService;
use Carbon\Carbon;

class AdminController extends Controller
{
    protected ApiService $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function loginPage()
    {
        return view('admin.login');
    }

    /**
     * NEW: Authenticate dengan backend API
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter'
        ]);

        // Call backend API
        $result = $this->apiService->login($request->email, $request->password);

        if (!$result['success']) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors(['login' => $result['message'] ?? 'Email atau password salah.']);
        }

        $data = $result['data'];
        $token = $data['token'] ?? null;
        $user = $data['user'] ?? null;
        $expiresIn = $data['expires_in'] ?? 86400;

        if (!$token || !$user) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors(['login' => 'Response dari server tidak valid.']);
        }

        // Save to session
        session([
            config('api.session.token_key') => $token,
            config('api.session.user_key') => $user,
            config('api.session.expires_key') => Carbon::now()->addSeconds($expiresIn),
        ]);

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    /**
     * NEW: Logout dengan clear session & API call
     */
    public function logout(Request $request)
    {
        $token = session(config('api.session.token_key'));

        if ($token) {
            $this->apiService->logout($token);
        }

        session()->forget([
            config('api.session.token_key'),
            config('api.session.user_key'),
            config('api.session.expires_key'),
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('message', 'Logout berhasil.');
    }

    // ... rest of methods (dashboard, hero, about, etc.) tetap sama
}
```

---

### 5️⃣ app/Http/Middleware/AdminAuth.php (MODIFIED)

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $tokenKey = config('api.session.token_key');
        $expiresKey = config('api.session.expires_key');

        $token = session($tokenKey);

        if (!$token) {
            return redirect()->route('admin.login')
                ->with('message', 'Silakan login terlebih dahulu.');
        }

        $expiresAt = session($expiresKey);
        
        if ($expiresAt && Carbon::now()->isAfter($expiresAt)) {
            session()->forget([$tokenKey, config('api.session.user_key'), $expiresKey]);
            
            return redirect()->route('admin.login')
                ->with('message', 'Sesi Anda telah berakhir. Silakan login kembali.');
        }

        return $next($request);
    }
}
```

---

### 6️⃣ .env.example (MODIFIED)

```env
# ==================== BACKEND API CONFIGURATION ====================
# URL backend API untuk autentikasi dan data
BACKEND_API_URL=http://localhost:8000

# Request timeout untuk API (dalam detik)
API_REQUEST_TIMEOUT=30

# ... rest of config
```

---

## 🚀 Implementation Steps

### Step 1: Copy Files
```bash
cd Madana-innotech-frontend

# Semua file sudah tersedia:
# ✓ config/api.php
# ✓ app/Services/ApiService.php
# ✓ app/Helpers/AuthHelper.php
# ✓ Updated: app/Http/Controllers/AdminController.php
# ✓ Updated: app/Http/Middleware/AdminAuth.php
# ✓ Updated: .env.example
```

### Step 2: Update .env

```bash
# Copy dari .env.example jika belum ada
cp .env.example .env

# Update BACKEND_API_URL sesuai environment
BACKEND_API_URL=http://localhost:8000  # local
# atau
BACKEND_API_URL=https://api.production.com  # production
```

### Step 3: Clear Cache

```bash
php artisan config:cache
php artisan cache:clear
```

### Step 4: Verify Routes

```bash
php artisan route:list | grep admin
```

Output harus seperti:
```
GET|HEAD  admin/login                       admin.login
POST      admin/authenticate                admin.authenticate
POST      admin/logout                      admin.logout (middleware: admin.auth)
GET|HEAD  admin/dashboard                   admin.dashboard (middleware: admin.auth)
... (semua protected routes)
```

### Step 5: Test

```bash
# Start server
php artisan serve

# Test: http://localhost:8000/admin/login
# - Try login dengan credentials yang valid
# - Check session token di storage/framework/sessions/
# - Try logout
```

---

## 💻 Usage Examples

### Controller
```php
use App\Helpers\AuthHelper;
use App\Services\ApiService;

public function dashboard()
{
    // Get current user
    $user = AuthHelper::getUser();
    $name = AuthHelper::getName();
    
    // Check if authenticated
    if (!AuthHelper::isAuthenticated()) {
        return redirect()->route('admin.login');
    }
    
    return view('admin.dashboard', compact('user'));
}
```

### Blade Template
```blade
@php
    use App\Helpers\AuthHelper;
@endphp

@if(AuthHelper::isAuthenticated())
    <p>Welcome, {{ AuthHelper::getName() }}</p>
    <p>Email: {{ AuthHelper::getEmail() }}</p>
    
    @if(AuthHelper::isTokenExpiringSoon())
        <p class="alert">Token Anda akan berakhir dalam 5 menit!</p>
    @endif
@endif
```

---

## 🔒 Security Checklist

- ✅ Token disimpan di session (secure)
- ✅ Session di-regenerate setelah login
- ✅ Session di-invalidate setelah logout
- ✅ Token expiry di-validate setiap request
- ✅ CSRF protection tetap aktif
- ✅ HTTP only session cookies (default Laravel)
- ✅ Backend rate limiting di-apply

---

## 🐛 Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| "BACKEND_API_URL not found" | Check .env file, run `php artisan config:cache` |
| "Token not in session" | Check SESSION_DRIVER, clear session storage |
| "Always redirect to login" | Verify BACKEND_API_URL & backend is running |
| "CSRF token mismatch" | Ensure form has `@csrf` tag |
| "Middleware not protecting routes" | Check middleware alias di bootstrap/app.php |

---

## 🔄 Old vs New Comparison

### OLD (auth()->attempt())
```php
public function authenticate(Request $request)
{
    if (auth()->attempt(['email' => $email, 'password' => $password])) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->back()->withErrors([...]);
}

public function logout()
{
    auth()->logout();
    return redirect()->route('admin.login');
}
```

### NEW (API-based)
```php
public function authenticate(Request $request)
{
    $result = $this->apiService->login($email, $password);
    
    if ($result['success']) {
        session([
            'auth_token' => $result['data']['token'],
            'auth_user' => $result['data']['user'],
        ]);
        return redirect()->route('admin.dashboard');
    }
    return redirect()->back()->withErrors([...]);
}

public function logout(Request $request)
{
    $this->apiService->logout(session('auth_token'));
    session()->forget(['auth_token', 'auth_user']);
    return redirect()->route('admin.login');
}
```

---

## 📚 Related Documentation

- **Authentication Refactoring**: [AUTHENTICATION_REFACTORING.md](AUTHENTICATION_REFACTORING.md)
- **API Configuration**: [config/api.php](config/api.php)
- **Service Layer**: [app/Services/ApiService.php](app/Services/ApiService.php)
- **Auth Helper**: [app/Helpers/AuthHelper.php](app/Helpers/AuthHelper.php)

---

**Version:** 1.0.0 | **Date:** 2026-06-17
