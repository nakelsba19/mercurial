<?php
/**
 * Template Name: Events & Cost Simulator
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-16 md:py-24">
	<?php nakambe_section_heading( __( 'Weddings, Galas & Corporate Events', 'nakambe-hotel' ), get_the_title(), 'center' ); ?>
	<?php get_template_part( 'template-parts/events/simulator' ); ?>
</section>

<?php
get_footer();
