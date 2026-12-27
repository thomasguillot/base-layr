# Base Layr

A quiet, neutral WordPress block theme for small software products and small shops. It has the parts of a product site, from heroes to pricing and changelogs, and WooCommerce pages that match them. Choose light or dark and the corners, then a gray and an accent; every block and every pattern follows. No build step: the folder is the theme.

## Make it yours

Everything is under Appearance, Editor, Styles. Pick a style first, then a palette: a style replaces the palette, and a palette leaves the style alone.

| Choice | Options | Where |
| --- | --- | --- |
| Mode and corners | Light (the default) or Dark, each with default, sharp or round corners | Browse styles |
| Gray | Neutral (the default), Zinc, Stone, Slate | Palettes |
| Accent | None (the default), Blue, Violet, Rose, Orange, Emerald | Palettes, combined with each gray |

A palette holds a light and a dark value for each color in one CSS `light-dark()` function, so the same palette works in both modes.

Three styles on the Group block give a page rhythm: **Section, Inverted** (dark on a light site, light on a dark one), **Section, Muted** and **Section, Inset**. Everything inside follows.

The patterns are in the **Base Layr** category of the inserter. The Header and Footer template parts each have a second design under Replace. Both headers switch to the overlay menu from 600px to 959px wide, as well as on small screens.

## WooCommerce

With WooCommerce active, the theme brings templates for the shop, its categories, tags, brands and attributes, product search, a product, the cart, the checkout, the order confirmation, the account and the coming soon page, and a pattern category of its own, **Base Layr Shop**. The shop page has filters for the first three product attributes; add more in the Site Editor. Both headers gain an account link and the cart, and the Page List block leaves out the cart, checkout and account pages. Tested with WooCommerce 11.4.1.

Without WooCommerce none of this loads: no stylesheet, no shop patterns, and the shop templates stay out of the Site Editor, apart from any you have edited.

| File | What it holds |
| --- | --- |
| `inc/woocommerce.php` | Loaded with WooCommerce: theme support, the stylesheets, the templates for the account page and for a shop used as the homepage, and a few additions to the account pages |
| `inc/no-woocommerce.php` | Loaded without it: takes the shop patterns and templates out |
| `assets/css/woocommerce.css` | What `theme.json` cannot say about the header links, the mini cart, notices and the product blocks. On every page |
| `assets/css/woocommerce-checkout.css` | The same for the cart, the checkout and the order confirmation. On those pages only |
| `assets/css/woocommerce-account.css` | The same for the account, and for the forms, tables and addresses WooCommerce prints there and on order pages. On the account, cart and checkout pages, and where an order can be tracked |
| `patterns/shop-*.php` | The shop sections, written by `bin/build-patterns.py` |
| `patterns/hidden-*.php` | The content of the templates, those of the shop included |

`templates/single-product.html` names the header and the footer itself instead of leaving them to its pattern. WooCommerce wraps the rest of that template in a group, and the header has to stay outside it to stick to the top.

The sections of the shop patterns that need something from the shop carry the class `base-layr-shop-section`. `inc/woocommerce.php` leaves such a section out while there is nothing for it: no product on sale, none featured, none sold, no review, no category. A section in which the site owner replaced that block, or added another, always shows. The editor shows every section.

In `patterns/hidden-single-product.php` the thumbnails come before the large picture. The other way around, the Tab key goes in circles between the two.

## Install

Copy or symlink this folder into `wp-content/themes/base-layr` and activate **Base Layr**. Needs WordPress 7.2 and PHP 8.3, or later.

## Try it in Playground

[Open Base Layr in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/base-layr/main/blueprint.json). It runs in your browser with the demo content, and nothing is saved to a server.

[Open it with the shop](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/base-layr/main/blueprint-shop.json) to see it with WooCommerce and twelve products. This one takes longer to start.

The links work once this repository is public and `demo/` and the two blueprints are on `main`.

## Generated files

These files are written by two scripts, so edit the script and run it again instead of editing them by hand:

- `theme.json`
- `styles/*.json`, `styles/colors/*.json` and `styles/blocks/*.json`
- the section patterns in `patterns/`: every pattern except the headers, the footers, the navigation overlay, the component showcase and the `hidden-*` ones
- the product cards in `patterns/hidden-shop-products.php` and `patterns/hidden-single-product.php`; the rest of both files is written by hand

```sh
npm run build   # or: python3 bin/build-theme-json.py && python3 bin/build-patterns.py
```

They need Python 3 and nothing else. The first writes the JSON files, the second the patterns. Everything else in the theme (`style.css`, `assets/css/`, `functions.php`, `inc/`, templates, parts and the other patterns) is written by hand.

### Add a pattern or a palette

A section pattern is one function in `bin/build-patterns.py`. Write it with the blocks of `bin/block_markup.py`, return `section_pattern()`, or `shop_pattern()` when it needs WooCommerce, and add the function to `PATTERNS`. To write a pattern by hand instead, give it a name that starts with `hidden-`, `header` or `footer`, or add its name to the list in `bin/check-generated.sh`.

A palette is a gray with an accent. Add a gray to `BASES` or an accent to `ACCENTS` in `bin/build-theme-json.py`; each is combined with all of the other kind, and the files are numbered in that order.

Then:

1. Run `npm run build`. When you removed or renamed something, or the numbers of the palettes or block styles moved, delete the old files; `npm run test:generated` names them.
2. Run `npm run test:contrast` for a palette, and `npm run test:blocks` and `npm run test:layout` for a pattern.
3. Update the texts that count or name them: the description in `style.css` ("sixteen section patterns", "ten shop patterns"), the lists in `readme.txt`, the table at the top of this file for a palette, and `accessibility.txt` once it is tested.

WordPress caches a theme's patterns by version. After changing one, set `WP_DEVELOPMENT_MODE` to `theme` or run `wp eval 'wp_get_theme()->delete_pattern_cache();'`.

`accessibility.txt` says what was tested for accessibility, with which tools, and what still needs a person with a screen reader. Update it when a template, a pattern or a color changes.

`bin/`, `demo/`, `tests/`, the settings of the tools and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is the picture WordPress and the WordPress.org theme directory show for the theme. It shows only what the theme holds: a page with the Hero, Centered pattern and nothing else, set as the homepage of a site with WooCommerce and four links in its menu, in the default style, signed out. Retake it when the design changes.

## Development

The theme has no build step of its own. The tools below only check it, and none of them ship. They need Node 22.22 or later, PHP 8.3 with Composer, Python 3, ShellCheck, WP-CLI and rsync.

```sh
npm install
composer install
pip install -r requirements-dev.txt   # Ruff
npx playwright install chromium

npm run build                         # write the generated files again
npm run lint                          # CSS, JavaScript, PHP, Python and shell scripts
npm run test:js                       # the scripts for releases and for these checks
npm run test:generated                # generated files match the scripts in bin/, and none is left over
npm run test:schemas                  # theme.json, styles and blueprints are valid
npm run test:contrast                 # text and focus colors of every style, in light and in dark
npm run release:archive               # release/base-layr.zip, with a list of its files
```

The other tests need WordPress and an empty database. `bin/install-wordpress.sh` puts WordPress, WooCommerce, Theme Check and the WordPress test library in `/tmp/base-layr-tests`; set `BASE_LAYR_TESTS_DIR` to use another folder and `BASE_LAYR_TESTS_PORT` to use a port other than 8889, for the script and for the tests. Run it again after changing a version at its top. The site there runs the theme from `release/`, so build the archive again after a change.

```sh
docker run -d --name base-layr-db -p 3306:3306 -e MARIADB_ROOT_PASSWORD=root -e MARIADB_DATABASE=wordpress_tests mariadb:11.8
npm run release:archive && bin/install-wordpress.sh

npm run test:php                      # PHPUnit, without and with WooCommerce
npm run test:theme-check              # the checks of the WordPress.org theme directory
npm run test:blocks                   # every pattern and template opens in the editor without an invalid block
npm run test:layout                   # names and words of any length fit, in both headers, from 320 to 1440 pixels
```

`DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASSWORD` point the script at another database. The tests empty their tables, so never use one that matters. `npm test` runs all of them.

CI runs the same commands on every pull request and on `main`. The versions of WordPress, WooCommerce and Theme Check are at the top of `bin/install-wordpress.sh`.

Rules that differ from the standards, and why:

- Stylelint: `no-descending-specificity` is off, because the stylesheets are ordered by component and the rule compares selectors that never meet. `selector-id-pattern` is off and `selector-class-pattern` looks at classes of the theme only, because the others belong to WordPress and WooCommerce. Line heights may be in `rem`, like the text sizes they belong to. `comment-pattern` allows no comment but the theme header.
- PHPCS: the checks for global variables, slow queries and file functions skip `demo/`, whose scripts run once on a throwaway site.

## Releasing

Work lands on `main`. Merging `main` into `release` runs the CI checks and, when they pass, publishes a version:

```sh
git switch release && git pull
git merge origin/main
git push
```

1. [semantic-release](https://semantic-release.gitbook.io/) picks the version from the commit messages since the last tag: `fix:` is a patch, `feat:` a minor, and `feat!:` or a `BREAKING CHANGE:` footer a major. Commits scoped `demo` or `site` do not ship with the theme, so they release nothing and stay out of the changelog in `readme.txt`. Commits follow [Conventional Commits](https://www.conventionalcommits.org/).
2. It writes the version into `style.css`, `readme.txt` and `package.json`, updates `CHANGELOG.md` and the changelog in `readme.txt`, tags the commit and attaches the theme zip to a GitHub release.
3. The release is merged back into `main`. Once it is switched on, the deploy to WordPress.org runs as well.

Pushing to `alpha` publishes a pre-release on GitHub only. It works once the `release` branch exists.

Versions 1.0.0 and 1.0.1 were uploaded by hand, before the `release` branch existed. semantic-release counts from the last tag, so every version uploaded by hand needs its tag, on the commit its zip was built from, before the branch is pushed. Without it semantic-release would publish that version a second time. 1.0.0 and 1.0.1 are tagged. Create the branch from the last tag:

```sh
git fetch origin --tags
git push origin '1.0.1^{commit}:refs/heads/release'
```

That first push of `release` publishes nothing. The next `fix:` or `feat:` merged into it does, as 1.0.2 or 1.1.0.

If a release fails, re-run the workflow: the deploy and the merge into `main` run after every successful run on `release`. If the tag was pushed but the GitHub release is missing, the re-run does not create it, so create it by hand and attach the zip.

### WordPress.org

Until the theme is approved, upload each version by hand. Write its entry in the changelog of `readme.txt`, run `node bin/set-version.js <version>`, which drops the upgrade notice of an earlier version, and commit that as `chore(release): <version>`. Then run `npm run release:archive`, send `release/base-layr.zip` at <https://wordpress.org/themes/upload/> and tag the commit. After it is approved, new versions can go [through SVN](https://developer.wordpress.org/themes/releasing-your-theme/updating-your-theme/), which is what the "Deploy to WordPress.org" workflow does. It is off until, in the repository settings, you:

- add the secrets `WP_ORG_USERNAME` and `WP_ORG_PASSWORD`;
- add the variable `WP_ORG_DEPLOY` with the value `true`.

A version on WordPress.org can never be changed, only followed by a higher one. The workflow can also be run by hand, as a dry run by default, to preview what would be committed.

## Stylesheets

`style.css` and the files in `assets/css/` have no comments. These are the reasons a rule does not show:

- Shop selectors start with `:root` where they have to outrank a WooCommerce rule, whatever order the stylesheets load in.
- Core makes menu links inherit the color of the Navigation block. The color rules for hovered, focused and current links repeat `.wp-block-navigation-item__content` to outrank it; other links inherit, so the block's color settings work. Submenus are the exception: they have their own background, so when only the menu's text color is set, their links use the `popover-foreground` color.
- Buttons and fields show focus with a shadow and keep a transparent outline. Forced-colors mode drops the shadow and paints the outline.
- The logo and the site title in the header take at most 40% of the row from 600px, and the title shows three lines at most, so that a long name leaves the search, the account, the cart and the menu in reach.
- Below 960px the menu button comes last in the header, by `order`. `reading-flow` makes the Tab key follow, in the browsers that have it.
- The header has no backdrop filter while the small-screen menu is open. A filter would confine the fixed sheet to the header's box.
- The indent of lists and the line of quotes are set here because `theme.json` can only say left or right, not the side reading starts from.

## Demo site

`demo/` holds the content and seed scripts for a demo site, a fictional web agency with an optional shop. See [demo/README.md](demo/README.md).

## Credits

Color, radius and shadow tokens follow [shadcn/ui](https://github.com/shadcn-ui/ui) (MIT): its neutral, zinc, stone and slate base colors, and its blue, violet, rose, orange and emerald themes. A few values are changed for contrast; `bin/build-theme-json.py` says which and why. Geist and Geist Mono are bundled under the SIL Open Font License. See `readme.txt`.

## License

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
