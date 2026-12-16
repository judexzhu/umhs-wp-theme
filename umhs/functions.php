<?php
/**
 * UMHS theme. Content types live in the "UMHS Core" plugin; languages are handled by Polylang.
 * Section copy (headings, intros, form labels) is editable in Languages → Translations (group "UMHS").
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_post_type_support( 'page', 'excerpt' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'umhs-fonts', 'https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Semi+Condensed:wght@600;700&display=swap', array(), null );
	wp_enqueue_style( 'umhs', get_stylesheet_uri(), array(), $v );
	wp_enqueue_script( 'umhs', get_template_directory_uri() . '/assets/site.js', array(), $v, array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

/* ---------- strings ---------- */
function umhs_strings() {
	static $s = null;
	if ( null === $s ) {
		$s = json_decode( file_get_contents( __DIR__ . '/strings.json' ), true );
	}
	return $s;
}
add_action( 'init', function () {
	if ( function_exists( 'pll_register_string' ) ) {
		foreach ( umhs_strings() as $key => $t ) {
			if ( substr( $key, -5 ) === '_icon' ) {
				continue;
			}
			pll_register_string( $key, $t['en'], 'UMHS', strpos( $t['en'], "\n" ) !== false || strlen( $t['en'] ) > 90 );
		}
	}
} );
function umhs_lang() {
	$l = function_exists( 'pll_current_language' ) ? pll_current_language() : '';
	return $l ? $l : 'en';
}
/** Translated string: Polylang translation if set, otherwise the built-in EN/ZH copy. */
function umhs_s( $key ) {
	$all = umhs_strings();
	if ( empty( $all[ $key ] ) ) {
		return $key;
	}
	$en   = $all[ $key ]['en'];
	$lang = umhs_lang();
	$t    = function_exists( 'pll__' ) ? pll__( $en ) : $en;
	if ( 'zh' === $lang ) {
		return $t !== $en ? $t : $all[ $key ]['zh'];
	}
	return $t;
}
function umhs_e( $key ) {
	echo esc_html( umhs_s( $key ) );
}
function umhs_lines_s( $key ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", umhs_s( $key ) ) ) ) );
}
if ( ! function_exists( 'umhs_meta' ) ) { // plugin inactive fallback
	function umhs_meta( $id, $k ) {
		return get_post_meta( $id, '_umhs_' . $k, true );
	}
	function umhs_meta_lines( $id, $k ) {
		return array_values( array_filter( array_map( 'trim', explode( "\n", (string) umhs_meta( $id, $k ) ) ) ) );
	}
}

/* ---------- pages & links ---------- */
function umhs_page_id( $key ) {
	$ids = (array) get_option( 'umhs_page_ids', array() );
	if ( empty( $ids[ $key ] ) ) {
		return 0;
	}
	$id = (int) $ids[ $key ];
	if ( function_exists( 'pll_get_post' ) ) {
		$t = pll_get_post( $id, umhs_lang() );
		$id = $t ? $t : $id;
	}
	return $id;
}
function umhs_url( $key, $hash = '' ) {
	if ( 'home' === $key ) {
		$u = function_exists( 'pll_home_url' ) ? pll_home_url( umhs_lang() ) : home_url( '/' );
	} else {
		$id = umhs_page_id( $key );
		$u  = $id ? get_permalink( $id ) : home_url( '/' );
	}
	return $u . ( $hash ? '#' . $hash : '' );
}
function umhs_nav() {
	return array( 'home', 'services', 'equipment', 'applications', 'projects', 'about', 'contact' );
}
function umhs_current_key() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_singular( 'umhs_project' ) ) {
		return 'projects';
	}
	foreach ( umhs_nav() as $k ) {
		if ( is_page() && umhs_page_id( $k ) === get_queried_object_id() ) {
			return $k;
		}
	}
	return '';
}

/** Posts of a content type in the current language, in admin "Order". */
function umhs_items( $type, $n = -1 ) {
	$args = array( 'post_type' => $type, 'numberposts' => $n, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
	if ( function_exists( 'pll_current_language' ) ) {
		$args['lang'] = umhs_lang();
	}
	return get_posts( $args );
}

function umhs_img( $post_id, $alt = '', $attr = array() ) {
	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, 'large', $attr + array( 'alt' => $alt, 'loading' => 'lazy' ) );
	}
	return '<span class="noimg" aria-hidden="true"></span>';
}
function umhs_bg_img( $post_id ) { // full-bleed hero images
	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, 'full', array( 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'class' => 'bg' ) );
	}
	return '';
}

function umhs_icon( $n, $class = '' ) {
	$i = array(
		'chat'   => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9.5h8M8 12.5h5"/>',
		'box'    => '<path d="M12 3 3.5 7.5v9L12 21l8.5-4.5v-9z"/><path d="M3.5 7.5 12 12l8.5-4.5M12 12v9"/>',
		'gear'   => '<circle cx="12" cy="12" r="3.2"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M5.3 18.7l2.1-2.1M16.6 7.4l2.1-2.1"/>',
		'wrench' => '<path d="M14.5 6.5a4 4 0 0 0 5 5L12 19a2.1 2.1 0 0 1-3-3l7.5-7.5"/><path d="M14.5 6.5 17 4a4 4 0 0 1 3 3l-2.5 2.5"/>',
		'layers' => '<path d="M12 3 2.5 8 12 13l9.5-5z"/><path d="m2.5 12 9.5 5 9.5-5M2.5 16l9.5 5 9.5-5"/>',
		'phone'  => '<path d="M5 3.5h3.5l1.5 4-2 1.5a11 11 0 0 0 7 7l1.5-2 4 1.5V19a1.5 1.5 0 0 1-1.5 1.5A16.5 16.5 0 0 1 3.5 5 1.5 1.5 0 0 1 5 3.5z"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="m3.5 6 8.5 7 8.5-7"/>',
		'pin'    => '<path d="M12 21s-6.5-6.2-6.5-11a6.5 6.5 0 0 1 13 0c0 4.8-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'clock'  => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'upload' => '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 15v4.5h16V15"/>',
		'check'  => '<circle cx="12" cy="12" r="9"/><path d="m7.5 12.3 3 3 6-6.3"/>',
		'menu'   => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'search' => '<circle cx="10.5" cy="10.5" r="6"/><path d="m15 15 5.5 5.5"/>',
		'doc'    => '<path d="M6 3h8.5L19 7.5V21H6z"/><path d="M14 3v5h5M9 12.5h7M9 16h5"/>',
		'draw'   => '<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M6.5 15.5h4v-4h-4zM10.5 13.5h3V8h4M17.5 8v7.5"/>',
		'cyl'    => '<rect x="3" y="8.5" width="11" height="7" rx="1"/><path d="M14 12h6M20 10v4M6 8.5V6.5M11 8.5V6.5"/>',
		'plug'   => '<path d="M9 3v5M15 3v5M6.5 8h11v3a5.5 5.5 0 0 1-11 0zM12 16.5V21"/>',
		'cog'    => '<path d="M12 8.5a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7z"/><path d="M10.5 3h3l.5 2.5 2 1 2.3-1.3 2.1 2.1-1.3 2.3 1 2 2.5.5v3l-2.5.5-1 2 1.3 2.3-2.1 2.1-2.3-1.3-2 1-.5 2.5h-3l-.5-2.5-2-1-2.3 1.3-2.1-2.1 1.3-2.3-1-2L3 13.5v-3l2.5-.5 1-2-1.3-2.3 2.1-2.1 2.3 1.3 2-1z"/>',
	);
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $i[ $n ] ?? $i['gear'] ) . '</svg>';
}

function umhs_ticks( $items ) {
	if ( ! $items ) {
		return '';
	}
	return '<ul class="ticks">' . implode( '', array_map( function ( $i ) {
		return '<li>' . esc_html( $i ) . '</li>';
	}, $items ) ) . '</ul>';
}

function umhs_phone() {
	return get_theme_mod( 'umhs_phone', '+1 (XXX) XXX-XXXX' );
}
function umhs_email() {
	return get_theme_mod( 'umhs_email', get_option( 'admin_email' ) );
}
function umhs_tel() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', umhs_phone() );
}

/* ---------- reusable blocks ---------- */
function umhs_page_hero( $post_id, $crumb = null, $extra = '' ) {
	$title = get_the_title( $post_id );
	$intro = get_post_field( 'post_excerpt', $post_id );
	echo '<section class="page-hero">' . umhs_bg_img( $post_id ) . '<div class="wrap"><div class="crumb"><a href="' . esc_url( umhs_url( 'home' ) ) . '">' . esc_html( umhs_s( 'home' ) ) . '</a>';
	if ( $crumb ) {
		echo ' / <a href="' . esc_url( $crumb[0] ) . '">' . esc_html( $crumb[1] ) . '</a>';
	}
	echo '</div><h1>' . esc_html( $title ) . '</h1>' . ( $intro ? '<p>' . esc_html( $intro ) . '</p>' : '' ) . $extra . '</div></section>'; // phpcs:ignore
}

function umhs_cta_band() {
	?>
	<section class="band navy"><div class="wrap cband">
		<div><h2><?php umhs_e( 'home_c_h' ); ?></h2><p class="lead"><?php umhs_e( 'home_c_p' ); ?></p>
			<div class="cinfo"><a href="<?php echo esc_attr( umhs_tel() ); ?>"><?php echo umhs_icon( 'phone' ) . esc_html( umhs_phone() ); ?></a><a href="mailto:<?php echo esc_attr( umhs_email() ); ?>"><?php echo umhs_icon( 'mail' ) . esc_html( umhs_email() ); ?></a></div></div>
		<div class="cbox"><h3><?php umhs_e( 'home_c_a' ); ?></h3><p><?php umhs_e( 'home_c_a_p' ); ?></p><a class="btn btn-line" href="<?php echo esc_url( umhs_url( 'contact', 'consult' ) ); ?>"><?php echo umhs_icon( 'chat' ); umhs_e( 'consult_btn' ); ?></a>
			<h3 style="margin-top:10px"><?php umhs_e( 'home_c_b' ); ?></h3><p><?php umhs_e( 'home_c_b_p' ); ?></p><a class="btn btn-cu" href="<?php echo esc_url( umhs_url( 'contact', 'quote' ) ); ?>"><?php echo umhs_icon( 'box' ); umhs_e( 'quote_btn' ); ?></a></div>
	</div></section>
	<?php
}

function umhs_project_card( $p ) {
	?>
	<a class="card" href="<?php echo esc_url( get_permalink( $p ) ); ?>"><div class="ph"><?php echo umhs_img( $p->ID, $p->post_title ); ?></div>
		<div class="bd"><div class="spec"><span><?php echo esc_html( umhs_meta( $p->ID, 'vessel' ) ); ?></span><span><?php echo esc_html( umhs_meta( $p->ID, 'system' ) ); ?></span></div>
		<h3><?php echo esc_html( $p->post_title ); ?></h3><p><?php echo esc_html( $p->post_excerpt ); ?></p><span class="go"><?php umhs_e( 'view_case' ); ?></span></div></a>
	<?php
}

/* ---------- settings (Appearance → Customize → UMHS contact) ---------- */
add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'umhs', array( 'title' => 'UMHS contact 联系方式', 'priority' => 30 ) );
	foreach ( array(
		'umhs_phone'      => 'Phone 电话',
		'umhs_email'      => 'Public email 公开邮箱',
		'umhs_inquiry_to' => 'Send inquiries to 询价接收邮箱',
	) as $k => $label ) {
		$c->add_setting( $k, array( 'sanitize_callback' => 'umhs_phone' === $k ? 'sanitize_text_field' : 'sanitize_email' ) );
		$c->add_control( $k, array( 'label' => $label, 'section' => 'umhs' ) );
	}
} );

/* ---------- basic SEO when no SEO plugin is active ---------- */
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$id   = get_queried_object_id();
	$desc = $id ? get_post_field( 'post_excerpt', $id ) : get_bloginfo( 'description' );
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
	}
	if ( is_front_page() ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'UMHS - U.S. Marine Hydraulic Solutions', 'url' => home_url( '/' ), 'email' => umhs_email(), 'telephone' => umhs_phone() ) ) . "</script>\n";
	}
}, 2 );

/* Front-page <title>: "UMHS | headline" */
add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		$parts = array( 'title' => get_bloginfo( 'name' ), 'tagline' => umhs_s( 'home_title' ) );
	}
	return $parts;
} );
