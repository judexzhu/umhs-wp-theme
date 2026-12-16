</main>
<footer class="ftr"><div class="wrap">
	<div class="fcols">
		<div><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.svg' ); ?>" alt="UMHS" width="230" height="42" style="height:42px;width:auto"><p><?php umhs_e( 'tagline' ); ?></p></div>
		<div><h4><?php umhs_e( 'quick' ); ?></h4><ul>
			<?php foreach ( array_slice( umhs_nav(), 1 ) as $k ) : ?>
				<li><a href="<?php echo esc_url( umhs_url( $k ) ); ?>"><?php umhs_e( 'nav_' . $k ); ?></a></li>
			<?php endforeach; ?>
		</ul></div>
		<div><h4><?php umhs_e( 'svc' ); ?></h4><ul>
			<?php foreach ( umhs_items( 'umhs_service' ) as $s ) : ?>
				<li><a href="<?php echo esc_url( umhs_url( 'services', umhs_meta( $s->ID, 'anchor' ) ) ); ?>"><?php echo esc_html( $s->post_title ); ?></a></li>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( umhs_url( 'equipment' ) ); ?>"><?php umhs_e( 'supply_t' ); ?></a></li>
		</ul></div>
		<div><h4><?php umhs_e( 'contact' ); ?></h4><ul>
			<li><a href="<?php echo esc_attr( umhs_tel() ); ?>"><?php echo esc_html( umhs_phone() ); ?></a></li>
			<li><a href="mailto:<?php echo esc_attr( umhs_email() ); ?>"><?php echo esc_html( umhs_email() ); ?></a></li>
			<li><?php umhs_e( 'address' ); ?></li>
		</ul></div>
	</div>
	<div class="fbot"><span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> UMHS &middot; U.S. Marine Hydraulic Solutions. <?php umhs_e( 'rights' ); ?></span><a href="<?php echo esc_url( umhs_url( 'privacy' ) ); ?>"><?php umhs_e( 'privacy' ); ?></a></div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
