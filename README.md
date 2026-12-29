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

[Try Base Layr in WordPress](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/base-layr/main/blueprint.json). It opens WordPress Playground, another website, with a made-up web agency and its shop. There is nothing to install.

The link works once this repository is public and `demo/` and `blueprint.json` are on `main`.

`bin/`, `demo/`, `docs/`, `tests/`, the settings of the tools and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is the picture WordPress and the WordPress.org theme directory show for the theme. It shows the homepage of the demo with its shop, signed out, so it looks like the demo that people can try. The screenshot must show the name of the theme as the site title, and the theme's default style as it is right after activation. Here that is Base Layr. Retake it when the design changes, with `node bin/screenshot.mjs`, and compress it losslessly. It serves the site on port 9472; set `BASE_LAYR_SCREENSHOT_PORT` to use another.

## Development

[AGENTS.md](AGENTS.md) has the rules for a change and how to open a pull request.

The theme runs without a build step. The tools in this repository write some of its files and check it, and none of them ship. [Install, build and check](AGENTS.md#install-build-and-check) says what they need, how to set them up and what every command does.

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

1. [semantic-release](https://semantic-release.gitbook.io/) picks the version from the commit messages since the last tag: `fix:` is a patch, `feat:` a minor, and `feat!:` a major. Commits scoped `demo` or `site` do not ship with the theme, so they release nothing and stay out of the changelog in `readme.txt`. Commits follow [Conventional Commits](https://www.conventionalcommits.org/).
2. It writes the version into `style.css`, `readme.txt` and `package.json`, updates `CHANGELOG.md` and the changelog in `readme.txt`, tags the commit and attaches the theme zip to a GitHub release.
3. The release is merged back into `main`. Once it is switched on, the deploy to WordPress.org runs as well.

Pushing to `alpha` publishes a pre-release on GitHub only. It works once the `release` branch exists.

Versions from before the `release` branch are uploaded by hand. semantic-release counts from the last tag, so every version uploaded by hand needs its tag, on the commit its zip was built from, before the branch is pushed. Without it semantic-release would publish that version a second time. Create the branch from the last tag, with its version in place of `<last version>`:

```sh
git fetch origin --tags
git push origin '<last version>^{commit}:refs/heads/release'
```

That first push of `release` publishes nothing. The next `fix:` or `feat:` merged into it does.

If a release fails, re-run the workflow: the deploy and the merge into `main` run after every successful run on `release`. If the tag was pushed but the GitHub release is missing, the re-run does not create it, so create it by hand and attach the zip.

### WordPress.org

Until the theme is approved, upload each version by hand. Write its entry in the changelog of `readme.txt`, run `node bin/set-version.js <version>`, which drops the upgrade notice of an earlier version, and commit that as `chore(release): <version>`. Then run `npm run release:archive`, send `release/base-layr.zip` at <https://wordpress.org/themes/upload/> and tag the commit. After it is approved, new versions can go [through SVN](https://developer.wordpress.org/themes/releasing-your-theme/updating-your-theme/), which is what the "Deploy to WordPress.org" workflow does. It is off until, in the repository settings, you:

- add the secrets `WP_ORG_USERNAME` and `WP_ORG_PASSWORD`;
- add the variable `WP_ORG_DEPLOY` with the value `true`.

A version on WordPress.org can never be changed, only followed by a higher one. The workflow can also be run by hand, as a dry run by default, to preview what would be committed.

## Demo site

`demo/` holds the content and seed scripts for a demo site, a fictional web agency with a shop. See [demo/README.md](demo/README.md).

## Credits

Color, radius and shadow tokens follow [shadcn/ui](https://github.com/shadcn-ui/ui) (MIT): its neutral base color, and its blue, violet, red, orange and emerald themes. A few values are changed for contrast; `bin/build-theme-json.py` says which and why. Geist and Geist Mono are bundled under the SIL Open Font License. See `readme.txt`.

## License

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
