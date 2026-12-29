<?php
/**
 * Title: Questions and Answers
 * Slug: base-layr/faq
 * Categories: base-layr, text, about
 * Keywords: faq, questions, answers, accordion, help, support
 * Viewport width: 1280
 * Description: A heading and a contact button beside a list of questions that open to show their answers. The text is a sample. Replace all of it before you publish, above all what is in brackets.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:group {"className":"base-layr-sticky","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-sticky"><!-- wp:heading {"fontSize":"display-sm"} -->
<h2 class="wp-block-heading has-display-sm-font-size"><?php esc_html_e( 'Questions people ask first', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead","fontSize":"base"} -->
<p class="is-style-lead has-base-font-size"><?php esc_html_e( 'Something else on your mind? A person answers [the same working day].', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Ask us', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary><?php esc_html_e( 'Can I try it with real jobs?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. The trial is the full product for 30 days. Anything you enter stays when you pick a plan.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Do my customers need an account?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'No. They get a link by text or email, where they can accept a quote, pay or change a time.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'What happens to my data if I leave?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'You can export customers, jobs and invoices as spreadsheets at any time. We delete our copy [60 days] after you close the account.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Does it work with my accounting software?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'It sends invoices and payments to the common accounting packages every night. You can also download them.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Is there a contract?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'No. Plans are monthly, or yearly with two months free, and you can cancel [from the settings page].', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
