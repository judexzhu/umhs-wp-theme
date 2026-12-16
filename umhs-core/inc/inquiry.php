<?php
/**
 * Inquiry form: validates input, stores each inquiry as a private "Inquiry" entry in the admin,
 * saves uploads under a non-guessable folder, and emails the company inbox (needs SMTP on the host).
 */
defined( 'ABSPATH' ) || exit;

const UMHS_MAX_FILES = 5;
const UMHS_MAX_BYTES = 10485760; // 10 MB
const UMHS_EXTS      = array( 'jpg', 'jpeg', 'png', 'pdf', 'dwg', 'dxf' );

add_action( 'admin_post_nopriv_umhs_inquiry', 'umhs_core_handle_inquiry' );
add_action( 'admin_post_umhs_inquiry', 'umhs_core_handle_inquiry' );

function umhs_core_handle_inquiry() {
	$back = isset( $_POST['_back'] ) ? esc_url_raw( wp_unslash( $_POST['_back'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );
	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'inquiry', $code, $back ) . '#form' );
		exit;
	};

	if ( ! isset( $_POST['_umhs'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_umhs'] ), 'umhs_inquiry' ) ) {
		$fail( 'error' );
	}
	if ( ! empty( $_POST['website'] ) ) { // honeypot
		wp_safe_redirect( add_query_arg( 'inquiry', 'sent', $back ) . '#form' );
		exit;
	}

	$d = array(
		'type'    => ( isset( $_POST['type'] ) && 'quote' === $_POST['type'] ) ? 'quote' : 'consult',
		'name'    => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
		'company' => sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) ),
		'email'   => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'phone'   => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
		'desc'    => sanitize_textarea_field( wp_unslash( $_POST['desc'] ?? '' ) ),
		'lang'    => sanitize_key( $_POST['lang'] ?? '' ),
	);
	if ( '' === $d['name'] || ! is_email( $d['email'] ) || '' === $d['desc'] ) {
		$fail( 'error' );
	}

	// Files
	$saved = array();
	if ( ! empty( $_FILES['files']['name'] ) && is_array( $_FILES['files']['name'] ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		$dir_filter = function ( $dirs ) {
			$sub            = '/umhs-inquiries/' . gmdate( 'Y/m' );
			$dirs['path']   = $dirs['basedir'] . $sub;
			$dirs['url']    = $dirs['baseurl'] . $sub;
			$dirs['subdir'] = $sub;
			return $dirs;
		};
		$mimes = array( 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf', 'dwg' => 'application/acad', 'dxf' => 'application/dxf' );
		add_filter( 'upload_dir', $dir_filter );
		$n = min( count( $_FILES['files']['name'] ), UMHS_MAX_FILES );
		for ( $i = 0; $i < $n; $i++ ) {
			if ( UPLOAD_ERR_OK !== $_FILES['files']['error'][ $i ] ) {
				continue;
			}
			$name = sanitize_file_name( $_FILES['files']['name'][ $i ] );
			$ext  = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
			if ( ! in_array( $ext, UMHS_EXTS, true ) || $_FILES['files']['size'][ $i ] > UMHS_MAX_BYTES ) {
				continue;
			}
			$file = array(
				'name'     => wp_generate_password( 16, false ) . '-' . $name,
				'type'     => $_FILES['files']['type'][ $i ],
				'tmp_name' => $_FILES['files']['tmp_name'][ $i ],
				'error'    => 0,
				'size'     => $_FILES['files']['size'][ $i ],
			);
			// Images/PDF are content-checked by WordPress; CAD files are checked by extension only.
			$check = in_array( $ext, array( 'dwg', 'dxf' ), true ) ? false : true;
			$r     = wp_handle_upload( $file, array( 'test_form' => false, 'mimes' => $mimes, 'test_type' => $check ) );
			if ( empty( $r['error'] ) ) {
				$saved[] = array( 'name' => $name, 'url' => $r['url'], 'path' => $r['file'] );
			}
		}
		remove_filter( 'upload_dir', $dir_filter );
	}

	$label = 'quote' === $d['type'] ? 'Parts quote' : 'Equipment issue';
	$id    = wp_insert_post( array(
		'post_type'   => 'umhs_inquiry',
		'post_status' => 'private',
		'post_title'  => sprintf( '%s — %s', $label, $d['name'] . ( $d['company'] ? ' (' . $d['company'] . ')' : '' ) ),
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( $d as $k => $v ) {
			update_post_meta( $id, '_inq_' . $k, $v );
		}
		update_post_meta( $id, '_inq_files', $saved );
	}

	$to   = get_theme_mod( 'umhs_inquiry_to', get_option( 'admin_email' ) );
	$body = "Type: {$label}\nName: {$d['name']}\nCompany: {$d['company']}\nEmail: {$d['email']}\nPhone: {$d['phone']}\nLanguage: {$d['lang']}\n\n{$d['desc']}\n\nView in admin: " . admin_url( 'post.php?post=' . (int) $id . '&action=edit' );
	wp_mail( $to, '[Website inquiry] ' . $label . ' — ' . $d['name'], $body, array( 'Reply-To: ' . $d['name'] . ' <' . $d['email'] . '>' ), wp_list_pluck( $saved, 'path' ) );

	wp_safe_redirect( add_query_arg( 'inquiry', 'sent', $back ) . '#form' );
	exit;
}

/* ---------- admin list + detail view ---------- */
add_filter( 'manage_umhs_inquiry_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Inquiry', 'email' => 'Email', 'phone' => 'Phone', 'files' => 'Files', 'date' => 'Date' );
} );
add_action( 'manage_umhs_inquiry_posts_custom_column', function ( $col, $id ) {
	if ( 'email' === $col ) {
		echo esc_html( get_post_meta( $id, '_inq_email', true ) );
	} elseif ( 'phone' === $col ) {
		echo esc_html( get_post_meta( $id, '_inq_phone', true ) );
	} elseif ( 'files' === $col ) {
		echo (int) count( (array) get_post_meta( $id, '_inq_files', true ) );
	}
}, 10, 2 );

add_action( 'add_meta_boxes_umhs_inquiry', function () {
	add_meta_box( 'umhs_inq', 'Inquiry details 询价详情', function ( $post ) {
		$rows = array( 'type' => 'Type 类型', 'name' => 'Name 姓名', 'company' => 'Company 公司', 'email' => 'Email 邮箱', 'phone' => 'Phone 电话', 'lang' => 'Site language 语言', 'desc' => 'Description 需求描述' );
		echo '<table class="form-table">';
		foreach ( $rows as $k => $label ) {
			$v = get_post_meta( $post->ID, '_inq_' . $k, true );
			if ( 'email' === $k && $v ) {
				$v = '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
			} else {
				$v = nl2br( esc_html( $v ) );
			}
			echo '<tr><th>' . esc_html( $label ) . '</th><td>' . $v . '</td></tr>'; // phpcs:ignore
		}
		$files = (array) get_post_meta( $post->ID, '_inq_files', true );
		echo '<tr><th>Files 附件</th><td>';
		foreach ( array_filter( $files ) as $f ) {
			echo '<a href="' . esc_url( $f['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $f['name'] ) . '</a><br>';
		}
		echo $files ? '' : '—';
		echo '</td></tr></table>';
	}, 'umhs_inquiry', 'normal', 'high' );
	remove_meta_box( 'submitdiv', 'umhs_inquiry', 'side' );
} );
