<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pmi-monterey-door
 */
 $footer_image = get_field('footer_image', 'options') ?? null;
 $cta = get_field('cta', 'option') ?? null;
 $logo = get_field('footer_logo', 'option') ?? null;
 $office = get_field('office', 'option') ?? null;
 $contact_support = get_field('contact_support', 'option') ?? null;
 $showroom_hours = get_field('showroom_hours', 'option') ?? null; 
 $copyright_text = get_field('footer_copyright_text', 'option') ?? null;
 $subfooter_links = get_field('footer_subfooter_links', 'option') ?? null;
?>

	<footer id="colophon" class="site-footer bg-burgundy">
		<?php if($footer_image):?>
			<div class="footer-img">
				<?=wp_get_attachment_image( $footer_image['id'], 'full', false, [ 'class' => '' ] );?>
			</div>
		<?php endif;?>
		<div class="footer-main bg-burgundy line-height-1-5">
			<div class="grid-container">
				
				<?php if( $cta ): 
					$title = $cta['title'] ?? null;	
					$ctas = $cta['cta_links'] ?? null;	
				?>
					<div class="grid-x grid-padding-x align-center">
						<div class="cell small-12 text-center footer-cta bg-black drop-3-6 relative z-1">
							<?php if($title):?>
								<h2>
									<?=wp_kses_post($title);?>
								</h2>
							<?php endif;?>
							<?php get_template_part('template-parts/part', 'ctas', 
								array(
									'classes' => 'align-center', 
									'btn-classes' => 'bg-transparent',
									'ctas' => $ctas, 
								)
							);?>
						</div>
					</div>
				<?php endif;?>
				
				<div class="grid-x grid-padding-x align-center">
					<?php if( $logo ) :?>
						<div class="cell small-12 text-center">
							<a class="logo inline-block" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="Homepage">
								<?=wp_get_attachment_image( $logo['id'], 'full' );?>
							</a>
						</div>
					<?php endif;?>
					
					<div class="cell small-12 menus">
						<div class="grid-x grid-padding-x">
							<?php if(  is_array($office) && !empty(array_filter($office)) || is_array($contact_support) && !empty(array_filter($contact_support)) || $showroom_hours !== NULL ):?>
								<div class="contact-col cell small-12 medium-6 large-3">
									<?php
										$title = $office['title'] ?? null;	
										$address = $office['address'] ?? null;
										$map_link = $office['map_link'] ?? null;
										if( $title || $address || $map_link ):
									?>
										<div class="office-row">
											<?php if( $title ):?>
												<h3 class="color-white weight-semibold"><?=wp_kses_post($title);?></h3>
											<?php endif;?>
											<?php if( $address ):?>
												<div class="address">
													<?=wp_kses_post($address);?>
													<?php if($map_link):
														$link_url = $map_link['url'];
														$link_title = $map_link['title'];
														$link_target = $map_link['target'] ? $map_link['target'] : '_self';	
													?>	
														<br>
														<a class="color-white" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
															<u><?php echo esc_html( $link_title ); ?></u>
														</a>
									
													<?php endif;?>
												</div>
											<?php endif;?>
										</div>
										
									<?php endif;?>
									
									<?php
										$labels_links =  $contact_support['labels_links'] ?? null;
										if( $title || $labels_links ):
									?>
										<div class="contact-row contact-support">
											<?php if( $labels_links ):?>
												<div class="labels-links">
													<?php foreach($labels_links as $ll_link):
														$label = $ll_link['label'] ?? null;
														$link = $ll_link['link'] ?? null;
													?>
														<div class="color-white">
															<?php if($label):?>
																<?=esc_html($label);?>
															<?php endif;?>
															<?php if($link):
																$link_url = $link['url'];
																$link_title = $link['title'];
																$link_target = $link['target'] ? $link['target'] : '_self';
															?>
																<a  class="color-white" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
																	<u><?php echo esc_html( $link_title ); ?></u>
																</a>
									
															<?php endif;?>
														</div>
													<?php endforeach;?>
												</div>
											<?php endif;?>
										</div>
									<?php endif;?>
									
									<?php
										$title = $showroom_hours['title'] ?? null;	
										$hours = $showroom_hours['hours'] ?? null;
										if( $title || $hours ):
									?>
										<div class="office-row">
											<?php if( $title ):?>
												<h3 class="color-white weight-semibold"><?=wp_kses_post($title);?></h3>
											<?php endif;?>
											<?php if( $address ):?>
												<div class="address">
													<?=wp_kses_post($hours);?>
												</div>
											<?php endif;?>
										</div>
										
									<?php endif;?>
									
								</div>
							<?php endif;?>
							
							<div class="cell small-12 medium-6 large-3">
								<?php
								wp_nav_menu(
									array(								
										'menu'                 => '',
										'container'            => 'div',
										'container_class'      => '',
										'container_id'         => '',
										'container_aria_label' => '',
										'menu_class'           => 'menu main-nav mobile',
										'menu_id'              => 'menu-footer-col-1',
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
										'theme_location'       => 'menu-footer-col-1',
									)
								);
								?>
							</div>
							<div class="cell small-12 medium-6 large-3">
								<?php
								wp_nav_menu(
									array(								
										'menu'                 => '',
										'container'            => 'div',
										'container_class'      => '',
										'container_id'         => '',
										'container_aria_label' => '',
										'menu_class'           => 'menu main-nav mobile',
										'menu_id'              => 'menu-footer-col-2',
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
										'theme_location'       => 'menu-footer-col-2',
									)
								);
								?>
							</div>
							<div class="cell small-12 medium-6 large-3">
								<?php
								wp_nav_menu(
									array(								
										'menu'                 => '',
										'container'            => 'div',
										'container_class'      => '',
										'container_id'         => '',
										'container_aria_label' => '',
										'menu_class'           => 'menu main-nav mobile',
										'menu_id'              => 'menu-footer-col-3',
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
										'theme_location'       => 'menu-footer-col-3',
									)
								);
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="subfooter bg-black">
			<div class="grid-container fluid">
				<div class="grid-x grid-padding-x">
					<div class="cell small-12 tablet-auto">
						<p>
							&copy;<?= date("Y");?>
							<?php if( !empty( $copyright_text ) ){
								echo $copyright_text;	
							};?>
							<?php if( !empty($subfooter_links) ):
								$i = 1; foreach($subfooter_links as $subfooter_link):	
								$link = $subfooter_link['link'] ?? null;
									if( $link ): 
							?>
								<span>
									<span>|</span>
									<?php 
										$link_url = $link['url'];
										$link_title = $link['title'];
										$link_target = $link['target'] ? $link['target'] : '_self';
										?>
										<a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
								</span>
							<?php endif; $i++; endforeach; endif;?>
						</p>
					</div>
					<div class="cell small-12 tablet-shrink">
						<p >
							Website by:
							<a class="uppercase" href="https://gopipedream.com/" target="_blank">
								Pipedream
							</a>
						</p>
					</div>
				</div>
			</div>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

<?php if( !empty( get_field('before_closing_body_tag', 'option') ) ) {
		echo get_field('before_closing_body_tag', 'option');
}?>

</body>
</html>
