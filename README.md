# Base Layr

A quiet, neutral WordPress block theme for small software products and small shops. It has the parts of a product site, from heroes to pricing and changelogs, and WooCommerce pages that match them. Choose light or dark and the corners, then a palette; every block and every pattern follows. No build step: the folder is the theme.

## Documentation

[The documentation](docs/README.md) is in `docs/`.

- [Get started](docs/getting-started/install.md)
- [Patterns](docs/patterns/add-a-pattern.md), [styles](docs/styles/light-and-dark.md) and [the shop](docs/shop/set-up.md)
- [Common problems](docs/guides/problems.md) and [accessibility](docs/guides/accessibility.md)
- [For developers](docs/developers/structure.md)

## Install

Copy or symlink this folder into `wp-content/themes/base-layr` and activate **Base Layr**. Needs WordPress 7.2 and PHP 8.3, or later.

## Try it in Playground

[Open Base Layr in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/base-layr/main/blueprint.json). It runs in your browser with the demo content, and nothing is saved to a server.

[Open it with the shop](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/base-layr/main/blueprint-shop.json) to see it with WooCommerce and twelve products. This one takes longer to start.

The links work once this repository is public and `demo/` and the two blueprints are on `main`.

`bin/`, `demo/`, `docs/`, `tests/`, the settings of the tools and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is the picture WordPress and the WordPress.org theme directory show for the theme. It shows only what the theme holds: a page with the Hero, Centered pattern and nothing else, set as the homepage of a site with WooCommerce and four links in its menu, signed out. The screenshot must show the name of the theme as the site title, and the theme's default style as it is right after activation. Here that is Base Layr. Retake it when the design changes, with `node bin/screenshot.mjs`, and compress it losslessly. It serves the site on port 9472; set `BASE_LAYR_SCREENSHOT_PORT` to use another.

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
docker run --rm -d --name base-layr-db --tmpfs /var/lib/mysql -p 3306:3306 -e MARIADB_ROOT_PASSWORD=root -e MARIADB_DATABASE=wordpress_tests mariadb:11.8
npm run release:archive && bin/install-wordpress.sh

npm run test:php                      # PHPUnit, without and with WooCommerce
npm run test:theme-check              # the checks of the WordPress.org theme directory
npm run test:blocks                   # every pattern and template opens in the editor without an invalid block
npm run test:search                   # the search dialog; add chromium, firefox or webkit to pick browsers
npm run test:back-to-top              # the link in the footer scrolls to the top; add browsers in the same way
npm run test:layout                   # names and words of any length fit, in both headers, from 320 to 1440 pixels
```

`DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASSWORD` point the script at another database. The tests empty their tables, so never use one that matters. `npm test` runs all of them.

`accessibility.txt` says what was tested for accessibility, with which tools, and what still needs a person with a screen reader. Update it when a template, a pattern or a color changes.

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

Versions 1.0.0 and 1.0.1 were uploaded by hand, before the `release` branch existed. semantic-release counts from the last tag, so every version uploaded by hand needs its tag, on the commit its zip was built from, before the branch is pushed. Without it semantic-release would publish that version a second time. 1.0.0 and 1.0.1 are tagged. Create the branch from the last tag, with its version in place of `<last version>`:

```sh
git fetch origin --tags
git push origin '<last version>^{commit}:refs/heads/release'
```

That first push of `release` publishes nothing. The next `fix:` or `feat:` merged into it does, as 1.0.2 or 1.1.0.

If a release fails, re-run the workflow: the deploy and the merge into `main` run after every successful run on `release`. If the tag was pushed but the GitHub release is missing, the re-run does not create it, so create it by hand and attach the zip.

### WordPress.org

Until the theme is approved, upload each version by hand. Write its entry in the changelog of `readme.txt`, run `node bin/set-version.js <version>`, which drops the upgrade notice of an earlier version, and commit that as `chore(release): <version>`. Then run `npm run release:archive`, send `release/base-layr.zip` at <https://wordpress.org/themes/upload/> and tag the commit. After it is approved, new versions can go [through SVN](https://developer.wordpress.org/themes/releasing-your-theme/updating-your-theme/), which is what the "Deploy to WordPress.org" workflow does. It is off until, in the repository settings, you:

- add the secrets `WP_ORG_USERNAME` and `WP_ORG_PASSWORD`;
- add the variable `WP_ORG_DEPLOY` with the value `true`.

A version on WordPress.org can never be changed, only followed by a higher one. The workflow can also be run by hand, as a dry run by default, to preview what would be committed.

## Demo site

`demo/` holds the content and seed scripts for a demo site, a fictional web agency with an optional shop. See [demo/README.md](demo/README.md).

## Credits

Color, radius and shadow tokens follow [shadcn/ui](https://github.com/shadcn-ui/ui) (MIT): its neutral base color, and its blue, violet, red, orange and emerald themes. A few values are changed for contrast; `bin/build-theme-json.py` says which and why. Geist and Geist Mono are bundled under the SIL Open Font License. See `readme.txt`.

## License

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
