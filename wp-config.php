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
define( 'DB_NAME', 'book' );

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
define( 'AUTH_KEY',         'Zlzy3W0;mhr(Q%aBT/r, M_WKmfdAv4=!@w*{X n#]Pk;*D&spI.K;eL2PcYc~`U' );
define( 'SECURE_AUTH_KEY',  '7DAg@b>4wj;}6o3UeR#<vVI`0xkN5zG/FyiVEz*9wRw`%3n*;*;#@X #suntd9c:' );
define( 'LOGGED_IN_KEY',    'qWtB`An4yf}mwu7@vk!IZHH+/Z|W@d7bX:72SExR$.vB;:Y&T#ae2W7Bb(~=(1%6' );
define( 'NONCE_KEY',        '4P$7+Zv=-=6[v:0>-2Z;>0<HbZ>eNGrA0Jb2lvb3$4JiEgrA1JFRd`_,LvuKKxvk' );
define( 'AUTH_SALT',        '3he+| +MR#VOaGwYP.-r{i#ZXp[N8Usl)d^}`%sl~j4mPnX*>Ougmn~*N-8Pt!05' );
define( 'SECURE_AUTH_SALT', '*+9Suc&]L_rlb_?o:5=V>{v6/ctT$3,4kNj)kL]%(8v.VzU}~ilapI}Z1+%El[ d' );
define( 'LOGGED_IN_SALT',   '?s6#$@{5d|zlGu3;Ay{nPH^+xP,c+h}@MA->,}y~(N`?v=iy_[wevYw82tpbf?1D' );
define( 'NONCE_SALT',       '}5w:+bva6Bv:3Dl=^@hM6tf0`F9ni?^apV|YC_^P4Qx4xG4?aT<7Ai+upi<TDU5 ' );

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
