<?php
$slider_transition_delay = get_field('hero_slider_transition_delay') ?? null;
$slides = get_field('hero_slides') ?? null;
?>

<?php if( $slides ):?>
	<header class="entry-header page-banner hero-banner style-home-hero-slider style-full-width-hero-slider position-relative">
		<?php if( !empty( $slides ) ):?>
			<div class="hero-slider" data-delay="<?= esc_attr( $slider_transition_delay );?>">
				<div class="swiper-wrapper">
					<?php if( !empty( $slides ) ): $i = 1; foreach($slides as $slide):
						$type = $slide['media_type'];
						$poster_url = '';
						$title = $slide['title'] ?? null;
						$title_tag = $slide['title_tag'] ?: 'span';
						$title_color = $slide['title_color'] ?: 'light';
						$ctas = $slide['cta_links'] ?? null;
						$button_link = $slide['button_link'] ?? null;
						$button_link2 = $slide['button_link'] ?? null;
						$side_images = $slide['side_images'] ?? null;
						if( $side_images && is_array($side_images) ) {
							$si_count = count($side_images);
						}
					?>
						<div class="swiper-slide has-bg">
							<div class="bg<?php if( $side_images && is_array($side_images) ) { echo ' has-side-images grid-x';};?>">
								<div class="cell w-100 h-100 small-12 large-auto">
									<?php if( $type == 'image' && !empty( $slide['image'] ) ) {
										echo '<div class="img-wrap has-object-fit">';
										echo wp_get_attachment_image(  $slide['image']['id'], 'full', false, [ 'class' => 'img-fill-cover' ] );
										echo '</div>';
									}?>
									<?php if( $type == 'video' && !empty( $slide['video_file'] ) ||  $type == 'video' && !empty( $slide['image'] ) ):
										$poster_url = $slide['image']['url'] ?? null;
									?>
										<div class="video-wrap has-object-fit h-100">
											<video class="img-fill-cover" width="1600" preload="none" height="900" muted loop playsinline preload="auto" poster="">
											<source src="<?= esc_url( $slide['video_file']['url'] );?>" type="video/mp4" />
											</video>
										</div>
									<?php endif;?>
								</div>
								<?php if( $side_images && is_array($side_images) ):?>
									<div class="cell shrink side-images h-100 grid-x flex-column show-for-tablet count-<?=esc_html( count($side_images) );?>">
										<?php foreach($side_images as $side_image):
											$image = $side_image['image'] ?? null;
										?>
											<div class="cell side-img-wrap relative">
												<?=wp_get_attachment_image( $image['id'], 'full', false, [ 'class' => 'img-fill-cover' ] );?>
											</div>
										<?php endforeach;?>
									</div>
								<?php endif;?>
							</div>
							<div class="grid-container fluid grid-x align-bottom">
								<div class="w-100 content">
									<?php if( $title || $ctas ):?>
										<div class="grid-x flex-column">
											<div>
												<?php echo '<' . esc_attr($title_tag) . '>';?>
													<span class="h1 color-<?=esc_html($title_color);?>">
														<?=wp_kses_post( $title );?>
													</span>
												<?php echo '</' . esc_attr($title_tag) . '>';?>
											</div>
											<?php get_template_part('template-parts/part', 'ctas', 
												array(
													'classes' => '', 
													'btn-classes' => 'bg-off-white',
													'ctas' => $ctas, 
												)
											);?>											
										</div>
									<?php endif;?>
								</div>			
							</div>
						</div>
					<?php $i++; endforeach; endif;?>
				</div>
			</div>
		<?php endif;?>
	</header><!-- .entry-header -->
<?php endif;?>