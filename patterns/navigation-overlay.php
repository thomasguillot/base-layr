<?php
/**
 * Title: Navigation Overlay
 * Slug: base-layr/navigation-overlay
 * Categories: navigation
 * Block Types: core/template-part/navigation-overlay
 * Description: The small-screen menu as a sheet: the site title and a close button, the menu as a column of ghost items, and a search field, which shows when the header has no search icon.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":<?php echo serialize_block_attributes( _x( 'Navigation Overlay', 'Name of the navigation overlay group', 'base-layr' ) ); ?>},"className":"base-layr-sheet","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"backgroundColor":"background","textColor":"foreground","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-sheet has-foreground-color has-background-background-color has-text-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","showSubmenuIcon":false,"submenuVisibility":"always","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.125rem"}},"ariaLabel":<?php echo serialize_block_attributes( _x( 'Menu', 'Accessible name of the navigation inside the small-screen menu', 'base-layr' ) ); ?>} /-->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Site search', 'base-layr' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search…', 'base-layr' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'base-layr' ) ); ?>,"buttonPosition":"no-button","className":"base-layr-sheet-search"} /--></div>
<!-- /wp:group -->
