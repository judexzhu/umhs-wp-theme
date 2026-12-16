<?php
/* Template Name: Applications 应用领域 */
get_header();
$items = umhs_items( 'umhs_application' );
$sub   = '<div class="subnav">';
foreach ( $items as $s ) {
	$sub .= '<a href="#' . esc_attr( umhs_meta( $s->ID, 'anchor' ) ) . '">' . esc_html( $s->post_title ) . '</a>';
}
umhs_page_hero( get_queried_object_id(), null, $sub . '</div>' );
?>
<section class="band"><div class="wrap">
	<?php foreach ( $items as $i => $a ) : $rel = (int) umhs_meta( $a->ID, 'related' ); ?>
		<?php if ( $i ) : ?><div class="divider"></div><?php endif; ?>
		<div class="split<?php echo $i % 2 ? ' rev' : ''; ?>" id="<?php echo esc_attr( umhs_meta( $a->ID, 'anchor' ) ); ?>">
			<div class="ph"><?php echo umhs_img( $a->ID, $a->post_title ); ?></div>
			<div><h2><?php echo esc_html( $a->post_title ); ?></h2><p><?php echo esc_html( $a->post_excerpt ); ?></p>
				<div class="cols2"><div><h4><?php umhs_e( 'typical' ); ?></h4><?php echo umhs_ticks( umhs_meta_lines( $a->ID, 'systems' ) ); ?></div>
				<?php if ( $rel && get_post_status( $rel ) === 'publish' ) : ?>
					<div><h4><?php umhs_e( 'related' ); ?></h4><p style="margin-top:12px"><a class="more" href="<?php echo esc_url( get_permalink( $rel ) ); ?>"><?php echo esc_html( get_the_title( $rel ) ); ?></a></p></div>
				<?php endif; ?></div>
			</div>
		</div>
	<?php endforeach; ?>
</div></section>
<?php
umhs_cta_band();
get_footer();
