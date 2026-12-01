# CarePlus Hospital Website Demo (PHP + MySQL)

A small, complete, database-backed hospital website demo. It is **not WordPress**; it is a standalone PHP/MySQL project with demo content, a doctor directory, departments, and an appointment-request form.

## Project structure

```text
hms/
├── index.php
├── doctors.php
├── departments.php
├── appointment.php
├── contact.php
├── config.php
├── database.sql
├── nginx-hms.conf
├── assets/style.css
└── includes/
    ├── header.php
    └── footer.php
```

## Database settings already placed in `config.php`

- Database: `my_db`
- User: `my_user`
- Password: `my_password`
- Host: `localhost`

Change these in `config.php` if you choose different credentials. Do not use these demo credentials for a production website.

## Ubuntu / EC2 installation

1. Clone this repository into `/var/www/html/hms` (the Nginx root in the provided config is set to this path):

   ```bash
   sudo mkdir -p /var/www/html
   cd /var/www/html
   sudo git clone YOUR_REPOSITORY_URL hms
   ```

2. Install the server packages if not already installed:

   ```bash
   sudo apt update
   sudo apt install -y nginx mysql-server php-fpm php-mysql
   ```

3. Create the database and account using the requested demo credentials:

   ```bash
   sudo mysql
   ```
   At the MySQL prompt, run:

   ```sql
   CREATE DATABASE my_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'my_user'@'localhost' IDENTIFIED BY 'my_password';
   GRANT ALL PRIVILEGES ON my_db.* TO 'my_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```
   If database or user already exists, don't rerun CREATE blindly; use `ALTER USER` or verify the existing account.

4. Import the sample tables and records:

   ```bash
   mysql -u my_user -p my_db < /var/www/html/hms/database.sql
   ```
   Enter `my_password` when prompted. Note: `database.sql` uses `my_db` and adds sample departments/doctors. Import it once for a fresh database; re-importing can duplicate sample doctors.

5. Install the provided Nginx server block. First confirm your PHP-FPM socket name:

   ```bash
   ls /run/php/
   ```
   Open `nginx-hms.conf` and replace `/run/php/php-fpm.sock` with the exact socket shown (for example `php8.3-fpm.sock` or `php8.5-fpm.sock`), if needed. Then install:

   ```bash
   sudo cp /var/www/html/hms/nginx-hms.conf /etc/nginx/sites-available/hms
   sudo ln -s /etc/nginx/sites-available/hms /etc/nginx/sites-enabled/hms
   ```
   If the default site conflicts, disable it with `sudo rm /etc/nginx/sites-enabled/default` (only if you have backed up and intend to replace it).

6. Give Nginx/PHP permission to read the files:

   ```bash
   sudo chown -R www-data:www-data /var/www/html/hms
   sudo find /var/www/html/hms -type d -exec chmod 755 {} \;
   sudo find /var/www/html/hms -type f -exec chmod 644 {} \;
   ```

7. Test and reload:

   ```bash
   sudo nginx -t
   sudo systemctl restart php-fpm 2>/dev/null || true
   sudo systemctl reload nginx
   ```
   On Ubuntu, the PHP-FPM service is versioned; if restart command above doesn't match your installed service, use `sudo systemctl restart php8.X-fpm` with the version found from `ls /run/php/`.

8. AWS Security Group: allow inbound HTTP TCP port 80 from `0.0.0.0/0` for public demo access. SSH port 22 should be restricted to your IP.

9. Browse `http://YOUR_EC2_PUBLIC_IP/`.

## Local XAMPP

- Copy the `hms` folder into `C:\xampp\htdocs\hms`.
- Start Apache and MySQL in XAMPP.
- Create/import `my_db` using phpMyAdmin and import `database.sql`.
- Ensure `config.php` values match local MySQL credentials (XAMPP commonly uses `root` with an empty password by default, so adjust the config or create the requested account).
- Open `http://localhost/hms/`.


## Demo features

- Homepage with sample services and stats
- Doctors page populated from the database
- Departments page populated from the database
- Appointment request form saves to `appointments`
- Contact details page

This is a demo/learning project. Appointment submissions are not medical records and should not be used for real patient data without security, privacy, validation, access controls, and compliance work.
