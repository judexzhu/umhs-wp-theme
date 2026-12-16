<?php
get_header();
?>
<section class="band"><div class="wrap entry">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
			the_excerpt();
		}
	}
	?>
</div></section>
<?php
get_footer();
