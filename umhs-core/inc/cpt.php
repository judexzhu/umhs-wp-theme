<?php
defined( 'ABSPATH' ) || exit;

function umhs_core_register_types() {
	$common = array(
		'show_ui'      => true,
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'menu_position' => 21,
	);
	$types = array(
		'umhs_project'     => array( 'Projects', 'Project', 'dashicons-portfolio', true, 'projects' ),
		'umhs_service'     => array( 'Services', 'Service', 'dashicons-admin-tools', false, '' ),
		'umhs_product'     => array( 'Equipment & Parts', 'Equipment item', 'dashicons-admin-generic', false, '' ),
		'umhs_application' => array( 'Applications', 'Application', 'dashicons-sos', false, '' ),
	);
	foreach ( $types as $type => $t ) {
		register_post_type( $type, $common + array(
			'labels'             => array(
				'name'          => $t[0],
				'singular_name' => $t[1],
				'add_new_item'  => 'Add ' . $t[1],
				'edit_item'     => 'Edit ' . $t[1],
				'all_items'     => 'All ' . $t[0],
			),
			'public'             => $t[3],
			'publicly_queryable' => $t[3],
			'exclude_from_search' => ! $t[3],
			'has_archive'        => false,
			'rewrite'            => $t[3] ? array( 'slug' => $t[4], 'with_front' => false ) : false,
			'menu_icon'          => $t[2],
		) );
	}

	register_post_type( 'umhs_inquiry', array(
		'labels'          => array( 'name' => 'Inquiries', 'singular_name' => 'Inquiry', 'edit_item' => 'Inquiry', 'all_items' => 'All Inquiries' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 20,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'umhs_core_register_types' );
