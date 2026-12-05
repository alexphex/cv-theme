<?php
/**
 * Title: Contact
 * Slug: cv-theme/contact
 * Categories: featured
 */
?>
<!-- wp:group {"anchor":"contact","className":"section contact","layout":{"type":"constrained"}} -->
<div class="wp-block-group section contact" id="contact">

<!-- wp:columns -->
<div class="wp-block-columns">

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:heading -->
<h2 class="wp-block-heading">Let’s work together</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Send over your site URL, project brief, or role details. I reply within one business day.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:alex_webdev@yahoo.com">alex_webdev@yahoo.com</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://www.linkedin.com/in/alex-v-webdev/">LinkedIn ↗</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://github.com/alexphex">GitHub ↗</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:html -->
<?php echo do_shortcode( '[contact-form-7 title="Contact"]' ); ?>
<!-- /wp:html -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->