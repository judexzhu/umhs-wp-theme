<?php
get_header();
the_post();
umhs_page_hero( get_the_ID() );
?>
<section class="band"><div class="wrap"><div class="entry legal"><?php the_content(); ?></div></div></section>
<?php
get_footer();
