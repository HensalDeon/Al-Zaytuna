<?php
/**
 * Visitor Gateway: Frequently Asked Questions (Bootstrap collapse accordion).
 *
 * Numbering is automatic. FAQPage structured data is printed alongside.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'faq' );
if ( ! $alz ) {
	return;
}

$alz_items = array_values(
	array_filter(
		alz_rows( $alz ),
		static fn( array $row ): bool => alz_filled( $row['question'] ) && alz_filled( $row['answer'] )
	)
);
if ( ! $alz_items ) {
	return;
}

$alz_caret  = esc_url( alz_asset( 'images/icons/icon-caret.svg' ) );
$alz_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
?>
<section class="visitor-faq" id="faq" aria-labelledby="faq-title">
	<div class="az-container">
		<h2 class="az-display visitor-faq__title" id="faq-title" data-reveal="up"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>

		<div class="visitor-faq__list" id="faq-list" data-reveal="up" data-reveal-delay="100">
			<?php foreach ( $alz_items as $alz_index => $alz_item ) : ?>
				<?php
				$alz_id                     = 'faq-' . ( $alz_index + 1 );
				$alz_schema['mainEntity'][] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $alz_item['question'] ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => wp_strip_all_tags( $alz_item['answer'] ),
					),
				);
				?>
				<div class="visitor-faq__item">
					<h3 class="visitor-faq__heading">
						<button class="visitor-faq__toggle collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $alz_id ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $alz_id ); ?>">
							<span class="visitor-faq__num"><?php echo esc_html( str_pad( (string) ( $alz_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="visitor-faq__question"><?php echo esc_html( $alz_item['question'] ); ?></span>
							<img class="visitor-faq__caret" src="<?php echo $alz_caret; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>" width="9" height="6" alt="">
						</button>
					</h3>
					<div class="collapse" id="<?php echo esc_attr( $alz_id ); ?>" data-bs-parent="#faq-list">
						<p class="visitor-faq__answer"><?php echo alz_inline( $alz_item['answer'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<script type="application/ld+json"><?php echo wp_json_encode( $alz_schema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
</section>
