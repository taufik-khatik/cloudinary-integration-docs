<?php

namespace App;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Transformation\Resize;
use Cloudinary\Transformation\Gravity;
use Cloudinary\Transformation\Quality;
use Cloudinary\Transformation\Format;
use Cloudinary\Transformation\Effect;

/**
 * CloudinaryHelper — Reusable wrapper for the Cloudinary PHP SDK.
 *
 * Usage:
 *   $helper = new CloudinaryHelper(__DIR__ . '/../config/cloudinary.php');
 *   $result = $helper->uploadImage('/tmp/photo.jpg', 'my-folder');
 */
class CloudinaryHelper
{
    private Cloudinary $cloudinary;
    private UploadApi $uploadApi;

    public function __construct(string $configPath = null)
    {
        $config = $configPath ? require $configPath : [];

        $this->cloudinary = new Cloudinary(
            Configuration::instance([
                'cloud' => [
                    'cloud_name' => $config['cloud_name'] ?? getenv('CLOUDINARY_CLOUD_NAME'),
                    'api_key'    => $config['api_key']    ?? getenv('CLOUDINARY_API_KEY'),
                    'api_secret' => $config['api_secret'] ?? getenv('CLOUDINARY_API_SECRET'),
                ],
                'url' => [
                    'secure' => true,
                ],
            ])
        );

        $this->uploadApi = new UploadApi();
    }

    // ─────────────────────────────────────────────
    // UPLOAD METHODS
    // ─────────────────────────────────────────────

    /**
     * Upload an image from a local file path.
     *
     * @param  string  $filePath   Absolute path to the image
     * @param  string  $folder     Cloudinary folder (e.g. "my-app/avatars")
     * @param  array   $options    Extra Cloudinary upload options
     * @return array   ['public_id', 'secure_url', 'width', 'height', 'format', 'bytes']
     */
    public function uploadImage(string $filePath, string $folder = 'uploads', array $options = []): array
    {
        $result = $this->uploadApi->upload($filePath, array_merge([
            'resource_type' => 'image',
            'folder'        => $folder,
            'quality'       => 'auto',
            'fetch_format'  => 'auto',
        ], $options));

        return $this->formatResult($result);
    }

    /**
     * Upload a video from a local file path.
     */
    public function uploadVideo(string $filePath, string $folder = 'uploads/videos', array $options = []): array
    {
        $result = $this->uploadApi->upload($filePath, array_merge([
            'resource_type' => 'video',
            'folder'        => $folder,
            'quality'       => 'auto',
        ], $options));

        return $this->formatResult($result);
    }

    /**
     * Upload any file (PDF, CSV, etc.) as a raw resource.
     */
    public function uploadRaw(string $filePath, string $folder = 'uploads/files', array $options = []): array
    {
        $result = $this->uploadApi->upload($filePath, array_merge([
            'resource_type' => 'raw',
            'folder'        => $folder,
        ], $options));

        return $this->formatResult($result);
    }

    /**
     * Upload from an HTTP file upload ($_FILES).
     */
    public function uploadFromRequest(array $fileData, string $folder = 'uploads'): array
    {
        if ($fileData['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('File upload error: code ' . $fileData['error']);
        }

        return $this->uploadImage($fileData['tmp_name'], $folder);
    }

    // ─────────────────────────────────────────────
    // TRANSFORMATION METHODS
    // ─────────────────────────────────────────────

    /**
     * Generate a URL for a resized, cropped image.
     *
     * @param  string  $publicId    Cloudinary public ID
     * @param  int     $width
     * @param  int     $height
     * @param  string  $cropMode    fill | fit | thumb | scale | crop | pad
     * @return string  Transformed image URL
     */
    public function getResizedUrl(
        string $publicId,
        int $width,
        int $height,
        string $cropMode = 'fill'
    ): string {
        return $this->cloudinary->image($publicId)
            ->resize(
                Resize::{$cropMode}()->width($width)->height($height)
            )
            ->quality(Quality::auto())
            ->format(Format::auto())
            ->toUrl();
    }

    /**
     * Get a face-cropped thumbnail URL.
     */
    public function getFaceThumbnailUrl(string $publicId, int $size = 200): string
    {
        return $this->cloudinary->image($publicId)
            ->resize(
                Resize::fill()->width($size)->height($size)->gravity(Gravity::face())
            )
            ->quality(Quality::auto())
            ->format(Format::auto())
            ->toUrl();
    }

    // ─────────────────────────────────────────────
    // DELETE METHODS
    // ─────────────────────────────────────────────

    /**
     * Delete an asset from Cloudinary by public_id.
     */
    public function delete(string $publicId, string $resourceType = 'image'): bool
    {
        $result = $this->uploadApi->destroy($publicId, ['resource_type' => $resourceType]);
        return ($result['result'] ?? '') === 'ok';
    }

    // ─────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────

    private function formatResult($result): array
    {
        return [
            'public_id'  => $result['public_id'],
            'secure_url' => $result['secure_url'],
            'width'      => $result['width']  ?? null,
            'height'     => $result['height'] ?? null,
            'format'     => $result['format'] ?? null,
            'bytes'      => $result['bytes']  ?? null,
        ];
    }
}
