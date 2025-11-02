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
define( 'DB_NAME', 'database_name_here' );

/** Database username */
define( 'DB_USER', 'username_here' );

/** Database password */
define( 'DB_PASSWORD', 'password_here' );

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
define( 'AUTH_KEY',         'r==LDWsii<2{R%:/|8Jo|6xoQd2R!E<b{6-WiFrzJ_*>3*EM+w?_&(+E|W0a0Xx#' );
define( 'SECURE_AUTH_KEY',  'd-`IvTF3`+3Ki_D2cfCX~$p#/1k(6Q0V%I%Kwj|aD) Re4y(hvPrt58NZH7p|_Vd' );
define( 'LOGGED_IN_KEY',    'orEIDV%z{5 hD^7bxf>Sl$YJ(qK&N%xldslqX{,nCim16Nk$[7t5ZSGOFV>$YCNv' );
define( 'NONCE_KEY',        '68RKf;^L-~t>aT:@c1z+@3~s<*]FPp^Ved0=2Qm:9VWMv7#ce@|d9z+ENx-<pSAY' );
define( 'AUTH_SALT',        '/I~/ycpg].rX~vZbMX}u<.DX&e|#iWL#-G-wwUm+a 8-ab>]ZP4D6]`Mh9VrWI2h' );
define( 'SECURE_AUTH_SALT', 'oJ;$lKVG:v0BFz*h2zcdOxGjs@S-g+-*ukQ?L73 -6{k*Z>@|[Cq/9dy2-SJR-s3' );
define( 'LOGGED_IN_SALT',   'p(@hc>p!;paq@+LGJ&]9FXu:|C6|L5f|{oV~XoCaPxZjrd@8<aF[G)5=tH{SUYs:' );
define( 'NONCE_SALT',       'sBHe:=%w+G;dDFaRe-UBW[7J4Hm_b!k2x<CT=+Jy+.R L6u42hl3g7T)uiA<FF<K' );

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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
