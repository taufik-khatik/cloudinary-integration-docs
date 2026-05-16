<?php

/**
 * examples/upload.php
 *
 * Example: Upload an image from an HTML form to Cloudinary.
 *
 * Run a dev server:
 *   cd php-cloudinary
 *   composer install
 *   php -S localhost:8080 examples/upload.php
 *
 * Then open: http://localhost:8080
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\CloudinaryHelper;

// Load .env if available
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();
}

$helper = new CloudinaryHelper(__DIR__ . '/../config/cloudinary.php');

$uploadedUrl = null;
$publicId    = null;
$error       = null;

// Handle POST form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    try {
        $result    = $helper->uploadFromRequest($_FILES['image'], 'php-demo/images');
        $publicId  = $result['public_id'];
        $uploadedUrl = $result['secure_url'];

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Cloudinary Upload</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; }
        h1 { color: #3448c5; }
        input[type="file"] { margin: 10px 0; display: block; }
        button { background: #3448c5; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .success { background: #e6ffe6; padding: 16px; border-radius: 6px; margin-top: 20px; }
        .error   { background: #ffe6e6; padding: 16px; border-radius: 6px; margin-top: 20px; color: #c00; }
        img { max-width: 100%; border-radius: 6px; margin-top: 12px; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>

<h1>☁️ Cloudinary Upload — Plain PHP</h1>

<form method="POST" enctype="multipart/form-data">
    <label><strong>Select Image:</strong></label>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit">Upload to Cloudinary</button>
</form>

<?php if ($uploadedUrl): ?>
    <div class="success">
        <strong>✅ Upload Successful!</strong><br>
        <p><strong>Public ID:</strong> <code><?= htmlspecialchars($publicId) ?></code></p>
        <p><strong>URL:</strong> <a href="<?= htmlspecialchars($uploadedUrl) ?>" target="_blank">Open Image</a></p>
        <img src="<?= htmlspecialchars($uploadedUrl) ?>" alt="Uploaded image">
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="error">❌ Error: <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

</body>
</html>
