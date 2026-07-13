<?php
/**
 * Room & Suite archive.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-16 md:py-24">
	<?php nakambe_section_heading( __( 'Rooms & Suites', 'nakambe-hotel' ), __( 'Find your room', 'nakambe-hotel' ) ); ?>
	<?php get_template_part( 'template-parts/rooms/grid' ); ?>
</section>

<?php
get_footer();
