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
$image      = $attributes['image'] ?? '';

$image_path = $image ? 'assets/images/cases/' . sanitize_file_name( $image ) . '.webp' : '';
$has_image  = $image_path && file_exists( get_theme_file_path( $image_path ) );
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'case-card' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $has_image ) : ?>
		<img class="case-card__image" src="<?php echo esc_url( get_theme_file_uri( $image_path ) ); ?>" alt="<?php echo esc_attr( 'Screenshot of ' . $title ); ?>" width="1200" height="750" loading="lazy" decoding="async">
	<?php else : ?>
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
	<?php endif; ?>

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