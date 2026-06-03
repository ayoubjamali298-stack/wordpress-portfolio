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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'eNa]og%q@Z<:iAbSWV7g_U<&W&?IW|+`kgU|{mxRWAy@<6[t(.{t6h}8Sr(XcZ=A' );
define( 'SECURE_AUTH_KEY',  'hJ9@nb@O[XFii]Zri6^<a-)5Q&[aM;(J8tB4#6d Yi;.^4!54G)  p,IJF$YUAq9' );
define( 'LOGGED_IN_KEY',    'lt q&a|zo6dZ.]rxc?9bJh(oh8[RH+:i+G?}0c|<u#b7*`0W:TE!.A5G2H{k]A.,' );
define( 'NONCE_KEY',        'eg&!Xy^n {2qF7aHung]<odgw/QLkpyBQ>I?TfbDYtosNl tS_f!J,@ECr>pG9Q,' );
define( 'AUTH_SALT',        'jJ@>23-I!_8tl$%Cw|4{R{!!g9g49%rpaZD.m,;`a-th0:=CS7rP|O_o4p{Ur=Eu' );
define( 'SECURE_AUTH_SALT', '=}NDMg9LTm(UF~+mGfvdc8wGV<zF#DGKKPu6zB?^o$ +J[mla1D;x8;I5o[v&EOP' );
define( 'LOGGED_IN_SALT',   '3km&b<[L~EKl9Jg(azNOqHUnaTGN7yk?-p7>8!Z[k^4n6!==v!q=(&!)UoPT!# 8' );
define( 'NONCE_SALT',       'm+Vnwybfz;/UEh$AbJ{vYR4EneYI%Yf1metu4wsE==/:S*(v4~wTP1xt?wCuGB8H' );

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
$table_prefix = 'wp_wordpress';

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
