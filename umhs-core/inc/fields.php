<?php
/** Simple meta boxes for structured fields. "lines" = one item per line. */
defined( 'ABSPATH' ) || exit;

function umhs_core_fields() {
	return array(
		'umhs_project'     => array(
			'vessel'       => array( 'Vessel type 船型', 'text' ),
			'system'       => array( 'System 系统', 'text' ),
			'scope'        => array( 'Scope 工作范围', 'text' ),
			'location'     => array( 'Location 地点', 'text' ),
			'deliverables' => array( 'Deliverables 交付内容 (one per line 每行一项)', 'lines' ),
		),
		'umhs_service'     => array(
			'card_title'   => array( 'Home card title 首页卡片标题', 'text' ),
			'home'         => array( 'Show on home page 在首页显示', 'check' ),
			'icon'         => array( 'Icon 图标', 'select', array( 'gear', 'wrench', 'layers', 'chat', 'cog', 'draw', 'plug', 'box' ) ),
			'anchor'       => array( 'Anchor (URL #) 锚点', 'text' ),
			'handles'      => array( 'What we handle 常见问题 (one per line)', 'lines' ),
			'deliverables' => array( 'What you get 交付内容 (one per line)', 'lines' ),
		),
		'umhs_product'     => array(
			'anchor'   => array( 'Anchor (URL #) 锚点', 'text' ),
			'features' => array( 'Key items 产品要点 (one per line)', 'lines' ),
		),
		'umhs_application' => array(
			'anchor'  => array( 'Anchor (URL #) 锚点', 'text' ),
			'systems' => array( 'Typical systems 典型系统 (one per line)', 'lines' ),
			'related' => array( 'Related project 相关案例', 'project' ),
		),
	);
}

add_action( 'add_meta_boxes', function () {
	foreach ( umhs_core_fields() as $type => $fields ) {
		add_meta_box( 'umhs_fields', 'Details 详细信息', 'umhs_core_render_fields', $type, 'normal', 'high' );
	}
} );

function umhs_core_render_fields( $post ) {
	$fields = umhs_core_fields()[ $post->post_type ];
	wp_nonce_field( 'umhs_fields', 'umhs_fields_nonce' );
	echo '<p style="color:#646970">Short description (shown on cards) = <b>Excerpt 摘要</b>. Image = <b>Featured image 特色图片</b>. Order = <b>Page Attributes → Order 排序</b>.</p>';
	echo '<table class="form-table" role="presentation">';
	foreach ( $fields as $key => $f ) {
		$v  = get_post_meta( $post->ID, '_umhs_' . $key, true );
		$id = 'umhs_' . $key;
		echo '<tr><th><label for="' . esc_attr( $id ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		switch ( $f[1] ) {
			case 'lines':
				echo '<textarea class="large-text" rows="5" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">' . esc_textarea( $v ) . '</textarea>';
				break;
			case 'check':
				echo '<input type="checkbox" value="1" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" ' . checked( $v, '1', false ) . '>';
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">';
				foreach ( $f[2] as $o ) {
					echo '<option ' . selected( $v, $o, false ) . '>' . esc_html( $o ) . '</option>';
				}
				echo '</select>';
				break;
			case 'project':
				$args = array( 'post_type' => 'umhs_project', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' );
				if ( function_exists( 'pll_get_post_language' ) && pll_get_post_language( $post->ID ) ) {
					$args['lang'] = pll_get_post_language( $post->ID );
				}
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '"><option value="">—</option>';
				foreach ( get_posts( $args ) as $p ) {
					echo '<option value="' . (int) $p->ID . '" ' . selected( (int) $v, $p->ID, false ) . '>' . esc_html( $p->post_title ) . '</option>';
				}
				echo '</select>';
				break;
			default:
				echo '<input class="regular-text" type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $v ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action( 'save_post', function ( $post_id, $post ) {
	$all = umhs_core_fields();
	if ( empty( $all[ $post->post_type ] ) || ! isset( $_POST['umhs_fields_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( $_POST['umhs_fields_nonce'] ), 'umhs_fields' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	foreach ( $all[ $post->post_type ] as $key => $f ) {
		$raw = isset( $_POST[ 'umhs_' . $key ] ) ? wp_unslash( $_POST[ 'umhs_' . $key ] ) : '';
		$val = 'lines' === $f[1] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		if ( 'project' === $f[1] ) {
			$val = $val ? (string) absint( $val ) : '';
		}
		update_post_meta( $post_id, '_umhs_' . $key, $val );
	}
}, 10, 2 );

/** Helper used by the theme. */
function umhs_meta( $post_id, $key ) {
	return get_post_meta( $post_id, '_umhs_' . $key, true );
}
function umhs_meta_lines( $post_id, $key ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) umhs_meta( $post_id, $key ) ) ) ) );
}
