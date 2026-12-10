<?php
/**
 * Title: Хиро: заглавие, текст, бутони и снимка
 * Slug: bapo/hero-home
 * Description: Голяма първа секция за начална или ключова страница.
 * Categories: bapo-sections, featured
 * Keywords: хиро, начало, заглавие
 * Viewport Width: 1400
 *
 * @package bapo
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bapo-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bapo-hero"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide"><!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Етикет над заглавието</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Ясно заглавие, което казва с какво помагаме</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bapo-hero__lead"} -->
<p class="bapo-hero__lead">Един-два реда, които обясняват за кого е страницата и какво ще намери посетителят тук.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/kontakt/">Основно действие</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/za-bapo/">Второ действие</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"46%","className":"bapo-hero__media"} -->
<div class="wp-block-column is-vertically-aligned-center bapo-hero__media" style="flex-basis:46%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="/wp-content/themes/bapo/assets/img/placeholder.svg" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"bapo-hero__badge","layout":{"type":"constrained"}} -->
<div class="wp-block-group bapo-hero__badge"><!-- wp:paragraph -->
<p><strong>Кратък акцент</strong>Една линия пояснение</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
