# 🌾 KrishiSheba

A farm marketplace for Bangladesh. Farmers sell their crops straight to buyers, and ask agricultural experts when a crop falls sick.

**Live site: https://krishisheba-agri-platform.onrender.com** (free hosting: the first visit after a quiet spell takes about a minute)

![A painted truck carries sacks from the farm past the arat to the bazaar while the price of one kilo goes from 20 to 50 to 70 taka](docs/home-journey.jpg)

| | |
|---|---|
| ![Homepage](docs/home.jpg) | ![Leaf scanner](docs/scanner.jpg) |

---

## 📌 Contents

- [Run it on your computer](#-run-it-on-your-computer)
- [Demo accounts](#-demo-accounts)
- [Overview](#-project-overview)
- [Features](#-key-features)
- [User roles](#-user-roles)
- [Technology](#%EF%B8%8F-technology-stack)
- [Project structure](#-project-structure)
- [Leaf scanner](#-leaf-scanner)
- [Tests](#-tests)
- [Put it online](#-put-it-online)

---

## 💻 Run it on your computer

### What you need

| Program | Version | Where |
|---|---|---|
| PHP | 8.2 or newer | [XAMPP](https://www.apachefriends.org) includes it |
| Composer | 2 | [getcomposer.org](https://getcomposer.org/download) |
| Node.js | 20 or newer | [nodejs.org](https://nodejs.org) |
| Python (optional) | 3.10 or newer | [python.org](https://www.python.org/downloads), for our own leaf model |

In XAMPP's `C:\xampp\php\php.ini`, remove the `;` before `extension=zip` and `extension=gd`.

### Get the files

Press **Code → Download ZIP** on GitHub and unpack it, or:

```bash
git clone https://github.com/alzarin01/KrishiSheba-Agri-Platform.git
```

### Windows: two double-clicks

1. **`setup.bat`** installs everything and fills the database with demo data. Once is enough; it takes a few minutes.
2. **`start.bat`** starts the website, the live chat and the leaf model, and opens http://127.0.0.1:8000.

### Any system: by hand

```bash
composer install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Two more terminals, both optional:

```bash
# live chat; without it the chat pages ask for new messages every few seconds
php artisan reverb:start --host=127.0.0.1 --port=8080
```

```bash
# the leaf model, on port 8001
cd ai_service
python -m venv .venv
.venv/Scripts/python -m pip install -r requirements.txt    # Linux and macOS: .venv/bin/python
.venv/Scripts/python -m uvicorn main:app --port 8001
```

### If something goes wrong

| What you see | What to do |
|---|---|
| `ext-zip` or `ext-gd` is missing | Remove the `;` before that extension in `php.ini`, then try again |
| `could not find driver` | The same for `extension=pdo_sqlite` |
| `Vite manifest not found` | Run `npm run build` |
| Port 8000 is in use | `php artisan serve --port=8010`, then open that address |
| The scanner says it cannot diagnose now | Start the leaf model, or add a Gemini key (see [Leaf scanner](#-leaf-scanner)) |

## 🔑 Demo accounts

The password is `password123` for all of them. On the live site the admin has a different password.

| Role | Email |
|---|---|
| Farmer | `farmer.rahim@krishisheba.com` |
| Buyer | `buyer.zarin@krishisheba.com` |
| Expert | `dr.hasan@krishisheba.com` |
| Admin | `admin@krishisheba.com` |

The people, crops, prices and orders are samples. Do not send real money: the site has no merchant account, and any made-up TrxID of 8 to 30 letters and digits works for a test.

## 🌱 Project Overview

Farmers in Bangladesh often sell through an aratdar or bepari, who keeps a large part of the price. Advice about a sick crop is also hard to get in time.

On KrishiSheba a farmer lists the harvest at their own price and a buyer orders it directly. For 100 BDT a farmer can question the experts for seven days.

## ✨ Key Features

### 1. Multi-Role Authentication
- Separate registration and login for Farmers, Buyers, Experts, and Admins.
- Role-based dashboards.
- Middleware-based access control.
- User profile management.

### 2. Farmer Dashboard
- Add and manage crop listings.
- Upload crop images.
- Track crop approval status.
- Monitor incoming orders.
- Access consultation services.

### 3. Agricultural Marketplace
- Browse available crops.
- View product details and prices.
- Add products to the shopping cart.
- Update or remove cart items.
- Place orders through checkout.

### 4. Expert Consultation
- Consultation session management.
- Submit agricultural questions to experts.
- Receive expert advice.
- Access consultation history.
- Chat between farmers and agricultural experts.

### 5. Agricultural Supplies
- Browse farming supplies, including seeds, fertilizers, and tools.
- View supply details.
- Purchase available supplies.
- Admin-managed supply listings.

### 6. Expert Article Center
- Agricultural articles published by experts.
- Educational farming resources.
- Article images and downloadable attachments.

### 7. AI-Based Crop Disease Detection
- Upload crop images for disease analysis.
- Two models look at every photo: an online vision model (Google Gemini) for any crop, and our own CNN for 70 conditions of 13 crops.
- The CNN is ConvNeXt-Tiny from PDDD-PreTrain (Dong et al., Plant Phenomics 2023), trained further by us on field photos, mostly from Bangladesh.
- Display relevant disease information and suggestions.

### 8. Additional Features
- Agricultural market price information.
- Weather information.
- Order tracking and status management.
- Payment by cash on delivery, or bKash and Nagad with a TrxID that an admin checks.
- Product ratings and reviews.
- Notifications.
- Bangla and English language support.
- Live chat with Laravel Reverb.

## 👥 User Roles

| Role | Responsibilities |
|---|---|
| Farmer | Manage crops, place supply orders, sell products, and consult experts. |
| Buyer | Browse crops, manage cart, purchase products, and track orders. |
| Expert | Answer agricultural questions and publish educational articles. |
| Admin | Manage users, moderate crop listings, manage supplies, and monitor platform activities. |

## 🛠️ Technology Stack

| Category | Technologies |
|---|---|
| Backend | PHP, Laravel 12 |
| Frontend | Laravel Blade, HTML5, CSS3, JavaScript |
| Styling | Tailwind CSS, CSS |
| Database | SQLite on your computer, PostgreSQL online |
| ORM | Laravel Eloquent ORM |
| Frontend Build Tool | Vite |
| Package Management | Composer, npm |
| AI Backend | Python, FastAPI |
| Machine Learning | ConvNeXt-Tiny CNN (PyTorch for training, ONNX Runtime for use), Google Gemini API |
| Real-Time Communication | Laravel Reverb |
| Version Control | Git and GitHub |

## 📂 Project Structure

```text
KrishiSheba-Agri-Platform/
│
├── ai_service/
│   ├── models/
│   │   ├── classes.json
│   │   └── krishi_cnn.onnx
│   ├── train/
│   ├── main.py
│   ├── disease_catalog.py
│   └── requirements.txt
│
├── app/
│   ├── Events/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   ├── Providers/
│   ├── Services/          weather, payments, leaf scanner
│   └── Support/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
├── storage/
├── tests/
│
├── docker/                start script and web server settings for hosting
├── Dockerfile
├── setup.bat              installs everything (Windows)
├── start.bat              starts everything (Windows)
├── .env.example
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

## 🤖 Leaf scanner

Every photo can get two answers:

1. **An online vision model** (Google Gemini) knows any crop. It needs a free key from [Google AI Studio](https://aistudio.google.com/apikey) in `.env` as `GEMINI_API_KEY=`. Its free plan has a daily limit.
2. **Our own CNN** knows 13 crops and needs no internet or key. It answers alone when the online model is busy.

How the CNN was trained, and how often it is right, is in [ai_service/train/README.md](ai_service/train/README.md).

## ✅ Tests

```bash
php artisan test
```

## 🚀 Put it online

The live site runs from the `Dockerfile` on [Render](https://render.com), with a PostgreSQL database on [Neon](https://neon.tech). An empty database gets the demo data on the first start.

Environment variables to set on the host:

| Name | Value |
|---|---|
| `APP_KEY` | from `php artisan key:generate --show` |
| `APP_ENV`, `APP_DEBUG` | `production`, `false` |
| `APP_URL` | the address of the site, with `https://` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | the Neon connection string **without** `-pooler` |
| `SESSION_DRIVER`, `CACHE_STORE` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `ADMIN_PASSWORD` | a strong password for the admin |
| `GEMINI_API_KEY` | optional, for the online leaf model |

After a push to `master`, press **Manual Deploy → Deploy latest commit** in Render.

Never put `.env`, a key or a password on GitHub.

---

## 👨‍💻 About

Made for the CSE412 Software Engineering course. Photographs come from Wikimedia Commons and research datasets; the names and licences are on the site's photo credits page.

Made for study. Ask the contributors before you share or reuse it.
