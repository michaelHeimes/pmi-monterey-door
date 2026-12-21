<?php
$classes = $args['classes'] ?? null;
$btn_classes = $args['btn-classes'] ?? null;
$ctas = $args['ctas'] ?? null;
if($ctas && is_array($ctas)):
?>
<div class="ctas grid-x grid-padding-x align-middle <?=esc_html( $classes );?>">
	<?php foreach($ctas as $link):
		$icon = $link['icon'] ?? null;
		$link = $link['link'] ?? null;
		if ($link) :
			$link_url = $link['url'];
			$link_title = $link['title'];
			$link_target = $link['target'] ? $link['target'] : '_self';
	?>
		<div class="cell shrink">
			<a class="cta uppercase <?=esc_html($btn_classes);?><?php if(!$icon) { echo ' button'; };?> grid-x align-middle" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
				<?php if($icon) {
					echo wp_get_attachment_image( $icon['id'], 'full', false, [ 'class' => 'style-svg' ] );
				};?>
				<span class="inline-block"><?php echo esc_html( $link_title ); ?></span>
			</a>

		</div>
	<?php endif; endforeach;?>
</div>
<?php endif;?>