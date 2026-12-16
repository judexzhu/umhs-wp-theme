<?php
/* Template Name: Services 工程服务 */
get_header();
$page  = get_queried_object_id();
$items = umhs_items( 'umhs_service' );
$sub   = '<div class="subnav">';
foreach ( $items as $s ) {
	$sub .= '<a href="#' . esc_attr( umhs_meta( $s->ID, 'anchor' ) ) . '">' . esc_html( $s->post_title ) . '</a>';
}
$sub .= '<a href="' . esc_url( umhs_url( 'equipment' ) ) . '">' . esc_html( umhs_s( 'supply_t' ) ) . '</a></div>';
umhs_page_hero( $page, null, $sub );
?>
<section class="band"><div class="wrap">
	<?php foreach ( $items as $i => $s ) : ?>
		<?php if ( $i ) : ?><div class="divider"></div><?php endif; ?>
		<div class="split<?php echo $i % 2 ? ' rev' : ''; ?>" id="<?php echo esc_attr( umhs_meta( $s->ID, 'anchor' ) ); ?>">
			<div class="ph"><?php echo umhs_img( $s->ID, $s->post_title ); ?></div>
			<div><h2><?php echo esc_html( $s->post_title ); ?></h2><div class="entry"><?php echo apply_filters( 'the_content', $s->post_content ); // phpcs:ignore ?></div>
				<div class="cols2"><div><h4><?php umhs_e( 'we_handle' ); ?></h4><?php echo umhs_ticks( umhs_meta_lines( $s->ID, 'handles' ) ); ?></div>
				<div><h4><?php umhs_e( 'deliver' ); ?></h4><?php echo umhs_ticks( umhs_meta_lines( $s->ID, 'deliverables' ) ); ?></div></div>
				<p style="margin-top:26px"><a class="btn btn-dark" href="<?php echo esc_url( umhs_url( 'contact', 'consult' ) ); ?>"><?php umhs_e( 'consult_btn' ); ?></a></p>
			</div>
		</div>
	<?php endforeach; ?>
</div></section>
<?php
umhs_cta_band();
get_footer();
