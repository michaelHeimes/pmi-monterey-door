<?php
/** Mobile navigation. Include once, outside #masthead. */
?>
<dialog id="mobile-offcanvas" class="mobile-offcanvas" aria-labelledby="mobile-offcanvas-title">
	<div class="offcanvas-header">
		<h2 id="mobile-offcanvas-title" class="offcanvas-title"><?php esc_html_e('Menu', 'trailhead'); ?></h2>
		<button type="button" class="offcanvas-close" data-offcanvas-close aria-label="<?php esc_attr_e('Close menu', 'trailhead'); ?>">
			<span aria-hidden="true">&times;</span>
		</button>
	</div>

	<nav class="offcanvas-nav" aria-label="<?php esc_attr_e('Mobile navigation', 'trailhead'); ?>">
		<?php
		wp_nav_menu(
			array(								
				'menu'                 => '',
				'container'            => 'div',
				'container_class'      => '',
				'container_id'         => '',
				'container_aria_label' => '',
				'menu_class'           => 'menu main-nav mobile',
				'menu_id'              => 'primary-menu-mobile',
				'echo'                 => true,
				'fallback_cb'          => 'wp_page_menu',
				'before'               => '',
				'after'                => '',
				'link_before'          => '',
				'link_after'           => '',
				'items_wrap'           => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				'item_spacing'         => 'preserve',
				'depth'                => 0,
				'walker'               => '',
				'theme_location'       => 'menu-primary',
			)
		);
		?>
	</nav>

	<div class="offcanvas-actions">
		<a href="tel:7176560513">717.656.0513</a>
		<a class="button" href="<?php echo esc_url(get_permalink(35)); ?>">Request Quote</a>
	</div>
</dialog>