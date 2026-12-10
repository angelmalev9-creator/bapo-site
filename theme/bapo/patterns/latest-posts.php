<?php
/**
 * Title: Последни публикации
 * Slug: bapo/latest-posts
 * Description: Три последни публикации от блога и бутон към всички.
 * Categories: bapo-sections
 * Keywords: блог, новини, публикации
 * Viewport Width: 1400
 *
 * @package bapo
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bapo-section-block","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bapo-section-block"><!-- wp:group {"className":"bapo-heading-center","layout":{"type":"constrained"}} -->
<div class="wp-block-group bapo-heading-center"><!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
<p class="has-text-align-center is-style-eyebrow">Блог и новини</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Последни публикации</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:bapo/posts {"count":3,"align":"wide"} /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/novini/">Всички публикации</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
