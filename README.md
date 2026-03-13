# UniMarket – University Student Marketplace

A production-ready digital marketplace for university student entrepreneurs built with custom PHP MVC.

---

## Tech Stack
- **PHP 8+** – Custom MVC (no framework)
- **MySQL** – PDO with prepared statements
- **Bootstrap 5 + Tailwind CSS** – Responsive UI
- **Axios** – AJAX requests
- **JWT + Session** – Authentication
- **Paystack / Stripe** – Payment integration ready

---

## Setup Instructions

### 1. Database
1. Open phpMyAdmin at `http://localhost/phpmyadmin`
2. Import `database/schema.sql`
3. Default admin: `admin@unimarket.com` / `password`

### 2. Configuration
- Edit `config/database.php` for DB credentials
- Copy `config/app.example.php` to `config/app.local.php` for local-only secrets and keys
- Edit `config/app.local.php` for:
  - JWT secret key
  - Paystack / Stripe API keys
  - Google Maps API key

### 3. Apache / XAMPP
Enable `mod_rewrite` in XAMPP:
- Open `C:\xampp\apache\conf\httpd.conf`
- Uncomment `LoadModule rewrite_module modules/mod_rewrite.so`
- Set `AllowOverride All` for your htdocs directory
- Restart Apache

### 4. Access
- URL: `http://localhost/Student App/public/`
- Admin: `http://localhost/Student App/public/admin/dashboard`

---

## Project Structure
```
/app
  /controllers   - Request handlers
  /core          - Router, base Controller/Model
  /helpers       - Database, Helper utilities
  /middleware    - Auth, CSRF, Role guards
  /models        - Data access layer
  /services      - Escrow, JWT, Paystack, Stripe
  /views         - PHP templates (Bootstrap + Tailwind)

/config          - App & database config
/database        - SQL schema
/public          - Web root (index.php, assets)
/routes          - Route definitions
/storage         - File storage
```

---

## Key Features
| Feature | Status |
|---------|--------|
| User registration & JWT login | ✅ |
| Seller verification (admin approval) | ✅ |
| Business & product CRUD | ✅ |
| Shopping cart (session-based) | ✅ |
| Order placement & checkout | ✅ |
| Escrow payment system | ✅ |
| Paystack integration | ✅ |
| Stripe integration (ready) | ✅ |
| Dispute raising & resolution | ✅ |
| Real-time chat (AJAX polling) | ✅ |
| Reviews & ratings | ✅ |
| Admin dashboard | ✅ |
| Seller wallet | ✅ |
| CSRF protection | ✅ |
| Rate limiting on login | ✅ |
| Role-based access control | ✅ |
| Notification system | ✅ |
| Pagination | ✅ |

---

## Security
- Passwords hashed with bcrypt (cost 12)
- All DB queries use PDO prepared statements
- CSRF token on every POST form
- XSS filtered via `htmlspecialchars()`
- Session regeneration on login
- Rate limiting (5 attempts / 5 min)
- Role middleware on every protected route

---

## Payment Flow
```
Buyer places order → Paystack payment → Webhook/callback
→ escrow_status = held → Buyer confirms delivery
→ escrow_status = released → Seller wallet credited

If dispute raised:
→ escrow_status = frozen → Admin reviews
→ Admin resolves: release to seller OR refund to buyer
```
