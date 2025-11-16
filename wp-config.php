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
define( 'DB_NAME', 'myfood1db' );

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
define( 'AUTH_KEY',         't T0<,x?rmD5u+i).1l:D0IBkr6M%~.YBT{Qb7`WkdI=R3FQ`U%`qidL%X7d=(_g' );
define( 'SECURE_AUTH_KEY',  'U4JcIou<H8X[*.,Jfi%/rlvo _R%RC-6:hh*m,L7R,,E/:qQ^.k^w;.}Vl{ad$0G' );
define( 'LOGGED_IN_KEY',    'SJm~aAO~=0rLdr>~o(C>@}dez8gYt&gdpz$R6o)ozWA$7pK.[TVrbeH/)xtUV.>x' );
define( 'NONCE_KEY',        'X}[{|7k6>4,vrtH6YovssT_bb>p{$^pb{+}.r{Y4q?Y{!?qm q)deo`.Ks29ore ' );
define( 'AUTH_SALT',        'Fe241s*EFqM&p`<&:@K,#R*S>PVD:3!U/XasNYDa(mbw )jG|KYs{A1<h[j[kHq<' );
define( 'SECURE_AUTH_SALT', 'hSP/@W-7_uU#lM}oqoba^/e-3R+/Wl($FM;`4:? 3)GG:8T5;Oud+wmU6Znef7*V' );
define( 'LOGGED_IN_SALT',   '&QgV)`$Nw# `7?O84/mn%HNQ44-j gAq8wb).wd_ESa4w.5L]5kS.Dx7NJ%Tt/^%' );
define( 'NONCE_SALT',       'B o<=G&jI-?(@Tf]jM-cB<%4kZ ^ik@8?aebj(B/9Bs8ikA.[A~Y`Zy@NGHEc(4S' );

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
