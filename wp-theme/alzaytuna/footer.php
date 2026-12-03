<?php
/**
 * Closes <main>, prints the site footer and the document end.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<?php get_template_part( 'template-parts/footer/site-footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
