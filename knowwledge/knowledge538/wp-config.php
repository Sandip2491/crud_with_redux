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
define( 'DB_NAME', 'knowledge' );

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
define( 'AUTH_KEY',         'nPVw2$2y%ztece&>d9Z^5@]jtX^F&A0w2m`Opl2Aw0Xo%F2BPZ#h?wY#L1ES5(w;' );
define( 'SECURE_AUTH_KEY',  '60sFH3hRZ9s3ZvwEtrqT!!E$mzeb9uKV_gV1Gl0USRrN}=w6MqeyY:?%T&E}dQ9E' );
define( 'LOGGED_IN_KEY',    'bc|Twx|(fgH8Dw}J_|QMNANvZMSct9#](,[-a6*p&`tw)c1GOyKql];JMIia_+:1' );
define( 'NONCE_KEY',        '3K9]L.$TY7M_QcItLX/l=}A8SnQe}9xuK)]?*;Db9&/q#%OOGU9~nY0%4&Vw)s?T' );
define( 'AUTH_SALT',        'H]Vi&84}g5G7ioQF%?NwPi$eOpW+W^I7Z/_vdV#.llydyCfpl|R7GDSa|}vOKGa?' );
define( 'SECURE_AUTH_SALT', 'o!`)kUY.{}K~:taYvzuJlsKN1-=j78Qg1402mQ-kQyh, 37[v}Z{zzv37#E;?Nsw' );
define( 'LOGGED_IN_SALT',   'D=|aBSJWQ*q_l6g*wVe@wk3ib)$9F00T|h6.=)t5J|+7*u+cA2&:qY`s:Rpt{vi4' );
define( 'NONCE_SALT',       'aL`(3-{5|tLPP}PF`q&y_L9xJW[+Se$?qeM4t(z_X(}U!:3}7f5/Qg/[s~5 u8|c' );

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
