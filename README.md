# MOE Laravel Template

Package template engine untuk Laravel — placeholder & Blade, variabel dinamis, export PDF.

## Persyaratan

- PHP `^8.3`
- Laravel `^11 | ^12 | ^13`

## Instalasi

```bash
composer require moe/laravel-template:^1.0
php artisan vendor:publish --provider="Moe\\Template\\TemplateServiceProvider" --tag="moe-template-config"
php artisan migrate
```

## Mulai Cepat

### 1. Buat template

```php
use Moe\Template\Facades\Template;

$template = Template::create([
    'name' => 'Akta Jual Beli',
    'slug' => 'akta-jual-beli',
    'category' => 'akta',
    'content' => '
AKTA JUAL BELI

Nomor: {{nomor_akta}}
Tanggal: {{tanggal}}

Nama Pembeli: {{nama_pembeli}}
Nama Penjual: {{nama_penjual}}

Harga: Rp {{harga}}
',
]);

// Variables otomatis ter-extract: nomor_akta, tanggal, nama_pembeli, nama_penjual, harga
```

### 2. Render template

```php
$result = Template::render($template, [
    'nomor_akta' => '001/AJB/VII/2026',
    'tanggal' => '30 Juli 2026',
    'nama_pembeli' => 'Budi Santoso',
    'nama_penjual' => 'Andi Wijaya',
    'harga' => '500.000.000',
]);

// Output: teks dengan placeholder sudah diganti
```

### 3. Export PDF

```php
$pdf = Template::renderToPdf($template, $data);

// Simpan ke storage
Storage::disk('local')->put('invoices/akta-001.pdf', $pdf);
```

### 4. Extract variables

```php
$vars = Template::extractVariables($template);
// ['nomor_akta', 'tanggal', 'nama_pembeli', 'nama_penjual', 'harga']
```

### 5. Validasi data

```php
$missing = Template::validateRequired($template, $data);
// throws TemplateException kalau ada variable yang kurang
```

### 6. Duplicate template

```php
$copy = Template::duplicate($template, 'Akta Jual Beli (Copy)', 'akta-jual-beli-copy');
```

## Engine

| Engine        | Sintaks              | Keterangan                     |
|---------------|----------------------|--------------------------------|
| `placeholder` | `{{variable}}`       | Simple replace, tanpa logic    |
| `blade`       | `{{ $variable }}`    | Full Blade engine (if/foreach) |

Ganti engine:

```php
$template = Template::create([
    'name' => 'Template Blade',
    'engine' => 'blade',
    'content' => '<h1>{{ $judul }}</h1> @if($show) <p>{{ $isi }}</p> @endif',
]);
```

## Konfigurasi

```php
// config/moe-template.php
return [
    'default_engine' => env('TEMPLATE_ENGINE', 'placeholder'),
    'engines' => [
        'placeholder' => ['open_token' => '{{', 'close_token' => '}}'],
        'blade' => ['view_path' => resource_path('views/templates')],
    ],
    'export' => [
        'pdf' => ['enabled' => true, 'disk' => 'local', 'path' => 'templates/exports'],
    ],
    'versioning' => ['enabled' => true, 'keep_versions' => 10],
    'validation' => ['require_all_variables' => true],
];
```

## Testing

```bash
composer test
```

## Lisensi

MIT © MOE (MindOfEmanizer)

> **Catatan keamanan (`BladeEngine`):** Engine Blade menggunakan `Blade::render()` bawaan Laravel yang dapat mengeksekusi directive PHP. Gunakan **hanya untuk template tepercaya** yang dikelola developer — jangan pernah meneruskan input user mentah ke `BladeEngine`.
