# Demo site

Base Layr, the agency, is a fictional web design and development agency in the fictional town of Marlow Falls. The content here fills a WordPress site with it, so the theme can be checked and screenshots retaken after a change. All people, clients and contact details are made up. `demo/` is listed in `.distignore` and is not part of a release.

## Seed an env

Use a WordPress site with no content of its own, with this theme available as `wp-content/themes/base-layr`. In the commands below, replace `<container>` with the env's container name.
```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin deactivate --all --allow-root && wp theme activate base-layr --allow-root"
docker exec <container> sh -c "cd /var/www/html && wp eval-file wp-content/themes/base-layr/demo/seed.php --allow-root"
```

The first command is for setting the site up. To seed again, run only the second: on a site with the shop, the first would deactivate WooCommerce.

The seed also puts two files in `wp-content/mu-plugins/`: [`static-export-switch.php`](static-export-switch.php), for the [static copy](#static-copy), and [`demo-site.php`](demo-site.php). The second shows a drawing in place of every Gravatar, so that no page loads anything from another server. It also keeps WooCommerce from scaling images: the demo images have one size each, because scaling them is the slowest part of a start in Playground.

Running the seed again restores the demo content and creates no duplicates. It overwrites edits made in wp-admin to the items it created, so make lasting changes in the files here.

The two seed scripts share `helpers.php`.

## Add the shop

The shop needs WooCommerce, and it goes on top of the site: run `seed.php` first. The demo that visitors get has both.

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin install woocommerce --activate --allow-root"
docker exec <container> sh -c "cd /var/www/html && wp eval-file wp-content/themes/base-layr/demo/seed-shop.php --allow-root"
```

It creates 12 products in 4 categories, 13 reviews, shipping rates, two ways to pay that need no account (bank transfer and pay on delivery), the coupon `WELCOME10`, the shop pages and one page for each Shop Home Page pattern. It puts Shop in the menu before Contact, with those pages below it. One product has variations, one is out of stock and one, a book, has to be shipped. Running it again restores the products and creates no duplicates. Orders are left alone.

Once the shop is seeded, `seed.php` keeps Shop in the menu, so the two can be run again in either order. To go back to the site without a shop, deactivate WooCommerce and run `seed.php`, which also drafts the pattern pages.

## Screenshots

To take screenshots in another style, pick it under Appearance, Editor, Styles. Pick the palette after the style.

## Try it locally in Playground

[`blueprint-local.json`](blueprint-local.json) does what `../blueprint.json` does, but uses your checkout in place of GitHub. It needs Node.js. From the repository root, run:

```sh
npx @wp-playground/cli@latest server --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/base-layr
```

Open the address it prints. The mount is writable, so changes made to theme files inside Playground change your checkout. A change to the steps in `../blueprint.json` needs the same change here.

`../blueprint.json` is the whole demo, with the shop. It runs `seed.php` before it installs WooCommerce, which starts faster. `../blueprint-shop.json` has the same steps and stays for now, because published pages link to it.

To try the theme without WooCommerce, use [`blueprint-no-shop-local.json`](blueprint-no-shop-local.json) in the command above.

## Author photos

The authors' photos come from the [Simple Local Avatars](https://wordpress.org/plugins/simple-local-avatars/) plugin. Install it before seeding:

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin install simple-local-avatars --allow-root"
```

The seed activates it, imports the photos and assigns them. Without the plugin, the seed warns and carries on without photos.

## What the site contains

- Title, tagline, `/%postname%/` permalinks and six posts per page, so the blog has two pages.
- Pages: Home (front page), Work, Services, Pricing, About, Workshops, Contact and Blog (posts page). Workshops is below About in the menu.
- With the shop, six pages from the Shop Home Page patterns, below Shop in the menu.
- 8 posts in 4 categories, with tags, excerpts and featured images.
- 3 authors with photos: Dana Okafor, Miles Harding and Lena Ortiz.
- 5 comments on two posts, one of them a reply.
- One navigation menu, used by the header, the footer and the small-screen menu.
- The default "Hello world!" post, "Sample Page" and any other published navigation menu are set to draft.

## Files

| Path | What it holds |
| --- | --- |
| `seed.php` | Creates and updates the site. |
| `seed-shop.php` | Adds the shop. Runs after `seed.php`. |
| `content/data.php` | Titles, authors, dates, categories, tags, excerpts, comments and menu. |
| `content/pages/`, `content/posts/` | Block markup, one file per page or post, named by slug. |
| `content/shop/` | The shop: `data.php` holds products, categories, attributes, reviews and the coupon, and each `.html` file a product's long description or the shop terms. |
| `media/` | The images. |
| `media/avatars/` | Author photos. These are photographs, not rendered from `media-src/`. |
| `media-src/` | HTML sources of the images, one file each, and the stylesheets they share. Product images start with `shop-`. |
| `render-media.sh` | Renders the sources to `media/`. |

In the block markup, `{{pattern:name}}` is replaced by a pattern of the theme, `{{url:slug}}` by a page's address, and `{{image_url:name}}` and `{{image_id:name}}` by the matching image from `media/`.

Every page but Home and Blog uses the theme's "Page, No Title" template, because its content brings its own heading.

Latest Posts on the homepage, Workshops and the shop pages from patterns are read from the theme when the seed runs, so they follow it. Their texts are in `seed.php` and `content/shop/data.php`, and the seed warns when a pattern no longer has a text that it replaces. The other pages use copies of the theme's pattern markup and section styles with the agency's own text. A change to a pattern does not reach them; update the content files if the markup changes.

## Dates

The dates in the content files are of 2026. The seed moves those of posts, comments, products and reviews forward by whole weeks, so that the newest is recent and every weekday stays. The workshop dates are the second Friday of each of the next four months, and the price list shows the current month.

## Images

The images are HTML and CSS rendered at 1600 x 900, or 1600 x 1600 for products, with the theme's tokens and bundled fonts. A source sets its size in its viewport tag. After changing a source, render the images again from the theme folder on your computer, then run the seed. Rendering needs Google Chrome or Chromium; seeding does not.

```sh
demo/render-media.sh
demo/render-media.sh work-orchard studio-hero
```

The first line renders every image, the second only the ones named. Set `CHROME` to the browser binary if the script does not find it.

The seed replaces an image in the media library when its file has changed. If an image shows something else after a change, update its description in `content/data.php`, which is its alternative text, and the `alt` in the page that uses it.

The photos in `media/avatars/` are not rendered, and `visitor.svg` there is drawn by hand. Some of the images include them, so render those again if a photo changes.

## Credits

The author photos in `media/avatars/` are from Pexels and are used under the [Pexels License](https://www.pexels.com/license/). They are part of the demo only, not of the shipped theme. They show real people who have no connection with the fictional ones named here.

| Used for | Photographer | Photo |
| --- | --- | --- |
| Dana Okafor | Andrea Piacquadio | https://www.pexels.com/photo/woman-in-black-crew-neck-shirt-wearing-silver-framed-eyeglasses-3765151/ |
| Miles Harding | Daniel & Hannah Snipes | https://www.pexels.com/photo/professional-headshot-of-smiling-businessman-30004315/ |
| Lena Ortiz | Daniel & Hannah Snipes | https://www.pexels.com/photo/professional-headshot-of-smiling-woman-in-black-top-30004320/ |

## Static copy

[`export-static.py`](export-static.py) saves the running demo, as a signed-out visitor sees it, as plain files for a static host. It needs Python 3 only. From the repository root, run:

```sh
demo/export-static.py https://base-layr.test https://base-layr-wp.space.fast
```

The first address is the demo site, the second the address the copy will be served from. The files go to `demo/.export/`, which Git ignores. To use another folder, give it as a third argument. The folder is emptied first, except for a `.spacefast/` folder, and the script refuses to empty one it did not make. It prints a summary and exits with an error if a URL fails or the demo's address is still in the output.

The copy shows the style the site has saved, and leaves out the shop. Two options change that:

- `--style light` exports the theme's default look (Light, Neutral palette, default corners), whatever style the site has saved
- `--shop` includes the shop. A cart and a checkout need a server, and the script does not handle them

```sh
demo/export-static.py https://base-layr.test https://base-layr-wp.space.fast --style light
```

Without the shop, the copy has no shop, shop terms, cart, checkout, account, product or pattern shop pages, no Shop menu item, no cart or account icons and no WooCommerce files. The summary lists any link to the shop that is left, for example one written into a post, and the script exits with an error.

Both work through [`static-export-switch.php`](static-export-switch.php), a must-use plugin that the seed installs. It only acts on requests that carry the script's cookie, and saves nothing, so visitors see the site as before. Anyone who sends the cookie gets the same view, so keep it to demo sites. On a site seeded before it existed, or after changing it, copy it by hand:

```sh
docker exec <container> sh -c "cd /var/www/html && mkdir -p wp-content/mu-plugins && cp wp-content/themes/base-layr/demo/static-export-switch.php wp-content/mu-plugins/base-layr-static-export-switch.php"
```

These are also left out or changed:

- Feeds, the REST API, oEmbed, RSD, shortlink and pingback links, the generator tag and prefetch rules
- The author archive of any account with no posts
- Comments: the form is shown, but its button is disabled
- Search: the search icon and every search field open one sample results page, `/search/`, with posts matching "site". Choose another word with `--search`. Only the first page of results is kept

Every page asks search engines not to index it, and `robots.txt` disallows everything. The host must serve `404.html` for missing pages.

The script only writes files. Publishing them is a separate step, done by hand.
