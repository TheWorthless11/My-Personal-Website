# Mahhia Mim: Portfolio

My personal portfolio website, with an introduction, my projects and a contact form. Built with PHP, SQLite, CSS and JavaScript.

## Features

- Home, About, Projects and Contact pages with a responsive layout and page transitions
- Projects loaded from a database, with an admin login for adding, editing and deleting them
- A contact form that saves messages without reloading the page
- A private inbox for reading, answering and deleting those messages
- Spam and login limits, checked image uploads, and protection against forged admin requests
- Hashed passwords and prepared statements for queries that use visitor input

## Run it locally

You need PHP 8 with the `pdo_sqlite` extension. XAMPP includes both, and you don't need to start MySQL.

1. Put this repository in a folder named `portfolio` inside your web server's root, such as `C:\xampp\htdocs\portfolio`.
2. Start Apache.
3. Open `http://localhost/portfolio/home.php`.

The database, `data/portfolio.sqlite`, is created with the project list the first time a page needs it. PHP must be able to write to the `data` folder.

## Create the admin account

Run this from the project folder and answer the questions. Run it again to change the password.

```
C:\xampp\php\php.exe admin\create_admin.php
```

Then log in at `login.php`, which you can also open by clicking the logo.

Before launch, set `SITE_URL` in `includes/config.php` to the site's real address. Password reset emails use it, and they need a host that can send mail.

## Keep the database private

`data/portfolio.sqlite` holds messages from visitors, so git ignores it and `data/.htaccess` stops Apache from serving it. If your host doesn't use `.htaccess` files, change the path in `includes/db.php` to a folder outside the public website folder.

Back up that file before you move or redeploy the site.

## Main files

| Path | Purpose |
|---|---|
| `home.php`, `about.php`, `project.php`, `contact.php` | Pages |
| `header.php`, `footer.php` | Shared layout |
| `database.php` | Saves contact form messages |
| `includes/db.php` | Database connection |
| `includes/config.php` | The site's address |
| `includes/auth.php` | Login helpers |
| `admin/` | Inbox, project editing and admin account setup |
| `sql/setup.sql` | Tables and starting project list |
