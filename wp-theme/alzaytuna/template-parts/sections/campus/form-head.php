<?php
/**
 * Campus: application form heading + Contact Form 7 form.
 *
 * Shared by the Souq (beside the map) and Madrassah application sections.
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type array $section Section values (heading, text, form).
 * }
 */

defined( 'ABSPATH' ) || exit;

$alz = $args['section'];

alz_section_head(
	$alz,
	array(
		'class'    => 'campus-head campus-head--form',
		'title_id' => 'apply-title',
		'button'   => '',
	)
);

echo alz_form( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Contact Form 7 output.
	$alz['form'],
	'campus-form',
	array(
		'data-reveal'       => 'up',
		'data-reveal-delay' => '150',
	)
);
