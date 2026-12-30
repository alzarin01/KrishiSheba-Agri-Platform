# 🌾 KrishiSheba – Agri Platform

**A Digital Agricultural Platform for Farmers, Buyers, and Agricultural Experts in Bangladesh.**

KrishiSheba is a web-based agricultural platform designed to connect farmers directly with buyers, provide access to agricultural experts, and make essential farming resources easier to access.

The platform brings agricultural e-commerce, expert consultation, crop disease detection, and farming information together in one place.

---

## 📌 Table of Contents

- [Project Overview](#-project-overview)
- [Objectives](#-objectives)
- [Key Features](#-key-features)
- [User Roles](#-user-roles)
- [Technology Stack](#-technology-stack)
- [Project Structure](#-project-structure)
- [System Requirements](#-system-requirements)
- [Installation and Setup](#-installation-and-setup)
- [Running the Application](#-running-the-application)
- [AI Disease Detection Service](#-ai-disease-detection-service)
- [Database](#-database)
- [Environment Configuration](#-environment-configuration)
- [Future Improvements](#-future-improvements)

---

## 🌱 Project Overview

In traditional agricultural supply chains, farmers often depend on intermediaries to sell their products. They may also struggle to find reliable agricultural advice when their crops become affected by diseases.

KrishiSheba aims to address these challenges through a centralized digital platform.

It allows farmers to list and sell their crops directly to buyers, communicate with agricultural experts, explore farming supplies, and access useful agricultural information.

The platform is designed to support a more accessible, transparent, and technology-driven agricultural ecosystem in Bangladesh.

## 🎯 Objectives

- Connect farmers directly with buyers and reduce dependency on intermediaries.
- Provide farmers with access to agricultural experts.
- Make agricultural supplies easier to discover and purchase.
- Provide a centralized source of farming knowledge and educational resources.
- Introduce technology-based solutions for crop disease identification and agricultural decision-making.
- Maintain secure access through role-based authentication and authorization.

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
- Product ratings and reviews.
- Bangla and English language support.
- Real-time messaging infrastructure using Laravel Reverb.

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
| Styling | CSS |
| Database | SQLite (development) |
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
│   └── Providers/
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
├── .env.example
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

## 💻 System Requirements

Before installing the project, make sure you have:

- Windows 10/11 or another supported operating system.
- PHP 8.3 or a compatible PHP version supported by the project.
- Composer.
- Node.js and npm.
- Git.
- SQLite (for the development database).

For the optional AI service:

- Python 3.
- pip.
- About 200 MB of free memory (no TensorFlow or PyTorch needed).

## ⚙️ Installation and Setup

Follow these steps to run KrishiSheba on your local machine.

### Step 1: Clone the Repository

```bash
git clone https://github.com/alzarin01/KrishiSheba-Agri-Platform.git
```

Navigate to the project directory:

```bash
cd KrishiSheba-Agri-Platform
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Configure the Environment

Create your local environment file:

```bash
copy .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### Step 4: Configure the Database

For a fresh local SQLite setup, create the database file:

```bash
type nul > database\database.sqlite
```

In your `.env` file, configure:

```env
DB_CONNECTION=sqlite
```

Then run the migrations:

```bash
php artisan migrate --seed
```

**Note:** The database file is not included in the GitHub repository. Each developer should create their own local database.

### Step 5: Install Frontend Dependencies

```bash
npm install
```

Build the frontend assets:

```bash
npm run build
```

### Step 6: Configure File Storage

Create the symbolic link for public file storage:

```bash
php artisan storage:link
```

### Step 7: Start the Laravel Application

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

---

## 🤖 AI Disease Detection Service

KrishiSheba includes a separate Python-based AI service for crop disease detection.

The service uses FastAPI and our CNN through ONNX Runtime. How it was trained is described in `ai_service/train/README.md`.

For the online model, put a [Google AI Studio](https://aistudio.google.com/apikey) key in `.env` as `GEMINI_API_KEY`. Without a key only the CNN answers.

### Setup

Open a separate terminal and navigate to the AI service directory:

```bash
cd ai_service
```

Create a Python virtual environment:

```bash
python -m venv .venv
```

Activate the environment on Windows:

```bash
.venv\Scripts\activate
```

Install the required dependencies:

```bash
pip install -r requirements.txt
```

Start the service using its FastAPI application entry point:

```bash
uvicorn main:app --reload
```

The default local address is:

```text
http://127.0.0.1:8000
```

**Note:** The AI service runs separately from Laravel. Its availability and connection settings must be configured for the application to use it.

---

## 🗄️ Database

KrishiSheba uses a relational database structure managed through Laravel migrations and Eloquent ORM.

The database includes tables for:

- Users and authentication.
- Categories and products.
- Agricultural supplies.
- Orders and order items.
- Shopping carts.
- Advice requests and consultation messages.
- Payments.
- Articles and reviews.
- Market prices.
- AI diagnoses.

SQLite is used for local development. Production database configuration should be set separately through the hosting provider's environment variables.

## 🔐 Environment Configuration

The `.env` file contains local application settings and sensitive configuration values.

Important settings include:

```env
APP_NAME=KrishiSheba
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
```

**Security notes:**
- Never upload your `.env` file to GitHub.
- Never share your application key or database credentials publicly.
- Use separate production environment variables when deploying.
- Set `APP_DEBUG=false` in production.

## 🚀 Future Improvements

Potential future improvements include:

- Improved AI disease prediction and expanded disease coverage.
- More comprehensive agricultural market analytics.
- Enhanced notification services.
- Improved payment gateway automation.
- Dedicated mobile application.
- Integration with additional agricultural data services.

---

## 👨‍💻 Development

This project was developed as part of the CSE412 Software Engineering course.

The project focuses on applying software engineering principles to solve practical agricultural challenges through a role-based web application.

## 📄 License

This project is developed for academic purposes. All rights and usage permissions should be confirmed with the project contributors before redistribution.

---

**KrishiSheba – Connecting Farmers, Empowering Agriculture. 🌾**
