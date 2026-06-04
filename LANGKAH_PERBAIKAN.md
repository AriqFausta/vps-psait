# 🛠️ PANDUAN PERBAIKAN STEP-BY-STEP

**Target:** Memperbaiki 404 error dan issue-issue lainnya secara manual

---

## PRIORITY 1: Fix 404 Error `/api/about/1` 

### Step 1.1: Pastikan Database Terbuat
Buka terminal di backend folder:

```bash
cd Madana-Innotech-backend
```

Jalankan migrasi:

```bash
php artisan migrate --fresh --seed
```

**Output yang diharapkan:**
```
Dropped all tables successfully.
Migrated: 2024_01_01_000000_create_users_table
Migrated: 2024_01_01_000001_create_cache_table
Migrated: 2024_01_01_000002_create_jobs_table
Migrated: 2026_05_12_143347_create_portfolio_table
...
Seeding: AboutSeeder
Seeding: AboutSkillsSeeder
...
Database seeding completed successfully.
```

### Step 1.2: Verifikasi Data Sudah Di-seed
Tetap di terminal backend, buka Tinker:

```bash
php artisan tinker
```

Di dalam Tinker, jalankan:

```php
> About::all();
```

**Output yang diharapkan:**
```php
[
  Madana\Models\About {#5401
    id: 1,
    title: "About Us",
    description1: "...",
    description2: "...",
    years_excellence: "10",
    badge_label: "Excellence",
    image: null,
  }
]
```

Jika tidak ada data, lanjut ke Step 1.3. Jika sudah ada, ketik `exit` dan lanjut ke Step 1.4.

### Step 1.3: Manual Seed About Table (Jika Diperlukan)
Masih di Tinker, jalankan:

```php
> DB::table('about')->insert([
    'title' => 'About Madana Innotech',
    'description1' => 'Kami adalah agensi digital yang fokus pada solusi inovatif.',
    'description2' => 'Dengan pengalaman lebih dari 10 tahun, kami telah membantu ratusan klien.',
    'years_excellence' => '10+',
    'badge_label' => 'Trusted Partner',
    'image' => null
]);
```

**Output yang diharapkan:**
```
true
```

Verifikasi:
```php
> About::find(1);
```

### Step 1.4: Clear Cache Backend
Keluar dari Tinker:

```php
> exit
```

Clear semua cache:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**Output yang diharapkan:**
```
Configuration cache cleared successfully.
Routes cached successfully.
Views cached successfully.
```

### Step 1.5: Test API Endpoint
Test dengan curl atau Postman:

```bash
curl "http://localhost:8000/api/about"
```

**Output yang diharapkan:**
```json
[
  {
    "id": 1,
    "title": "About Madana Innotech",
    "description1": "...",
    "description2": "...",
    "years_excellence": "10+",
    "badge_label": "Trusted Partner",
    "image": null
  }
]
```

Jika mendapat response JSON → ✅ Masalah 404 sudah teratasi!

---

## PRIORITY 2: Fix Multipart Method Spoofing Issue

### Masalah
Frontend mengirim `_method: PUT` dalam multipart, tapi Laravel tidak recognize.

### Step 2.1: Buka File Frontend AdminApiController
Lokasi:
```
Madana-innotech-frontend/app/Http/Controllers/Api/AdminApiController.php
```

Cari method `updateAbout()` (sekitar line 80-120)

### Step 2.2: Perbaiki updateAbout Method

**SEBELUM (Salah):**
```php
public function updateAbout(Request $request)
{
    try {
        $validated = $request->validate([
            'companyName' => 'required|string|max:100',
            'companyTagline' => 'required|string|max:100',
            'aboutDesc' => 'required|string',
            'missionDesc' => 'required|string',
            'visionDesc' => 'required|string'
        ]);

        $multipart = [];
        
        // Add all fields
        foreach ($validated as $key => $value) {
            $multipart[] = [
                'name' => $key,
                'contents' => (string)$value
            ];
        }
        
        // Add image if present
        if ($request->hasFile('about_image')) {
            $file = $request->file('about_image');
            $multipart[] = [
                'name' => 'about_image',
                'contents' => \GuzzleHttp\Psr7\Utils::tryFopen($file->getRealPath(), 'r'),
                'filename' => $file->getClientOriginalName(),
                'headers' => ['Content-Type' => $file->getMimeType()]
            ];
        }
        
        // ❌ SALAH: Multipart dengan _method tidak work
        $response = $this->client->put("{$this->backendUrl}/api/about/1", [
            'multipart' => $multipart,
```

**SESUDAH (Benar):**
```php
public function updateAbout(Request $request)
{
    try {
        $validated = $request->validate([
            'companyName' => 'required|string|max:100',
            'companyTagline' => 'required|string|max:100',
            'aboutDesc' => 'required|string',
            'missionDesc' => 'required|string',
            'visionDesc' => 'required|string'
        ]);

        $multipart = [];
        
        // Add all fields
        foreach ($validated as $key => $value) {
            $multipart[] = [
                'name' => $key,
                'contents' => (string)$value
            ];
        }
        
        // Add image if present
        if ($request->hasFile('about_image')) {
            $file = $request->file('about_image');
            $multipart[] = [
                'name' => 'about_image',
                'contents' => \GuzzleHttp\Psr7\Utils::tryFopen($file->getRealPath(), 'r'),
                'filename' => $file->getClientOriginalName(),
                'headers' => ['Content-Type' => $file->getMimeType()]
            ];
        }
        
        // ✅ BENAR: Gunakan HTTP method PUT langsung
        $response = $this->client->request('PUT', "{$this->backendUrl}/api/about/1", [
            'multipart' => $multipart,
```

**KEY CHANGE:**
```diff
- $response = $this->client->put(...
+ $response = $this->client->request('PUT', ...
```

Ganti `$this->client->put()` dengan `$this->client->request('PUT', ...)`

### Step 2.3: Perbaiki updatePortofolio Method (Sama)

Cari method `updatePortofolio()` (sekitar line 180-250)

**SEBELUM:**
```php
$response = $this->client->put("{$this->backendUrl}/api/portfolio/{$id}", [
    'multipart' => $multipart,
```

**SESUDAH:**
```php
$response = $this->client->request('PUT', "{$this->backendUrl}/api/portfolio/{$id}", [
    'multipart' => $multipart,
```

### Step 2.4: Perbaiki Method PUT Lainnya

Cari semua `$this->client->put()` dalam file AdminApiController.php:

```bash
# Di terminal, cari pattern:
grep -n "client->put\|client->post\|client->delete" "Madana-innotech-frontend/app/Http/Controllers/Api/AdminApiController.php"
```

Ganti semua dengan format:
```php
$this->client->request('PUT', $url, $options);
$this->client->request('POST', $url, $options);
$this->client->request('DELETE', $url, $options);
```

### Step 2.5: Clear Cache Frontend

```bash
cd Madana-innotech-frontend

php artisan config:cache
php artisan route:cache
```

---

## PRIORITY 3: Fix JSON Array Field Handling

### Masalah
Field `deliverables` dikirim sebagai JSON string, backend menerima string (bukan array).

### Step 3.1: Buka Backend PortofolioController
Lokasi:
```
Madana-Innotech-backend/app/Http/Controllers/PortofolioController.php
```

Cari method `updatePortofolio()` atau `addPortofolio()`

### Step 3.2: Perbaiki Validasi

**SEBELUM:**
```php
public function updatePortofolio(Request $request, $id)
{
    try {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'deliverables' => 'nullable|array',  // ❌ Expect array, tapi dapat string
            'portfolio_image' => 'nullable|image|...'
        ]);
```

**SESUDAH:**
```php
public function updatePortofolio(Request $request, $id)
{
    try {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'deliverables' => 'nullable|string',  // ✅ Terima sebagai string dulu
            'portfolio_image' => 'nullable|image|...'
        ]);
        
        // ✅ TAMBAH: Decode JSON string menjadi array
        if (isset($validated['deliverables']) && is_string($validated['deliverables'])) {
            $validated['deliverables'] = json_decode($validated['deliverables'], true);
            
            // Validasi JSON valid
            if ($validated['deliverables'] === null) {
                throw new \Exception('Invalid JSON in deliverables field');
            }
        }
        
        // Lanjut dengan update...
```

### Step 3.3: Terapkan Juga untuk addPortofolio()

Cari method `addPortofolio()` dan tambahkan logic yang sama setelah validate.

---

## PRIORITY 4: Improve Error Logging

### Step 4.1: Buka Backend AboutController
Lokasi:
```
Madana-Innotech-backend/app/Http/Controllers/AboutController.php
```

### Step 4.2: Add Logging untuk getAbout()

**SEBELUM:**
```php
public function getAbout()
{
    try {
        $about = About::all();
        return response()->json($about);
    } catch (\Exception $error) {
        return response()->json(['error' => $error->getMessage()], 500);
    }
}
```

**SESUDAH:**
```php
public function getAbout()
{
    try {
        \Log::info('Fetching about data');
        $about = About::all();
        
        if ($about->isEmpty()) {
            \Log::warning('No about data found in database');
            return response()->json(['message' => 'No data found'], 200);
        }
        
        \Log::info('About data retrieved successfully', ['count' => $about->count()]);
        return response()->json($about);
    } catch (\Exception $error) {
        \Log::error('Error fetching about data', [
            'error' => $error->getMessage(),
            'trace' => $error->getTraceAsString()
        ]);
        return response()->json(['error' => $error->getMessage()], 500);
    }
}
```

### Step 4.3: Add Logging untuk updateAbout()

**SEBELUM:**
```php
public function updateAbout(Request $request, $id)
{
    try {
        $validated = $request->validate([...]);
        
        $about = About::findOrFail($id);  // ❌ Jika tidak ada, error tidak ter-log
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // ...
        }
        
        $about->update($validated);
        return response()->json(['message' => 'About updated successfully']);
    } catch (\Exception $error) {
        return response()->json(['error' => $error->getMessage()], 500);
    }
}
```

**SESUDAH:**
```php
public function updateAbout(Request $request, $id)
{
    try {
        \Log::info('Update about request', ['id' => $id, 'has_image' => $request->hasFile('image')]);
        
        $validated = $request->validate([...]);
        
        $about = About::findOrFail($id);
        \Log::info('About record found', ['id' => $about->id]);
        
        // Handle image upload
        if ($request->hasFile('image')) {
            \Log::info('Processing image upload', ['size' => $request->file('image')->getSize()]);
            
            if ($about->image && Storage::disk('public')->exists($about->image)) {
                Storage::disk('public')->delete($about->image);
                \Log::info('Old image deleted', ['path' => $about->image]);
            }
            
            $imagePath = $request->file('image')->store('about', 'public');
            $validated['image'] = $imagePath;
            \Log::info('New image stored', ['path' => $imagePath]);
        }
        
        $about->update($validated);
        \Log::info('About updated successfully', ['id' => $id]);
        
        return response()->json(['message' => 'About updated successfully', 'image' => $about->image]);
    } catch (\Exception $error) {
        \Log::error('Error updating about', [
            'id' => $id,
            'error' => $error->getMessage(),
            'class' => get_class($error),
            'trace' => $error->getTraceAsString()
        ]);
        return response()->json(['error' => $error->getMessage()], 500);
    }
}
```

### Step 4.4: Cek Logs
Logs tersimpan di:
```
Madana-Innotech-backend/storage/logs/laravel.log
```

Lihat logs real-time dengan:
```bash
tail -f storage/logs/laravel.log
```

---

## PRIORITY 5: Add File Handle Closing

### Step 5.1: Buka Frontend AdminApiController

Cari semua tempat `fopen()` digunakan

### Step 5.2: Perbaiki File Upload Methods

**SEBELUM:**
```php
if ($request->hasFile('about_image')) {
    $file = $request->file('about_image');
    $multipart[] = [
        'name' => 'about_image',
        'contents' => fopen($file->getRealPath(), 'r'),  // ❌ Handle tidak di-close
        'filename' => $file->getClientOriginalName(),
        'headers' => ['Content-Type' => $file->getMimeType()]
    ];
}
```

**SESUDAH:**
```php
if ($request->hasFile('about_image')) {
    $file = $request->file('about_image');
    $stream = \GuzzleHttp\Psr7\Utils::tryFopen($file->getRealPath(), 'r');
    $multipart[] = [
        'name' => 'about_image',
        'contents' => $stream,  // ✅ Guzzle akan auto-close stream
        'filename' => $file->getClientOriginalName(),
        'headers' => ['Content-Type' => $file->getMimeType()]
    ];
}
```

Guzzle secara otomatis akan close stream setelah request complete.

---

## TESTING CHECKLIST

Setelah semua perbaikan, test dengan urutan ini:

### ✅ Test 1: Backend Database
```bash
cd Madana-Innotech-backend

# Pastikan About record ada
php artisan tinker
> About::first();
> exit
```

### ✅ Test 2: Backend API Endpoint
```bash
# Test GET about
curl "http://localhost:8000/api/about"

# Response harus JSON array dengan minimal 1 record
```

### ✅ Test 3: Frontend Cache Clear
```bash
cd Madana-innotech-frontend

php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### ✅ Test 4: Manual API Call dari Frontend
Buka browser console dan test Guzzle request:

Di Tinker frontend:
```php
php artisan tinker

$client = new \GuzzleHttp\Client();
$response = $client->request('GET', 'http://localhost:8000/api/about');
echo $response->getBody();
```

### ✅ Test 5: Update About via Admin Panel
1. Buka admin panel (port 8001)
2. Navigasi ke About section
3. Update field apa saja
4. Klik Save/Update
5. Cek response di browser console (Network tab)
6. Cek logs backend: `tail -f storage/logs/laravel.log`

### ✅ Test 6: Upload Image
1. Di admin panel, upload image untuk About
2. Cek di backend: `storage/app/public/about/`
3. Cek logs untuk confirmation

---

## TROUBLESHOOTING

### Problem: Masih 404 setelah perbaikan
**Solusi:**
```bash
cd Madana-Innotech-backend

# 1. Clear cache ketat
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 2. Re-cache
php artisan config:cache
php artisan route:cache

# 3. Cek routes
php artisan route:list | grep about
```

### Problem: "Method not allowed" (405)
**Solusi:**
Pastikan menggunakan `$this->client->request('PUT', ...)` bukan `$this->client->put(...)`

### Problem: "Connection refused" ke backend
**Solusi:**
```bash
# Pastikan backend running
cd Madana-Innotech-backend
php artisan serve

# Di terminal lain, test:
curl "http://localhost:8000/api/about"
```

### Problem: File tidak ter-upload
**Solusi:**
1. Cek folder writable: `storage/app/public/about/`
2. Run: `php artisan storage:link`
3. Cek permissions: `chmod -R 777 storage/`

### Problem: JSON decode error pada deliverables
**Solusi:**
```bash
cd Madana-Innotech-backend

# Cek di tinker
php artisan tinker
> json_decode('{"item":"value"}', true);
```

---

## ESTIMATED TIME

| Task | Duration |
|------|----------|
| Fix 404 error | 10-15 menit |
| Fix method spoofing | 15-20 menit |
| Fix JSON handling | 10 menit |
| Add logging | 15 menit |
| Fix file handles | 5 menit |
| Testing | 15-20 menit |
| **TOTAL** | **70-90 menit** |

---

## NEXT STEPS SETELAH SELESAI

Setelah semua perbaikan selesai dan tested:

1. ✅ Commit changes ke git
2. ✅ Deploy ke staging environment
3. ✅ Test di staging
4. ✅ Deploy ke production
5. ✅ Monitor logs untuk errors

---

*Panduan ini dibuat berdasarkan PROJECT_ANALYSIS.md*
*Jika ada pertanyaan, refer ke analisis lengkap*
