<?php
/**
 * Primary site navigation.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 flex items-center justify-between h-20">
	<div class="site-branding">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-display text-xl tracking-wide">
				<?php bloginfo( 'name' ); ?>
			</a>
		<?php endif; ?>
	</div>

	<nav id="primary-navigation" class="hidden lg:flex items-center gap-8 text-sm font-medium tracking-wide" aria-label="<?php esc_attr_e( 'Primary', 'nakambe-hotel' ); ?>">
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'items_wrap'     => '%3$s',
			'fallback_cb'    => false,
		) );
		?>
	</nav>

	<div class="flex items-center gap-4">
		<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', nakambe_get_option( 'nakambe_phone' ) ) ); ?>" class="hidden md:inline text-sm font-medium">
			<?php echo esc_html( nakambe_get_option( 'nakambe_phone' ) ); ?>
		</a>
		<?php nakambe_cta_button( __( 'Book Now', 'nakambe-hotel' ), 'header', 'text-xs px-5 py-2.5' ); ?>

		<button type="button" class="lg:hidden" id="nav-toggle" aria-controls="mobile-navigation" aria-expanded="false">
			<span class="sr-only"><?php esc_html_e( 'Menu', 'nakambe-hotel' ); ?></span>
			<?php nakambe_icon( 'menu', 'w-6 h-6' ); ?>
		</button>
	</div>
</div>

<nav id="mobile-navigation" class="lg:hidden hidden border-t border-black/5 px-5 pb-6" aria-label="<?php esc_attr_e( 'Mobile', 'nakambe-hotel' ); ?>">
	<?php
	wp_nav_menu( array(
		'theme_location' => 'primary',
		'container'      => false,
		'items_wrap'     => '<ul class="flex flex-col gap-4 pt-4 text-base">%3$s</ul>',
		'fallback_cb'    => false,
	) );
	?>
</nav>
