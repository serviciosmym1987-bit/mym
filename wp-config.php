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
define( 'DB_NAME', 'PRUEBA1' );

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
define( 'AUTH_KEY',         'y[N&<Ke;wHnI9$Fi&nFN9f!*^*sUm&Du j,w=}Fb[48OhxoX}`(^IP}qYu|Ki}vf' );
define( 'SECURE_AUTH_KEY',  'PLmHv>)5=.l=8+Awv:3#41q86k~OKuPSujcx,H_Uts+e9:Z.CY$_mZZd89N0jBPO' );
define( 'LOGGED_IN_KEY',    'o?50Y1~usz[BK?5h{6g7jLfjL9 #{sphX4!]MP~tU_1Z4+(BbC5_F-^H.<*5K5i.' );
define( 'NONCE_KEY',        '9W+DbXa jxmb6H!+64PeX|iUj|CK$]W-D,_I$paB1-53Mjg-<mvg~Q8[1,aq~7Ir' );
define( 'AUTH_SALT',        '/r{jgds|$E*YvS$5&)KV21c^daE;B6EPq&_7LrWeY=uhofKrn,^HN81?zxxGy#pb' );
define( 'SECURE_AUTH_SALT', '8Fj=mxIe|<K-%U=)fvGV)@r^PMB.A`0<:j.(T]jjnH(411w]XtNAL{ivJ*,fP7ff' );
define( 'LOGGED_IN_SALT',   'i/[:#BcIok>7>R *`lckWeE[*Suutbz|LAs%-a>na;gs%9!Ff_#lkc>?7i/<sEhN' );
define( 'NONCE_SALT',       '=[W>A;}L}Y:`TwO=R:(Bx;iyJ~bE,j~m)$brl=y3%X%%~r@aL@wG3/Haq<!&3;&|' );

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
