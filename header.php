<?php
/**
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#23201b">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'nakambe-hotel' ); ?></a>

<header class="site-header sticky top-0 z-40 bg-[color:var(--color-cream)]/95 backdrop-blur border-b border-black/5">
	<?php get_template_part( 'template-parts/header/navigation' ); ?>
</header>

<main id="main" class="site-main">
