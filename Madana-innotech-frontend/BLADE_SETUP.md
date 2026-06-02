# Setup Blade Frontend di Laravel

Conversion dari HTML statis ke Laravel Blade sudah selesai! Berikut yang telah dilakukan:

## ✅ Yang Sudah Dikerjakan

### 1. **Views (Blade Templates)**
```
resources/views/
├── layouts/
│   └── app.blade.php          (Master layout)
└── pages/
    ├── home.blade.php         (dari index.html)
    ├── about.blade.php        (dari about-pages.html)
    ├── portfolio.blade.php    (dari portfolio-pages.html)
    └── services.blade.php     (dari services-pages.html)
```

### 2. **Routes**
```
GET  /              → home.blade.php
GET  /about         → about.blade.php
GET  /portfolio     → portfolio.blade.php
GET  /services      → services.blade.php
POST /contact       → Store contact form
```

### 3. **Controller**
- `app/Http/Controllers/PageController.php` - Handle semua page requests

### 4. **Assets** ✅
- CSS files copied ke `public/css/`
- JS files copied ke `public/js/`
- Images copied ke `public/assets/`

## 🚀 Setup & Run

### Step 1: Install Dependencies
```bash
cd frontend-laravel/frontend-laravel
composer install
npm install
```

### Step 2: Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### Step 3: Build Assets (opsional jika ada changes)
```bash
npm run dev    # Development mode (watch)
npm run build  # Production build
```

### Step 4: Run Server
```bash
php artisan serve
```

Server akan berjalan di: **http://localhost:8000**

## 🔗 URL Routes
- Home: `http://localhost:8000/`
- About: `http://localhost:8000/about`
- Portfolio: `http://localhost:8000/portfolio`
- Services: `http://localhost:8000/services`

## 📝 Notes

### Template System (Blade)
- `@extends()` - Extend dari layout
- `@section()` - Define content sections
- `{{ }}` - Echo data
- `{{ route('name') }}` - Generate URLs
- `{{ asset('path') }}` - Generate asset paths

### Contact Form
Form sudah siap di halaman home, tinggal setup database dan email notification di Controller jika dibutuhkan.

### Navbar Links
Sudah otomatis menggunakan `route()` helper, jadi navigasi terintegrasi.

## 📂 File Structure Sekarang
```
frontend-laravel/
└── frontend-laravel/
    ├── app/Http/Controllers/
    │   └── PageController.php
    ├── resources/views/
    │   ├── layouts/
    │   │   └── app.blade.php
    │   └── pages/
    │       ├── home.blade.php
    │       ├── about.blade.php
    │       ├── portfolio.blade.php
    │       └── services.blade.php
    ├── public/
    │   ├── css/
    │   ├── js/
    │   └── assets/
    ├── routes/
    │   └── web.php
    └── ... (config files lainnya)
```

## ✨ Keuntungan Setup Ini

✅ **Satu folder** - Frontend & backend terpadu  
✅ **Routing terintegrasi** - Menggunakan Laravel router  
✅ **Template reusable** - Navbar & footer di satu tempat  
✅ **Asset management** - Laravel Vite integration  
✅ **Form validation** - CSRF protection otomatis  
✅ **Database ready** - Tinggal integrate dengan models  

## 🔧 Customization

Untuk menambah data dinamis, edit di `PageController.php`:

```php
public function home()
{
    $services = Service::all();
    $portfolio = Portfolio::all();
    
    return view('pages.home', compact('services', 'portfolio'));
}
```

Kemudian di `resources/views/pages/home.blade.php`:

```blade
@foreach($services as $service)
    <div>{{ $service->name }}</div>
@endforeach
```

---

Siap untuk dijalankan! 🎉
