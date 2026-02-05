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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'xkfrusni_wp592' );

/** Database username */
define( 'DB_USER', 'xkfrusni_wp592' );

/** Database password */
define( 'DB_PASSWORD', 'K8K][S4pI3' );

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
define( 'AUTH_KEY',         'x1yjoxx2siyi9pvyovqi6fmmsseiaxcutgxtkcpyc30jmuqfxupo5h5zqjox0hro' );
define( 'SECURE_AUTH_KEY',  'pu78zuwqz2yzofdvhcmazhqryq8wjwq68wplhfjtkr3ntxmgrpmmwlxvqteiiaef' );
define( 'LOGGED_IN_KEY',    'nogarem1v2fpksl2kthjraaypw2qfmogablqyqldee3abox3hwrk7brvc4mrznyb' );
define( 'NONCE_KEY',        'keuxepbn0onzkdudez7ycmcnqyulw26hnt0w30xcje22t9qsbb5orwa07s4lpjht' );
define( 'AUTH_SALT',        'as3wwdi8zs9lthskzhsbgqvl1ljl3knpgetabv0kapiekhn6zrcjo16wptn7x47f' );
define( 'SECURE_AUTH_SALT', 'qkdgzxmx3bzk85xdowq71vd8ka0dmljewgacwts734pkf8lqgvhg5oelfpxh4d7k' );
define( 'LOGGED_IN_SALT',   'zznk1svw4qfbbfylg4sndtqcnkvykdk0lpryq2h4nbtlxlo8etpzyvqap8ozxflm' );
define( 'NONCE_SALT',       'hm2rnpi67zzuhv6fjtqkkabrtdpmiqbtxfro7lddnn5uum92wokzzpv8rpoaowpd' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpfo_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
