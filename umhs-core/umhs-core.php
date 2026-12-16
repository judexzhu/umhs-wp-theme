<?php
/**
 * Plugin Name:       UMHS Core
 * Description:       Content types (projects, equipment, applications, services), inquiry form handling and demo content for the UMHS website. Keep this plugin active when changing themes so content stays in place.
 * Version:           0.1.0
 * Requires PHP:      7.4
 * Author:            UMHS
 * Text Domain:       umhs-core
 */

defined( 'ABSPATH' ) || exit;

define( 'UMHS_CORE_DIR', __DIR__ );

require_once __DIR__ . '/inc/cpt.php';
require_once __DIR__ . '/inc/fields.php';
require_once __DIR__ . '/inc/inquiry.php';
require_once __DIR__ . '/inc/demo.php';

/** Make our content types translatable in Polylang (EN + ZH). */
add_filter( 'pll_get_post_types', function ( $types, $is_settings ) {
	foreach ( array( 'umhs_project', 'umhs_product', 'umhs_application', 'umhs_service' ) as $t ) {
		$types[ $t ] = $t;
	}
	return $types;
}, 10, 2 );

register_activation_hook( __FILE__, function () {
	umhs_core_register_types();
	flush_rewrite_rules();
} );
