<?php

/**
 * examples/delete.php
 *
 * Demonstrates how to delete an asset from Cloudinary.
 *
 * Usage:
 *   php examples/delete.php <public_id>
 *
 * Example:
 *   php examples/delete.php "php-demo/images/my_photo"
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\CloudinaryHelper;

$config = require __DIR__ . '/../config/cloudinary.php';
$helper = new CloudinaryHelper(__DIR__ . '/../config/cloudinary.php');

// Accept public_id from CLI or use a default for demo
$publicId = $argv[1] ?? null;

if (!$publicId) {
    echo "Usage: php examples/delete.php <public_id>\n";
    echo "Example: php examples/delete.php \"php-demo/images/abc123\"\n";
    exit(1);
}

echo "Deleting asset: {$publicId}\n";

try {
    $deleted = $helper->delete($publicId, 'image');

    if ($deleted) {
        echo "✅ Asset deleted successfully.\n";
    } else {
        echo "⚠️  Asset not found or already deleted.\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
