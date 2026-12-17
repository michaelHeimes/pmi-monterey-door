<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pmi-monterey-door
 */
 $header_top_bar_alert = get_field('header_top_bar_alert', 'option') ?? null;
 $logo = get_field('header_logo', 'option');
 $pre_header_links = get_field('pre-header_links', 'options') ?? null;
 $get_info_link = get_field('get_info_link', 'option') ?? null;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
	
	<?php if( !empty( get_field('before_closing_head_tag', 'option') ) ) {
		echo get_field('before_closing_head_tag', 'option');
	}?>
	
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'pmi-monterey-door' ); ?></a>

	<header id="masthead" class="site-header">
		
		<div class="top-bar fixed">
		
			<div class="top-bar-left float-left">
				
				<div class="site-branding show-for-sr">
					<?php
					if ( is_front_page() && is_home() ) :
						?>
						<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
						<?php
					else :
						?>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
						<?php
					endif;
					$trailhead_description = get_bloginfo( 'description', 'display' );
					if ( $trailhead_description || is_customize_preview() ) :
						?>
						<p class="site-description"><?php echo $trailhead_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
				</div><!-- .site-branding -->
			
				<ul class="menu logo-badge align-middle">
					<li class="logo"><a href="<?php echo home_url(); ?>">
						<?php 
						if( !empty( $logo ) ): ?>
							<?=wp_get_attachment_image( $logo['id'], 'full', false, [ 'class' => '' ] );?>
						<?php endif; ?>
					</a></li>
				</ul>
			</div>
			<div class="top-bar-right">
				<div class="grid-x align-right align-middle">

					<ul class="menu cell shrink hide-for-xlarge">
						<!-- <li><button class="menu-icon" type="button" data-toggle="off-canvas"></button></li> -->
						<li><a class="menu-toggle top-row-toggle" data-toggle="off-canvas"><span></span><span></span><span></span></a></li>
					</ul>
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
			<div class="top-bar-left float-left grid-x align-middle">
				
				<div class="site-branding show-for-sr">
					<?php
					if ( is_front_page() && is_home() ) :
						?>
						<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
						<?php
					else :
						?>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
						<?php
					endif;
					$trailhead_description = get_bloginfo( 'description', 'display' );
					if ( $trailhead_description || is_customize_preview() ) :
						?>
						<p class="site-description"><?php echo $trailhead_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
				</div><!-- .site-branding -->
			
				<ul class="menu logo-badge align-middle">
					<li class="logo"><a href="<?php echo home_url(); ?>">
						<?php 
						$image = get_field('header_logo', 'option');
						if( !empty( $image ) ): ?>
							<?=wp_get_attachment_image( $image['id'], 'full' );?>
						<?php endif; ?>
					</a></li>
				</ul>
							
			</div>
			<div class="top-bar-right">
				<div class="grid-x align-right">
					<div class="cell shrink">
						<?php if( $pre_header_links ): ?>
							<div class="pre-header grid-x grid-padding-x align-right align-middle">
								<div class="cell shrink">
									<div class="inner">
										<div class="grid-x grid-padding-x align-right align-middle">
											<?php if($pre_header_links):?>
												<ul class="pre-header-links no-bullets cell shrink grid-x grid-padding-x menu horizontal">
													<?php foreach($pre_header_links as $pre_header_link):
														$icon = $pre_header_link['icon'] ?? null;
														$link = $pre_header_link['link'] ?? null;
														$classes = $pre_header_link['classes'] ?? null;
														if ($link) :
															$link_url = $link['url'];
															$link_title = $link['title'];
															$link_target = $link['target'] ? $link['target'] : '_self';
													?>
														<li class="<?=esc_attr($classes);?>">
															<a class="font-header color-light-gray grid-x align-middle" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
																<?php if($icon) {
																	echo wp_get_attachment_image( $icon['id'], 'full', false, [ 'class' => 'style-svg' ] );
																};?>
																<b><?php echo esc_html( $link_title ); ?></b>
															</a>
									
														</li>
													<?php endif; endforeach;?>
												</ul>
											<?php endif;?>
											
											<?php get_template_part('template-parts/part', 'social-links',
												array(
													'classes' => 'show-for-xlarge',
												),
											);?>
											
											<ul class="menu cell shrink hide-for-xlarge">
												<!-- <li><button class="menu-icon" type="button" data-toggle="off-canvas"></button></li> -->
												<li><a class="menu-toggle top-row-toggle" data-toggle="off-canvas"><span></span><span></span><span></span></a></li>
											</ul>
											
										</div>
									</div>
								</div>
							</div>
						<?php endif;?>
							
						<div class="show-for-xlarge grid-x grid-padding-x align-middle">
							<div class="cell auto">
								<nav id="site-navigation" class="main-navigation">
									<?php
									wp_nav_menu(
										array(
											'theme_location' => 'menu-1',
											'menu_id'        => 'primary-menu',
										)
									);
									?>
								</nav>
							</div>
							<div class="cell shrink">
								
							</div>
						</div>
						
					</div>
				</div>
			</div>
		</div>
		
	</header><!-- #masthead -->
