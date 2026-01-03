# Installation Guide

This guide covers the installation of all four Foodie panels.

## Prerequisites

Before installing Foodie, ensure you have the following:

- PHP 8.0 or higher with extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, cURL, GD
- MySQL 5.7 or higher
- Composer 2.x
- Node.js 16.x or higher and NPM
- Web server (Apache with mod_rewrite or Nginx)

## Database Setup

Create a MySQL database for the platform:

```sql
CREATE DATABASE foodie_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'foodie_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON foodie_db.* TO 'foodie_user'@'localhost';
FLUSH PRIVILEGES;
```

## Installing Admin Panel

The Admin Panel is the central management dashboard.

```bash
cd "Admin Panel"

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
# DB_DATABASE=foodie_db
# DB_USERNAME=foodie_user
# DB_PASSWORD=your_password

# Run migrations and seeders
php artisan migrate --seed

# Create storage link
php artisan storage:link

# Start the development server
php artisan serve --port=8000
```

## Installing Restaurant Panel

The Restaurant Panel is for restaurant owners to manage their business.

```bash
cd "Restaurant Panel"

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env (use same database as Admin Panel)

# Create storage link
php artisan storage:link

# Start the development server
php artisan serve --port=8001
```

## Installing Website Panel

The Website Panel is the customer-facing website.

```bash
cd "Website Panel"

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env (use same database as Admin Panel)

# Install frontend dependencies
npm install

# Build frontend assets
npm run dev

# Create storage link
php artisan storage:link

# Start the development server
php artisan serve --port=8002
```

## Installing Landing Panel

The Landing Panel is the marketing landing page.

```bash
cd "Landing Panel"

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env (use same database as Admin Panel)

# Start the development server
php artisan serve --port=8003
```

## Production Deployment

For production deployment:

1. Set `APP_ENV=production` and `APP_DEBUG=false` in all `.env` files
2. Run `composer install --optimize-autoloader --no-dev`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Configure your web server (Apache/Nginx) to point to the `public` directory of each panel
7. Set up SSL certificates for HTTPS
8. Configure proper file permissions

## Web Server Configuration

### Apache Virtual Host Example

```apache
<VirtualHost *:80>
    ServerName admin.yourdomain.com
    DocumentRoot /var/www/foodie/Admin Panel/public
    
    <Directory /var/www/foodie/Admin Panel/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Nginx Configuration Example

```nginx
server {
    listen 80;
    server_name admin.yourdomain.com;
    root /var/www/foodie/Admin Panel/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## Troubleshooting

### Common Issues

1. **Permission errors**: Ensure `storage` and `bootstrap/cache` directories are writable
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

2. **Composer memory limit**: Increase PHP memory limit or use
   ```bash
   COMPOSER_MEMORY_LIMIT=-1 composer install
   ```

3. **Database connection errors**: Verify database credentials in `.env` file

4. **Missing PHP extensions**: Install required extensions
   ```bash
   sudo apt install php8.0-mysql php8.0-mbstring php8.0-xml php8.0-curl php8.0-gd
   ```

## Next Steps

After installation, proceed to:
- [Admin Panel Guide](./admin-panel.md) to configure the platform
- [Configuration Guide](./configuration.md) for advanced settings
