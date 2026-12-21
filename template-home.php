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
						<div class="grid-container">
							<div class="grid-x grid-padding-x flex-column medium-flex-row-reverse">
								<?php if( $intro_image || $intro_image2 ):?>
									<div class="cell small-12 medium-5">
										<div class="flush-img">
											<div class="img-wrap">
												<?=wp_get_attachment_image( $intro_image['id'], 'full', false, [ 'class' => '' ] );?>
											</div>
											<div class="img-wrap">
												<?=wp_get_attachment_image( $intro_image2['id'], 'full', false, [ 'class' => '' ] );?>
											</div>
										</div>
									</div>
								<?php endif;?>
								<?php if( $intro_heading || $intro_copy || $intro_ctas ):?>
									<div class="cell small-12 medium-7">
										<?php if($intro_heading ):?>
											<h2 class="xl">
												<?=wp_kses_post( $intro_heading );?>
											</h2>
										<?php endif;?>
										<?php if($intro_copy ):?>
											<div class="copy entry-content">
												<?=wp_kses_post( $intro_copy );?>
												<?php get_template_part('template-parts/part', 'ctas', 
													array(
														'classes' => ' align-center', 
														'btn-classes' => 'bg-off-white',
														'ctas' => $intro_ctas, 
													)
												);?>	
											</div>
										<?php endif;?>
									</div>
								<?php endif;?>
							</div>
						</div>
					</section>
				<?php endif;?>
				<?php if( $alternating_rows && is_array($alternating_rows) ):?>
					<section class="alternating-rows">
						<div class="grid-container">
							<?php $i = 1; foreach( $alternating_rows as $row ):
								$slider_gallery = $row['slider_gallery'] ?? null;
								$slider_transition_delay = $row['hero_slider_transition_delay'] ?? '8';
								$copy = $row['copy'] ?? null;
								$cta = $row['cta'] ?? null;
							?>
								<div class="alt-row grid-x grid-padding-x align-middle <?=($i % 2 !== 0) ? 'medium-flex-row-reverse' : '';?>">
									<?php if($slider_gallery):?>
										<div class="gallery-slider dots-arrow-slider cell small-12 medium-6" data-delay="<?= esc_attr( $slider_transition_delay );?>">
											<div class="swiper-wrapper">
												<?php foreach($slider_gallery as $image):?>
													<div class="swiper-slide">
														<?=wp_get_attachment_image( $image['id'], 'full', false, [ 'class' => '' ] );?>
													</div>
												<?php endforeach;?>
											</div>
											<div class="swiper-pagination"></div>
										</div>
									<?php endif;?>
									<?php if( $copy || $cta ):?>
										<div class="copy-cta cell small-12 medium-6">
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
												<a class="button" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
											<?php endif;?>
										</div>
									<?php endif;?>
								</div>
							<?php $i++; endforeach;?>
						</div>
					</section>
				<?php endif;?>
			
			</article><!-- #post-<?php the_ID(); ?> -->
					
		</main><!-- #main -->
							
	</div>
</div>
				
<?php
get_footer();