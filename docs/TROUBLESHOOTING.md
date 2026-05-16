# 🔧 Troubleshooting Guide

---

## Laravel Issues

### ❌ `Class 'Cloudinary' not found`

**Cause:** Package not installed or service provider not registered.

**Fix:**
```bash
composer require cloudinary-labs/cloudinary-laravel
php artisan config:clear
```

For Laravel 9, add to `config/app.php`:
```php
'providers' => [
    CloudinaryLabs\CloudinaryLaravel\CloudinaryServiceProvider::class,
],
```

---

### ❌ `Could not resolve host: api.cloudinary.com`

**Cause:** No internet connection or firewall blocking Cloudinary.

**Fix:** Check your server's outbound internet access. Cloudinary requires access to `api.cloudinary.com` on port 443.

---

### ❌ `Invalid cloud_name / api_key / api_secret`

**Cause:** Wrong credentials in `.env`.

**Fix:**
1. Go to **Cloudinary Dashboard → API Keys**
2. Double-check all three values in `.env`
3. Run: `php artisan config:clear && php artisan cache:clear`

---

### ❌ Uploaded file is `null` (request()->file() returns null)

**Cause:** Missing `enctype="multipart/form-data"` on the HTML form.

**Fix:**
```html
<form method="POST" enctype="multipart/form-data">
```

---

### ❌ `413 Request Entity Too Large`

**Cause:** PHP or Nginx/Apache limit exceeded.

**Fix:** In `php.ini`:
```ini
upload_max_filesize = 20M
post_max_size = 25M
```

Nginx (`/etc/nginx/nginx.conf`):
```
client_max_body_size 25M;
```

---

### ❌ `CSRF token mismatch`

**Cause:** Form missing CSRF token.

**Fix:** Add to your Blade form:
```php
@csrf
```
Or for AJAX, include in headers:
```javascript
headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
```

---

## Plain PHP Issues

### ❌ `Class not found` after `composer require`

**Cause:** Autoloader not loaded.

**Fix:** Ensure this is at the top of your file:
```php
require_once __DIR__ . '/vendor/autoload.php';
```

---

### ❌ `Error: Upload failed. Must supply api_key`

**Cause:** API key not configured.

**Fix:** Check your config or environment variables:
```php
echo getenv('CLOUDINARY_API_KEY'); // Should print your key
```

Or set it explicitly:
```php
putenv('CLOUDINARY_CLOUD_NAME=your_cloud_name');
putenv('CLOUDINARY_API_KEY=your_api_key');
putenv('CLOUDINARY_API_SECRET=your_api_secret');
```

---

### ❌ `move_uploaded_file()` fails in examples

**Cause:** PHP's temp directory permissions issue.

**Fix:** Use the `tmp_name` from `$_FILES` directly — don't move first:
```php
$result = $upload->upload($_FILES['image']['tmp_name'], [...]);
```

---

## General Issues

### ❌ Image URL returns 404

**Cause:** The `public_id` used doesn't exist in Cloudinary, or the transformation URL is wrong.

**Fix:**
1. Go to **Cloudinary Dashboard → Media Library** and verify the asset exists
2. Check the exact `public_id` (case-sensitive, includes folder path)

---

### ❌ Transformations not applying

**Cause:** The transformation is in the wrong part of the URL.

**Fix:** Transformations go **before** the public_id in the URL:
```
✅ /upload/w_300,h_300/my-folder/image.jpg
❌ /upload/my-folder/image.jpg?w=300&h=300
```

---

### ❌ `resource_type` mismatch

**Cause:** Trying to access a video with `image` resource type or vice versa.

**Fix:** Specify the correct resource type:
```php
// For images (default)
Cloudinary::upload($path);

// For videos
Cloudinary::uploadVideo($path);

// For PDFs and other files
Cloudinary::uploadFile($path, ['resource_type' => 'raw']);
```

---

## Need More Help?

- 📘 [Cloudinary PHP SDK Docs](https://cloudinary.com/documentation/php_integration)
- 📘 [cloudinary-laravel Package Docs](https://github.com/cloudinary-labs/cloudinary-laravel)
- 💬 [Cloudinary Community Forum](https://community.cloudinary.com)
- 🛠️ [Cloudinary Support](https://support.cloudinary.com)
