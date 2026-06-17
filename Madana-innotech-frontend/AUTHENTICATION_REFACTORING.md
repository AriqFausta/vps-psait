# Laravel Frontend Authentication Refactoring Guide

## 📋 Overview

Refactoring authentication dari menggunakan Laravel's built-in `auth()->attempt()` dengan local database menjadi session-based authentication dengan backend API.

**Status Migrasi:**
- ✅ Session-based authentication (tanpa local users table)
- ✅ Token-based dengan expiry management
- ✅ CSRF protection tetap aktif
- ✅ Middleware protection untuk admin routes
- ✅ Automatic session invalidation saat token expired

---

## 📁 Files yang Berubah

### Core Files
1. **`config/api.php`** - NEW
   - API configuration (base_url, endpoints, session keys)
   
2. **`app/Services/ApiService.php`** - NEW
   - Service untuk komunikasi dengan backend API
   
3. **`app/Helpers/AuthHelper.php`** - NEW
   - Helper utilities untuk auth operations
   
4. **`app/Http/Controllers/AdminController.php`** - MODIFIED
   - `authenticate()` - Gunakan ApiService untuk login
   - `logout()` - Gunakan session + ApiService untuk logout
   
5. **`app/Http/Middleware/AdminAuth.php`** - MODIFIED
   - Check token di session bukan auth()->check()
   - Token expiry validation
   
6. **`.env.example`** - MODIFIED
   - Tambah `BACKEND_API_URL`
   - Tambah `API_REQUEST_TIMEOUT`

### Files yang TIDAK Diubah (tetapi bisa dihapus)
- `database/migrations/create_users_table.php` - Bisa dihapus
- `app/Models/User.php` - Bisa dihapus (tidak digunakan)
- `config/auth.php` - Bisa tetap tapi tidak digunakan

---

## 🚀 Setup Instructions

### 1. Copy Configuration Files
```bash
# File sudah otomatis ada di:
# - config/api.php
# - app/Services/ApiService.php
# - app/Helpers/AuthHelper.php
```

### 2. Update .env File

Tambahkan atau update variables berikut di `.env` Anda:

```env
# Backend API Configuration
BACKEND_API_URL=http://localhost:8000
API_REQUEST_TIMEOUT=30

# Pastikan SESSION_DRIVER bukan 'array' untuk production
SESSION_DRIVER=database
SESSION_LIFETIME=120
```

### 3. Register Service Provider

Jika perlu auto-injection dari `ApiService`, tambahkan ke `bootstrap/app.php`:

```php
// Sudah otomatis via container jika ada dependencies
```

Atau bisa di-inject langsung di Controller:

```php
use App\Services\ApiService;

public function __construct(ApiService $apiService)
{
    $this->apiService = $apiService;
}
```

### 4. Middleware Registration

Middleware sudah di-register di `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'admin.auth' => \App\Http\Middleware\AdminAuth::class,
    ]);
})
```

### 5. Routes Protection

Semua admin routes sudah di-protect dengan middleware `admin.auth`:

```php
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'loginPage'])->name('admin.login');
    Route::post('/authenticate', [AdminController::class, 'authenticate'])->name('admin.authenticate');

    Route::middleware('admin.auth')->group(function () {
        // Protected routes
    });
});
```

---

## 🔄 Flow Autentikasi

### Login Flow

```
1. User submit form (email, password) ke /admin/authenticate
   ↓
2. AdminController::authenticate() validate input
   ↓
3. Call ApiService::login() -> POST ke BACKEND_API_URL/api/auth/login
   ↓
4. Backend validate & return token + user data
   ↓
5. Store ke session:
   - auth_token: access_token dari backend
   - auth_user: user data {id, name, email, ...}
   - auth_expires_at: token expiry time
   ↓
6. session()->regenerate() untuk security
   ↓
7. Redirect ke admin.dashboard
```

### Protected Route Access

```
1. User access /admin/dashboard (protected route)
   ↓
2. AdminAuth middleware check:
   - Apakah session['auth_token'] ada?
   - Apakah token belum expired?
   ↓
3. If valid → proceed to next
   ↓
4. If invalid → redirect ke /admin/login
```

### Logout Flow

```
1. User click logout → POST /admin/logout
   ↓
2. AdminController::logout() get token dari session
   ↓
3. Call ApiService::logout(token) -> POST ke BACKEND_API_URL/api/auth/logout
   ↓
4. Clear session:
   - Remove auth_token
   - Remove auth_user
   - Remove auth_expires_at
   ↓
5. session()->invalidate() & session()->regenerateToken()
   ↓
6. Redirect ke /admin/login
```

---

## 💡 Using Auth Data

### Di Controller

```php
use App\Helpers\AuthHelper;

public function dashboard()
{
    $user = AuthHelper::getUser();
    $token = AuthHelper::getToken();
    $userId = AuthHelper::getId();
    $userName = AuthHelper::getName();
    
    if (AuthHelper::isTokenExpiringSoon()) {
        // Refresh token
    }
    
    return view('admin.dashboard', compact('user'));
}
```

### Di Blade View

```blade
@if(session('auth_user'))
    <p>Welcome, {{ session('auth_user')['name'] }}</p>
    <p>Email: {{ session('auth_user')['email'] }}</p>
@endif
```

Atau gunakan helper:

```blade
@php
    use App\Helpers\AuthHelper;
@endphp

@if(AuthHelper::isAuthenticated())
    <p>Welcome, {{ AuthHelper::getName() }}</p>
@endif
```

---

## 🛡️ Security Considerations

### Token Expiry
- Backend set token expiry ke 24 jam
- Frontend check expiry di middleware sebelum akses protected route
- Jika token expired, user di-redirect ke login

### Session Security
- `session()->regenerate()` di-call setelah login (CSRF prevention)
- `session()->invalidate()` di-call saat logout
- Session timeout bisa di-set via `SESSION_LIFETIME` di .env

### HTTPS in Production
- Pastikan backend API diakses via HTTPS di production
- Set `SESSION_SECURE=true` di .env untuk production

### Rate Limiting
- Backend sudah implement rate limiting di `auth/login` endpoint
- Frontend bisa tambah rate limiting via middleware jika perlu

---

## 🔄 Migration Steps dari Old Auth ke New Auth

### Step 1: Backup Data (Optional)
Jika ada data penting di local users table, export dulu sebelum migrate.

### Step 2: Update .env
```bash
# Copy dari .env.example
cp .env.example .env

# Update BACKEND_API_URL
BACKEND_API_URL=http://localhost:8000
```

### Step 3: Clear Cache
```bash
php artisan config:cache
php artisan cache:clear
```

### Step 4: Update Session Configuration
```bash
# Pastikan SESSION_DRIVER tidak 'array'
# Recommended: database atau file
php artisan session:table  # Jika pakai database driver
php artisan migrate
```

### Step 5: Test Login
```bash
# Start development server
php artisan serve

# Test login di http://localhost:8000/admin/login
```

### Step 6: Cleanup (Optional)
Setelah berhasil, bisa hapus/comment:
- `database/migrations/create_users_table.php`
- `app/Models/User.php`
- `config/auth.php` (bisa tetap, tapi tidak digunakan)

---

## 🧪 Testing

### Test Login
```bash
# Pastikan backend sedang berjalan
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'

# Response expected:
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "token": "...",
    "user": {...},
    "expires_in": 86400
  }
}
```

### Test Protected Route
```bash
# Akses protected route tanpa token
curl http://localhost:8000/admin/dashboard
# Expected: Redirect ke login

# Akses setelah login (session cookie will be sent)
# Expected: Dashboard page ditampilkan
```

---

## ⚠️ Troubleshooting

### "API Connection Refused"
- Check `BACKEND_API_URL` di .env
- Pastikan backend server sedang berjalan
- Check firewall/network connectivity

### "Token Not Found in Session"
- Pastikan `SESSION_DRIVER` bukan 'array'
- Check if session middleware is active
- Clear session: `php artisan cache:clear`

### "Route Not Protected"
- Verify middleware di route definition
- Check middleware registration di `bootstrap/app.php`
- Check middleware not blocked by other middleware

### "CSRF Token Mismatch"
- Pastikan form punya `@csrf` token
- Check session middleware order

---

## 📝 Rollback ke Old Auth (Jika Diperlukan)

Jika ingin rollback ke `auth()->attempt()`:

```bash
# Uncomment related auth middleware dan gates
# Revert AdminController::authenticate() dan logout()
# Revert AdminAuth middleware
# Run migrations untuk users table
php artisan migrate:fresh
```

---

## 🔗 Related Files & References

- Backend API: `BACKEND_API_URL/api/auth/login`
- Session Configuration: `config/session.php`
- API Configuration: `config/api.php`
- Service Layer: `app/Services/ApiService.php`
- Auth Helper: `app/Helpers/AuthHelper.php`

---

## ✅ Checklist Sebelum Deploy

- [ ] Update `.env` dengan `BACKEND_API_URL` yang benar
- [ ] Test login/logout di local
- [ ] Check semua admin routes protected
- [ ] Test session timeout & token expiry
- [ ] Verify HTTPS di production
- [ ] Test pada multiple browsers/devices
- [ ] Check error handling & user feedback
- [ ] Verify backend API accessibility
- [ ] Backup database jika ada data penting
- [ ] Monitor logs untuk API errors

---

**Last Updated:** 2026-06-17
**Version:** 1.0.0
