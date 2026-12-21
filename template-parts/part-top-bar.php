<?php
$header_top_bar_alert = get_field('header_top_bar_alert', 'option') ?? null;
$logo = get_field('header_logo', 'option') ?? null;
$logo_sticky = get_field('header_logo_sticky', 'option') ?? null;
$header_ctas = get_field('header_ctas', 'options') ?? null;
$menu_items = wp_get_nav_menu_items('Header: Main Navigation'); 
;?>
<div class="top-bar fixed">
	<div class="logo-ctas grid-container fluid">
		<div class="inner grid-x grid-padding-x align-middle">
			<div class="top-bar-left cell shrink float-left grid-x align-middle">
				<div class="site-branding show-for-sr">
					<?php
					if ( is_front_page() && is_home() ) :
						?>
						<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="Homepage"><?php bloginfo( 'name' ); ?></a></h1>
						<?php
					else :
						?>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="Homepage"><?php bloginfo( 'name' ); ?></a></p>
						<?php
					endif;
					$trailhead_description = get_bloginfo( 'description', 'display' );
					if ( $trailhead_description || is_customize_preview() ) :
						?>
						<p class="site-description"><?php echo $trailhead_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
				</div><!-- .site-branding -->		
				<?php if( !empty( $logo_sticky ) ): ?>	
					<ul class="menu align-middle">
						<li class="logo">
							<a href="<?php echo home_url(); ?>" rel="home" aria-label="Homepage">
								<?=wp_get_attachment_image( $logo_sticky['id'], 'full', false, [ 'class' => '' ] );?>
							</a>
						</li>
					</ul>
				<?php endif; ?>
			</div>
			<div class="top-bar-right cell auto">
				<div class="grid-x align-right">
					<div class="cell shrink">
						<?php get_template_part('template-parts/part', 'ctas', 
							array(
								'classes' => 'show-for-tablet', 
								'btn-classes' => 'bg-transparent',
								'ctas' => $header_ctas, 
							)
						);?>
						<ul class="menu cell shrink hide-for-xlarge">
							<!-- <li><button class="menu-icon" type="button" data-toggle="off-canvas"></button></li> -->
							<li>
								<button
									type="button"
									class="menu-toggle top-row-toggle"
									data-offcanvas-open
									aria-controls="mobile-offcanvas"
									aria-expanded="false"
									aria-label="Open navigation menu"
								>
									<span class="menu-toggle-lines" aria-hidden="true">
										<span></span>
										<span></span>
										<span></span>
									</span>
								</button>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php if( $header_top_bar_alert):?>
	<div id="top-bar-alert" class="top-bar-alert">
		<div class="grid-container">
			<div class="grid-x grid-padding-x">
				<div class="cell small-12">
					<?=wp_kses_post(  $header_top_bar_alert );?>
				</div>
			</div>
		</div>
	</div>
<?php endif;?>

<div class="top-bar load relative">
	<div class="logo-ctas grid-container fluid">
		<div class="inner grid-x grid-padding-x align-middle align-justify">
			<div class="top-bar-left cell shrink float-left grid-x align-middle">
				
				<div class="site-branding show-for-sr">
					<?php
					if ( is_front_page() && is_home() ) :
						?>
						<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="Homepage"><?php bloginfo( 'name' ); ?></a></h1>
						<?php
					else :
						?>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="Homepage"><?php bloginfo( 'name' ); ?></a></p>
						<?php
					endif;
					$trailhead_description = get_bloginfo( 'description', 'display' );
					if ( $trailhead_description || is_customize_preview() ) :
						?>
						<p class="site-description"><?php echo $trailhead_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
				</div><!-- .site-branding -->
			
				<?php if( !empty( $logo ) ): ?>	
					<ul class="menu align-middle">
						<li class="logo">
							<a href="<?php echo home_url(); ?>" rel="home" aria-label="Homepage">
								<?=wp_get_attachment_image( $logo['id'], 'full', false, [ 'class' => '' ] );?>
							</a>
						</li>
					</ul>
				<?php endif; ?>
							
			</div>
			<div class="top-bar-right cell auto">
				<div class="grid-x align-right">
					<div class="cell shrink">
						<?php if( $header_ctas ): ?>
							<ul class="header-ctas no-bullets cell shrink grid-x grid-padding-x menu align-middle show-for-tablet">
								<?php foreach($header_ctas as $pre_header_link):
									$icon = $pre_header_link['icon'] ?? null;
									$link = $pre_header_link['link'] ?? null;
									if ($link) :
										$link_url = $link['url'];
										$link_title = $link['title'];
										$link_target = $link['target'] ? $link['target'] : '_self';
								?>
									<li class="cell shrink">
										<a class="cta <?php if(!$icon) { echo ' button bg-transparent'; };?> grid-x align-middle" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
											<?php if($icon) {
												echo wp_get_attachment_image( $icon['id'], 'full', false, [ 'class' => 'style-svg' ] );
											};?>
											<span class="inline-block"><?php echo esc_html( $link_title ); ?></span>
										</a>
				
									</li>
								<?php endif; endforeach;?>
							</ul>
						<?php endif;?>
											
						<ul class="menu cell shrink hide-for-xlarge">
							<!-- <li><button class="menu-icon" type="button" data-toggle="off-canvas"></button></li> -->
							<li>
								<button
									type="button"
									class="menu-toggle top-row-toggle"
									data-offcanvas-open
									aria-controls="mobile-offcanvas"
									aria-expanded="false"
									aria-label="Open navigation menu"
								>
									<span class="menu-toggle-lines" aria-hidden="true">
										<span></span>
										<span></span>
										<span></span>
									</span>
								</button>
							</li>
						</ul>

						
							
						<div class="show-for-large grid-x grid-padding-x align-middle">
							<div class="cell auto">

							</div>
							<div class="cell shrink">
								
							</div>
						</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="navbar bg-burgundy">
		<div class="grid-container fluid">
			<nav id="site-navigation" class="main-navigation">
				<?php
				wp_nav_menu(
					array(								
						'menu'                 => '',
						'container'            => 'div',
						'container_class'      => '',
						'container_id'         => '',
						'container_aria_label' => '',
						'menu_class'           => 'menu main-nav',
						'menu_id'              => 'primary-menu',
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
		</div>
	</div>
</div>