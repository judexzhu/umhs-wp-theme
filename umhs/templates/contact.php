<?php
/* Template Name: Contact 联系我们 */
get_header();
$page   = get_queried_object_id();
$status = isset( $_GET['inquiry'] ) ? sanitize_key( $_GET['inquiry'] ) : ''; // phpcs:ignore
$i18n   = array();
foreach ( array( 'ph_a', 'ph_b', 'desc_a', 'desc_b', 'send_a', 'send_b', 'err_size', 'err_type', 'err_count', 'files_sel' ) as $k ) {
	$i18n[ $k ] = umhs_s( 'f_' . $k );
}
umhs_page_hero( $page );
$req = function ( $k ) {
	return '<i>*</i>';
};
$opt = '<em>' . esc_html( umhs_s( 'f_opt' ) ) . '</em>';
?>
<section class="band"><div class="wrap formwrap">
	<div class="form<?php echo 'sent' === $status ? ' sent' : ''; ?>" id="form">
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" novalidate>
			<input type="hidden" name="action" value="umhs_inquiry">
			<input type="hidden" name="_back" value="<?php echo esc_url( get_permalink( $page ) ); ?>">
			<input type="hidden" name="lang" value="<?php echo esc_attr( umhs_lang() ); ?>">
			<?php wp_nonce_field( 'umhs_inquiry', '_umhs' ); ?>
			<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
			<?php if ( 'error' === $status ) : ?><p class="ferr" role="alert"><?php umhs_e( 'f_err_server' ); ?></p><?php endif; ?>
			<fieldset class="seg"><legend class="sr">Inquiry type</legend>
				<label><input type="radio" name="type" value="consult" checked><b>A · <?php umhs_e( 'f_a_t' ); ?></b><small><?php umhs_e( 'f_a_s' ); ?></small></label>
				<label><input type="radio" name="type" value="quote"><b>B · <?php umhs_e( 'f_b_t' ); ?></b><small><?php umhs_e( 'f_b_s' ); ?></small></label>
			</fieldset>
			<div class="fgrid">
				<div class="f"><label for="name"><?php umhs_e( 'f_name' ); ?><i>*</i></label><input id="name" name="name" type="text" autocomplete="name" required><div class="err"><?php umhs_e( 'f_err_name' ); ?></div></div>
				<div class="f"><label for="company"><?php umhs_e( 'f_company' ); echo $opt; // phpcs:ignore ?></label><input id="company" name="company" type="text" autocomplete="organization"></div>
				<div class="f"><label for="email"><?php umhs_e( 'f_email' ); ?><i>*</i></label><input id="email" name="email" type="email" autocomplete="email" required><div class="err"><?php umhs_e( 'f_err_email' ); ?></div></div>
				<div class="f"><label for="phone"><?php umhs_e( 'f_phone' ); echo $opt; // phpcs:ignore ?></label><input id="phone" name="phone" type="tel" autocomplete="tel"></div>
				<div class="f full"><label for="desc"><span><?php umhs_e( 'f_desc_a' ); ?></span><i>*</i></label><textarea id="desc" name="desc" required placeholder="<?php echo esc_attr( umhs_s( 'f_ph_a' ) ); ?>"></textarea><div class="err"><?php umhs_e( 'f_err_desc' ); ?></div></div>
				<div class="f full"><label for="files"><?php umhs_e( 'f_upload' ); echo $opt; // phpcs:ignore ?></label>
					<div class="drop"><?php echo umhs_icon( 'upload' ); umhs_e( 'f_drop' ); ?><small><?php umhs_e( 'f_drop_s' ); ?></small>
						<input id="files" name="files[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf,.dwg,.dxf"></div>
					<div class="ferr-files" id="ferr" aria-live="polite"></div><ul class="files"></ul>
					<button type="button" class="linkbtn clear" hidden><?php umhs_e( 'f_clear' ); ?></button></div>
			</div>
			<p class="fnote"><?php umhs_e( 'f_privacy_note' ); ?> <a href="<?php echo esc_url( umhs_url( 'privacy' ) ); ?>"><?php umhs_e( 'privacy' ); ?></a></p>
			<p style="margin-top:20px"><button class="btn btn-cu" type="submit"><?php echo umhs_icon( 'mail' ); ?><span><?php umhs_e( 'f_send_a' ); ?></span></button></p>
		</form>
		<div class="ok" aria-live="polite"><?php echo umhs_icon( 'check' ); ?><h3 tabindex="-1"><?php umhs_e( 'f_ok_h' ); ?></h3><p><?php umhs_e( 'f_ok_p' ); ?></p>
			<a class="btn btn-dark" href="<?php echo esc_url( get_permalink( $page ) . '#form' ); ?>"><?php umhs_e( 'f_ok_again' ); ?></a></div>
		<p class="proto"><?php umhs_e( 'f_proto' ); ?></p>
	</div>
	<div class="side">
		<div class="box"><h3><?php umhs_e( 'f_side_h' ); ?></h3>
			<a class="row" href="<?php echo esc_attr( umhs_tel() ); ?>"><?php echo umhs_icon( 'phone' ) . esc_html( umhs_phone() ); ?></a>
			<a class="row" href="mailto:<?php echo esc_attr( umhs_email() ); ?>"><?php echo umhs_icon( 'mail' ) . esc_html( umhs_email() ); ?></a>
			<div class="row"><?php echo umhs_icon( 'pin' ); umhs_e( 'address' ); ?></div>
			<div class="row"><?php echo umhs_icon( 'clock' ); umhs_e( 'hours' ); ?></div></div>
		<div class="box"><h3><?php umhs_e( 'f_tip_h' ); ?></h3><?php echo umhs_ticks( umhs_lines_s( 'f_tips' ) ); ?></div>
	</div>
</div></section>
<script type="application/json" id="i18n"><?php echo wp_json_encode( $i18n ); ?></script>
<?php
get_footer();
