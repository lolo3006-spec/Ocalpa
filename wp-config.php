<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          '#nl[b5zYIPHn&(B`JE8h^6.@D|l.8p[^m$f4G-@jGut:eiY`[*P}%86$ r%C+a|{' );
define( 'SECURE_AUTH_KEY',   'kZHe5)vA#NH!cY355v@x= aD#qI-;O y-X9gP^Q8-Q45D+4j4eY*{{)qu{{ E5x8' );
define( 'LOGGED_IN_KEY',     'd70h>Aa!!CXpF3b[&:regd(.mQ3,2GI/-ZxQp&T])@C.8Sc}ukGqJ<:4x=p~(2FO' );
define( 'NONCE_KEY',         '!>X6@x3c[ 2%0ed68M_&uF1tI+O*n/^TV^x%j_U~5n#Zhfku4X#=NP7d#`ddl=5&' );
define( 'AUTH_SALT',         'k#a8YHB4*>$tg*?RJf2DdM*)|Y]mF5qrp{4Xgpb BU>*`L|Kwf}`Y5:iebPZPo^[' );
define( 'SECURE_AUTH_SALT',  'PnZ-Bp8K36K{,m tERwjqGc_W17aC[dB^#)2ZDO`]PA@lz#3g|l=@=o+ Yq)~kX^' );
define( 'LOGGED_IN_SALT',    'yt96Ov~mO@q)v%r[> Cp-[}l5 ]k?@B_U2:`1H0msR3T5*%&WleOS^vHHPN#G=UK' );
define( 'NONCE_SALT',        '*]NE1$CXDG2i:<ztVTd5#vp@HP?mY!(W5e[*&$JWVRjM=as-]^`;?bH56`n&PJ/^' );
define( 'WP_CACHE_KEY_SALT', 'D8L0yv-Cx7E}mwn#C5?yg.eU;Gj4ZT!A[yFH:?0M?Y~t6u1!:-q.xUbygktR oKl' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
