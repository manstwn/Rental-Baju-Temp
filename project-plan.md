Nice — I’ll give you a complete, practical project plan to build the website shown in your use-case diagram using **native PHP + MySQL** (no frameworks). I’ll include functional requirements, database design (CREATE TABLE statements), file/folder layout, page / action mapping, key PHP code patterns (PDO prepared statements + password hashing), implementation milestones (no time estimates), deployment & security notes, testing checklist, and sample seed instructions. This plan focuses on working functionality; the UI can be improved later.

# 1. Overview & actors

Actors:

* **Admin** — manage clothes, rentals, members, confirm payments, view reports.
* **User** — register, login, browse/select clothes, create rental, confirm payment, logout.

Main use cases from your diagram:

* Daftar (Register)
* Login
* Menu Home (Dashboard / Browse)
* Mengelola Sewa (Manage Rentals) — Admin
* Mengelola Baju (Manage Clothes) — Admin
* Mengelola Member (Manage Members) — Admin
* Pilih Baju (Select Clothes) — User
* Sewa Baju (Create Rental / Checkout)
* Konfirmasi (Confirmation / Upload Payment Proof)
* Logout

# 2. Tech & environment

* PHP (native) — use PDO for DB access. PHP 7.4+ recommended.
* MySQL / MariaDB (InnoDB).
* Web server: Apache or Nginx (basic LAMP/LEMP).
* Basic frontend: plain HTML/CSS. Optionally include minimal CSS framework (Bootstrap CDN) *only for faster basic UI* — still no PHP frameworks.

# 3. Database schema (core tables)

Below are suggested tables. Use InnoDB and FK constraints where appropriate.

```sql
-- users: login accounts (admin + regular users)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(30),
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- members: business/customer membership records (optional extra fields)
CREATE TABLE members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL, -- optional link to users
  member_code VARCHAR(50) UNIQUE,
  address TEXT,
  points INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- categories for clothes
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT
) ENGINE=InnoDB;

-- clothes inventory
CREATE TABLE clothes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  category_id INT,
  description TEXT,
  size VARCHAR(50),
  price_per_day DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 1,
  image_path VARCHAR(255),
  status ENUM('available','unavailable') DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- rentals (orders)
CREATE TABLE rentals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  member_id INT DEFAULT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  status ENUM('pending','confirmed','ongoing','returned','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- rental items (which clothing items in a rental)
CREATE TABLE rental_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rental_id INT NOT NULL,
  clothes_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  price_per_day DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (rental_id) REFERENCES rentals(id) ON DELETE CASCADE,
  FOREIGN KEY (clothes_id) REFERENCES clothes(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- payments/confirmations
CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rental_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  method VARCHAR(100), -- e.g., 'bank transfer'
  proof_image VARCHAR(255),
  status ENUM('waiting','verified','rejected') DEFAULT 'waiting',
  confirmed_at TIMESTAMP NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (rental_id) REFERENCES rentals(id) ON DELETE CASCADE
) ENGINE=InnoDB;
```

# 4. File / folder structure (suggested)

```
/project-root
  /public            <-- web root
    index.php        <-- entry / home
    login.php
    register.php
    logout.php
    browse.php      <-- list clothes
    view_cloth.php
    cart.php
    checkout.php
    confirm_payment.php
    /assets
      /css
      /js
      /images
  /admin
    index.php        <-- admin dashboard
    clothes_add.php
    clothes_edit.php
    clothes_list.php
    members_list.php
    rentals_list.php
    payments_list.php
  /inc
    config.php       <-- DB credentials
    db.php           <-- PDO connection
    auth.php         <-- session / login helper
    functions.php    <-- shared functions (e.g. sanitize)
    header.php
    footer.php
  /uploads            <-- uploaded images / payment proofs (outside web root if possible)
  /sql
    schema.sql
    seed.sql
```

# 5. Pages & actions mapping (what each does)

* `register.php` — GET shows form; POST creates user (hash password).
* `login.php` — GET shows form; POST authenticates with `password_verify`.
* `logout.php` — destroy session.
* `browse.php` — list available clothes with "add to cart" / "select".
* `view_cloth.php?id=...` — show detail, quantity selector.
* `cart.php` — show selected items (use session-based cart).
* `checkout.php` — enter rental dates (start/end), confirm order; server calculates total price and stores `rentals` and `rental_items`, reduces stock.
* `confirm_payment.php?rental_id=...` — upload payment proof (image), create `payments` record, Admin will verify.
* `admin/clothes_*` — CRUD for clothes (image upload).
* `admin/rentals_list.php` — view all rentals, change status, mark returned.
* `admin/payments_list.php` — view/uploaded proofs — mark verified or rejected.
* `admin/members_list.php` — manage members.

# 6. Core implementation guidance & code patterns

## DB connection (inc/db.php)

Use PDO + prepared statements:

```php
<?php
// inc/config.php
define('DB_HOST','127.0.0.1');
define('DB_NAME','rental_db');
define('DB_USER','dbuser');
define('DB_PASS','dbpass');

// inc/db.php
require_once __DIR__.'/config.php';
try {
  $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  // in production, log this and show friendly message
  die("DB connect error: ".$e->getMessage());
}
```

## Registration (register.php) – simplified

```php
<?php
require_once 'inc/db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  // validate inputs (email format, password length)

  // ensure unique email
  $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
  $stmt->execute([$email]);
  if($stmt->fetch()) {
    $error = "Email already registered";
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash) VALUES (?,?,?)");
    $stmt->execute([$name,$email,$hash]);
    // redirect to login
    header('Location: login.php');
    exit;
  }
}
?>
<!-- html form here -->
```

## Login (login.php)

```php
<?php
session_start();
require_once 'inc/db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $stmt = $pdo->prepare("SELECT id,name,password_hash,role FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role'] = $user['role'];
    header('Location: index.php');
    exit;
  } else {
    $error = "Invalid credentials";
  }
}
?>
```

## Use prepared statements everywhere

Always use `$pdo->prepare()` and bind values or pass array to `execute()`.

## File upload (images / proof)

* Validate MIME type and file extension.
* Limit file size.
* Rename uploaded file to unique name (e.g., `time() . '_' . bin2hex(random_bytes(6)) . '.jpg'`).
* Store outside web root if possible, or restrict direct access via .htaccess; serve images via a script if you need access control.

# 7. Cart & rental flow (session-based cart)

* When user clicks "Pilih Baju", add item to `$_SESSION['cart']` (clothes_id, qty).
* In `checkout.php`, collect start_date and end_date, compute days = diff + 1, compute total = sum(qty * price_per_day * days).
* Create `rentals` record, then for each cart item create `rental_items`.
* Reduce `clothes.stock` by quantity (or reserve with status to prevent race conditions).
* Clear session cart and show confirmation page with rental_id.

# 8. Admin features

* Admin middleware: check `$_SESSION['role'] === 'admin'` in `/admin/*`.
* Admin CRUD pages: use secure file upload for images.
* Rental status management: Admin should be able to mark status -> confirmed / ongoing / returned.
* Payment verification: view `payments` list with proof images; accept (set `payments.status = 'verified'` and rentals.status = 'confirmed') or reject.

# 9. Security / production hardening (must do)

* Use HTTPS.
* Password hashing: `password_hash` / `password_verify`.
* Use prepared statements to avoid SQL injection.
* Sanitize all user input and escape output (use `htmlspecialchars` when rendering).
* CSRF protection: Add CSRF tokens to state-changing forms.
* Session security: `session_regenerate_id()` on login.
* Limit file upload types and sizes; store outside web root.
* Use least privilege DB user.
* Error handling: don’t display raw DB errors to users in production; log them.

# 10. Testing & acceptance checklist

* [ ] Register a new user (duplicate email rejected).
* [ ] Login & logout flow works.
* [ ] Admin login separate (role = admin).
* [ ] Browse clothes list; view detail.
* [ ] Add items to cart; cart persists in session.
* [ ] Checkout: validate dates, compute total correctly.
* [ ] Rental and rental_items records are created with correct totals.
* [ ] Stock reduces accordingly.
* [ ] Upload payment proof; payment row created.
* [ ] Admin verifies payment; rental status updates to `confirmed`.
* [ ] Admin can create/edit/delete clothes and members.
* [ ] Attempt SQL injection and XSS – verify defenses.
* [ ] File upload security tests.

# 11. Seed data & admin account

Create your admin via registration then update role to `admin` in DB, or insert via SQL. Example seed (run after creating DB):

```sql
INSERT INTO categories (name) VALUES ('Wedding'),('Costume'),('Formal');

-- Example clothes (you may upload images later)
INSERT INTO clothes (name,category_id,description,size,price_per_day,stock,status)
VALUES
('White Wedding Gown',1,'Long white gown','M',100.00,2,'available'),
('Traditional Costume',2,'Colorful traditional cloth','L',50.00,3,'available');
```

To create admin using SQL you must insert a password hash generated by PHP:

```php
<?php
echo password_hash('AdminPass123', PASSWORD_DEFAULT);
```

Then use the resulting hash in an INSERT for `users` with `role='admin'`.

# 12. Deployment checklist

* Set up LAMP/LEMP on server.
* Create database and user, import `schema.sql`.
* Upload project; set correct file / folder permissions, keep `inc/config.php` outside public if possible.
* Configure virtual host and SSL (Let's Encrypt).
* Place `uploads/` outside web root or restrict access.
* Set `display_errors = Off` in php.ini (production).
* Create cron backup or DB dump process.

# 13. Non-functional considerations

* Logging: keep error logs, activity logs for admin actions.
* Backups: regular DB dumps + copy of uploaded images.
* Concurrency: if multiple users rent same cloth at same time you need transactions and/or row locking to avoid overselling. Use DB transaction when creating rental & decreasing stock.

# 14. Suggested implementation milestones (no durations)

1. Project setup: repo, web root, DB schema file, basic config + DB connection.
2. Auth system: register, login, logout.
3. Clothes CRUD (Admin) + categories and image upload.
4. Browse & view cloth detail, session cart.
5. Checkout & rental creation (rentals + rental_items).
6. Payment confirmation upload + admin verification.
7. Admin rentals dashboard & status management.
8. Testing, security hardening & deployment.

# 15. Example SQL + quick notes you can copy

Save the `CREATE TABLE` statements given earlier into `/sql/schema.sql` and run `mysql -u user -p dbname < schema.sql`.

# 16. Next steps I can do for you (pick any and I’ll provide code)

* Generate full `schema.sql` file (I already included core; I can expand with indices and example constraints).
* Create starter skeleton files for each endpoint (`register.php`, `login.php`, `browse.php`, `checkout.php`) with HTML forms and PHP logic (I can paste full files).
* Provide a minimal CSS + header/footer template to make the UI usable.
* Provide example admin pages (list, edit, create clothes) with uploads.

Tell me which of those you want first and I’ll put together the working files/snippets you can paste into the project. If you want, I can start by generating the ready-to-run `inc/db.php`, `inc/auth.php`, and basic `register.php` + `login.php` + `index.php` skeletons.
