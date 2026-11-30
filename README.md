# Single Vendor E-Commerce Platform (Aachho Inspired)

A high-performance, modern Single Vendor E-Commerce application built with **Laravel 12 & PHP 8.3**. Designed with handcrafted ethnic & fusion fashion design patterns inspired by Aachho, fully responsive across mobile, tablet, and desktop devices.

---

## 🌟 Key Features

- **Full Storefront Experience**:
  - Interactive homepage with hero sliders, trending collections, bestsellers, customer testimonials, and Instagram gallery.
  - Category and product exploration (`/collections/{slug}`, `/products/{slug}`).
  - Seamless SPA-like shopping cart drawer and dedicated Cart view (`/cart`).
  - Checkout page (`/checkout`) with Cash on Delivery (COD) and Razorpay integration support.
  - Customer order tracking (`/track-order`) and order history (`/orders`).
  - Customer profile and account management (`/account`).
- **Comprehensive Admin Dashboard (`/admin`)**:
  - Full analytics overview (Revenue, Orders, Products, Customers).
  - Product catalog management (Add/Edit/Delete products, SKU, pricing, stock, categories, images).
  - Category and collection management.
  - Order management and live status transitions (Pending, Processing, Shipped, Delivered, Cancelled).
  - Exchange request handling with reason logging.
  - Payment gateway settings (Razorpay API Key & Secret configuration).
  - Courier / Delivery integration settings.
- **Production-Ready & Optimized**:
  - Built-in root and public `.htaccess` files for zero-configuration Apache/Hostinger deployment.
  - Pre-seeded SQLite database ready for instant preview or MySQL configuration.

---

## 🔐 Default Admin Credentials

- **Admin URL**: `/admin`
- **Email**: `admin@aachho.com`
- **Password**: `password123`

---

## 🚀 Hostinger Deployment Guide (হোস্টিংগার গিট ডিপ্লয়মেন্ট নির্দেশিকা)

Follow these steps to deploy this repository directly on Hostinger using Git:

### ধাপ ১: হোস্টিনগারে গিট কানেক্ট করা (Connect Git in Hostinger)
1. আপনার **Hostinger hPanel**-এ লগইন করুন।
2. আপনার ডোমেইন ম্যানেজমেন্ট থেকে **Advanced** সেকশনে গিয়ে **Git** অপশনে ক্লিক করুন।
3. নিচের তথ্যগুলো দিয়ে ফর্ম পূরণ করুন:
   - **Repository**: `https://github.com/mafiurislam/single-vendor-ecom.git`
   - **Branch**: `main`
   - **Install Directory**: `public_html` (অথবা আপনার কাঙ্ক্ষিত ডিরেক্টরি)
4. **Create** বাটনে ক্লিক করুন। Hostinger স্বয়ংক্রিয়ভাবে গিটহাব থেকে ফাইলগুলো ক্লোন করে নিবে।

---

### ধাপ ২: .env ফাইল তৈরি ও কনফিগারেশন (Environment Setup)
1. Hostinger **File Manager** এ যান (`public_html` ফোল্ডারে)।
2. `.env.example` ফাইলের একটি কপি তৈরি করে নাম দিন `.env`।
3. `.env` ফাইলে নিচের সেটিংস নিশ্চিত করুন:
   ```env
   APP_NAME="Aachho"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   # আপনি যদি SQLite ব্যবহার করতে চান (ডিফল্ট):
   DB_CONNECTION=sqlite

   # অথবা MySQL ডাটাবেজ ব্যবহার করতে চাইলে:
   # DB_CONNECTION=mysql
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=u123456789_dbname
   # DB_USERNAME=u123456789_dbuser
   # DB_PASSWORD=your_database_password
   ```

---

### ধাপ ৩: ডিপেনডেন্সি ও পারমিশন (Dependencies & Permissions)
Hostinger-এর **SSH Access** অথবা **Terminal** ওপেন করুন:
```bash
# প্রজেক্ট ডিরেক্টরিতে যান
cd public_html

# কম্পোজার প্যাকেজ ইনস্টল করুন
composer install --no-dev --optimize-autoloader

# অ্যাপ্লিকেশন কি (Application Key) তৈরি করুন
php artisan key:generate

# ক্যাশ ও ভিউ অপ্টিমাইজ করুন
php artisan config:cache
php artisan route:cache
php artisan view:cache

# ফোল্ডার পারমিশন সেট করুন
chmod -R 775 storage bootstrap/cache database
```

---

### ধাপ ৪: ডাটাবেজ সেটআপ (Database Migration & Seeding)
- **SQLite ব্যবহার করলে**: প্রজেক্টের সাথে `database/database.sqlite` ফাইলটি ইতিমধ্যেই সিড ডাটা সহ সংযুক্ত আছে।
- **MySQL ব্যবহার করলে**:
  ```bash
  php artisan migrate --seed --force
  ```
  *(এটি স্বয়ংক্রিয়ভাবে সব টেবিল তৈরি করবে এবং সমস্ত প্রোডাক্ট, ক্যাটাগরি ও অ্যাডমিন একাউন্ট যুক্ত করবে।)*

---

### ধাপ ৫: লাইভ ওয়েবসাইট চেক করা (Verify Live Site)
- আপনার ডোমেইনে প্রবেশ করুন: `https://yourdomain.com`
- প্রজেক্টের রুট ডিরেক্টরিতে প্রি-কনফিগার করা `.htaccess` রয়েছে, যা ট্রাফিক সরাসরি `public/` ফোল্ডারে রিডাইরেক্ট করে এবং সেনসিটিভ ফাইল (`.env`, `.git`) সম্পূর্ণ সুরক্ষিত রাখে।
- অ্যাডমিন প্যানেলে লগইন করতে ব্রাউজ করুন: `https://yourdomain.com/admin`
  - Email: `admin@aachho.com`
  - Password: `password123`

---

## 💻 Local Development Setup

To run this project locally:

```bash
# Clone the repository
git clone https://github.com/mafiurislam/single-vendor-ecom.git
cd single-vendor-ecom

# Install dependencies
composer install

# Environment setup
cp .env.example .env
php artisan key:generate

# Run migrations and seed data
php artisan migrate --seed

# Start development server
php artisan serve
```

---

## 🧪 Testing

To run the full test suite:

```bash
php artisan test
```
All feature and unit tests are configured and verified.
