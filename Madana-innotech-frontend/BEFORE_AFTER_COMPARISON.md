# 📊 Before & After - Authentication Refactoring

## 🔄 High Level Changes

| Aspect | Before (Old Auth) | After (API Auth) |
|--------|-------------------|-----------------|
| **Authentication Source** | Local users table | Backend API |
| **User Verification** | `auth()->attempt()` | `ApiService::login()` |
| **Token Management** | Session only | Session + API token |
| **Password Storage** | Frontend MySQL | Backend only |
| **Logout** | `auth()->logout()` | Session clear + API call |
| **Protected Routes** | `auth:web` guard | `admin.auth` middleware |
| **User Data Access** | `auth()->user()` | `AuthHelper::getUser()` |

---

## 📝 Code Comparison

### Authentication Method

**BEFORE:**
```php
// AdminController::authenticate()
if (auth()->attempt(['email' => $request->email, 'password' => $request->password])) {
    return redirect()->route('admin.dashboard');
}
```

**AFTER:**
```php
// AdminController::authenticate()
$result = $this->apiService->login($request->email, $request->password);

if ($result['success']) {
    session([
        'auth_token' => $result['data']['token'],
        'auth_user' => $result['data']['user'],
    ]);
    return redirect()->route('admin.dashboard');
}
```

---

### Logout Method

**BEFORE:**
```php
public function logout()
{
    auth()->logout();
    return redirect()->route('admin.login');
}
```

**AFTER:**
```php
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
    
    return redirect()->route('admin.login');
}
```

---

### Middleware Protection

**BEFORE:**
```php
// AdminAuth middleware
if (!auth()->check()) {
    return redirect()->route('admin.login');
}
```

**AFTER:**
```php
// AdminAuth middleware
$token = session(config('api.session.token_key'));

if (!$token) {
    return redirect()->route('admin.login');
}

// Check token expiry
$expiresAt = session(config('api.session.expires_key'));
if ($expiresAt && Carbon::now()->isAfter($expiresAt)) {
    session()->forget([...]);
    return redirect()->route('admin.login');
}
```

---

### User Data Access

**BEFORE:**
```php
// Controller
$user = auth()->user();
$name = $user->name;
$email = $user->email;

// Middleware check
if (!auth()->check()) {
    // redirect
}
```

**AFTER:**
```php
// Controller
use App\Helpers\AuthHelper;

$user = AuthHelper::getUser();
$name = AuthHelper::getName();
$email = AuthHelper::getEmail();

// Middleware check
if (!AuthHelper::isAuthenticated()) {
    // redirect
}
```

---

## 🗂️ Files Structure

### BEFORE
```
app/
├── Http/
│   ├── Controllers/
│   │   └── AdminController.php
│   └── Middleware/
│       └── AdminAuth.php (uses auth()->check())
├── Models/
│   └── User.php (used locally)
└── ...

config/
├── auth.php (configured)
└── database.php (users table)

database/
└── migrations/
    └── create_users_table.php (used)

routes/
└── web.php (middleware: 'web' guard)
```

### AFTER
```
app/
├── Http/
│   ├── Controllers/
│   │   └── AdminController.php (uses ApiService)
│   └── Middleware/
│       └── AdminAuth.php (uses session token)
├── Services/
│   └── ApiService.php (NEW)
├── Helpers/
│   └── AuthHelper.php (NEW)
├── Models/
│   └── User.php (NOT used)
└── ...

config/
├── api.php (NEW - API config)
└── auth.php (NOT used)

database/
└── migrations/
    └── create_users_table.php (NOT used - can delete)

routes/
└── web.php (middleware: admin.auth)
```

---

## 🔐 Security Comparison

### BEFORE
```
Vulnerabilities:
❌ Password hashed di frontend database
❌ Password stored locally
❌ auth()->attempt() exposed to timing attacks
❌ No token expiry management
❌ Logout tidak terhubung ke backend
```

### AFTER
```
Improvements:
✅ Password hanya di backend
✅ Token-based authentication
✅ Token expiry validation per request
✅ Logout terhubung ke backend (token revocation)
✅ Session regeneration after login
✅ Session invalidation after logout
✅ API rate limiting di backend
```

---

## 🔗 Integration Points

### BEFORE - Database
```
Frontend Request
    ↓
check local users table
    ↓
hash_check(password)
    ↓
auth()->attempt()
    ↓
create session
    ↓
Response
```

### AFTER - API
```
Frontend Request
    ↓
HTTP POST to Backend API
    ↓
Backend validate & hash
    ↓
Backend create token
    ↓
Frontend store token in session
    ↓
Response (with token + user data)
```

---

## 📊 Data Flow

### Login Flow - BEFORE
```
User submits form
    ↓
AdminController::authenticate()
    ↓
auth()->attempt(['email' => ..., 'password' => ...])
    ↓
Query: SELECT * FROM users WHERE email = ?
    ↓
Hash::check(password, user.password)
    ↓
Create session
    ↓
Redirect to dashboard
```

### Login Flow - AFTER
```
User submits form
    ↓
AdminController::authenticate()
    ↓
ApiService::login(email, password)
    ↓
HTTP POST to Backend API
    ↓
Backend: Query users, hash check, create token
    ↓
Backend: Return token + user data
    ↓
Frontend: Store token to session
    ↓
Frontend: session()->regenerate()
    ↓
Redirect to dashboard
```

---

## ✨ New Capabilities

### Token Refresh
```php
// NEW - Can refresh expired tokens
$result = $this->apiService->refreshToken($token);

if ($result['success']) {
    session(['auth_token' => $result['data']['token']]);
}
```

### Token Expiry Check
```php
// NEW - Know when token will expire
$expiresAt = AuthHelper::getTokenExpiresAt();

if (AuthHelper::isTokenExpiringSoon()) {
    // Show warning or refresh token
}
```

### Centralized User Management
```php
// NEW - If user data changes on backend, 
// frontend can fetch latest
$result = $this->apiService->getUser($token);

if ($result['success']) {
    session(['auth_user' => $result['data']]);
}
```

---

## 🚀 Performance Impact

### BEFORE
- ✓ Local auth: Fast (no network latency)
- ✗ Need to maintain local users table
- ✗ No single source of truth

### AFTER
- ✓ API call + session: ~100-300ms (network)
- ✓ Single source of truth (backend)
- ✓ Scalable (multiple frontends)
- ✓ Better security
- ⚠️ Depends on backend availability

---

## 🔄 Session Data Structure

### BEFORE
```php
// Laravel's default auth session
$_SESSION = [
    'PHPSESSID' => '...',
    'login_web_...' => user_id,
    // authenticated via session
];

// Access
auth()->user() // Returns User model
auth()->id()   // Returns user ID
```

### AFTER
```php
// Custom API-based session
$_SESSION = [
    'PHPSESSID' => '...',
    'auth_token' => 'eyJ0eXAiOiJKV1QiLCJhbGc...',
    'auth_user' => [
        'id' => 1,
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'created_at' => '2026-06-17 00:00:00'
    ],
    'auth_expires_at' => '2026-06-18 12:00:00',
];

// Access
session('auth_token')        // Returns token
session('auth_user')         // Returns user array
AuthHelper::getUser()        // Returns user array
AuthHelper::getToken()       // Returns token
```

---

## 🎯 Use Cases

### Getting Current User in Controller
```php
// BEFORE
public function dashboard()
{
    $user = auth()->user();
    return view('admin.dashboard', ['user' => $user]);
}

// AFTER
public function dashboard()
{
    $user = AuthHelper::getUser();
    return view('admin.dashboard', ['user' => $user]);
}
```

### Protecting Routes
```php
// BEFORE
Route::get('/admin/dashboard', ...)->middleware('auth:web');

// AFTER
Route::get('/admin/dashboard', ...)->middleware('admin.auth');
```

### Checking Authentication
```php
// BEFORE
if (auth()->check()) {
    // authenticated
}

// AFTER
if (AuthHelper::isAuthenticated()) {
    // authenticated
}
```

### Blade Template
```blade
<!-- BEFORE -->
@auth('web')
    Welcome {{ Auth::user()->name }}
@endauth

<!-- AFTER -->
@if(session('auth_user'))
    Welcome {{ session('auth_user')['name'] }}
@endif

<!-- Or use helper -->
@php use App\Helpers\AuthHelper; @endphp
@if(AuthHelper::isAuthenticated())
    Welcome {{ AuthHelper::getName() }}
@endif
```

---

## 🛠️ Migration Checklist

- [ ] Copy new files (ApiService, AuthHelper, config)
- [ ] Update AdminController (authenticate, logout)
- [ ] Update AdminAuth middleware
- [ ] Update .env dengan BACKEND_API_URL
- [ ] Test login flow
- [ ] Test protected routes
- [ ] Test logout
- [ ] Test token expiry
- [ ] Update views (if using auth())
- [ ] Remove unused User model (optional)
- [ ] Remove users migration (optional)
- [ ] Update any other auth checks in codebase
- [ ] Test on multiple devices/browsers
- [ ] Deploy to production

---

## 📞 Support

For issues or questions:
1. Check [QUICK_START.md](QUICK_START.md) for quick setup
2. Review [AUTHENTICATION_REFACTORING.md](AUTHENTICATION_REFACTORING.md) for detailed guide
3. Check [IMPLEMENTATION_GUIDE.md](IMPLEMENTATION_GUIDE.md) for complete code reference
4. Verify backend API is running and accessible

---

**Date:** 2026-06-17 | **Version:** 1.0.0
