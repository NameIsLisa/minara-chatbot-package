<p align="center">

<h1 align="center">Minara Chatbot Widget</h1>

<p align="center">
Laravel Chatbot Integration Package<br>
Developed for <b>CV. Aranus Technology</b>
</p>

<p align="center">

<img src="https://img.shields.io/packagist/v/aranustech/plugin-chatbot-internship?style=for-the-badge" />
<img src="https://img.shields.io/packagist/php-v/aranustech/plugin-chatbot-internship?style=for-the-badge" />
<img src="https://img.shields.io/packagist/l/aranustech/plugin-chatbot-internship?style=for-the-badge" />
<img src="https://img.shields.io/github/stars/aranustech/plugin-chatbot-internship?style=for-the-badge" />


</p>

</p>

---

# Plugin Chatbot Minara

**Minara Chatbot Widget** adalah package untuk Laravel yang memudahkan integrasi UI chatbot ke aplikasi web.

- UI widget berbasis Blade + Alpine.js
- Endpoint bawaan untuk menyimpan chat dan mengambil suggested questions
- Default WS mengarah ke endpoint Aranus, tapi bisa dioverride oleh developer lain melalui `.env`/config

---

# 📦 Installation

Install package menggunakan Composer:

```bash
composer require aranus/minara-chatbot
```

Laravel akan otomatis mendeteksi package melalui **Package Auto Discovery**.

Jalankan installer (recommended):

```bash
php artisan minara-chatbot:install
```

Atau publish manual:

```bash
php artisan vendor:publish --tag=minara-chatbot-assets
php artisan vendor:publish --tag=minara-chatbot-config
php artisan vendor:publish --tag=minara-chatbot-views
php artisan migrate
```

---

# 🚀 Usage

Tempatkan directive ini di layout yang ingin ditampilkan chatbot:

```blade
@yield('content')
@minaraChatbot
```

Catatan: widget membutuhkan Alpine.js.

---

# ⚙️ Configuration

Minimal konfigurasi (override WS agar pakai server kamu sendiri):

```env
MINARA_CHATBOT_WS_URL=wss://your-ws-url
```

Opsional:

```env
MINARA_CHATBOT_SAVE_URL=/chat-log
MINARA_CHATBOT_SUGGESTED_URL=/widget/suggested
MINARA_CHATBOT_SOURCE=internship
MINARA_CHATBOT_LOGO_URL=/vendor/minara-chatbot/icon-aranus.png
```

Route bawaan bisa diubah / dimatikan:

```env
MINARA_CHATBOT_SAVE_PATH=chat-log
MINARA_CHATBOT_SUGGESTED_PATH=widget/suggested
MINARA_CHATBOT_ROUTES_PREFIX=
MINARA_CHATBOT_ROUTES_ENABLED=true
```

---

# 💾 Chat Storage

Package ini menyediakan penyimpanan riwayat percakapan ke database dengan tabel:

```text
minara_chat_histories
```

Struktur tabel:

```text
id
user_message
bot_reply
session_id
created_at
updated_at
```

---

# 🔌 Endpoints (Default)

- `POST /chat-log` (simpan chat)
- `GET /widget/suggested` (ambil suggested questions)

Jika project host sudah punya endpoint sendiri, matikan route bawaan dengan:

```env
MINARA_CHATBOT_ROUTES_ENABLED=false
```

---

# ✏️ Editable Setelah Install

Bisa diubah oleh developer yang memakai:

- Config: publish lalu edit `config/minara-chatbot.php`
  - `php artisan vendor:publish --tag=minara-chatbot-config`
- View widget: publish lalu edit `resources/views/vendor/minara-chatbot/widget.blade.php`
  - `php artisan vendor:publish --tag=minara-chatbot-views`
- Asset (logo/icon): publish lalu edit file di `public/vendor/minara-chatbot/`
  - `php artisan vendor:publish --tag=minara-chatbot-assets`

---

# 🧩 Requirements

- PHP 8.1+
- Laravel 10 / 11 / 12
- Composer
- Alpine.js

---

# 📁 Package Information

| Item       | Value                  |
| ---------- | ---------------------- |
| Package    | aranus/minara-chatbot   |
| Framework  | Laravel                |
| License    | MIT                    |
| Maintainer | CV. Aranus Technology  |

---

# 🏢 Maintainer

Developed and maintained by:

**CV. Aranus Technology**

---

<p align="center">

intern project
</p>
