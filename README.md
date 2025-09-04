# Portfolio Website

A portfolio project demonstrating  PHP + MySQL website with responsive front-end, animations, auth, and contact storage.

## Quick description
This portfolio showcases home page,about page,projects page,  and a contact page. It uses modular PHP (header/footer includes), responsive CSS, client-side JS animations and AJAX form submission to store messages in MySQL. Sessions are used for login; cookies are used for consent and to remember contact info (when accepted).


## Key features (mapped to grading)

- HTML
  - Modular structure using `header.php` and `footer.php`.
  - Semantic sections: header, nav, projects, contact.
- CSS + Responsive 
  - Desktop + mobile styles, breakpoint at 600px.
  - Re-ordering (flexbox order) for mobile: glow image → intro → projects.
- JavaScript 
  - Typing effect, page transition animations, scroll-triggered reveal.
  - AJAX contact submission (no page reload). Button shows send state.
- Core coding / Architecture 
  - Separation of concerns: PHP templates, CSS files, JS files.
  - Secure login pattern: `session_start()`, `session_regenerate_id()` after login.
  - Prepared statements used for DB interactions where applicable.
- DBMS 
  - MySQL `contact_form` table stores name, email, service, message, time (id AUTO_INCREMENT).
  - Users table for authentication with hashed passwords and password-reset token support.
- Session & Cookies 
  - Session used to persist login state (`$_SESSION['user_id']`, `username`, `role`).
  - Cookie consent banner (Accept / Decline). If accepted, contact name/email/service saved to cookies (prefill on return).


## Installation (local, XAMPP on Windows)

1. Copy repository into `C:\xampp\htdocs\portfolio`.
2. Start Apache & MySQL in XAMPP.
3. Create database and tables (example SQL below).
4. Update DB credentials in `includes/db.php` if needed.
5. Visit `http://localhost/portfolio/home.php`.

Example SQL (create tables):
```sql
CREATE DATABASE IF NOT EXISTS portfolio_db;
USE portfolio_db;

CREATE TABLE contact_form (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  email VARCHAR(255),
  service VARCHAR(255),
  message TEXT,
  time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE,
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255),
  role VARCHAR(50) DEFAULT 'user',
  reset_token VARCHAR(255),
  reset_token_expiry DATETIME
);
```

Update `includes/db.php` to point to the correct database and credentials.


## Where to add session / cookies
- Add `session_start()` before any output. Recommended place: top of `header.php` (before `<!DOCTYPE html>`).
- Cookie consent banner is in `contact.php` (HTML div) and separated JS `js/contact-cookies.js` handles accept/decline and storing contact cookies when accepted.


## File structure (important files)
- header.php / footer.php — shared layout
- home.php, contact.php, project.php, about.php — pages
- includes/db.php — DB connection
- includes/auth.php — authentication helpers
- database.php — AJAX contact insert endpoint
- css/*.css — styles (e.g., `css/contactcss.css`, `css/homecss.css`, `css/cookie-banner.css`)
- js/script.js — main JS (typing, transitions, reveals)
- js/contact-cookies.js — cookie consent & contact-save logic



