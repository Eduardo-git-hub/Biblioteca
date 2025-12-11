<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'biblioteca' );

/** MySQL database username */
define( 'DB_USER', 'biblio' );

/** MySQL database password */
define( 'DB_PASSWORD', 'biblio' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'sRCf:s.h] >29>9ezeFR8AP(kV#s;igVJfjp_Dd,.F.V!~hJJ.Ui6r#k+}dU9I?u' );
define( 'SECURE_AUTH_KEY',  'zsSF7d39D}7DD!,X<?y8gP6LnB(Mr):>AIDr$U[bjd[h.6Bo}G]|]P_4CV6`CS=[' );
define( 'LOGGED_IN_KEY',    'a<v4L;zQcP2+PQ?@-G64EGUuHh$ZK_rwJ)iM4(jH1gUkY%Cvp//dV]zyiKoCz27C' );
define( 'NONCE_KEY',        'Vj{q 0xd4qPWc=i5#zi{)VX,[Z$Z{egifzT,4u7P.5LEF8<WF?0mhM|4/|=}t}0-' );
define( 'AUTH_SALT',        '(.Gg1mkl9`SX&;7}^Jrfq~gfPKFu1[,ftamgx7v),(b{.IDJI,oP8{qCUf?_t|$/' );
define( 'SECURE_AUTH_SALT', 'M-m1%G1rM<&PpNl7,q3cp0n<*zmd[(cU.bqvclZ[Z3<%>n7{R%uKwRq>f]zmx*bO' );
define( 'LOGGED_IN_SALT',   'Yd|tuhJcB7%Z4nVcd`v)u-a4w+=Kp<{`^<WwJyyvP@g.{#[u 1]hMb5%kn^~2IeC' );
define( 'NONCE_SALT',       'm]K~,_E{y{.wEpnhWHO% VKWI[pQvqkmMZ]=n1d|UUMm-Zk=`dY:NDCv]I,`g+Bs' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define( 'WP_DEBUG', false );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once( ABSPATH . 'wp-settings.php' );
