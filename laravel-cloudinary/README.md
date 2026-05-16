# 🟥 Laravel × Cloudinary — Complete Setup Guide

Tested on **Laravel 9, 10, and 11** with `cloudinary-labs/cloudinary-laravel ^2.0`

---

## 📋 Prerequisites

- PHP >= 8.0
- Composer installed
- Laravel project (existing or new)
- Cloudinary account (free at cloudinary.com)

---

## Step 1 — Install the Package

```bash
composer require cloudinary-labs/cloudinary-laravel
```

> This automatically installs `cloudinary/cloudinary_php` as a dependency.

---

## Step 2 — Publish the Config

```bash
php artisan vendor:publish --provider="CloudinaryLabs\CloudinaryLaravel\CloudinaryServiceProvider" --tag="cloudinary-laravel-config"
```

This creates `config/cloudinary.php` in your project.

---

## Step 3 — Add Credentials to `.env`

```env
CLOUDINARY_URL=cloudinary://your_api_key:your_api_secret@your_cloud_name

# OR set individually:
CLOUDINARY_CLOUD_NAME=your_cloud_name
CLOUDINARY_API_KEY=your_api_key
CLOUDINARY_API_SECRET=your_api_secret
CLOUDINARY_UPLOAD_PRESET=your_preset_name   # optional
```

> ⚠️ Never commit `.env` to git. Add it to `.gitignore`.

---

## Step 4 — Register Service Provider (Laravel 9 only)

**Laravel 10/11:** Auto-discovery handles this — skip this step.

For **Laravel 9**, add to `config/app.php`:

```php
'providers' => [
    // ...
    CloudinaryLabs\CloudinaryLaravel\CloudinaryServiceProvider::class,
],

'aliases' => [
    // ...
    'Cloudinary' => CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary::class,
],
```

---

## Step 5 — Basic Usage

### 5a. Upload a File

```php
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

// Upload from request
$uploadedFile = $request->file('image');
$result = Cloudinary::upload($uploadedFile->getRealPath(), [
    'folder' => 'my-app/images',
]);

$publicId  = $result->getPublicId();   // e.g. "my-app/images/abc123"
$secureUrl = $result->getSecureUrl();  // https://res.cloudinary.com/...
```

### 5b. Upload a Video

```php
$result = Cloudinary::uploadVideo($request->file('video')->getRealPath(), [
    'folder' => 'my-app/videos',
]);
```

### 5c. Upload Raw File (PDF, CSV, etc.)

```php
$result = Cloudinary::uploadFile($request->file('document')->getRealPath(), [
    'folder'        => 'my-app/documents',
    'resource_type' => 'raw',
]);
```

---

## Step 6 — Using the Eloquent Model Trait

For models that store media, use the built-in trait:

```php
use CloudinaryLabs\CloudinaryLaravel\MediaAlly;

class Post extends Model
{
    use MediaAlly;
}
```

Then in your controller:

```php
$post = Post::find(1);

// Attach media
$post->attachMedia($request->file('image'), ['folder' => 'posts']);

// Retrieve media URL
$mediaItems = $post->fetchAllMedia();
$url = $mediaItems->first()->file_url;
```

> Requires running: `php artisan migrate` after adding the trait (it creates a `mediables` table).

---

## Step 7 — Image Transformations

```php
// Resize to 300×300, cropped
$url = cloudinary_image($publicId, [
    "width"   => 300,
    "height"  => 300,
    "crop"    => "fill",
    "gravity" => "face",
    "quality" => "auto",
    "fetch_format" => "auto",
]);

echo "<img src='{$url}' />";
```

Common crop modes: `fill`, `fit`, `thumb`, `scale`, `crop`, `pad`

---

## Step 8 — Delete an Asset

```php
Cloudinary::destroy($publicId);

// For video
Cloudinary::destroy($publicId, ['resource_type' => 'video']);
```

---

## Step 9 — Routes & Controller Example

See the full working files in this directory:
- `app/Http/Controllers/CloudinaryController.php`
- `routes/web.php`
- `resources/views/upload.blade.php`

To register the routes:
```bash
# Already done in routes/web.php — just run:
php artisan serve
# Then visit: http://localhost:8000/cloudinary-upload
```

---

## 📦 composer.json

```json
{
    "require": {
        "php": "^8.0",
        "cloudinary-labs/cloudinary-laravel": "^2.0",
        "laravel/framework": "^10.0"
    }
}
```

---

## ✅ Checklist

- [ ] `composer require cloudinary-labs/cloudinary-laravel`
- [ ] `php artisan vendor:publish` (config)
- [ ] `.env` credentials added
- [ ] Service provider registered (Laravel 9 only)
- [ ] Test upload works
- [ ] `public_id` stored in your database

---

## ❓ Troubleshooting

See [`../docs/TROUBLESHOOTING.md`](../docs/TROUBLESHOOTING.md)
