# 🎨 Cloudinary Transformations Guide

Transform images and videos via URL parameters — no re-upload needed.

---

## Image Transformations

### Resize & Crop

```php
// Laravel helper
cloudinary_image('my-app/photo', ['width' => 400, 'height' => 300, 'crop' => 'fill']);

// PHP SDK (fluent)
$cloudinary->image('my-app/photo')
    ->resize(Resize::fill()->width(400)->height(300))
    ->toUrl();
```

### Face Detection

```php
// Crop to face — great for profile pictures
$cloudinary->image('my-app/photo')
    ->resize(Resize::fill()->width(200)->height(200)->gravity(Gravity::face()))
    ->toUrl();
```

### Round Corners / Circle

```php
// Rounded
$cloudinary->image('my-app/photo')
    ->effect(Effect::roundCorners(20))
    ->toUrl();

// Perfect circle
$cloudinary->image('my-app/photo')
    ->resize(Resize::fill()->width(200)->height(200))
    ->roundCorners(RoundCorners::max())
    ->toUrl();
```

### Quality & Format Optimization

```php
// Always add these — biggest performance wins
$cloudinary->image('my-app/photo')
    ->quality(Quality::auto())    // Optimal quality (smaller files)
    ->format(Format::auto())      // WebP / AVIF for modern browsers
    ->toUrl();
```

### Add Text Watermark

```php
use Cloudinary\Transformation\Overlay;
use Cloudinary\Transformation\TextStyle;

$cloudinary->image('my-app/photo')
    ->overlay(
        Overlay::text('© My Company', new TextStyle('Arial', 20))
    )
    ->gravity(Gravity::southEast())
    ->toUrl();
```

### Add Image Watermark

```php
$cloudinary->image('my-app/photo')
    ->overlay(Overlay::image('watermark_logo'))
    ->gravity(Gravity::southEast())
    ->opacity(50)
    ->toUrl();
```

### Grayscale / Blur Effects

```php
// Grayscale
$cloudinary->image('my-app/photo')
    ->effect(Effect::grayscale())
    ->toUrl();

// Blur
$cloudinary->image('my-app/photo')
    ->effect(Effect::blur(300))
    ->toUrl();

// Blur face (privacy)
$cloudinary->image('my-app/photo')
    ->effect(Effect::pixelate()->squareSize(20))->gravity(Gravity::face())
    ->toUrl();
```

---

## Video Transformations

```php
// Resize video
$cloudinary->video('my-app/video')
    ->resize(Resize::fill()->width(1280)->height(720))
    ->quality(Quality::auto())
    ->format(Format::auto())
    ->toUrl();

// Generate video thumbnail at 5 seconds
$cloudinary->video('my-app/video')
    ->resize(Resize::fill()->width(400)->height(300))
    ->toUrl(); // append .jpg to get a thumbnail
```

---

## URL-Based Transformations (No Code)

You can also write transformations directly in the URL:

```
https://res.cloudinary.com/YOUR_CLOUD/image/upload/

w_400,h_300,c_fill/         ← resize+crop
q_auto,f_auto/              ← auto quality+format
e_grayscale/                ← grayscale effect
my-app/images/photo.jpg     ← public_id
```

Full URL:
```
https://res.cloudinary.com/YOUR_CLOUD/image/upload/w_400,h_300,c_fill,q_auto,f_auto/my-app/photo.jpg
```

---

## Chaining Transformations

Multiple transformations are applied in sequence:

```php
$cloudinary->image('my-app/photo')
    ->resize(Resize::fill()->width(800)->height(600))   // Step 1: resize
    ->effect(Effect::brightness(20))                     // Step 2: brighten
    ->effect(Effect::saturation(30))                     // Step 3: saturate
    ->quality(Quality::auto())                           // Step 4: optimize
    ->format(Format::auto())                             // Step 5: best format
    ->toUrl();
```

---

## Common Use Cases

| Use Case | Transformation |
|----------|---------------|
| Profile avatar (round) | `c_fill,g_face,w_200,h_200,r_max` |
| Blog thumbnail | `c_fill,w_800,h_450,q_auto,f_auto` |
| Gallery thumbnail | `c_thumb,g_auto,w_300,h_300` |
| Full width hero | `c_scale,w_1440,q_auto,f_auto` |
| PDF preview | `c_scale,w_400,page_1` |
