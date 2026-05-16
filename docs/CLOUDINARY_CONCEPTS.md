# 📚 Cloudinary Core Concepts

Before diving into code, understand these key concepts.

---

## What is Cloudinary?

Cloudinary is a **cloud-based media management platform**. It handles:
- **Storage** — your images and videos live in the cloud
- **CDN delivery** — served globally from the nearest edge
- **On-the-fly transformations** — resize, crop, compress via URL params
- **Optimization** — auto quality and format (e.g. WebP for Chrome users)

---

## Key Terms

### Public ID
The unique identifier for each uploaded file within your Cloudinary account.

```
my-app/images/user_avatar_x7k3m
└──────┬──────┘ └────────┬─────┘
    folder             filename
                    (auto-generated or set by you)
```

> ✅ **Always store the `public_id` in your database**, not the full URL.
> URLs can be regenerated from the public_id with any transformation.

---

### Resource Types

| Type | When to Use |
|------|-------------|
| `image` | JPEG, PNG, GIF, WebP, SVG |
| `video` | MP4, MOV, AVI, WebM |
| `raw` | PDF, CSV, ZIP, any other file |

---

### Transformations

Transformations happen **in the URL**, not on upload. No extra storage cost.

```
https://res.cloudinary.com/{cloud_name}/image/upload/w_300,h_300,c_fill/my-app/images/photo.jpg
                                                      └────────────────┘
                                                      transformation parameters
```

Common parameters:

| Parameter | Example | Meaning |
|-----------|---------|---------|
| `w_` | `w_300` | Width in px |
| `h_` | `h_300` | Height in px |
| `c_` | `c_fill` | Crop mode |
| `g_` | `g_face` | Gravity (focus point) |
| `q_` | `q_auto` | Quality (auto = smallest file that still looks good) |
| `f_` | `f_auto` | Format (auto = WebP for browsers that support it) |
| `r_` | `r_max` | Border radius (r_max = circle) |
| `e_` | `e_grayscale` | Effect |

---

### Crop Modes (`c_`)

| Mode | Behaviour |
|------|-----------|
| `fill` | Fills exact dimensions, crops excess |
| `fit` | Fits within dimensions, no crop, may add padding |
| `thumb` | Generates a thumbnail, usually with face detection |
| `scale` | Scales proportionally (distorts if both w & h given) |
| `crop` | Crops without resizing |
| `pad` | Fits within dimensions, adds blank padding |
| `lpad` | Pad with liquid (content-aware) background |

---

### Gravity (`g_`)

Controls where Cloudinary focuses when cropping.

| Value | Focus |
|-------|-------|
| `center` | Center of image (default) |
| `face` | Detects & focuses on a single face |
| `faces` | Detects multiple faces |
| `auto` | AI-powered smart detection |
| `north` | Top |
| `south` | Bottom |
| `east` | Right side |
| `west` | Left side |

---

## Upload Presets

An **upload preset** is a saved set of upload options. Useful for:
- Restricting file types
- Auto-applying transformations on upload
- Client-side (unsigned) uploads without exposing your API secret

Create presets at: **Cloudinary Dashboard → Settings → Upload → Upload Presets**

---

## Signed vs Unsigned Uploads

| Type | When to Use | Security |
|------|-------------|---------|
| **Signed** | Server-side (backend) uploads | API secret used, fully secure |
| **Unsigned** | Client-side (browser/mobile) uploads | Uses upload preset, no secret exposed |

> For backend code (PHP/Laravel), always use **signed** uploads.

---

## Best Practices

1. **Store `public_id`, not URLs** — URLs can always be regenerated
2. **Use `q_auto,f_auto`** — reduces file size by 40-60% automatically
3. **Use folders** — organize assets into `project/type/` folder structure
4. **Set meaningful public IDs** — e.g. `users/123/avatar` instead of random strings
5. **Use upload presets** for client-side uploads
6. **Enable "Strict Transformations"** in dashboard to prevent URL manipulation
