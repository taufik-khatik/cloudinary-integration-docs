<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class CloudinaryController extends Controller
{
    /**
     * Show the upload form.
     */
    public function showForm()
    {
        return view('upload');
    }

    /**
     * Handle image upload to Cloudinary.
     *
     * POST /cloudinary/upload
     */
    public function uploadImage(Request $request)
    {
        // Step 1: Validate incoming file
        $request->validate([
            'image' => 'required|file|mimes:jpeg,jpg,png,gif,webp|max:10240', // Max 10MB
        ]);

        try {
            // Step 2: Upload to Cloudinary
            $result = Cloudinary::upload(
                $request->file('image')->getRealPath(),
                [
                    'folder'       => 'my-app/images',
                    'quality'      => 'auto',       // Auto quality optimization
                    'fetch_format' => 'auto',        // Auto format (WebP for browsers that support it)
                ]
            );

            // Step 3: Extract the important values
            $publicId  = $result->getPublicId();   // e.g. "my-app/images/xkq3abc123"
            $secureUrl = $result->getSecureUrl();  // https://res.cloudinary.com/...

            // Step 4: Optionally store in your database
            // MediaUpload::create(['public_id' => $publicId, 'url' => $secureUrl]);

            return response()->json([
                'success'    => true,
                'public_id'  => $publicId,
                'secure_url' => $secureUrl,
                'message'    => 'Image uploaded successfully!',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle video upload to Cloudinary.
     *
     * POST /cloudinary/upload-video
     */
    public function uploadVideo(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/mpeg,video/quicktime|max:102400', // Max 100MB
        ]);

        try {
            $result = Cloudinary::uploadVideo(
                $request->file('video')->getRealPath(),
                [
                    'folder'  => 'my-app/videos',
                    'quality' => 'auto',
                ]
            );

            return response()->json([
                'success'    => true,
                'public_id'  => $result->getPublicId(),
                'secure_url' => $result->getSecureUrl(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate a transformed image URL (resize, crop, etc.)
     * No re-upload needed — transformations happen via URL parameters.
     *
     * GET /cloudinary/transform?public_id=my-app/images/xyz&w=300&h=300
     */
    public function transformImage(Request $request)
    {
        $publicId = $request->query('public_id');
        $width    = $request->query('w', 300);
        $height   = $request->query('h', 300);
        $crop     = $request->query('crop', 'fill');

        if (!$publicId) {
            return response()->json(['error' => 'public_id is required'], 422);
        }

        // Build transformation URL
        $transformedUrl = cloudinary_image($publicId, [
            'width'        => (int) $width,
            'height'       => (int) $height,
            'crop'         => $crop,
            'gravity'      => 'face',       // Smart face detection
            'quality'      => 'auto',
            'fetch_format' => 'auto',
        ]);

        return response()->json([
            'original_public_id' => $publicId,
            'transformed_url'    => $transformedUrl,
        ]);
    }

    /**
     * Delete an asset from Cloudinary.
     *
     * DELETE /cloudinary/delete
     */
    public function deleteAsset(Request $request)
    {
        $request->validate([
            'public_id'     => 'required|string',
            'resource_type' => 'in:image,video,raw',
        ]);

        try {
            $publicId     = $request->input('public_id');
            $resourceType = $request->input('resource_type', 'image');

            $result = Cloudinary::destroy($publicId, [
                'resource_type' => $resourceType,
            ]);

            return response()->json([
                'success' => true,
                'result'  => $result,
                'message' => "Asset '{$publicId}' deleted.",
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
