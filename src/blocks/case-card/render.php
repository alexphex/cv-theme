<?php
/**
 * Case Card: front-end render.
 *
 * @var array $attributes Block attributes.
 */

$platform   = $attributes['platform'] ?? '';
$site_label = $attributes['siteLabel'] ?? '';
$title      = $attributes['title'] ?? '';
$task       = $attributes['task'] ?? '';
$built      = $attributes['built'] ?? '';
$url        = $attributes['url'] ?? '';
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'case-card' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="case-card__shot" aria-hidden="true">
		<div class="case-card__shot-bar">
			<span><?php echo esc_html( $site_label ); ?></span>
			<i></i>
		</div>
		<div class="case-card__shot-body">
			<b></b>
			<b></b>
		</div>
	</div>

	<span class="case-card__chip"><?php echo esc_html( $platform ); ?></span>

	<div class="case-card__body">
		<h3 class="case-card__title"><?php echo esc_html( $title ); ?></h3>
		<p class="case-card__text"><strong>Task:</strong> <?php echo esc_html( $task ); ?></p>
		<p class="case-card__text case-card__text--built"><strong>Built:</strong> <?php echo esc_html( $built ); ?></p>
	</div>

	<?php if ( $url ) : ?>
		<a class="case-card__link" href="<?php echo esc_url( $url ); ?>">View case study →</a>
	<?php endif; ?>
</article>