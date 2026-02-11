# 🛒 Webshop - Full Stack E-commerce Application

A modern, full-stack webshop alkalmazás Laravel backend és Angular frontend technológiákkal.

## 📋 Projekt Áttekintés

Ez a projekt egy komplett webshop rendszer, amely tartalmazza:
- **Vásárlói felületet**: Termékek böngészése, kosár kezelés, rendelés leadása
- **Admin felületet**: Dashboard, vásárlók, termékek és rendelések kezelése

---

## 🚀 Technológiák

### Backend
- **Laravel 12** (PHP 8.2+)
- **MySQL** adatbázis
- **Laravel Sanctum** - Bearer token autentikáció
- **REST API**

### Frontend
- **Angular 19+**
- **TypeScript**
- **RxJS** - Reaktív programozás
- **HTTP Client** - API kommunikáció
- **LocalStorage** - Kosár mentése

---

## 📦 Projekt Struktúra

```
webshop/
├── webshop-backend/          # Laravel REST API
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   └── Models/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   │   └── api.php
│   └── .env
│
└── webshop-frontend/         # Angular Frontend
    ├── src/
    │   ├── app/
    │   │   ├── core/         # Services, Models, Guards
    │   │   ├── pages/        # Komponensek
    │   │   └── shared/       # Megosztott komponensek
    │   └── assets/
    └── angular.json
```

---

## 🛠️ Telepítés

### 1. Backend (Laravel)

```bash
cd webshop-backend

# Függőségek telepítése
composer install

# .env fájl másolása
cp .env.example .env

# Alkalmazás kulcs generálása
php artisan key:generate

# Adatbázis konfiguráció (.env fájlban)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webshop
DB_USERNAME=root
DB_PASSWORD=

# Adatbázis létrehozása (MySQL)
# Hozd létre a 'webshop' adatbázist a phpMyAdmin-ban vagy:
mysql -u root -e "CREATE DATABASE webshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Migráció és seedelés
php artisan migrate --seed

# Szerver indítása
php artisan serve
```

**Backend fut:** http://127.0.0.1:8000

### 2. Frontend (Angular)

```bash
cd webshop-frontend

# Függőségek telepítése
npm install

# Fejlesztői szerver indítása
ng serve
```

**Frontend fut:** http://localhost:4200

---

## 🔐 Autentikáció (Admin)

**Admin belépés:**
- Email: `admin@webshop.com`
- Jelszó: `password123`

---

## 📡 API Végpontok

### Publikus végpontok (nincs autentikáció)
- `POST /api/login` - Bejelentkezés
- `GET /api/products` - Termékek listája
- `GET /api/products/{id}` - Termék részletei
- `GET /api/categories` - Kategóriák
- `POST /api/orders` - Rendelés leadása

### Védett végpontok (Bearer token szükséges)
- `GET /api/dashboard` - Dashboard statisztikák
- `GET /api/customers` - Vásárlók
- `POST /api/customers` - Új vásárló
- `PUT /api/customers/{id}` - Vásárló módosítása
- `DELETE /api/customers/{id}` - Vásárló törlése
- `GET /api/orders` - Rendelések (admin)

---

## 🎯 Funkciók

### Vásárlói Funkciók
✅ Termékek böngészése  
✅ Kategória szerinti szűrés  
✅ Kosárba helyezés  
✅ Kosár kezelés (mennyiség, törlés)  
✅ Rendelés leadása  
✅ Rendelés visszaigazolás  

### Admin Funkciók
✅ Bearer token autentikáció  
✅ Dashboard (statisztikák, bevétel, utolsó rendelések)  
✅ Vásárlók kezelése (CRUD)  
✅ Termékek kezelése (CRUD)  
✅ Rendelések megtekintése  
✅ Auth Guard védelem  

---

## 📊 Adatbázis Struktúra

- `users` - Admin felhasználók
- `customers` - Vásárlók
- `categories` - Termék kategóriák
- `products` - Termékek
- `orders` - Rendelések
- `order_items` - Rendelési tételek
- `payments` - Fizetések
- `shippings` - Szállítások

---

## 🧪 Teszt Adatok

A seeder automatikusan létrehoz:
- 1 admin felhasználót
- 5 kategóriát
- 8 terméket
- 3 vásárlót
- 2 minta rendelést

---

## 🔧 Fejlesztési Eszközök

- **Backend tesztelés:** Postman / Insomnia
- **Frontend fejlesztés:** Angular CLI
- **Adatbázis:** phpMyAdmin / MySQL Workbench

---

## 📝 Licensz

Ez a projekt oktatási célokat szolgál.

---

## 👨‍💻 Készítette

Webshop Full Stack Alkalmazás - 2026

**Technológiai Stack:**
- Laravel 12 + MySQL
- Angular 19 + TypeScript
- Bearer Token Autentikáció
- REST API
