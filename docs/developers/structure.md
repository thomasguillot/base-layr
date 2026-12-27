# How the theme is built

Where things are, and what writes what.

The folder is the theme: there is no bundler.

## Generated files

Two scripts write part of the theme:

| Script | Writes |
| --- | --- |
| `bin/build-theme-json.py` | `theme.json`, `styles/*.json`, `styles/colors/` and `styles/blocks/` |
| `bin/build-patterns.py` | Every section pattern in `patterns/`, and the product cards in `patterns/hidden-shop-products.php` and `patterns/hidden-single-product.php` |

Do not edit those by hand. Change the script, then run `npm run build`, or both scripts with Python 3 and nothing else. The scripts do not delete files that they no longer write.

Written by hand: `style.css`, `assets/css/`, `assets/js/`, `functions.php`, `inc/`, `templates/`, `parts/`, the rest of the two shop files, and the headers, footers, navigation overlay, component showcase and `hidden-*` patterns. `npm run test:generated` fails when a generated file differs from what the scripts write.

## Where to look

- **A color, font, size, space or block style:** `bin/build-theme-json.py`.
- **The blocks on a page:** the pattern behind the template. Most templates are one line that points to a `hidden-*` pattern.
- **A section pattern:** its function in `bin/build-patterns.py`.
- **What `theme.json` cannot express:** `style.css` and `assets/css/`.
- **PHP:** `functions.php` and `inc/`. Each function is only defined if it does not exist yet.

## Colors

Each color of a palette holds its light and dark value in one CSS `light-dark()` function. A style sets `settings.custom.colorScheme`, which `style.css` passes to `color-scheme`. The **Section, Inverted** style flips it, and everything inside follows.

## Search

The search icon is the core Search block with the **Icon** block style, `is-style-icon`.

| File | What it holds |
| --- | --- |
| `inc/search.php` | Turns the block into a button, and prints the dialogs in the footer of the page |
| `assets/js/search.js` | A script module: opens the dialog, asks for results, handles the keys |
| `assets/css/search.css` | The button, the dialog, and the icon in the editor |

The script and the stylesheet load only on pages with such a block. The button submits an empty search to the search page. The script takes over when it has loaded, so the icon works without it.

Results come from `/wp/v2/search`, one request for each of pages and posts and one for the other post types. That route also returns products hidden from the shop’s search, so product results go through `/wc/store/v1/products` as well, which leaves them out and has the prices. Requests are sent as a visitor, so nobody sees more than the public does.

Blocks with the same label, placeholder and query share a dialog. A block with a post type in its query searches only that type.

## WooCommerce

| File | What it holds |
| --- | --- |
| `inc/woocommerce.php` | Loaded with WooCommerce: theme support, the stylesheets, the templates for the account page and for a shop used as the homepage, hiding of empty shop sections, and a few additions to the account pages |
| `inc/no-woocommerce.php` | Loaded without it: takes the shop patterns and templates out, apart from templates the site owner edited |
| `assets/css/woocommerce.css` | Account and cart links in the header, mini cart, notices and product blocks. On every page |
| `assets/css/woocommerce-checkout.css` | Cart, checkout and order confirmation. On those pages only |
| `assets/css/woocommerce-account.css` | The account, and the forms, tables and addresses WooCommerce prints there and on order pages. On the account, cart and checkout pages, and where an order can be tracked |

`templates/single-product.html` names the header and footer itself. WooCommerce wraps the rest of that template in a group, and the header has to stay outside it to stick to the top. In `patterns/hidden-single-product.php` the thumbnails come before the large picture. The other way around, the Tab key goes in circles between the two.

The sections of the shop patterns that need something from the shop carry the class `base-layr-shop-section`. `inc/woocommerce.php` leaves such a section out while there is nothing for it. A section in which the site owner replaced the shop block, or added a block, always shows.

## Stylesheets

`style.css` and `assets/css/` have no comments. These are the reasons a rule does not show:

- Shop selectors start with `:root` where they have to outrank a WooCommerce rule, whatever order the stylesheets load in.
- Core makes menu links inherit the color of the Navigation block. The color rules for hovered, focused and current links repeat `.wp-block-navigation-item__content` to outrank it. Other links inherit, so the block’s color settings work. Submenus are the exception: they have their own background, so when only the menu’s text color is set, their links use the `popover-foreground` color.
- Buttons and fields show focus with a shadow and keep a transparent outline. Forced-colors mode drops the shadow and paints the outline.
- The logo and site title in the header take at most 40% of the row from 600px, and the title shows three lines at most, so that a long name leaves the search, account, cart and menu in reach.
- The header rules for `base-layr-header-search` and `base-layr-header-shop` are for headers saved with an earlier version, which have a search field.
- Below 960px the menu button comes last in the header, by `order`. `reading-flow` makes the Tab key follow, in the browsers that have it.
- The header has no backdrop filter while the small-screen menu is open. A filter would confine the fixed sheet to the header’s box.
- The indent of lists and the line of quotes are set here because `theme.json` can only say left or right, not the side reading starts from.

## Checks

The [README](../../README.md#development) lists the commands, the tests and how releases work.
