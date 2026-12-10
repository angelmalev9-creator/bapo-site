<?php
/**
 * Title: Снимка и текст
 * Slug: bapo/split-image-text
 * Description: Снимка от едната страна, текст и бутон от другата.
 * Categories: bapo-sections, media
 * Keywords: снимка, текст, медия
 * Viewport Width: 1400
 *
 * @package bapo
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bapo-section-block","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bapo-section-block"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"bapo-split"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide bapo-split"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-framed"} -->
<figure class="wp-block-image size-large is-style-framed"><img src="/wp-content/themes/bapo/assets/img/placeholder.svg" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Етикет</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Заглавие</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Текст към снимката. Може да е няколко абзаца.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checks"} -->
<ul class="wp-block-list is-style-checks"><!-- wp:list-item -->
<li>Първа точка</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Втора точка</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Трета точка</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/kontakt/">Действие</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
