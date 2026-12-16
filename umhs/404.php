<?php
get_header();
?>
<section class="band"><div class="wrap" style="min-height:40vh">
	<h1><?php umhs_e( 'not_found' ); ?></h1><p style="margin:16px 0 28px"><?php umhs_e( 'not_found_p' ); ?></p>
	<a class="btn btn-cu" href="<?php echo esc_url( umhs_url( 'home' ) ); ?>"><?php umhs_e( 'home' ); ?></a>
</div></section>
<?php
get_footer();
