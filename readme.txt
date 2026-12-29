=== Base Layr ===
Contributors: thomasguillot
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A quiet, neutral theme for product sites and small shops, with sections, shop pages and a checkout that match.

== Description ==

Base Layr is a quiet, neutral block theme for small software products and small shops. It has the parts of a product site, such as heroes, a bento grid, pricing, a comparison table and a changelog. With WooCommerce, the shop, the cart, the checkout and the account pages match them.

The starting point is grayscale, with hairline borders, soft corners and compact controls. Choose light or dark and the corners, then a palette if you want color, and every block follows.

Under Appearance, Editor, Styles:

* Styles: Default, which is light, and Dark, each also with sharp or round corners.
* Palettes: Neutral, Blue, Violet, Rose, Red, Orange and Emerald. All have the same plain grays, and the color is for buttons, links in text and focus rings. WordPress lists Neutral as Default. Every palette works in Light and Dark.

Pick the style first, then the palette. A style replaces the palette; a palette leaves the style alone.

Patterns: two heroes, a bento grid, a feature grid, stats, a logo cloud, a testimonial wall and a large testimonial, questions and answers, pricing cards, a comparison table, a changelog, a team grid, contact, a newsletter band, a call to action, a text with a picture, steps, selected work, the latest posts, and a showcase of the block styles. There are two headers and two footers. A new page offers full pages to start from, such as Home Page, About Page, Services Page, Work Page, Pricing Page, Contact Page and Event Page. Gray pictures hold the place for yours: select one and choose Replace.

With the plugin Simple Logo Gallery active, the Logo Cloud pattern inserts its block with six placeholder logos. The theme does not need the plugin.

Section styles for the Group block, Inverted, Muted and Inset, give a page rhythm. Other block styles cover buttons, cards, badges, alerts, frames, icons, lists, quotes, tables and search.

Set a logo in the Site Editor under Design, Identity, and both headers show it before the site title. If the logo holds the name already, remove the Site Title block from the header.

The search icon in the header opens a search box, also with Ctrl+K or ⌘K. It shows pages, posts and products while you type. The results come from your own site, no other service is involved. The icon is the Search block with the Icon style. Pick the Default style to have a field instead.

The Page, No Title template is for pages whose content brings its own heading. A page that opens with a full-width section with a heading of its own needs no other template: the Pages template shows no title there. On small screens the menu opens as a sheet, which is the Navigation Overlay template part and can be edited in the Site Editor. Both headers switch to this overlay menu from 600 to 959 pixels wide as well.

The contact and newsletter patterns use links and buttons, not a form. Put a form block from a plugin in their place if you have one.

== WooCommerce ==

The theme works without WooCommerce. The shop needs WooCommerce 11.4 or later: there is no support for older versions. With it, the shop is designed in the same style, in every palette, in Light and Dark and with every corner option. Tested with WooCommerce 11.4.1.

* Templates: product catalog, product categories, tags, brands and attributes, product search, single product, cart, checkout, order confirmation, my account and coming soon. The mini cart and the checkout header are template parts.
* Patterns, in the Base Layr Shop category: a product hero, featured products, new arrivals, best sellers, a category grid, shop by category, a sale banner, customer reviews, shipping and returns, and six shop home pages. They fill themselves with your products, categories and reviews. A section about a sale, featured products, best sellers or reviews shows once your shop has them.
* The shop page has filters for the first three product attributes. You can add more in the Site Editor.
* Both headers show an account link and the cart. The search finds products too, with their prices.

While WooCommerce is not active, its styles do not load and its templates and patterns do not show in the editor, apart from any templates you have edited. On saved pages the products do not show then, and neither does the message for a list without products. What you put there yourself stays. A shop section that has only the texts of the theme goes whole. When something of your own is in it, its headings and texts stay with it, and only the buttons See all products and Shop the sale go.

== Documentation ==

How to set up the theme and change it, step by step and with pictures: https://base-layr-wp.space.fast

For AI assistants, a list of all the documentation pages: https://base-layr-wp.space.fast/llms.txt

== Frequently Asked Questions ==

= My page shows its title above a pattern. How do I hide it? =

A page that opens with a full-width section with a heading of its own shows no title by itself, such as with the heroes, the full pages, Team Grid or Pricing Cards. Put a paragraph before the section to show the title. For other pages, open the page settings and choose the Page, No Title template. A page set as the homepage never shows its title.

= I picked a palette and nothing changed. Why? =

The palettes use modern CSS color functions. WordPress removes those when the person saving is not allowed to post unfiltered HTML, which is the case for site administrators on a multisite network. A network administrator can apply the palette.

= Why does my header have a menu button on a tablet? =

Both headers switch to the overlay menu from 600 to 959 pixels wide, where a row of menu links would not fit next to the rest of the header.

= Which browsers does it need? =

Colors use the CSS light-dark() function, which Chrome and Edge 123, Firefox 120 and Safari 17.5 and later support.

== Changelog ==

= 1.1.1 =
* In the Site Editor, the headers show a logo without a set width at the size it has on your site. A square or tall logo no longer has an empty box around it that pushes the site title away. Set the first width under Image width in the sidebar: the handles to drag show after that.
* On a phone with larger text, the headers show the title of the site again, every button stays on the screen, and the header scrolls away with the page.
* With larger text, the shop, the cart, the checkout, the order confirmation and the account no longer scroll sideways. Prices, buttons and tables stack where they do not fit, also in the cart that opens beside a page, and the text of the cart grows with the rest.
* On a narrow phone, a long price no longer pushes the cart sideways, and the cart that opens beside a page no longer cuts it off.
* With reduced motion set on the device, the label of Add to cart changes without sliding, and nothing else of WooCommerce moves.
* Product Hero and Shop Home Page lead with a product that can be bought. One that is sold out or has no price shows only when nothing else is left.
* While WooCommerce is turned off, what you put in a shop section or beside a product yourself stays on the page, also a text or a link you changed. Version 1.1.0 left it out.
* Header with a Button holds a placeholder instead of made-up news.
* Words that would bind you are in brackets in the sample texts, so that you do not publish them by accident: in Hero, Split, Steps, Text and Picture, Pricing Cards, Questions and Answers, Contact, and the Services, Work, Pricing and Contact pages.
* Component Showcase holds every block style.
* The readme links to the documentation.

= 1.1.0 =
* A new page offers full pages to start from, such as Home Page, About Page, Services Page, Work Page, Pricing Page, Contact Page and Event Page.
* New patterns: Text and Picture, Steps, Selected Work and Latest Posts. Their pictures show made-up work, such as a book, a poster and business cards, and follow light and dark, until you replace them with your own.
* The button of Latest Posts finds the page of your posts by itself, and does not show while there is none.
* A shop has six home pages to start from: Shop Home Page, which leads with one product and a button to its page, and Story, Index, Letter, Price List and Newest Largest.
* Category Grid fills its row when your shop has fewer than four categories.
* While WooCommerce is turned off, shop sections on your pages do not show, instead of showing the title of the page as a product. What you added to them yourself stays.
* Shop patterns are listed under Base Layr Shop only, no longer under Base Layr too.
* A page that starts with a full-width section with a heading of its own shows no page title above it. This changes pages you already have too.
* The page title lines up with a full-width section below it.
* With the plugin Simple Logo Gallery active, the Logo Cloud pattern inserts its block with six placeholder logos.
* The screenshot shows the homepage of the demo.
* The checkout, the order confirmation and the product page use the words of WooCommerce, such as Order details and You may also like.
* A search without results suggests another word in the search box too, and the coming soon page no longer promises a day.
* On a phone, the heading of the coming soon page no longer touches the edges of the screen.
* The search box no longer offers to show all results when it finds nothing.
* The sample texts of the patterns agree with each other and are in US English throughout.

= 1.0.2 =
* Seven palettes instead of 24: Neutral, Blue, Violet, Rose, Red, Orange and Emerald. The other grays are gone, Red is new and Rose is a pink now. A site that uses an earlier palette keeps its colors.
* The search in the header is an icon that opens a search box, with results while you type. The Search block has a new style for it, Icon. Header with a Button has the icon too.
* The small-screen menu hides its search field while the header has the search icon. Headers and menus you have saved stay as they are, with their search field.
* Product Hero and Shop Home Page no longer pick a product that is hidden from the shop or protected by a password.
* Best Sellers shows only when a product it can list is sold. Sales of hidden or out of stock products no longer put it over products nobody has bought.
* An empty blog, archive or category says that there is nothing yet. Another word or fewer filters are only suggested after a search or a filter.
* On phones, table cells with sentences wrap instead of running off to the side.
* Category Grid added before your first category fills up once you have categories.
* Shipping and Returns holds placeholders in brackets instead of made-up terms, so that no shop publishes terms it did not write.
* The default product category counts as a category once you rename it. The Shop by Category section leaves it out while it is still "Uncategorized".
* The description of Product Hero says where to pick another product.
* Both footers have a Back to top link. A footer you have saved stays as it is.
* Buttons, menus and the cart move at one pace. Buttons shrink a little when pressed, and the small-screen menu slides in. With reduced motion set on the device, they do not move.
* The screenshot shows the name of the theme.
* accessibility.txt sends problem reports to the support forum only.

= 1.0.1 =
* The headers and the checkout header show your logo, once you set one.
* Shop Home Page now holds one product, your categories and your newest products. It no longer announces a sale, reviews or shipping terms. Those sections are still there as patterns of their own.
* Shop sections about a sale, featured products, best sellers, categories or reviews show only when your shop has them. An empty shop says that there are no products yet.
* Product Hero shows your newest product if you add the pattern before your first product.
* The two heroes, Product Hero and Shop Home Page start with the main heading of the page.
* Clearer messages when a search or a filter finds nothing.
* Block styles are listed with the basic one first, then its variants. The Muted style of the Group block is now called Panel, Muted.
* The gray called Accent in the list of colors is now called Hover.
* A new screenshot, which shows a pattern of the theme, and a new description.

= 1.0.0 =
* First version.
* Styles: Light and Dark, each with default, sharp or round corners.
* Palettes: four base colors, each alone or with one of five accents, working in Light and Dark.
* Section styles for the Group block: Inverted, Muted and Inset.
* Sixteen section patterns, a component showcase, two headers and two footers.
* Block styles for buttons, cards, badges, alerts, frames, grids, icons, lists, quotes, tables and search.
* Templates for posts, pages, archives, search and the not-found page, and Page, No Title for pages that bring their own heading.
* Right-to-left support through logical CSS properties.
* A themed small-screen menu: the Navigation Overlay template part, a sheet with the menu and the search field.
* WooCommerce: templates for the whole shop, a mini cart, styles for its blocks and account pages, and ten shop patterns. Nothing of it loads while WooCommerce is not active.
* Interaction states (hover, focus, active, placeholder) are set in theme.json, where the Styles panel can edit them.
* Accessibility pass: see accessibility.txt for what was tested and what was not.

== Copyright ==

Base Layr WordPress Theme, (C) 2026 Thomas Guillot.
Base Layr is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

This theme bundles the following third-party resources:

Geist and Geist Mono fonts
Copyright 2024 The Geist Project Authors (https://github.com/vercel/geist-font)
License: SIL Open Font License, Version 1.1 (see assets/fonts/geist/OFL.txt and assets/fonts/geist-mono/OFL.txt)
Source: https://www.npmjs.com/package/@fontsource-variable/geist and https://www.npmjs.com/package/@fontsource-variable/geist-mono (version 5.3.1)

shadcn/ui: color, radius and shadow token values of its neutral base color and its blue, violet, red, orange and emerald themes, rewritten in theme.json and styles/, some of them changed for contrast. No code from the project is included. This theme is not affiliated with or endorsed by shadcn/ui.
Copyright (c) 2023 shadcn
License: MIT License
Source: https://github.com/shadcn-ui/ui

Lucide: the check mark of lists and the chevron of questions, menus and lists to choose from, both in style.css. Both come from Feather.
Copyright (c) 2026 Lucide Icons and Contributors
Copyright (c) 2013-present Cole Bemis (Feather)
License: ISC License, and MIT License for the icons from Feather
Source: https://lucide.dev

WordPress icons: the search icon and the close icon of the search box, in inc/search.php and assets/css/search.css
Copyright 2016-2026 by the contributors to Gutenberg
License: GNU General Public License v2 or later
Source: https://github.com/WordPress/gutenberg/tree/trunk/packages/icons

The file structure follows Ipsum, the WordPress 7.2 default theme
Copyright 2026 WordPress.org and contributors
License: GNU General Public License v2 or later
Source: https://wordpress.org/themes/ipsum/

The two eyes that show and hide a password, in assets/css/woocommerce-account.css
Drawn for this theme.
Copyright 2026 Thomas Guillot
License: GNU General Public License v2 or later

The six placeholder logos in assets/logos/, of made-up companies
Drawn for this theme. The lettering is outlines of the Geist font, see above.
Copyright 2026 Thomas Guillot
License: GNU General Public License v2 or later

The placeholder pictures and drawings in assets/pictures/, of made-up work and places
Made for this theme, without pictures, models or textures of others. The lettering in them is set in the Geist font, see above.
Copyright 2026 Thomas Guillot
License: GNU General Public License v2 or later

screenshot.png shows the homepage of the demo site of the theme. Its text and the picture of a website in it were made for the demo, and do not come with the theme.
Copyright 2026 Thomas Guillot
License: GNU General Public License v2 or later
