# aranus/minara-chatbot

Minara chatbot widget untuk Laravel (Blade + endpoint penyimpanan chat + suggested questions).

## Requirements

- PHP `^8.1`
- Laravel `^10|^11|^12`
- Alpine.js (karena widget memakai `x-data`, `x-show`, dll)

## Install

```bash
composer require aranus/minara-chatbot
php artisan minara-chatbot:install
```

Atau manual:

```bash
php artisan vendor:publish --tag=minara-chatbot-assets
php artisan vendor:publish --tag=minara-chatbot-config
php artisan vendor:publish --tag=minara-chatbot-views
php artisan migrate
```

## Konfigurasi

Tambahkan env:

```env
MINARA_CHATBOT_WS_URL=wss://...
```

Opsional:

```env
MINARA_CHATBOT_SAVE_URL=/chat-log
MINARA_CHATBOT_SUGGESTED_URL=/widget/suggested
MINARA_CHATBOT_SOURCE=internship
MINARA_CHATBOT_LOGO_URL=/vendor/minara-chatbot/icon-aranus.png
```

## Pemakaian

Di Blade:

```blade
@minaraChatbot
```

## Endpoints bawaan

Package ini menyediakan:

- `POST /chat-log` (simpan chat)
- `GET /widget/suggested` (ambil suggested questions dari DB)

Catatan: kalau kamu ubah `MINARA_CHATBOT_SAVE_URL` / `MINARA_CHATBOT_SUGGESTED_URL`, pastikan route-nya juga ada di app host.

## Catatan

Widget ini menggunakan atribut `x-data`/`x-show` sehingga membutuhkan Alpine.js di project host.

## Publish ke Packagist

1. Push folder package ini ke repo GitHub public (mis. `aranus/minara-chatbot`)
2. Buat tag versi: `v1.0.0`, `v1.0.1`, dst
3. Submit repo ke Packagist (Packagist ambil versi dari tag)
