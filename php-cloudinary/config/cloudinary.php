<?php

/**
 * Cloudinary Configuration for Plain PHP
 *
 * Option 1 (Recommended): Set environment variables
 *   export CLOUDINARY_CLOUD_NAME=your_cloud_name
 *   export CLOUDINARY_API_KEY=your_api_key
 *   export CLOUDINARY_API_SECRET=your_api_secret
 *
 * Option 2: Edit values directly here (do NOT commit to git)
 */

return [
    'cloud_name' => getenv('CLOUDINARY_CLOUD_NAME') ?: 'YOUR_CLOUD_NAME',
    'api_key'    => getenv('CLOUDINARY_API_KEY')    ?: 'YOUR_API_KEY',
    'api_secret' => getenv('CLOUDINARY_API_SECRET') ?: 'YOUR_API_SECRET',

    'options' => [
        'secure'        => true,        // Always use HTTPS
        'cdn_subdomain' => false,       // Use CDN subdomains for faster delivery
    ],
];
