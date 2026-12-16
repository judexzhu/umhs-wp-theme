<?php
/* Template Name: Equipment & Parts 设备与零件 */
get_header();
$items = umhs_items( 'umhs_product' );
$sub   = '<div class="subnav">';
foreach ( $items as $s ) {
	$sub .= '<a href="#' . esc_attr( umhs_meta( $s->ID, 'anchor' ) ) . '">' . esc_html( $s->post_title ) . '</a>';
}
umhs_page_hero( get_queried_object_id(), null, $sub . '</div>' );
?>
<section class="band"><div class="wrap">
	<div class="grid3">
		<?php foreach ( $items as $it ) : ?>
			<article class="card" id="<?php echo esc_attr( umhs_meta( $it->ID, 'anchor' ) ); ?>"><div class="ph"><?php echo umhs_img( $it->ID, $it->post_title ); ?></div>
				<div class="bd"><h3><?php echo esc_html( $it->post_title ); ?></h3><p><?php echo esc_html( $it->post_excerpt ); ?></p>
					<ul class="plist"><?php foreach ( umhs_meta_lines( $it->ID, 'features' ) as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?></ul>
					<a class="go" href="<?php echo esc_url( umhs_url( 'contact', 'quote' ) ); ?>"><?php umhs_e( 'ask_quote' ); ?></a></div></article>
		<?php endforeach; ?>
	</div>
	<div class="split note"><div><h2><?php umhs_e( 'eq_note_h' ); ?></h2><p><?php umhs_e( 'eq_note_p' ); ?></p></div>
		<p><a class="btn btn-cu" href="<?php echo esc_url( umhs_url( 'contact', 'quote' ) ); ?>"><?php echo umhs_icon( 'upload' ); umhs_e( 'quote_btn' ); ?></a></p></div>
</div></section>
<?php
get_footer();
