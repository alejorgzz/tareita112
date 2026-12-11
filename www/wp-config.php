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
define( 'DB_NAME', 'docker' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'tiger' );

/** Database hostname */
define( 'DB_HOST', 'database' );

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
define( 'AUTH_KEY',         'SY`pkKlhI7,NLKU!?404XfMVkl,L:_B$p2f9(?j+Ue(N4A06Cda=MC-&ZycY<!Yb' );
define( 'SECURE_AUTH_KEY',  'JY+Uoo S=,l16}N,xetsdhr<TSOtC@LeT6veTP{zGEb}xeQP$4sTam*~2@u,/;d;' );
define( 'LOGGED_IN_KEY',    'FmOyn~O.YksH-A!h#Y[12b+h_ ]x7cZ,;o=%M3&f$:-LK@#+:B{NG96rI(Q7F]6G' );
define( 'NONCE_KEY',        'Om}OhiF?#l5Q@8i _J4hRv=cu3HEe!.qD2tfnS*J(t.~&!Qdi5<FM5<myZvRk#8~' );
define( 'AUTH_SALT',        'BgkpG,CdwF>TmOpEJ%s.<jTihJHcdm0^z/n$mu5 hT}m9>Y=d+tX]d,_z4I>4sqc' );
define( 'SECURE_AUTH_SALT', 'q&wlu$i8>Jy<2ynQm<$5=[-<y{({odJ<!|_FQkF4Vvvomi` &}:wLP/~$~r]:lT1' );
define( 'LOGGED_IN_SALT',   'p-IR{<5Kw-4hX:cG(/>LUngP>)W~}qC#zAb=Q9d^$qf8ntk{[ gBS).]0aOpD%p_' );
define( 'NONCE_SALT',       'DJGLL_@@;X. Geq#|%]Ji3xK5E+PlzPTr{@`uk9Z{u/dJ[`{s#e|?R-Y3}-?l3*1' );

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
