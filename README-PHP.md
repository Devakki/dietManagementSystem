# PHP Version Management for This Project

This Laravel project requires **PHP 8.2 or 8.3**.

## Available PHP Versions on Server

- PHP 7.2: `/usr/local/lsws/lsphp72/bin/php`
- PHP 7.3: `/usr/local/lsws/lsphp73/bin/php`
- PHP 7.4: `/usr/local/lsws/lsphp74/bin/php`
- PHP 8.0: `/usr/local/lsws/lsphp80/bin/php`
- PHP 8.1: `/usr/local/lsws/lsphp81/bin/php`
- **PHP 8.2**: `/usr/local/lsws/lsphp82/bin/php` ✓ (Recommended)
- **PHP 8.3**: `/usr/local/lsws/lsphp83/bin/php` ✓

## Quick Commands

### Using PHP 8.2 for Artisan

Instead of `php artisan`, use:
```bash
./artisan82 [command]
```

Examples:
```bash
./artisan82 migrate
./artisan82 make:controller ExampleController
./artisan82 db:seed
./artisan82 queue:work
```

### Using PHP 8.2 for Composer

Instead of `composer`, use:
```bash
./composer82 [command]
```

Examples:
```bash
./composer82 install
./composer82 update
./composer82 require package/name
```

### Using PHP Directly

For any PHP command:
```bash
/usr/local/lsws/lsphp82/bin/php [your-script.php]
```

## Web Server PHP Version

To change the PHP version for the website (not terminal):
1. Log into CyberPanel at https://173.212.221.124:8090
2. Go to **Websites** → **List Websites**
3. Find `diet.larkinfoway.com`
4. Click **Manage** → **PHP**
5. Select **PHP 8.2** or **PHP 8.3**
6. Save changes

## Notes

- The system default PHP is 7.4 (`/usr/bin/php`)
- Always use `./artisan82` or `/usr/local/lsws/lsphp82/bin/php` for this project
- The web server can use a different PHP version than the CLI
