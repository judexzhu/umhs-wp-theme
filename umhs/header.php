<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/logo-mark.svg' ); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="util"><div class="wrap">
	<a href="<?php echo esc_attr( umhs_tel() ); ?>"><span><?php echo umhs_icon( 'phone' ) . esc_html( umhs_phone() ); ?></span></a>
	<a href="mailto:<?php echo esc_attr( umhs_email() ); ?>"><span><?php echo umhs_icon( 'mail' ) . esc_html( umhs_email() ); ?></span></a>
</div></div>
<header class="hdr"><div class="wrap">
	<a class="logo" href="<?php echo esc_url( umhs_url( 'home' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.svg' ); ?>" alt="UMHS U.S. Marine Hydraulic Solutions" width="262" height="48"></a>
	<nav class="nav" id="nav" aria-label="Main">
		<?php
		$cur = umhs_current_key();
		foreach ( umhs_nav() as $k ) {
			$key = 'home' === $k ? 'nav_index' : 'nav_' . $k;
			printf( '<a href="%s"%s>%s</a>', esc_url( umhs_url( $k ) ), $cur === $k ? ' aria-current="page"' : '', esc_html( umhs_s( $key ) ) );
		}
		?>
	</nav>
	<div class="hdr-act">
		<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
			<div class="lang" role="group" aria-label="Language">
				<?php
				$langs = pll_the_languages( array( 'raw' => 1, 'hide_if_no_translation' => 0, 'hide_if_empty' => 0 ) );
				foreach ( array( 'zh', 'en' ) as $slug ) {
					if ( empty( $langs[ $slug ] ) ) {
						continue;
					}
					$l = $langs[ $slug ];
					printf( '<a href="%s" hreflang="%s"%s>%s</a>', esc_url( $l['url'] ), esc_attr( $l['locale'] ?? $slug ), $l['current_lang'] ? ' aria-current="true"' : '', 'zh' === $slug ? '中' : 'EN' );
				}
				?>
			</div>
		<?php endif; ?>
		<a class="btn btn-cu" href="<?php echo esc_url( umhs_url( 'contact', 'quote' ) ); ?>"><?php umhs_e( 'quote' ); ?></a>
		<button class="burger" aria-controls="nav" aria-expanded="false" aria-label="<?php echo esc_attr( umhs_s( 'menu' ) ); ?>"><?php echo umhs_icon( 'menu' ); ?></button>
	</div>
</div></header>
<main id="main">
