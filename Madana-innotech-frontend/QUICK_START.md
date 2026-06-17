# 🚀 Quick Start - Frontend API Authentication

## ⚡ 5 Minutes Setup

### 1. Update .env
```env
BACKEND_API_URL=http://localhost:8000
API_REQUEST_TIMEOUT=30
```

### 2. Clear Cache
```bash
php artisan config:cache && php artisan cache:clear
```

### 3. Test Login
```
Visit: http://localhost:8000/admin/login
Login dengan credentials dari backend
```

---

## 📁 Files Created/Modified

```
✓ config/api.php                              NEW
✓ app/Services/ApiService.php                 NEW
✓ app/Helpers/AuthHelper.php                  NEW
✓ app/Http/Controllers/AdminController.php    MODIFIED (authenticate + logout)
✓ app/Http/Middleware/AdminAuth.php           MODIFIED (session token check)
✓ .env.example                                MODIFIED (added BACKEND_API_URL)
```

---

## 🔑 Access User Data

### In Controller
```php
use App\Helpers\AuthHelper;

$user = AuthHelper::getUser();          // Get full user array
$name = AuthHelper::getName();          // Get user name
$email = AuthHelper::getEmail();        // Get user email
$isAuth = AuthHelper::isAuthenticated(); // Check if authenticated
```

### In Blade
```blade
<!-- Option 1: Direct session access -->
{{ session('auth_user')['name'] }}

<!-- Option 2: Using helper -->
@php use App\Helpers\AuthHelper; @endphp
{{ AuthHelper::getName() }}
```

---

## 🛡️ Routes Protected By

Semua routes dengan prefix `/admin` (kecuali login & authenticate) dilindungi oleh middleware `admin.auth`:

- ✓ Akan check apakah session token ada
- ✓ Akan check apakah token belum expired
- ✓ Auto-redirect ke login jika invalid

---

## 🔄 Authentication Flow

```
LOGIN:
  User → Form → AdminController::authenticate()
  ↓
  ApiService::login() → POST BACKEND_API_URL/api/auth/login
  ↓
  Store token + user to session
  ↓
  Redirect to admin.dashboard

ACCESS PROTECTED ROUTE:
  User → Route (admin.auth middleware)
  ↓
  AdminAuth::handle() → Check session token
  ↓
  Valid → Proceed | Invalid → Redirect to login

LOGOUT:
  User → POST /admin/logout
  ↓
  ApiService::logout(token) → POST BACKEND_API_URL/api/auth/logout
  ↓
  Clear session → Redirect to login
```

---

## ⚙️ Configuration

### Session Keys
```php
config('api.session.token_key')     // 'auth_token'
config('api.session.user_key')      // 'auth_user'
config('api.session.expires_key')   // 'auth_expires_at'
```

### API Endpoints
```php
config('api.endpoints.login')           // '/api/auth/login'
config('api.endpoints.logout')          // '/api/auth/logout'
config('api.endpoints.refresh_token')   // '/api/auth/refresh-token'
config('api.endpoints.get_user')        // '/api/auth/user'
config('api.endpoints.change_password') // '/api/auth/change-password'
```

---

## 🧪 Test Commands

```bash
# Check if middleware works
php artisan route:list | grep admin

# Check config
php artisan config:show api

# Clear session storage
php artisan cache:clear

# Test API endpoint
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```

---

## ❌ What's Removed

- ❌ auth()->attempt()
- ❌ auth()->check()
- ❌ auth()->logout()
- ❌ Local users table
- ❌ User model authentication
- ❌ Hash verification di frontend

---

## ✅ What's Added

- ✅ ApiService class
- ✅ AuthHelper class
- ✅ Session-based token storage
- ✅ Token expiry validation
- ✅ API error handling
- ✅ Better security (no local password)

---

## 🐛 Troubleshooting

### Token not in session?
```bash
# Check SESSION_DRIVER
cat .env | grep SESSION_DRIVER
# Should be: database, file, or cookie (NOT array)

# Clear session
php artisan cache:clear

# Check session table exists (if using database driver)
php artisan session:table && php artisan migrate
```

### Always redirected to login?
```bash
# Check BACKEND_API_URL is correct
cat .env | grep BACKEND_API_URL

# Verify backend is running
curl http://localhost:8000/api/auth/login  # Should get response

# Check if AdminAuth middleware is working
php artisan tinker
> session(['auth_token' => 'test'])
> session('auth_token')  // Should return 'test'
```

### CSRF token mismatch?
```blade
<!-- Add this to form -->
@csrf
```

---

## 📚 Documentation Files

- **[AUTHENTICATION_REFACTORING.md](AUTHENTICATION_REFACTORING.md)** - Detailed migration guide
- **[IMPLEMENTATION_GUIDE.md](IMPLEMENTATION_GUIDE.md)** - Complete implementation reference
- **[QUICK_START.md](QUICK_START.md)** - This file

---

## 🎯 Next Steps

1. ✓ Copy all files (already done)
2. ✓ Update `.env` dengan `BACKEND_API_URL`
3. ✓ Run `php artisan config:cache`
4. → Test login di `http://localhost:8000/admin/login`
5. → Verify all admin routes are protected
6. → Test logout functionality
7. → Test token expiry handling
8. → Deploy to production with HTTPS

---

**Ready to use!** 🎉
