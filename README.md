# Base Layr

A WordPress block theme in a neutral, component-driven style. Light by default, with a Dark style, and block styles for buttons, cards, badges, alerts, tables and forms. No front-end JavaScript of its own and no build step: the folder is the theme.

## Install

Copy or symlink this folder into `wp-content/themes/base-layr` and activate **Base Layr**. Needs WordPress 7.2 or later.

## Generated files

These files are written by a script, so edit the script and run it again instead of editing them by hand:

- `theme.json`
- `styles/dark.json`
- `styles/blocks/*.json`

```sh
python3 bin/build-theme-json.py
```

It needs Python 3 and nothing else. Everything else in the theme (`style.css`, `functions.php`, templates, parts and patterns) is written by hand.

`accessibility.txt` says what was tested for accessibility, with which tools, and what still needs a person with a screen reader. Update it when a template, a pattern or a colour changes.

`bin/` and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is the picture WordPress and the WordPress.org theme directory show for the theme. It is a capture of the theme's own patterns in its default style; retake it when the design changes.

## Credits

Colour, radius and shadow tokens follow the "neutral" theme of [shadcn/ui](https://github.com/shadcn-ui/ui) (MIT). Geist and Geist Mono are bundled under the SIL Open Font License. See `readme.txt`.

## Licence

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
