<?php
/**
 * Template name: Home Page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package pmi-monterey-door
 */

get_header();
$fields = get_fields();
// hero
$slider_transition_delay = $fields['hero_slider_transition_delay'] ?? null;
$slides = $fields['hero_slides'] ?? null;
// intro
$intro_image = $fields['intro_image'] ?? null;
$intro_image2 = $fields['intro_image2'] ?? null;
$intro_heading = $fields['intro_heading'] ?? null;
$intro_copy = $fields['intro_copy'] ?? null;
$intro_ctas = $fields['intro_ctas']['cta_links'] ?? null;
// alternating rows
$alternating_rows = $fields['alternating_rows'] ?? null;
// style ctas
$styles_ctas_title = $fields['styles_ctas_title'] ?? null;
$styles_ctas_ctas = $fields['styles_ctas_ctas'] ?? null;
$styles_ctas_logo_ticker = $fields['styles_ctas_logo_ticker'] ?? null;
// why
$why_image = $fields['why_image'] ?? null;
$why_copy = $fields['why_copy'] ?? null;
$why_cta = $fields['why_cta'] ?? null;
?>

<div class="content">
	<div class="inner-content">

		<main id="primary" class="site-main">
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php if( $slides ) {
					get_template_part('template-parts/section', 'home-hero-slider');
				};?>
				<?php if( $intro_image || $intro_heading || $intro_copy || $intro_ctas ):?>
					<section class="intro">
						<div class="grid-container fluid">
							<div class="grid-x grid-padding-x flex-column align-middle tablet-flex-row-reverse flush-row flush-right">
								<?php if( $intro_image || $intro_image2 ):?>
									<div class="cell small-12 tablet-auto">
										<div class="flush-img flush-part relative grid-x flex-column">
											<div class="img-wrap relative">
												<?=wp_get_attachment_image( $intro_image['id'], 'full', false, [ 'class' => '' ] );?>
											</div>
											<div class="img-wrap relative">
												<?=wp_get_attachment_image( $intro_image2['id'], 'full', false, [ 'class' => '' ] );?>
											</div>
										</div>
									</div>
								<?php endif;?>
								<?php if( $intro_heading || $intro_copy || $intro_ctas ):?>
									<div class="cell small-12 tablet-7">
										<div class="header-copy">
											<div class="inner relative">
												<?php if($intro_heading ):?>
													<h1>
														<?=wp_kses_post( $intro_heading );?>
													</h1>
												<?php endif;?>
												<?php if($intro_copy ):?>
													<div class="copy">
														<div class="entry-content">
															<?=wp_kses_post( $intro_copy );?>
														</div>
														<?php get_template_part('template-parts/part', 'ctas', 
															array(
																'classes' => ' align-center', 
																'btn-classes' => 'bg-bg-white',
																'ctas' => $intro_ctas, 
															)
														);?>	
													</div>
												<?php endif;?>
											</div>
										</div>
									</div>
								<?php endif;?>
							</div>
						</div>
					</section>
				<?php endif;?>
				<?php if( $alternating_rows && is_array($alternating_rows) ):?>
					<section class="alternating-rows">
						<div class="grid-container">
							<?php $i = 0; foreach( $alternating_rows as $row ):
								$slider_gallery = $row['slider_gallery'] ?? null;
								$slider_transition_delay = $row['slider_transition_delay'] ?? '5';
								$copy = $row['copy'] ?? null;
								$cta = $row['cta'] ?? null;
							?>
								<div class="alt-row grid-x grid-padding-x flush-row align-middle <?=($i % 2 !== 0) ? 'tablet-flex-row-reverse flush-right' : 'flush-left';?>">
									<?php if($slider_gallery):?>
										<div class="cell small-12 tablet-6">
											<div class="slider-wrapper flush-part gray-drop relative">
												<div class="relative overflow-hidden">
													<div class="gallery-slider dots-arrow-slider" data-delay="<?= esc_attr( $slider_transition_delay );?>">
														<div class="swiper-wrapper">
															<?php foreach($slider_gallery as $image):?>
																<div class="swiper-slide">
																	<?=wp_get_attachment_image( $image['id'], 'full', false, [ 'class' => '' ] );?>
																</div>
															<?php endforeach;?>
														</div>
														<div class="swiper-pagination"></div>
													</div>
													<button class="swiper-btn swiper-button-prev" aria-label="Previous slide">
														<svg class="drop-3-6" xmlns="http://www.w3.org/2000/svg" width="40.788" height="73.167" viewBox="0 0 40.788 73.167">
														<path id="Path_32" data-name="Path 32" d="M36.583,73.167,0,36.583,36.583,0l4.2,4.2L8.41,36.583,40.788,68.962l-4.2,4.2h0Z" fill="currentColor"/>
														</svg>
													</button>
													
													<button class="swiper-btn swiper-button-next" aria-label="Next slide">
														<svg class="drop-3-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40.79 73.171" aria-hidden="true" focusable="false">
															<path d="M36.585,73.171,0,36.585,36.585,0l4.2,4.205L8.41,36.585l32.38,32.38-4.2,4.2Z" transform="translate(40.79 73.171) rotate(180)" fill="currentColor"/>
														</svg>
													</button>
												</div>
											</div>
										</div>
									<?php endif;?>
									<?php if( $copy || $cta ):?>
										<div class="cell small-12 tablet-6">
											<div class="copy-cta">
												<div class="inner relative">
													<?php if($copy):?>
														<div class="copy entry-content">
															<?=wp_kses_post($copy);?>
														</div>
													<?php endif;?>
													<?php if($cta ):
														$link = $cta;
														$link_url = $link['url'];
														$link_title = $link['title'];
														$link_target = $link['target'] ? $link['target'] : '_self';	
													?>
														<a class="button cta" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
													<?php endif;?>
												</div>
											</div>
										</div>
									<?php endif;?>
								</div>
							<?php $i++; endforeach;?>
						</div>
					</section>
				<?php endif;?>
				
				<?php if( $styles_ctas_title || $styles_ctas_ctas || $styles_ctas_logo_ticker  ):?>
					<section class="styles-ctas">
						<?php if( $styles_ctas_title ):?>
							<div class="section-header bg-burgundy color-light text-center">
								<div class="grid-container fluid">
									<h2 class="color-off-white">
										<?=wp_kses_post($styles_ctas_title);?>
									</h2>
								</div>
							</div>
						<?php endif;?>
						<?php if($styles_ctas_ctas):?>
							<div class="ctas-wrapper">
								<div class="grid-container full">
									<div class="grid-x grid-padding-x">
										<?php foreach($styles_ctas_ctas as $styles_cta):
											$image = $styles_cta['image'] ?? null;
											$cta = $styles_cta['cta'] ?? null;
										?>
											<div class="cell relative">
												<div class="inner grid-x align-center">
													<?=wp_get_attachment_image( $image['id'], 'full', false, [ 'class' => 'img-fill-cover absolute w-100 h-100' ] );?>
													<?php if($cta ):
														$link = $cta;
														$link_url = $link['url'];
														$link_title = $link['title'];
														$link_target = $link['target'] ? $link['target'] : '_self';	
													?>
														<a class="button cta relative z-1" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
													<?php endif;?>
												</div>
											</div>
										<?php endforeach;?>
									</div>
								</div>
							</div>
						<?php endif;?>
						<?php if( $styles_ctas_logo_ticker ):?>
							<div class="logo-ticker bg-text-dark-gray">
								<div class="swiper-wrapper">
									<?php foreach($styles_ctas_logo_ticker as $image):?>
										<div class="swiper-slide">
											<?=wp_get_attachment_image( $image['id'], 'full', false, [ 'class' => '' ] );?>
										</div>
									<?php endforeach;?>
									<?php foreach($styles_ctas_logo_ticker as $image):?>
										<div class="swiper-slide">
											<?=wp_get_attachment_image( $image['id'], 'full', false, [ 'class' => '' ] );?>
										</div>
									<?php endforeach;?>
								</div>
							</div>
						<?php endif;?>
					</section>
				<?php endif;?>
				
				<?php if( $why_image || $why_copy || $why_cta ):?>
					<section class="why relative">
						<div class="grid-container fluid">
							<div class="grid-x grid-padding-x align-right">
								<?php if($why_image):?>
									<div class="cell small-12 medium-5 img-wrap">
										<?=wp_get_attachment_image( $why_image['id'], 'full', false, [ 'class' => '' ] );?>
									</div>
								<?php endif;?>
								<?php if( $why_copy || $why_cta ):?>
									<div class="cell small-12 medium-7">
										<?php if($why_copy) :?>
											<div class="copy">
												<div class="inner relative">
													<div class="entry-content">
														<?=wp_kses_post($why_copy);?>
													</div>
													<?php if($why_cta ):
														$link = $why_cta;
														$link_url = $link['url'];
														$link_title = $link['title'];
														$link_target = $link['target'] ? $link['target'] : '_self';	
													?>
														<a class="button cta relative z-1" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
													<?php endif;?>
												</div>
											</div>
										<?php endif;?>
									</div>
								<?php endif;?>
							</div>
						</div>
					</section>
				<?php endif;?>
			
			</article><!-- #post-<?php the_ID(); ?> -->
					
		</main><!-- #main -->
							
	</div>
</div>
				
<?php
get_footer();