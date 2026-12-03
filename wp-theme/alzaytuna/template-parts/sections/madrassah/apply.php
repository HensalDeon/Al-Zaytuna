<?php
/**
 * Madrassah: Application Form.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'apply' );
if ( ! $alz ) {
	return;
}
?>
<section class="campus-section campus-section--green madrassah-apply" id="apply" aria-labelledby="apply-title">
	<div class="az-container">
		<div class="madrassah-apply__inner">
			<?php get_template_part( 'template-parts/sections/campus/form-head', null, array( 'section' => $alz ) ); ?>
		</div>
	</div>
</section>
