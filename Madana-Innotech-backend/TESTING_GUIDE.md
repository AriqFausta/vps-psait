# 🧪 Panduan Menjalankan Tests - Backend Laravel

## Quick Start

### 1. Jalankan Semua Tests
```bash
cd backend-laravel/Madana-Innotech
vendor/bin/phpunit
```

### 2. Jalankan Tests Spesifik Controller
```bash
# Hero Controller
vendor/bin/phpunit tests/Feature/HeroControllerTest.php

# Services Controller
vendor/bin/phpunit tests/Feature/ServicesControllerTest.php

# Portfolio Controller
vendor/bin/phpunit tests/Feature/PortofolioControllerTest.php

# Contact Controller
vendor/bin/phpunit tests/Feature/ContactControllerTest.php

# Technology Controller
vendor/bin/phpunit tests/Feature/TechnologyControllerTest.php

# About Controller
vendor/bin/phpunit tests/Feature/AboutControllerTest.php
```

### 3. Jalankan Test Tertentu
```bash
# By test name
vendor/bin/phpunit --filter "test_get_all_services"

# By class
vendor/bin/phpunit --filter "ServicesControllerTest"

# By method
vendor/bin/phpunit --filter "ServicesControllerTest::test_add_service_with_valid_data"
```

### 4. Opsi Tambahan
```bash
# Verbose output
vendor/bin/phpunit --verbose

# Stop on first failure
vendor/bin/phpunit --stop-on-failure

# Generate coverage report
vendor/bin/phpunit --coverage-html coverage/

# Watch mode (requires extension)
vendor/bin/phpunit --watch
```

---

## Test Structure

Setiap test file mengikuti pattern:
```php
class [Controller]Test extends TestCase
{
    use RefreshDatabase;  // Auto-run migrations
    
    // Setup test data
    protected function setUp(): void { }
    
    // Test methods
    public function test_operation_name(): void { }
}
```

---

## Jenis Tests yang Tersedia

### ✅ CRUD Tests
- Create operations
- Read operations
- Update operations
- Delete operations
- Full workflow testing

### ✅ Validation Tests
- Required fields
- Email validation
- Unique constraints
- Foreign keys
- Type validation

### ✅ Error Handling
- 404 Not Found
- 400 Bad Request
- 500 Server Errors
- Validation errors

### ✅ Edge Cases
- Empty data
- Null fields
- Partial updates
- Bulk operations
- Complex data types

---

## Test Assertions Digunakan

```php
// Response assertions
$response->assertStatus(200)
$response->assertJson(['key' => 'value'])
$response->assertJsonStructure(['field1', 'field2'])
$response->assertJsonCount(5)

// Database assertions
$this->assertDatabaseHas('table', ['field' => 'value'])
$this->assertDatabaseMissing('table', ['field' => 'value'])

// Count assertions
$this->assertCount(5, $response->json())

// Equality assertions
$this->assertEquals('expected', $actual)
```

---

## Troubleshooting

### Tests tidak berjalan
```bash
# Clear cache
vendor/bin/phpunit --cache-directory=vendor/.phpunit.cache

# Hapus sebelumnya dan jalankan ulang
composer dump-autoload
vendor/bin/phpunit
```

### Database errors
```bash
# Pastikan .env memiliki DB_DATABASE atau gunakan sqlite
# phpunit.xml sudah dikonfigurasi untuk sqlite in-memory
```

### Timeout errors
```bash
# Increase timeout di phpunit.xml atau command line
vendor/bin/phpunit --timeout=30
```

---

## Coverage Report

Untuk melihat code coverage:
```bash
vendor/bin/phpunit --coverage-html coverage/
# Buka coverage/index.html di browser
```

---

## CI/CD Integration

Untuk GitHub Actions atau CI tools lainnya:
```yaml
- name: Run Tests
  run: vendor/bin/phpunit

- name: Generate Coverage
  run: vendor/bin/phpunit --coverage-text
```

---

## Best Practices

1. **Jalankan tests sebelum push**
   ```bash
   vendor/bin/phpunit && git push
   ```

2. **Watch mode untuk development**
   ```bash
   vendor/bin/phpunit --watch
   ```

3. **Format code sebelum tests**
   ```bash
   vendor/bin/pint --dirty
   vendor/bin/phpunit
   ```

4. **Commit dengan test report**
   ```bash
   vendor/bin/phpunit > test-results.txt
   git add test-results.txt
   ```

---

## Performance

- **Total Tests**: 90
- **Assertions**: 317
- **Execution Time**: ~6.5 detik
- **Memory Usage**: ~60 MB

---

## Documentation

Lihat [TEST_REPORT.md](./TEST_REPORT.md) untuk laporan lengkap.
