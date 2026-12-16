<?php
/* Template Name: About 公司与技术能力 */
get_header();
the_post();
umhs_page_hero( get_the_ID() );
?>
<section class="band"><div class="wrap">
	<div class="about-top">
		<div class="entry"><?php the_content(); ?></div>
	</div>
	<div class="specbox work"><h3><?php umhs_e( 'work_h' ); ?></h3><?php echo umhs_ticks( umhs_lines_s( 'work_list' ) ); ?></div>
	<p class="sample"><?php umhs_e( 'sample_note' ); ?></p>
</div></section>
<?php
umhs_cta_band();
get_footer();
