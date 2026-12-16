<?php
/* Template Name: Projects 工程案例 */
get_header();
umhs_page_hero( get_queried_object_id() );
?>
<section class="band"><div class="wrap">
	<div class="grid3"><?php foreach ( umhs_items( 'umhs_project' ) as $p ) { umhs_project_card( $p ); } ?></div>
	<p class="sample"><?php umhs_e( 'sample_note' ); ?></p>
</div></section>
<?php
umhs_cta_band();
get_footer();
