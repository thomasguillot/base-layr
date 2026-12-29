# Add a pattern to the theme

Add a section that every site with the theme gets.

## Write it

Write a function in `bin/build-patterns.py` and add it to `PATTERNS`. Copy the pattern that is most like yours: `text_picture()` is a short one.

- **Which helper.** Return `section_pattern()`, or `shop_pattern()` when it needs WooCommerce. For a whole page made of sections, return `full_page()`, or `shop_page()` for a shop.
- **Blocks.** Build them with the helpers in `bin/block_markup.py`, with `section()` around them. They make every text translatable.
- **Heading.** A section without a heading is fine. When it has one, it is level 2, and what is under it uses level 3. Only a pattern that opens a page has a level 1 heading.
- **Title, description and keywords.** The title is in Title Case, such as **Stats Row**. The description is one or two sentences on what the pattern holds and what to replace. Keywords are words that somebody types in the inserter, with commas between them.
- **Slug.** It is saved in the posts of sites, so it never changes. `full_page()` puts `page-` in front of it, and `shop_pattern()` and `shop_page()` put `shop-`.
- **Sample text.** Write about a made-up business, such as the booking app for trades and the studio in the other patterns. Invent every name, and search the web for a new one first. 
- **Brackets.** Square brackets are only for words that would bind a site when somebody publishes them by accident: shipping, returns and refunds, how long work takes and what a client gets for the price, how to cancel, and ways to reach somebody. Put as few words as possible in them, such as **We reply [the same working day]**. Never use them in a heading or a button. Headings, names, quotes, figures and prices are good sample text without them. End the description with `YOUR_TERMS` then, which says to replace the sample. The pattern has to look finished in the inserter.
- **Since.** Say in the pull request that the pattern is new. A maintainer sets the version in the `@since` line before the release.

Then run `npm run build`.

To write a pattern by hand instead, give it a name that starts with `hidden-`, `header` or `footer`, or add its name to the list in `bin/check-generated.sh`.

## See it

Start the local site of [Install, build and check](../../AGENTS.md#install-build-and-check), add the pattern to a new page, and look at it in the Default style. Then choose **Appearance**, **Editor**, **Styles**, pick **Dark**, and look again.

WordPress caches the patterns of a theme by version. While you work on a site of your own, set `WP_DEVELOPMENT_MODE` to `theme`, or run `wp eval 'wp_get_theme()->delete_pattern_cache();'`.

## Check it

Run these, the last two with the [test site](../../AGENTS.md#install-build-and-check) and after `npm run release:archive`:

```sh
npm run lint
npm run test:generated
npm run test:blocks
npm run test:axe -- my-pattern
```

`my-pattern` is the name of its file in `patterns/` without `.php`, such as `stats` or `page-work`. When you changed a stylesheet, run `npm run test:layout` too. A new full page also goes in the list in `test_a_new_page_is_offered_full_pages()` in `tests/php/templates-test.php`, and then `npm run test:php` checks it.

## Document it

- Add a section to the page of its group in `docs/patterns/`, or to [Shop sections](../shop/shop-sections.md): a heading with the title of the pattern, a line on what it holds and the [comment for its picture](../../AGENTS.md#pictures-of-base-layr). Then [take the picture](../../AGENTS.md#take-a-picture). A full page also goes in the table in [Add a pattern](../patterns/add-a-pattern.md#full-pages).
- Some texts count or name what the theme holds: the description in `style.css`, the lists in `readme.txt`, the pages in `docs/`, and `accessibility.txt` once it is tested.
