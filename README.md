# Login and signup (HTML, CSS, JavaScript, PHP, MySQL)

## Run it with XAMPP
1. Copy this whole `auth-app` folder into `C:\xampp\htdocs\`.
2. Open the XAMPP control panel and start **Apache** and **MySQL**.
3. Open http://localhost/phpmyadmin, choose **Import**, select `database.sql`, and click **Import**. This creates the `auth_demo` database and the `users` table.
4. Open http://localhost/auth-app/ in your browser. Open it this way, not by double-clicking `index.html`, or the form cannot reach the PHP files.

If your MySQL has a root password or a different name, edit the four settings at the top of `api/config.php`.

## Files
- `index.html`: the page (login, signup and welcome views)
- `css/style.css`: styling
- `js/script.js`: sends the forms to the back end with fetch
- `api/`: PHP back end (`signup.php`, `login.php`, `me.php`, `logout.php`, `config.php`)
- `database.sql`: MySQL/MariaDB database and table

## Before going live
Use HTTPS, limit repeated failed logins, and add CSRF protection and email verification if the site will hold real accounts.
