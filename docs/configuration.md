# Configuration Guide

This guide covers all configuration options for the Foodie platform.

## Environment Configuration

Each panel has its own `.env` file for configuration. Copy `.env.example` to `.env` and configure the following settings.

## Application Settings

```env
APP_NAME="Foodie"
APP_ENV=local
APP_KEY=base64:generated_key_here
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### Production Settings
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

## Database Configuration

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodie_db
DB_USERNAME=foodie_user
DB_PASSWORD=your_secure_password
```

### Database Optimization
For production, consider:
- Using connection pooling
- Enabling query caching
- Setting appropriate timeout values

## Mail Configuration

### SMTP Settings
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Using Gmail
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
```

### Using Mailgun
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your_domain
MAILGUN_SECRET=your_api_key
```

## Payment Gateway Configuration

### Razorpay
```env
RAZORPAY_KEY=rzp_test_xxxxxxxxxxxxx
RAZORPAY_SECRET=your_secret_key
```

### Stripe
```env
STRIPE_KEY=pk_test_xxxxxxxxxxxxx
STRIPE_SECRET=sk_test_xxxxxxxxxxxxx
```

### PayPal
```env
PAYPAL_MODE=sandbox
PAYPAL_CLIENT_ID=your_client_id
PAYPAL_CLIENT_SECRET=your_client_secret
```

## SMS Configuration

### Twilio
```env
TWILIO_SID=your_account_sid
TWILIO_TOKEN=your_auth_token
TWILIO_FROM=+1234567890
```

### MSG91
```env
MSG91_KEY=your_api_key
MSG91_SENDER_ID=FOODIE
```

## Push Notifications

### Firebase Cloud Messaging
```env
FCM_SERVER_KEY=your_server_key
FCM_SENDER_ID=your_sender_id
```

### OneSignal
```env
ONESIGNAL_APP_ID=your_app_id
ONESIGNAL_REST_API_KEY=your_api_key
```

## Storage Configuration

### Local Storage
```env
FILESYSTEM_DISK=local
```

### Amazon S3
```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your_access_key
AWS_SECRET_ACCESS_KEY=your_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your_bucket_name
```

## Cache Configuration

### File Cache (Default)
```env
CACHE_DRIVER=file
```

### Redis Cache (Recommended for Production)
```env
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

### Memcached
```env
CACHE_DRIVER=memcached
MEMCACHED_HOST=127.0.0.1
```

## Queue Configuration

### Sync (Development)
```env
QUEUE_CONNECTION=sync
```

### Database Queue
```env
QUEUE_CONNECTION=database
```

### Redis Queue (Recommended for Production)
```env
QUEUE_CONNECTION=redis
```

Run queue worker:
```bash
php artisan queue:work
```

## Session Configuration

```env
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

For production with multiple servers:
```env
SESSION_DRIVER=redis
```

## Google Maps Integration

```env
GOOGLE_MAPS_API_KEY=your_api_key
```

## Social Login Configuration

### Google
```env
GOOGLE_CLIENT_ID=your_client_id
GOOGLE_CLIENT_SECRET=your_client_secret
GOOGLE_REDIRECT_URL=https://yourdomain.com/auth/google/callback
```

### Facebook
```env
FACEBOOK_CLIENT_ID=your_app_id
FACEBOOK_CLIENT_SECRET=your_app_secret
FACEBOOK_REDIRECT_URL=https://yourdomain.com/auth/facebook/callback
```

## Security Configuration

### CORS Settings
Configure in `config/cors.php`:
```php
'allowed_origins' => ['https://yourdomain.com'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

### Rate Limiting
Configure in `app/Http/Kernel.php` or route files.

## Logging Configuration

```env
LOG_CHANNEL=stack
LOG_LEVEL=debug
```

For production:
```env
LOG_CHANNEL=daily
LOG_LEVEL=error
```

## Performance Optimization

### Caching Commands
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Scheduled Tasks

Add to server crontab:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Maintenance Mode

Enable maintenance mode:
```bash
php artisan down --message="Upgrading system" --retry=60
```

Disable maintenance mode:
```bash
php artisan up
```

## Debugging

### Debug Bar (Development Only)
```env
DEBUGBAR_ENABLED=true
```

### Telescope (Laravel Telescope)
```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

## Multi-Panel Configuration

When running multiple panels, ensure:
1. Each panel uses the same database
2. Session domain is configured for cross-panel authentication
3. Storage paths are correctly configured
4. Queue workers are running for each panel if needed

```env
SESSION_DOMAIN=.yourdomain.com
```

## Environment-Specific Files

You can create environment-specific files:
- `.env.local` - Local development
- `.env.staging` - Staging environment
- `.env.production` - Production environment

Copy the appropriate file to `.env` when deploying.
