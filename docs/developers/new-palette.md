# Add a palette to the theme

Add a gray or an accent color. For one site, use a [child theme](child-theme.md) instead.

A palette is a gray with an accent. Each new one is combined with all of the other kind.

## Steps

1. In `bin/build-theme-json.py`, add an entry to `ACCENTS`, or a gray to `BASES`. Every pair is the light side, then the dark side. An accent has these:

   | Key | Color |
   | --- | --- |
   | `title` | Its name |
   | `primary` | The fill of buttons |
   | `paper` | The text on that fill, one value for both sides |
   | `text` | Links and link buttons |
   | `ring` | The focus ring |

2. Delete the palette files, because they are numbered in order and a new entry renames others. Then build:

   ```sh
   rm styles/colors/*.json
   npm run build
   ```

3. Check the contrast. This needs `npm install` and `npx playwright install chromium`, and no WordPress.

   ```sh
   npm run test:contrast
   ```

4. [Update the texts](new-pattern.md#update-the-texts) that list palettes.
