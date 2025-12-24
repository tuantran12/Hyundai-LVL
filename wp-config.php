<?php
define( 'WP_CACHE', true ); // Added by WP Rocket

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
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'gjtfirxo_hyundai' );

/** Database username */
define( 'DB_USER', 'gjtfirxo_hyundai' );

/** Database password */
define( 'DB_PASSWORD', 'NLH8pS(L](wSx5@7))f]' );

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
define( 'AUTH_KEY',         'cblnpgeubkztl3iytmdnxbxxjeeplnicplzxruwionpf9nbuqcrta5zbn6qxghcu' );
define( 'SECURE_AUTH_KEY',  'l0fyudpfvsqzab7auoaxue0xtsphyaonjdbu7yixpw5a5ezrxpyl1fdkkl76nhcy' );
define( 'LOGGED_IN_KEY',    'djldokxeklhds3edqlbghbwlgsaila1sr5ppbqo3vwq2htahmmvylgrmvdgxhwen' );
define( 'NONCE_KEY',        'cqbibj6idu9d8vnwschddazf5arf5jata9kwgtaqqajyx4jvtxhl8p7chyrwiv6d' );
define( 'AUTH_SALT',        'bucqk2tnvoup7avyu4fni562pce8cxb70z4qtjbtslpqmwi2ax7cv50rbm5xnfhn' );
define( 'SECURE_AUTH_SALT', 'xdex0feeb0tbf3q3nkoxzbqdbxot5roftsmdaov77omv2dolzbycuj0jfsghmfu0' );
define( 'LOGGED_IN_SALT',   'iifpjsjue0k3kjra98x624zbymmztdqbunvtde0dupsc4bkqft3yitjdie1e0ojg' );
define( 'NONCE_SALT',       '3xnmmwsnq5nht7o19apxklsginuxm5pver0yl5kmw8e85b1x9l2l90f4oty7ma11' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpif_';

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
