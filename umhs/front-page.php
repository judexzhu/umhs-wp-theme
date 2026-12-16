<?php
get_header();
$front = get_queried_object_id();
?>
<section class="hero"><?php echo umhs_bg_img( $front ); ?><div class="wrap"><div class="hero-txt">
	<h1><?php umhs_e( 'home_title' ); ?></h1>
	<p class="lead"><?php umhs_e( 'home_lead' ); ?></p>
	<div class="cta-row">
		<a class="btn btn-cu" href="<?php echo esc_url( umhs_url( 'contact', 'consult' ) ); ?>"><?php echo umhs_icon( 'chat' ); umhs_e( 'consult_btn' ); ?></a>
		<a class="btn btn-line" href="<?php echo esc_url( umhs_url( 'contact', 'quote' ) ); ?>"><?php echo umhs_icon( 'box' ); umhs_e( 'quote_btn' ); ?></a>
	</div>
</div></div></section>

<section class="band"><div class="wrap">
	<div class="sh"><div><h2><?php umhs_e( 'home_svc_h' ); ?></h2><p><?php umhs_e( 'home_svc_p' ); ?></p></div></div>
	<div class="grid3">
		<?php
		foreach ( umhs_items( 'umhs_service' ) as $s ) :
			if ( '1' !== umhs_meta( $s->ID, 'home' ) ) {
				continue;
			}
			$t = umhs_meta( $s->ID, 'card_title' ) ? umhs_meta( $s->ID, 'card_title' ) : $s->post_title;
			?>
			<a class="card" href="<?php echo esc_url( umhs_url( 'services', umhs_meta( $s->ID, 'anchor' ) ) ); ?>"><div class="ph"><?php echo umhs_img( $s->ID, $t ); ?></div>
				<div class="bd"><div class="ttl"><?php echo umhs_icon( umhs_meta( $s->ID, 'icon' ), 'ico' ); ?><h3><?php echo esc_html( $t ); ?></h3></div><p><?php echo esc_html( $s->post_excerpt ); ?></p><span class="go"><?php umhs_e( 'learn' ); ?></span></div></a>
		<?php endforeach; ?>
		<a class="card" href="<?php echo esc_url( umhs_url( 'equipment' ) ); ?>"><div class="ph"><?php echo umhs_img( umhs_page_id( 'equipment' ), umhs_s( 'supply_t' ) ); ?></div>
			<div class="bd"><div class="ttl"><?php echo umhs_icon( 'layers', 'ico' ); ?><h3><?php umhs_e( 'supply_t' ); ?></h3></div><p><?php umhs_e( 'supply_p' ); ?></p><span class="go"><?php umhs_e( 'learn' ); ?></span></div></a>
	</div>
</div></section>

<section class="band white"><div class="wrap">
	<div class="sh"><div><h2><?php umhs_e( 'home_proj_h' ); ?></h2><p><?php umhs_e( 'home_proj_p' ); ?></p></div><a class="more" href="<?php echo esc_url( umhs_url( 'projects' ) ); ?>"><?php umhs_e( 'more_cases' ); ?></a></div>
	<div class="proj"><?php foreach ( umhs_items( 'umhs_project', 5 ) as $p ) { umhs_project_card( $p ); } ?></div>
	<p class="sample"><?php umhs_e( 'sample_note' ); ?></p>
</div></section>

<section class="band"><div class="wrap cap">
	<div class="ph"><?php echo umhs_img( umhs_page_id( 'about' ), umhs_s( 'home_cap_h' ) ); ?></div>
	<div><div class="sh" style="margin-bottom:20px"><div><h2><?php umhs_e( 'home_cap_h' ); ?></h2><p><?php umhs_e( 'home_cap_p' ); ?></p></div></div>
		<ul class="caplist">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<li><?php echo umhs_icon( umhs_strings()[ "cap{$i}_icon" ]['en'], 'ico' ); ?><div><h3><?php umhs_e( "cap{$i}_t" ); ?></h3><p><?php umhs_e( "cap{$i}_p" ); ?></p></div></li>
			<?php endfor; ?>
		</ul>
		<p style="margin-top:22px"><a class="more" href="<?php echo esc_url( umhs_url( 'about' ) ); ?>"><?php umhs_e( 'learn' ); ?></a></p>
	</div>
</div></section>

<section class="band white"><div class="wrap">
	<div class="sh center"><div><h2><?php umhs_e( 'home_how_h' ); ?></h2><p><?php umhs_e( 'home_how_p' ); ?></p></div></div>
	<ol class="steps">
		<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
			<li><div class="ic"><?php echo umhs_icon( umhs_strings()[ "step{$i}_icon" ]['en'] ); ?></div><h3><?php umhs_e( "step{$i}_t" ); ?></h3><p><?php umhs_e( "step{$i}_p" ); ?></p></li>
		<?php endfor; ?>
	</ol>
</div></section>

<?php
umhs_cta_band();
get_footer();
