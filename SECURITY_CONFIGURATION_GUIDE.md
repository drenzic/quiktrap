# WordPress Security Configuration Guide

## 🔐 CRITICAL: Security Keys and Database Configuration

**IMPORTANT:** Your WordPress installation requires immediate configuration to be secure and functional.

---

## Step 1: Generate Unique Security Keys (CRITICAL)

### Why This Is Important
WordPress uses security keys and salts to encrypt information stored in cookies. Using default values makes your site vulnerable to:
- Session hijacking
- Cookie forgery
- Unauthorized access
- Data breaches

### How to Fix

1. **Visit the WordPress Secret Key Service:**
   ```
   https://api.wordpress.org/secret-key/1.1/salt/
   ```

2. **Copy the generated keys** (they will look something like this):
   ```php
   define('AUTH_KEY',         'Y+G4xL!#PZ8m@v2-qk5wF7uJtN9rD3sC6pM1eX0nA4oS8yT7hV2bW5jI9cK3gL6');
   define('SECURE_AUTH_KEY',  'R5mN8kL2pQ7vX4cB9sF3yT6wE1nA0oK4jH7gD2lZ5xM8uI1rV6bS3tC9eP4qN7');
   define('LOGGED_IN_KEY',    'M3nA7kP2sL6xQ9vC4bT8yF1wE5rN0oD7gH2jK4mI8lZ3uX6cB1tS9eR5pV2qN6');
   define('NONCE_KEY',        'P8mK4nL7sQ2xV5cB9yT3wF6rE1oA0gD4jH8lN2iM6zX3uC7bS1tR9eP5qV4kN8');
   define('AUTH_SALT',        'L6nK9mP3sQ7xV2cB5yT8wF4rE1oA0gD3jH6lN9iM2zX5uC8bS4tR1eP7qV6kN3');
   define('SECURE_AUTH_SALT', 'Q9mL6nK2sP8xV5cB3yT7wF1rE4oA0gD6jH9lN3iM7zX2uC5bS8tR4eP1qV9kN6');
   define('LOGGED_IN_SALT',   'V7nM4kL9sQ3xP6cB2yT5wF8rE1oA0gD4jH7lN6iM9zX8uC3bS1tR5eP2qV4kN7');
   define('NONCE_SALT',       'B5mN8kP2sL7xQ4cV9yT6wF3rE1oA0gD2jH5lN8iM4zX7uC1bS6tR3eP9qV5kN2');
   ```

3. **Update wp-config.php:**
   - Open `wp-config.php` in your text editor
   - Find lines 51-58 (the security keys section)
   - Replace ALL 8 lines with the newly generated ones
   - Save the file

### Before (INSECURE):
```php
define( 'AUTH_KEY',         'put your unique phrase here' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
define( 'NONCE_KEY',        'put your unique phrase here' );
define( 'AUTH_SALT',        'put your unique phrase here' );
define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
define( 'NONCE_SALT',       'put your unique phrase here' );
```

### After (SECURE):
```php
define( 'AUTH_KEY',         'YOUR-UNIQUE-KEY-HERE' );
define( 'SECURE_AUTH_KEY',  'YOUR-UNIQUE-KEY-HERE' );
define( 'LOGGED_IN_KEY',    'YOUR-UNIQUE-KEY-HERE' );
define( 'NONCE_KEY',        'YOUR-UNIQUE-KEY-HERE' );
define( 'AUTH_SALT',        'YOUR-UNIQUE-SALT-HERE' );
define( 'SECURE_AUTH_SALT', 'YOUR-UNIQUE-SALT-HERE' );
define( 'LOGGED_IN_SALT',   'YOUR-UNIQUE-SALT-HERE' );
define( 'NONCE_SALT',       'YOUR-UNIQUE-SALT-HERE' );
```

**Note:** After changing these keys, all users will be logged out and need to log in again.

---

## Step 2: Configure Database Connection (CRITICAL)

### Current Issue
Your wp-config.php contains placeholder database credentials that prevent WordPress from connecting to your database.

### How to Fix

1. **Get your database information from your hosting provider:**
   - Database name
   - Database username
   - Database password
   - Database host (usually 'localhost' or an IP address)

2. **Update wp-config.php lines 23-32:**

### Before (NON-FUNCTIONAL):

```php
define( 'DB_NAME', 'database_name_here' );
define( 'DB_USER', 'username_here' );
define( 'DB_PASSWORD', 'password_here' );
define( 'DB_HOST', 'localhost' );
```

### After (FUNCTIONAL):

```php
define( 'DB_NAME', 'your_actual_database_name' );
define( 'DB_USER', 'your_actual_username' );
define( 'DB_PASSWORD', 'your_actual_password' );
define( 'DB_HOST', 'localhost' ); // or your hosting provider's DB host
```

---

## Step 3: Enable Debugging (Development Only)

If you're developing or troubleshooting, enable WordPress debugging:

### Update wp-config.php (around line 88):

```php
// For Development
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', true );

// For Production (current setting)
// define( 'WP_DEBUG', false );
```

**Important:** Set `WP_DEBUG` to `false` on live/production sites!

---

## Step 4: Additional Security Hardening (Optional but Recommended)

Add these lines to wp-config.php before the "stop editing" comment:

```php
// Security Hardening
define( 'DISALLOW_FILE_EDIT', true );        // Disable theme/plugin editor
define( 'FORCE_SSL_ADMIN', true );           // Force SSL for admin
define( 'WP_AUTO_UPDATE_CORE', 'minor' );    // Auto-update for minor releases

// Limit login attempts (requires plugin)
// Consider installing "Limit Login Attempts Reloaded"

// Hide WordPress version
remove_action( 'wp_head', 'wp_generator' );
```

---

## Step 5: File Permissions

Ensure proper file permissions:

```bash
# Directories
find wp-content -type d -exec chmod 755 {} \;

# Files
find wp-content -type f -exec chmod 644 {} \;

# wp-config.php (extra secure)
chmod 600 wp-config.php
```

---

## Step 6: Verify Configuration

After making changes:

1. **Test the site:**
   - Visit your site URL
   - Try logging into wp-admin
   - Test form submissions

2. **Check for errors:**
   - Look in `wp-content/debug.log` if debugging is enabled
   - Check browser console for JavaScript errors

3. **Test Kwiktrap form:**
   - Visit your Kwiktrap page
   - Submit a test pilot request
   - Verify email is received

---

## 🔒 Security Checklist

After completing this guide:

- ✅ Unique security keys installed
- ✅ Database credentials configured
- ✅ Site is accessible
- ✅ Admin login works
- ✅ Forms submit successfully
- ✅ Emails are received
- ✅ File permissions are correct
- ✅ Debug mode is OFF in production
- ✅ SSL is enabled (if available)
- ✅ File editing is disabled in production

---

## 📞 Need Help?

If you encounter issues:

1. **Database Connection Error:**
   - Verify database credentials with your host
   - Check that the database exists
   - Confirm the database user has proper permissions

2. **Site Still Not Working:**
   - Check web server error logs
   - Verify PHP version (5.6+ required, 7.4+ recommended)
   - Ensure all WordPress files are uploaded

3. **Login Issues:**
   - Clear browser cookies
   - Try a different browser
   - Reset password via email

---

## 🎯 Quick Reference

**Security Keys Generator:**
<https://api.wordpress.org/secret-key/1.1/salt/>

**WordPress Configuration Documentation:**
<https://developer.wordpress.org/advanced-administration/wordpress/wp-config/>

**WordPress Support:**
<https://wordpress.org/support/>

---

**Last Updated:** November 2, 2025
**Priority:** CRITICAL - Complete within 24 hours

