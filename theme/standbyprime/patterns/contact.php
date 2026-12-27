<?php
/**
 * Title: StandbyPRIME - Contact
 * Slug: standbyprime/contact
 * Categories: standbyprime
 * Description: Page banner, request-service form (demo only) and contact details.
 */
?>
<!-- wp:group {"align":"full","className":"sp-hero","gradient":"hero","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sp-hero has-hero-gradient-background has-background" style="padding-top:4rem;padding-bottom:4rem"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Request Service</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">Generator down right now? Call or text us any time, day or night. For everything else, send the details and we'll get back to you.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:4rem;padding-bottom:4rem"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:html -->
<form class="sp-form" onsubmit="alert('Demo form: not connected to email yet.');return false;">
<div class="sp-row"><div><label for="sp-name">Name</label><input id="sp-name" type="text" required></div><div><label for="sp-phone">Phone</label><input id="sp-phone" type="tel" required></div></div>
<div class="sp-row"><div><label for="sp-email">Email</label><input id="sp-email" type="email"></div><div><label for="sp-type">Service needed</label><select id="sp-type"><option>Emergency repair</option><option>Maintenance / tune-up</option><option>Inspection</option><option>Battery or transfer switch</option><option>Other</option></select></div></div>
<div class="sp-field"><label for="sp-gen">Generator make / model (if known)</label><input id="sp-gen" type="text"></div>
<div class="sp-field"><label for="sp-msg">What's happening?</label><textarea id="sp-msg" rows="5"></textarea></div>
<button type="submit">Send Request</button>
</form>
<!-- /wp:html --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:group {"className":"sp-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"}}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
<div class="wp-block-group sp-card has-light-background-color has-background" style="padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Contact</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Phone:</strong> <a href="tel:+18043127473">(804) 312-7473</a><br><strong>Email:</strong> <a href="mailto:admin@standbyprime.com">admin@standbyprime.com</a><br><strong>Hours:</strong> Mon&ndash;Fri 8:00 AM&ndash;5:00 PM<br><strong>Emergency service:</strong> Open 24/7, call or text (804) 312-7473<br><strong>Area:</strong> Richmond, VA &amp; surrounding areas</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
