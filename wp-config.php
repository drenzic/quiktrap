<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'Quicktrap' );

/** Database username */
define( 'DB_USER', 'blackstonebc' );

/** Database password */
define( 'DB_PASSWORD', 'X659526f@@.' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'oRUp8U,DhNL~d00@xs(}=3=MBr6i:xzYsxk^[102 h8T@_* S-mF-z&l>.*eo5,2' );
define( 'SECURE_AUTH_KEY',  '82VG`TX7&hF6-2EhhmTP;=@Dwjjz-#1sv.bF>91ke_c%`uyYwmzs;{!Jd=(w[BTr' );
define( 'LOGGED_IN_KEY',    ';7z:SGHUM5H+xb/6#.0uY{;BSRxp>Z)|WK_z|YS(-gj-?kE}}p|c /0NLE1{LZ^~' );
define( 'NONCE_KEY',        '=BY0W%);b3M]+X`DE}Hn5v/f!`0q*4teap:(%x;-LV%GJhV4>q.HPhe!X7:Km5*S' );
define( 'AUTH_SALT',        '4tA|vRB>uvhgLF r280|N2a#K>A?+O_^4I1pG:QB5N&gc9H}Os%<#:B&}UNcj,.O' );
define( 'SECURE_AUTH_SALT', '<]-p;*|4*WIhZG=dP9mc5k{SUH4gz%DH+TF*TKt|akoxgV1dc5N+:Fs.:Ssf4X):' );
define( 'LOGGED_IN_SALT',   '_Ur<GJ%y?P)>$lk9*C1+-*r83)Arm;53Y:M}#q_& 4||t0QzY6CbxWduq:V9D-uy' );
define( 'NONCE_SALT',       'MCHQ}$SvH^+rCiOwF:lSS0RCK-EhP*qBZOwP?>BEi$!_Oq%h{)|U:otLALk,Pa[Q' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */

// WordPress Site URLs
define( 'WP_HOME', 'https://quicktrapca.wpcomstaging.com' );
define( 'WP_SITEURL', 'https://quicktrapca.wpcomstaging.com' );

// Security Hardening
define( 'DISALLOW_FILE_EDIT', true );        // Disable theme/plugin editor
define( 'FORCE_SSL_ADMIN', true );           // Force SSL for admin (requires SSL certificate)
define( 'WP_AUTO_UPDATE_CORE', 'minor' );    // Auto-update for minor releases

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
