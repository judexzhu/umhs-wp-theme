<?php
/**
 * One-time demo setup: Polylang languages (EN default, ZH under /zh/), pages, content and placeholder images.
 * Run from WP-CLI (`wp eval 'umhs_core_install_demo();'`) or a Playground blueprint runPHP step.
 */
defined( 'ABSPATH' ) || exit;

function umhs_core_install_demo( $force = false ) {
	if ( get_option( 'umhs_demo_installed' ) && ! $force ) {
		return 'already installed';
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/post.php';
	wp_set_current_user( 1 );

	// Pretty permalinks must be on before Polylang builds its language URLs (set it before this request when possible).
	update_option( 'permalink_structure', '/%postname%/' );
	$data  = array();
	foreach ( glob( UMHS_CORE_DIR . '/demo/data/*.json' ) as $f ) { // site, pages, services, products, applications, projects
		$data[ basename( $f, '.json' ) ] = json_decode( file_get_contents( $f ), true );
	}
	$langs = umhs_core_setup_polylang();
	$pll   = function_exists( 'pll_set_post_language' ) && $langs;
	$codes = $pll ? array( 'en', 'zh' ) : array( 'en' );

	update_option( 'blogname', $data['site']['title'] );
	update_option( 'blogdescription', $data['site']['tagline'] );
	update_option( 'permalink_structure', '/%postname%/' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'pll_dismissed_notices', array_unique( array_merge( (array) get_option( 'pll_dismissed_notices', array() ), array( 'wizard' ) ) ) );
	set_theme_mod( 'umhs_phone', $data['site']['phone'] );
	set_theme_mod( 'umhs_email', $data['site']['email'] );
	set_theme_mod( 'umhs_inquiry_to', get_option( 'admin_email' ) );

	foreach ( array( 1, 2, 3 ) as $old ) { // Hello world, Sample page, Privacy draft
		if ( get_post( $old ) ) {
			wp_delete_post( $old, true );
		}
	}

	$img = umhs_core_import_images();

	$make = function ( $type, $item, $lang, $extra = array() ) use ( $img ) {
		$swap = function ( $s ) use ( $img ) {
			return preg_replace_callback( '/\{\{(id|url):([a-z0-9-]+)\}\}/', function ( $m ) use ( $img ) {
				if ( empty( $img[ $m[2] ] ) ) {
					return '';
				}
				return 'id' === $m[1] ? (string) $img[ $m[2] ]['id'] : $img[ $m[2] ]['url'];
			}, $s );
		};
		$slug = isset( $item['slug'] ) ? $item['slug'][ $lang ] : $item['key'] . ( 'zh' === $lang ? '-zh' : '' );
		$id   = wp_insert_post( wp_slash( array(
			'post_type'    => $type,
			'post_status'  => 'publish',
			'post_title'   => $item['title'][ $lang ],
			'post_name'    => $slug,
			'post_excerpt' => $item['excerpt'][ $lang ] ?? '',
			'post_content' => $swap( $item['content'][ $lang ] ?? '' ),
			'menu_order'   => $item['order'] ?? 0,
		) ) );
		if ( is_wp_error( $id ) ) {
			return 0;
		}
		if ( ! empty( $item['img'] ) && ! empty( $img[ $item['img'] ] ) ) {
			set_post_thumbnail( $id, $img[ $item['img'] ]['id'] );
		}
		foreach ( ( $item['meta'] ?? array() ) as $k => $v ) {
			update_post_meta( $id, '_umhs_' . $k, $v[ $lang ] );
		}
		foreach ( $extra as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		if ( function_exists( 'pll_set_post_language' ) ) {
			pll_set_post_language( $id, $lang );
		}
		return $id;
	};
	$link = function ( $ids ) use ( $pll ) {
		if ( $pll && count( $ids ) > 1 ) {
			pll_save_post_translations( $ids );
		}
	};

	$ids = array();
	foreach ( array( 'projects' => 'umhs_project', 'services' => 'umhs_service', 'products' => 'umhs_product', 'applications' => 'umhs_application', 'pages' => 'page' ) as $group => $type ) {
		foreach ( $data[ $group ] as $item ) {
			$set = array();
			foreach ( $codes as $lang ) {
				$extra = 'page' === $type && $item['template'] ? array( '_wp_page_template' => $item['template'] ) : array();
				$set[ $lang ] = $make( $type, $item, $lang, $extra );
			}
			$link( $set );
			$ids[ $group ][ $item['key'] ] = $set;
		}
	}

	// Applications point to the project in the same language.
	foreach ( $ids['applications'] as $key => $set ) {
		foreach ( $set as $lang => $id ) {
			$rel = umhs_meta( $id, 'related' );
			if ( $rel && isset( $ids['projects'][ $rel ][ $lang ] ) ) {
				update_post_meta( $id, '_umhs_related', (string) $ids['projects'][ $rel ][ $lang ] );
			}
		}
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['pages']['home']['en'] );
	update_option( 'wp_page_for_privacy_policy', $ids['pages']['privacy']['en'] );
	update_option( 'umhs_page_ids', array_map( function ( $s ) { return $s['en']; }, $ids['pages'] ) );
	delete_option( 'rewrite_rules' );
	umhs_core_pll_clean();
	update_option( 'umhs_pll_refresh', 1 ); // rebuild Polylang URLs once more on the next request
	update_option( 'umhs_demo_installed', time() );
	return $ids;
}

/** Adds English (default, no URL prefix) and Chinese (/zh/). Returns true when Polylang is ready. */
function umhs_core_setup_polylang() {
	if ( ! function_exists( 'PLL' ) || ! PLL() || empty( PLL()->model ) ) {
		return false;
	}
	$model = PLL()->model;
	$have  = wp_list_pluck( $model->get_languages_list(), 'slug' );
	$want  = array(
		array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => false, 'term_group' => 0, 'flag' => 'us', 'no_default_cat' => true ),
		array( 'name' => '中文', 'slug' => 'zh', 'locale' => 'zh_CN', 'rtl' => false, 'term_group' => 1, 'flag' => 'cn', 'no_default_cat' => true ),
	);
	foreach ( $want as $args ) {
		if ( in_array( $args['slug'], $have, true ) ) {
			continue;
		}
		if ( isset( $model->languages ) && is_object( $model->languages ) && method_exists( $model->languages, 'add' ) ) {
			$model->languages->add( $args );
		} elseif ( method_exists( $model, 'add_language' ) ) {
			$model->add_language( $args );
		}
		umhs_core_pll_clean();
	}

	$set = array( 'default_lang' => 'en', 'hide_default' => true, 'force_lang' => 1, 'rewrite' => true, 'browser' => false, 'media_support' => false, 'redirect_lang' => true );
	$opts = PLL()->options;
	if ( is_object( $opts ) && method_exists( $opts, 'set' ) ) {
		foreach ( $set as $k => $v ) {
			$opts->set( $k, $v );
		}
		if ( method_exists( $opts, 'save' ) ) {
			$opts->save();
		}
	} else {
		$o = get_option( 'polylang', array() );
		update_option( 'polylang', array_merge( (array) $o, $set ) );
	}
	$slugs = wp_list_pluck( $model->get_languages_list(), 'slug' );
	return in_array( 'en', $slugs, true ) && in_array( 'zh', $slugs, true );
}

/** Imports demo/img/*.svg as media (placeholders; replace with real photos in Media Library). */
function umhs_core_import_images() {
	$map  = array();
	$mime = function ( $m ) {
		$m['svg'] = 'image/svg+xml';
		return $m;
	};
	add_filter( 'upload_mimes', $mime );
	foreach ( glob( UMHS_CORE_DIR . '/demo/img/*.svg' ) as $file ) {
		$name = basename( $file, '.svg' );
		$svg  = file_get_contents( $file );
		$up   = wp_upload_bits( 'umhs-' . $name . '.svg', null, $svg );
		if ( ! empty( $up['error'] ) ) {
			continue;
		}
		$id = wp_insert_attachment( array(
			'post_mime_type' => 'image/svg+xml',
			'post_title'     => 'Placeholder – ' . $name,
			'post_status'    => 'inherit',
		), $up['file'] );
		$w = 1200;
		$h = 800;
		if ( preg_match( '/viewBox="0 0 (\d+) (\d+)"/', $svg, $vb ) ) {
			$w = (int) $vb[1];
			$h = (int) $vb[2];
		}
		wp_update_attachment_metadata( $id, array( 'width' => $w, 'height' => $h, 'file' => _wp_relative_upload_path( $up['file'] ), 'sizes' => array() ) );
		update_post_meta( $id, '_wp_attachment_image_alt', '' );
		$map[ $name ] = array( 'id' => $id, 'url' => $up['url'] );
	}
	remove_filter( 'upload_mimes', $mime );
	return $map;
}

/** Polylang caches each language's front page; refresh it after changing languages or the front page. */
function umhs_core_pll_clean() {
	if ( ! function_exists( 'PLL' ) || empty( PLL()->model ) ) {
		return;
	}
	$model = PLL()->model;
	if ( isset( $model->languages ) && is_object( $model->languages ) && method_exists( $model->languages, 'clean_cache' ) ) {
		$model->languages->clean_cache();
	} elseif ( method_exists( $model, 'clean_languages_cache' ) ) {
		$model->clean_languages_cache();
	}
	delete_transient( 'pll_languages_list' );
}

add_action( 'init', function () {
	if ( get_option( 'umhs_pll_refresh' ) ) {
		delete_option( 'umhs_pll_refresh' );
		umhs_core_pll_clean();
	}
}, 1 );

/* Tools → UMHS setup: one-click install of languages, pages and sample content on a fresh site. */
add_action( 'admin_menu', function () {
	add_management_page( 'UMHS setup', 'UMHS setup', 'manage_options', 'umhs-setup', function () {
		$done = get_option( 'umhs_demo_installed' );
		echo '<div class="wrap"><h1>UMHS setup 网站初始化</h1>';
		if ( isset( $_GET['done'] ) ) { // phpcs:ignore
			echo '<div class="notice notice-success"><p>Done. 已完成。</p></div>';
		}
		echo '<p>Creates English + Chinese languages (Polylang), all pages, sample services, equipment, applications, projects and placeholder images. Run once on a fresh site.</p>';
		echo '<p>创建中英文语言、所有页面、示例服务/设备/应用领域/案例和占位图片。仅在新站点运行一次。</p>';
		if ( ! function_exists( 'PLL' ) ) {
			echo '<p><b>Install and activate Polylang first. 请先安装并启用 Polylang 插件。</b></p>';
		} elseif ( $done ) {
			echo '<p><b>Already set up on ' . esc_html( wp_date( 'Y-m-d H:i', (int) $done ) ) . '. 已初始化。</b></p>';
		} else {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="umhs_setup">';
			wp_nonce_field( 'umhs_setup' );
			submit_button( 'Run setup 开始初始化' );
			echo '</form>';
		}
		echo '</div>';
	} );
} );
add_action( 'admin_post_umhs_setup', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'umhs_setup' ) ) {
		wp_die( 'Not allowed' );
	}
	umhs_core_install_demo();
	wp_safe_redirect( admin_url( 'tools.php?page=umhs-setup&done=1' ) );
	exit;
} );
