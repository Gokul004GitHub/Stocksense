<div align="center">

# 📦 StockSense

### AI-Powered Inventory Management System

**Laravel 13 · Bootstrap 5 · Groq AI (Free) · SQLite**

[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

</div>

---

## ✨ Features

- **📊 Live Dashboard** — Total products, stock health, inventory value at a glance
- **📦 Product Management** — Full CRUD with categories, SKU, barcode, stock levels, reorder points
- **🏷️ Category Management** — Organise products with emoji icons and descriptions
- **🤖 Aria AI Assistant** — Always-patient AI chat powered by **Groq (free)** that:
  - Answers product & stock queries in real time
  - Stays calm and helpful even with rude or aggressive customers
  - Provides inventory health summaries and restock recommendations
- **⚠️ Low Stock Alerts** — Automatically flags items below reorder point
- **🔍 Smart Search** — Search by product name, SKU, barcode, or description
- **📱 Responsive** — Works on desktop and mobile

---

## 🚀 Getting Started

### Prerequisites

| Requirement | Version |
|-------------|---------|
| PHP         | 8.3+    |
| Composer    | 2.x     |
| Node.js     | 18+     |
| NPM         | 9+      |

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/Gokul004GitHub/Stocksense.git
cd stocksense
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install JS dependencies**
```bash
npm install
```

**4. Set up environment**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Get your FREE Groq API key**

> Groq is completely free — no credit card required.

1. Go to **[console.groq.com](https://console.groq.com)**
2. Sign up → click **API Keys** → **Create API Key**
3. Copy the key (starts with `gsk_...`)
4. Open `.env` and set:
```env
GROQ_API_KEY=gsk_your_key_here
```

**6. Run database migrations & seed sample data**
```bash
php artisan migrate --seed
```

**7. Build frontend assets**
```bash
npm run build
```

**8. Start the development server**
```bash
php artisan serve
```

Visit **[http://localhost:8000](http://localhost:8000)** — you're live! 🎉

---

## 🗂️ Project Structure

```
stocksense/
├── app/
│   ├── Http/Controllers/
│   │   ├── AiAssistantController.php   ← Chat endpoint + inventory context
│   │   ├── DashboardController.php     ← Stats overview
│   │   ├── ProductController.php       ← Product CRUD
│   │   └── CategoryController.php      ← Category management
│   ├── Models/
│   │   ├── Product.php                 ← Scopes: inStock, lowStock, outOfStock, search
│   │   └── Category.php
│   ├── Services/
│   │   └── AiAssistantService.php      ← Groq API + Aria's system prompt
│   └── Providers/
│       └── AppServiceProvider.php      ← Registers Bootstrap 5 pagination
├── resources/views/
│   ├── layouts/app.blade.php           ← Main layout (navbar, alerts, pagination CSS)
│   ├── dashboard/index.blade.php       ← Dashboard page
│   ├── products/                       ← Product list, detail, form
│   ├── categories/index.blade.php      ← Category management
│   └── ai/assistant.blade.php          ← Aria chat UI
├── database/
│   ├── migrations/                     ← DB schema
│   └── seeders/InventorySeeder.php     ← Sample products & categories
├── routes/web.php                      ← All application routes
├── config/services.php                 ← Groq API key config
├── .env.example                        ← Environment template
└── vite.config.js                      ← Tailwind v4 + esbuild config
```

---

## 🤖 About Aria

Aria is the AI assistant built into StockSense, powered by **Groq's LLaMA 3.3 70B** model.

### Why AI instead of a human support agent?

> Human agents have feelings — they can get tired, frustrated, or affected by how customers speak to them. That's completely natural. But it means the quality of support can vary.
>
> **Aria has no such limits.** She is infinitely patient, always calm, and always helpful — no matter how a customer communicates. That is the core advantage of AI support.

### How Aria handles different customers

| Customer Behaviour | Aria's Response |
|--------------------|-----------------|
| Rude / aggressive  | Acknowledges frustration briefly, then immediately helps — never comments on tone |
| Very angry / swearing | Ignores the language entirely, focuses on solving the problem |
| Confused | Breaks answers into small steps, never makes them feel silly |
| Friendly | Matches the warm energy, conversational tone |
| Just venting | Listens first, then gently steers toward a solution |

---

## 🔑 Free LLM Alternatives

The project uses **Groq** by default. To switch providers, edit `app/Services/AiAssistantService.php`:

| Provider | Free Tier | Model |
|----------|-----------|-------|
| **Groq** ✅ | Yes — generous daily limits | llama-3.3-70b-versatile |
| OpenRouter | Yes — some free models | Various |
| Mistral AI | Yes — mistral-small free tier | mistral-small-latest |
| Together AI | $1 free credit | Various |

---

## 🛠️ Development

```bash
# Run dev server with hot reload
npm run dev
php artisan serve

# Run tests
php artisan test

# Re-seed the database
php artisan migrate:fresh --seed

# Clear all caches
php artisan optimize:clear
```

---

## 🗄️ Database

The project uses **SQLite by default** — no database server needed. The file is created automatically at `database/database.sqlite` when you run migrations.

To switch to MySQL or PostgreSQL, update `DB_CONNECTION` and related variables in `.env`.

---

## 📋 Environment Variables

| Variable | Required | Description |
|----------|----------|-------------|
| `APP_KEY` | ✅ | Generated by `php artisan key:generate` |
| `GROQ_API_KEY` | ✅ | Free key from [console.groq.com](https://console.groq.com) |
| `DB_CONNECTION` | — | `sqlite` (default), `mysql`, or `pgsql` |
| `APP_ENV` | — | `local` for development, `production` for live |
| `APP_DEBUG` | — | `true` for development, `false` for production |

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/your-feature`
3. Commit your changes: `git commit -m 'Add some feature'`
4. Push to the branch: `git push origin feature/your-feature`
5. Open a Pull Request

---

## 📄 License

This project is open-source under the [MIT License](LICENSE).

---

<div align="center">
  Built with ❤️ using Laravel, Bootstrap 5, and Groq AI
</div>
