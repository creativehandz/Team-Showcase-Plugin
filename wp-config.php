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
define( 'DB_NAME', 'u151629516_teamshowcase' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         ']CG@_eeM@c)2OByv87>]=)5c[EkzlK@9^.oN-i/J9VHe6`$sUDJ8eFUoqI2DUbT)' );
define( 'SECURE_AUTH_KEY',  'N.n[#$+ZDY[ekSj]b-b]m8E$nu[.2S@HX&Y(U{^`z+g-xMECrpV.B`R2Ghd1U1*z' );
define( 'LOGGED_IN_KEY',    '@z~!v)@9WFuz9]hZSzZvq+zM|o8ccPf,fkto%=qe~(?x{-<Fu>*Gv&bkU AGF/]?' );
define( 'NONCE_KEY',        'm9D,r]ekF%{wL9DQ7?V4GH74t#.H(tt]f_>c8wvRo#55r4|~F@(tD6+T?bmtjRfg' );
define( 'AUTH_SALT',        'M0HL]O!dTMI6SD;PLKp`E2wS_PB;b7?0qymp1XG%f?sg79V.Qvy4:oxNk]sXHOA/' );
define( 'SECURE_AUTH_SALT', '5wt]2/lH3]!Ng:y6[ZPdjtWtMJ?OTWby!GMl;v~wdm938Jd:VLQmw:A!|En?as1F' );
define( 'LOGGED_IN_SALT',   '>TA%kah%E~l+ j?!V%mvm!e0e(+c|fU[xmE@0V%;iPYmd9oqEcvH^{yWZH5%~)t>' );
define( 'NONCE_SALT',       '-M4o3{VSJZX4B-ViT4,[mNWekLMPt1f#JTGC}wM8nrbd&JFerqfWMs,CB@~[jd*`' );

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
$table_prefix = 'wp_ts_';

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
define( 'WP_DEBUG', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

// Database optimization settings to reduce connections
define('WP_USE_EXT_MYSQL', false);
define('MYSQL_CLIENT_FLAGS', 65536);

// Enable WordPress object cache to reduce database queries
define('WP_CACHE', true);

// Limit database query logging in development
define('SAVEQUERIES', false);

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
