<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cloudinary Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your Cloudinary credentials. These values will
    | be loaded from your .env file. Never hard-code credentials here.
    |
    | Get your credentials from: https://cloudinary.com/console
    |
    */

    'cloud_url' => env('CLOUDINARY_URL'),

    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
    'api_key'    => env('CLOUDINARY_API_KEY'),
    'api_secret' => env('CLOUDINARY_API_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Upload Preset
    |--------------------------------------------------------------------------
    | Optional: Create an unsigned upload preset in your Cloudinary dashboard
    | for client-side uploads without exposing your API secret.
    |
    */
    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET', null),

    /*
    |--------------------------------------------------------------------------
    | Notification URL
    |--------------------------------------------------------------------------
    | Optional webhook URL for async upload notifications.
    |
    */
    'notification_url' => env('CLOUDINARY_NOTIFICATION_URL', null),

];
