<?php
/**
 * Title: Event Page
 * Slug: base-layr/page-event
 * Categories: base-layr
 * Keywords: event, dates, tickets, theater, concert, workshop, market, open day, full page
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: A page for one event: every date is a very large number with its time and its tickets. Duplicate a date, or delete one. A date that is sold out or over is crossed out.
 *
 * @package Base_Layr
 * @since Base Layr 1.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"fontSize":"display-lg"} -->
<h1 class="wp-block-heading has-display-lg-font-size"><?php esc_html_e( 'Open Workshop', 'base-layr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"lg"} -->
<p class="has-lg-font-size"><?php esc_html_e( 'Come in, look around and try a tool. [Place and town]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"base-layr-dates","layout":{"type":"grid","minimumColumnWidth":"9rem"}} -->
<div class="wp-block-group alignwide base-layr-dates"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php /* translators: The strong tag holds the large number: the day in one or two digits. */ echo wp_kses_data( __( 'Friday, March <strong><s>12</s></strong>', 'base-layr' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '2 PM to 6 PM', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Sold out', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php /* translators: The strong tag holds the large number: the day in one or two digits. */ echo wp_kses_data( __( 'Saturday, March <strong>13</strong>', 'base-layr' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '10 AM to 4 PM', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Tickets for Saturday, March 13', 'base-layr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php /* translators: The strong tag holds the large number: the day in one or two digits. */ echo wp_kses_data( __( 'Sunday, March <strong>14</strong>', 'base-layr' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '10 AM to 4 PM', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Tickets for Sunday, March 14', 'base-layr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php /* translators: The strong tag holds the large number: the day in one or two digits. */ echo wp_kses_data( __( 'Friday, March <strong>19</strong>', 'base-layr' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '2 PM to 9 PM', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Tickets for Friday, March 19', 'base-layr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"wide","style":{"typography":{"fontWeight":"600"}},"fontSize":"display-sm"} -->
<p class="alignwide has-display-sm-font-size" style="font-weight:600"><?php esc_html_e( 'Bring something that is broken. We look at it together, and some of it goes home mended.', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php esc_html_e( 'Tickets', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[Price], or [price] for children. [Until when people can return a ticket, and how.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php esc_html_e( 'What to expect', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Doors open at [time]. Stay for ten minutes or until we close. There is [coffee, music, a table for children].', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php esc_html_e( 'Getting here', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[Street and number], near [stop or parking]. The way in is [without steps]. Questions? Call [phone number].', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
