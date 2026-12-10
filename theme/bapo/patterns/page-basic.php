<?php
/**
 * Title: Страница: заглавие + текст + покана
 * Slug: bapo/page-basic
 * Description: Начало за нова страница.
 * Categories: bapo-pages
 * Keywords: страница, шаблон
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package bapo
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bapo-page-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bapo-page-hero"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Раздел</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Заглавие на страницата</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Въвеждащ текст.</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"bapo-section-block","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bapo-section-block"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Подзаглавие</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Текст на страницата.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"bapo-section-block bapo-cta-wrap","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bapo-section-block bapo-cta-wrap"><!-- wp:group {"align":"wide","className":"bapo-cta-band","backgroundColor":"plum-900","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide bapo-cta-band has-plum-900-background-color has-background"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Контакт</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Имате въпроси?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Пишете ни — ще отговорим.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-light"} -->
<div class="wp-block-button is-style-light"><a class="wp-block-button__link wp-element-button" href="/kontakt/">Свържете се с нас</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
