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
define( 'DB_NAME', 'blackstonebc_wp' );

/** Database username */
define( 'DB_USER', 'blackstonebc_wp' );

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
define( 'AUTH_KEY',         ',/3$SS!XJjUPw_AA%A/L3QVeebMBFRyhnGU|/ED*Gz~o-qk_>2jn+O)OB]av[~d9' );
define( 'SECURE_AUTH_KEY',  'f<0&j[Vl~<77imPLRZC7;g{va+M9EQUySj$VCquK]qfA{fKmkj+|85v?;g|&`bDl' );
define( 'LOGGED_IN_KEY',    'rwz$l/NrA6#~;uM@a(/C@fm.#-TtG4h;>w9N:iA9pn!~OdH{:61=}J/5$c,F`lu-' );
define( 'NONCE_KEY',        '`YPd;ykZ;*6oBUHS uI1JVJ()aTotIX1gut|/?}x3g,>KSS,i@-U`bY4Jw(d {bQ' );
define( 'AUTH_SALT',        ']Z%e/pXFM7WrC-F`D2%@:IB>AX3}a3^k59*gME/byGP1n2YBw5(B(`u?i+(M6{Y&' );
define( 'SECURE_AUTH_SALT', '[+z5M|4)eh$KwZ|ldiF>_)v XE*) W^EU8=O7I89*Fdl{_FFfYoQcWEQiZG>&X;E' );
define( 'LOGGED_IN_SALT',   'Xoe~JS K(3yiw.[MRQP+gbVhE60!&nt!?j+izyqm+Z j$Y6{o(W]oN?25jr5t5_1' );
define( 'NONCE_SALT',       'g 3jL4KLP~_ beJ2bK;b ;R?LPVZE{gapdP*d&K%V%O^>V@;UIxPIPPt_*ED;>Et' );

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
