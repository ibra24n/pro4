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
define( 'DB_NAME', 'pro3' );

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
define( 'AUTH_KEY',         'BdaiK5gG$>BaG^sC/3}sp2-H QG8^8v|~DW=~&>s!LMXj^WYeq?BTpj9Ws}(JE%d' );
define( 'SECURE_AUTH_KEY',  'to<# u$`U#2`rY8a^1>AYm}^nbw[oQC4/%N@,|8do&S!ZX}wgn}G0|A802H&)lc8' );
define( 'LOGGED_IN_KEY',    'iCP+}t*2Ocel1|fMoe>@`=WObN+8sv>2^*HJ-],9/0@<EQq#HXrt@:8!c7v|d,1v' );
define( 'NONCE_KEY',        '3i1mh,d}2[0>|Z]%hsl*`Ly~JN9eHT`ECrqBeBS&&1}Vl&G&!0Lt})OuZ3tM$zvN' );
define( 'AUTH_SALT',        'Gqz|2uZ~RHFh<B*3Ct$/G$jRUrMI)t~1v< Hq7:AN]`=VK;lUvF|D;cK$,j8MM3q' );
define( 'SECURE_AUTH_SALT', '.<%|}YZ)|H#Y)#YXqs-DcUpL!pqHCvAe6.k9KT(-t{[RT(6#poRP.ojG(xtyc2 Z' );
define( 'LOGGED_IN_SALT',   'Up$;{ps4H|O_>+~qQRy-F@IE[hvJe?5,^./7X4Ii@@gxM@O*78g.0^Be>BO<}}fj' );
define( 'NONCE_SALT',       'f>k?*@p<Ba2pqHKI]Bg{Bjk,i*4JSt <9TTb.h(B`qzSBv3TP(<BU]qxBkICtD8~' );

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
