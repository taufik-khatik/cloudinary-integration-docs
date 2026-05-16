<?php

/**
 * examples/transform.php
 *
 * Demonstrates Cloudinary image transformations.
 * No new uploads — transformations happen via URL parameters.
 *
 * Usage:
 *   php examples/transform.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\CloudinaryHelper;
use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Transformation\Resize;
use Cloudinary\Transformation\Gravity;
use Cloudinary\Transformation\Quality;
use Cloudinary\Transformation\Format;
use Cloudinary\Transformation\Effect;
use Cloudinary\Transformation\Adjust;

// Load config
$config = require __DIR__ . '/../config/cloudinary.php';

$cloudinary = new Cloudinary(
    Configuration::instance([
        'cloud' => [
            'cloud_name' => $config['cloud_name'],
            'api_key'    => $config['api_key'],
            'api_secret' => $config['api_secret'],
        ],
        'url' => ['secure' => true],
    ])
);

$helper   = new CloudinaryHelper(__DIR__ . '/../config/cloudinary.php');
$publicId = 'sample'; // Use Cloudinary's built-in sample image

echo "=== Cloudinary URL Transformations ===\n\n";

// 1. Simple resize (fit within 400x300, no crop)
$url1 = $cloudinary->image($publicId)
    ->resize(Resize::fit()->width(400)->height(300))
    ->toUrl();
echo "1. Fit 400x300:\n   $url1\n\n";

// 2. Fill & center crop (exact dimensions, no distortion)
$url2 = $cloudinary->image($publicId)
    ->resize(Resize::fill()->width(300)->height(300))
    ->quality(Quality::auto())
    ->format(Format::auto())
    ->toUrl();
echo "2. Fill 300x300 (square crop):\n   $url2\n\n";

// 3. Face-aware crop (detects faces, crops smartly)
$url3 = $cloudinary->image($publicId)
    ->resize(Resize::fill()->width(200)->height(200)->gravity(Gravity::face()))
    ->quality(Quality::auto())
    ->format(Format::auto())
    ->toUrl();
echo "3. Face-aware 200x200 crop:\n   $url3\n\n";

// 4. Thumbnail with effects
$url4 = $cloudinary->image($publicId)
    ->resize(Resize::thumb()->width(150)->height(150)->gravity(Gravity::face()))
    ->effect(Effect::roundCorners(20))
    ->quality(Quality::auto())
    ->format(Format::auto())
    ->toUrl();
echo "4. 150x150 rounded thumbnail:\n   $url4\n\n";

// 5. Using the Helper class
$url5 = $helper->getFaceThumbnailUrl($publicId, 250);
echo "5. Helper: Face thumbnail 250px:\n   $url5\n\n";

echo "Open any URL in a browser to see the result!\n";
echo "Save the public_id in your DB and generate URLs on-the-fly.\n";
