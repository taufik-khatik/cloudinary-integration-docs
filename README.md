# ☁️ Cloudinary Integration — Laravel & Plain PHP

> Complete, production-ready Cloudinary setup guide for two environments:
> **Laravel** (with `cloudinary-labs/cloudinary-laravel`) and **Plain PHP** (with the official Cloudinary PHP SDK).

---

## 📁 Repository Structure

```
cloudinary-integration-docs/
├── README.md                        ← You are here (start here!)
│
├── laravel-cloudinary/              ← Laravel integration (v9/10/11)
│   ├── README.md                    ← Laravel-specific step-by-step guide
│   ├── composer.json                ← Required dependencies
│   ├── config/cloudinary.php        ← Cloudinary config file
│   ├── app/Http/Controllers/
│   │   └── CloudinaryController.php ← Upload / delete / transform controller
│   ├── routes/web.php               ← Example routes
│   └── resources/views/
│       └── upload.blade.php         ← Blade upload form
│
├── php-cloudinary/                  ← Plain PHP integration (no framework)
│   ├── README.md                    ← PHP-specific step-by-step guide
│   ├── composer.json                ← Required dependencies
│   ├── config/cloudinary.php        ← Config file
│   ├── src/CloudinaryHelper.php     ← Reusable helper class
│   └── examples/
│       ├── upload.php               ← Upload example
│       ├── transform.php            ← Image transformation example
│       └── delete.php               ← Delete asset example
│
└── docs/
    ├── CLOUDINARY_CONCEPTS.md       ← Core concepts explained
    ├── TRANSFORMATIONS.md           ← Image/video transformation guide
    └── TROUBLESHOOTING.md           ← Common errors & fixes
```

---

## 🚀 Quick Start — Which Guide Do You Need?

| I am using…              | Go to                                          |
|--------------------------|------------------------------------------------|
| Laravel 9 / 10 / 11      | [`laravel-cloudinary/README.md`](./laravel-cloudinary/README.md) |
| Plain PHP (no framework) | [`php-cloudinary/README.md`](./php-cloudinary/README.md)         |
| New to Cloudinary?       | [`docs/CLOUDINARY_CONCEPTS.md`](./docs/CLOUDINARY_CONCEPTS.md)   |

---

## 📦 Libraries Used

### Laravel
| Package | Version | Purpose |
|---------|---------|---------|
| `cloudinary-labs/cloudinary-laravel` | `^2.0` | Official Laravel wrapper |
| `cloudinary/cloudinary_php` | `^2.0` | Core PHP SDK (auto-installed) |

### Plain PHP
| Package | Version | Purpose |
|---------|---------|---------|
| `cloudinary/cloudinary_php` | `^2.0` | Official PHP SDK |

---

## 🔑 Cloudinary Account Setup (Both Projects)

1. Sign up free at **[cloudinary.com](https://cloudinary.com)**
2. Go to **Dashboard → API Keys**
3. Copy your credentials:
   ```
   Cloud Name : your_cloud_name
   API Key    : your_api_key
   API Secret : your_api_secret
   ```

---

## 🧑‍💻 Author & License

Built as a developer reference guide by **[Taufik Khatik](https://taufikkhatik.netlify.app)** — MIT License.