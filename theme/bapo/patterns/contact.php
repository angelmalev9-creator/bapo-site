<?php
/**
 * Title: Контакти и форма
 * Slug: bapo/contact
 * Description: Адрес, имейл и работно време + място за форма.
 * Categories: bapo-sections
 * Keywords: контакт, форма
 * Viewport Width: 1400
 *
 * @package bapo
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bapo-section-block","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bapo-section-block"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"38%","className":"bapo-contact-cards"} -->
<div class="wp-block-column bapo-contact-cards" style="flex-basis:38%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bapo-icon-img"} -->
<figure class="wp-block-image size-full bapo-icon-img"><img src="/wp-content/themes/bapo/assets/icons/map-pin.svg" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Адрес</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>гр. София, ул. Фритьоф Нансен 23</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bapo-icon-img"} -->
<figure class="wp-block-image size-full bapo-icon-img"><img src="/wp-content/themes/bapo/assets/icons/mail.svg" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Имейл</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="mailto:info@bapo.bg">info@bapo.bg</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bapo-icon-img"} -->
<figure class="wp-block-image size-full bapo-icon-img"><img src="/wp-content/themes/bapo/assets/icons/clock.svg" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Работно време</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Понеделник – Петък, 08:00–18:00</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Изпратете запитване</h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[gravityform id="1" title="false" description="false" ajax="true"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
