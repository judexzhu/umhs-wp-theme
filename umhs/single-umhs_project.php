<?php
get_header();
the_post();
$id = get_the_ID();
umhs_page_hero( $id, array( umhs_url( 'projects' ), umhs_s( 'back_cases' ) ) );
$all = umhs_items( 'umhs_project' );
$ids = wp_list_pluck( $all, 'ID' );
$pos = array_search( $id, $ids, true );
$prv = false !== $pos && count( $all ) > 1 ? $all[ ( $pos - 1 + count( $all ) ) % count( $all ) ] : null;
$nxt = false !== $pos && count( $all ) > 1 ? $all[ ( $pos + 1 ) % count( $all ) ] : null;
?>
<section class="band"><div class="wrap">
	<div class="case">
		<div class="entry"><?php the_content(); ?><p class="sample"><?php umhs_e( 'sample_note' ); ?></p></div>
		<aside>
			<div class="specbox"><dl>
				<?php foreach ( array( 'vessel', 'system', 'scope', 'location' ) as $k ) : if ( ! umhs_meta( $id, $k ) ) { continue; } ?>
					<div><dt><?php umhs_e( $k ); ?></dt><dd><?php echo esc_html( umhs_meta( $id, $k ) ); ?></dd></div>
				<?php endforeach; ?>
			</dl></div>
			<?php if ( umhs_meta_lines( $id, 'deliverables' ) ) : ?>
				<div class="specbox pad"><h3><?php umhs_e( 'deliverables' ); ?></h3><?php echo umhs_ticks( umhs_meta_lines( $id, 'deliverables' ) ); ?></div>
			<?php endif; ?>
			<a class="btn btn-cu" href="<?php echo esc_url( umhs_url( 'contact', 'consult' ) ); ?>"><?php echo umhs_icon( 'chat' ); umhs_e( 'consult_btn' ); ?></a>
		</aside>
	</div>
	<?php if ( $prv && $nxt ) : ?>
		<div class="divider" style="margin:56px 0 28px"></div>
		<nav class="pn" aria-label="Projects">
			<a href="<?php echo esc_url( get_permalink( $prv ) ); ?>"><small><?php umhs_e( 'prev' ); ?></small><?php echo esc_html( $prv->post_title ); ?></a>
			<a href="<?php echo esc_url( get_permalink( $nxt ) ); ?>" style="text-align:right"><small><?php umhs_e( 'next' ); ?></small><?php echo esc_html( $nxt->post_title ); ?></a>
		</nav>
	<?php endif; ?>
</div></section>
<?php
get_footer();
