# Deploying to DigitalOcean

This guide covers deploying the **Minipress XL — Doctor & Pharmacy Promotional Image Generator Portal** (Laravel 12 + PostgreSQL + Blade + Vite) to a **DigitalOcean Droplet (Ubuntu 24.04 LTS)** with Nginx, PHP-FPM, PostgreSQL, and free HTTPS via Let's Encrypt.

---

## 1. Create Droplet & Point Domain
1. In DigitalOcean, create an **Ubuntu 24.04 (LTS)** Droplet (recommended minimum: **2 GB RAM / 1 vCPU** for smooth Composer/Vite builds and PostgreSQL).
2. Point your domain's DNS `A` record (e.g., `promo.yourdomain.com`) to the Droplet's public IPv4 address.
3. SSH into your Droplet:
   ```bash
   ssh root@YOUR_DROPLET_IP
   ```

---

## 2. Install Nginx, PHP 8.3, Composer, Node.js & PostgreSQL

```bash
apt update && apt upgrade -y

# Install Nginx, Git, Unzip, Certbot
apt install -y nginx git unzip curl software-properties-common certbot python3-certbot-nginx

# Install PHP 8.3 and required Laravel + PostgreSQL + GD + Zip extensions
add-apt-repository -y ppa:ondrej/php
apt update
apt install -y php8.3-fpm php8.3-cli php8.3-pgsql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath

# Install Composer
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install Node.js 22 LTS (for Vite/Tailwind build)
curl -fsSL https://deb.nodesource.com/setup_22.x | bash -
apt install -y nodejs

# Install PostgreSQL
apt install -y postgresql postgresql-contrib
```

---

## 3. Configure PostgreSQL Database

```bash
sudo -u postgres psql <<'SQL'
CREATE USER doctor_retail_user WITH PASSWORD 'CHANGE_TO_STRONG_PASSWORD';
CREATE DATABASE doctor_retail OWNER doctor_retail_user;
GRANT ALL PRIVILEGES ON DATABASE doctor_retail TO doctor_retail_user;
SQL
```

---

## 4. Clone Repository & Install Dependencies

```bash
mkdir -p /var/www/doctor_retail
cd /var/www/doctor_retail

# Clone your repository (or upload project files)
git clone YOUR_GIT_REPO_URL .

# Install PHP dependencies
composer install --no-dev --optimize-autoloader --no-interaction

# Install Node dependencies & build Vite/Tailwind assets
npm ci
npm run build
```

---

## 5. Configure `.env` for Production

```bash
cp .env.example .env
php artisan key:generate
```

Edit `/var/www/doctor_retail/.env` with your production values:

```dotenv
APP_NAME="Minipress XL Portal"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://promo.yourdomain.com
APP_LOCALE=en
APP_TIMEZONE=Asia/Kolkata

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=doctor_retail
DB_USERNAME=doctor_retail_user
DB_PASSWORD=CHANGE_TO_STRONG_PASSWORD

SESSION_DRIVER=database
SESSION_LIFETIME=30
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
```

> **Note:** `APP_ENV=production` automatically enforces HTTPS URLs in `AppServiceProvider`, and `SESSION_LIFETIME=30` matches the 30-minute admin inactivity timeout.

---

## 6. Run Migrations, Seed Initial Data & Set Permissions

```bash
cd /var/www/doctor_retail

php artisan migrate --force
php artisan db:seed --force

# Set ownership for Nginx/PHP-FPM (important for logs, sessions, and stored generated posters)
chown -R www-data:www-data /var/www/doctor_retail/storage /var/www/doctor_retail/bootstrap/cache
chmod -R 775 /var/www/doctor_retail/storage /var/www/doctor_retail/bootstrap/cache

# Cache configuration, routes, and views
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

> **Security Reminder:** Log in to `/admin/login` with the seeded admin account (`admin@doctorretail.local` / `Admin@12345`) and immediately update the admin password in the `users` table (or via `php artisan tinker`).

---

## 7. Configure Nginx

Create `/etc/nginx/sites-available/doctor_retail`:

```nginx
server {
    listen 80;
    server_name promo.yourdomain.com;
    root /var/www/doctor_retail/public;

    index index.php;
    charset utf-8;
    client_max_body_size 15M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable the site and reload Nginx:

```bash
ln -s /etc/nginx/sites-available/doctor_retail /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx
```

---

## 8. Enable HTTPS with Let's Encrypt

```bash
certbot --nginx -d promo.yourdomain.com
```

Certbot will automatically configure SSL certificates and redirect all HTTP traffic to HTTPS.

---

## 9. Routine Updates

When deploying future code updates:

```bash
cd /var/www/doctor_retail
git pull origin main
composer install --no-dev --optimize-autoloader --no-interaction
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
systemctl reload php8.3-fpm
```

---

## Storage & Backups
- Generated posters are saved privately under `storage/app/private/generated_posters/YYYY-MM-DD/`.
- Back up both the **PostgreSQL database** (`pg_dump doctor_retail`) and **`storage/app/private/generated_posters/`** regularly (or enable DigitalOcean Droplet Backups).
