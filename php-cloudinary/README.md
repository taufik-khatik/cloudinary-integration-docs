# 🐘 Plain PHP × Cloudinary — Complete Setup Guide

No framework needed. Uses the official **Cloudinary PHP SDK v2**.

---

## 📋 Prerequisites

- PHP >= 7.4 (8.x recommended)
- Composer installed
- Cloudinary account (free at cloudinary.com)

---

## Step 1 — Install the SDK

```bash
composer require cloudinary/cloudinary_php
```

That's the only library you need!

---

## Step 2 — Configure Credentials

Create a `.env` file (or use `config/cloudinary.php`):

**Option A — Using `.env` + phpdotenv:**

```bash
# Install phpdotenv (optional but recommended)
composer require vlucas/phpdotenv
```

```env
CLOUDINARY_CLOUD_NAME=your_cloud_name
CLOUDINARY_API_KEY=your_api_key
CLOUDINARY_API_SECRET=your_api_secret
```

**Option B — Direct config (simpler for small projects):**

Edit `config/cloudinary.php` with your credentials (see that file in this repo).

> ⚠️ Never commit actual credentials to git!

---

## Step 3 — Initialize the SDK

```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;

// Option A: Using CLOUDINARY_URL environment variable
// Set this in your environment: CLOUDINARY_URL=cloudinary://key:secret@cloud_name
$cloudinary = new Cloudinary();

// Option B: Manual configuration
$cloudinary = new Cloudinary(
    Configuration::instance([
        'cloud' => [
            'cloud_name' => 'your_cloud_name',
            'api_key'    => 'your_api_key',
            'api_secret' => 'your_api_secret',
        ],
        'url' => [
            'secure' => true, // Always use HTTPS
        ],
    ])
);
```

---

## Step 4 — Upload a File

```php
use Cloudinary\Api\Upload\UploadApi;

$upload = new UploadApi();

// Upload from local file path
$result = $upload->upload('/path/to/image.jpg', [
    'folder'       => 'my-project/images',
    'quality'      => 'auto',
    'fetch_format' => 'auto',
]);

$publicId  = $result['public_id'];    // "my-project/images/xkq3abc"
$secureUrl = $result['secure_url'];   // "https://res.cloudinary.com/..."

echo "Uploaded! URL: " . $secureUrl;
```

---

## Step 5 — Upload from HTTP Request

```php
// Handle file upload from HTML form
if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $tmpPath = $_FILES['image']['tmp_name'];

    $result = $upload->upload($tmpPath, [
        'folder'       => 'uploads',
        'resource_type' => 'auto', // auto-detect image/video/raw
    ]);

    echo json_encode([
        'public_id'  => $result['public_id'],
        'secure_url' => $result['secure_url'],
    ]);
}
```

---

## Step 6 — Generate Transformed URLs

```php
use Cloudinary\Cloudinary;
use Cloudinary\Transformation\Resize;
use Cloudinary\Transformation\Gravity;
use Cloudinary\Transformation\Quality;
use Cloudinary\Transformation\Format;

$cloudinary = new Cloudinary();

// Resize to 400x300, face-aware crop
$url = $cloudinary->image($publicId)
    ->resize(Resize::fill()->width(400)->height(300)->gravity(Gravity::face()))
    ->quality(Quality::auto())
    ->format(Format::auto())
    ->toUrl();

echo "<img src='{$url}' />";
```

---

## Step 7 — Upload Video

```php
use Cloudinary\Api\Upload\UploadApi;

$upload = new UploadApi();

$result = $upload->upload('/path/to/video.mp4', [
    'resource_type' => 'video',
    'folder'        => 'my-project/videos',
    'quality'       => 'auto',
]);
```

---

## Step 8 — Delete an Asset

```php
use Cloudinary\Api\Admin\AdminApi;

$admin = new AdminApi();
$admin->deleteAssets(['my-project/images/xkq3abc']);

// Or using UploadApi:
use Cloudinary\Api\Upload\UploadApi;
$upload = new UploadApi();
$upload->destroy('my-project/images/xkq3abc');
```

---

## 📦 composer.json

```json
{
    "require": {
        "php": ">=7.4",
        "cloudinary/cloudinary_php": "^2.0",
        "vlucas/phpdotenv": "^5.0"
    },
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

---

## 📁 Files in This Directory

| File | Description |
|------|-------------|
| `config/cloudinary.php` | Cloudinary config |
| `src/CloudinaryHelper.php` | Reusable wrapper class |
| `examples/upload.php` | Upload example script |
| `examples/transform.php` | Transformation example |
| `examples/delete.php` | Delete example |

---

## ✅ Checklist

- [ ] `composer require cloudinary/cloudinary_php`
- [ ] Credentials configured (env or config)
- [ ] SDK initialised (`new Cloudinary()`)
- [ ] Test upload works
- [ ] Store `public_id` in your database

---

## ❓ Troubleshooting

See [`../docs/TROUBLESHOOTING.md`](../docs/TROUBLESHOOTING.md)
