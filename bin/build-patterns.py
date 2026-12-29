"""Writes the section patterns of the theme (patterns/*.php).

Each pattern has a function of its own, listed in PATTERNS. The blocks come from
block_markup.py. Headers, footers, the component showcase and the hidden-*
template patterns are written by hand, but for the product cards in two of them.
Run from the theme folder: python3 bin/build-patterns.py
(or pass another output folder as the first argument).
"""
import os
import re
import sys
from typing import NamedTuple

from block_markup import (
    BETWEEN, CENTER, FLOW, ROW, SIDES, STACK,
    bullet_list, button, buttons, class_names, column, columns, details, grid_layout, group, heading, icon, if_block_registered, image, logo_array, logo_gallery,
    media_text, narrow_layout, opening, paragraph, php_json, php_number, php_string, php_text, quote, self_closing, separator, spacing, table, translated, with_php_values, woocommerce_block,
)


class Pattern(NamedTuple):
    slug: str
    source: str
    body: str
    setup: str


def pattern(slug, title, description, categories, keywords, body, width=1280, setup="", page=False, since="1.0.0"):
    """A pattern file. The setup is PHP that runs before the markup."""
    return Pattern(slug, """<?php
/**
 * Title: %s
 * Slug: base-layr/%s
 * Categories: %s
 * Keywords: %s
%s * Viewport width: %d
 * Description: %s
 *
 * @package Base_Layr
 * @since Base Layr %s
 */

%s?>
%s
""" % (title, slug, ", ".join(categories), keywords,
       " * Block Types: core/post-content\n * Post Types: page\n" if page else "",
       width, description, since, setup + "\n\n" if setup else "", body), body, setup)


def section_pattern(slug, title, description, categories, keywords, body, **options):
    return pattern(slug, title, description, ["base-layr"] + categories, keywords, body, **options)


# inc/no-woocommerce.php takes every pattern whose slug starts with "shop-" out
# while WooCommerce is not active.
def shop_pattern(slug, title, description, keywords, body, **options):
    return pattern("shop-" + slug, title, description, ["base-layr-shop"], keywords, with_php_values(body), **options)


ZERO = {"top": "0", "bottom": "0"}

# The end of the description of a pattern with terms in brackets. docs/developers/new-pattern.md says what goes in brackets.
YOUR_TERMS = " The text is a sample. Replace all of it before you publish, above all what is in brackets."


def section(blocks, class_name="", size=None, gap="60", padding=None, from_shop=False):
    """A full-width band. Its margins are zero, so that bands with a background touch.

    One that is made from the shop shows only when the shop has something for it:
    see base_layr_hide_empty_shop_section().
    """
    padding = padding or ("80" if class_name else "70")
    if from_shop:
        class_name = (class_name + " base-layr-shop-section").strip()
    return group(blocks, class_name, align="full", layout=narrow_layout(size) if size else {"type": "constrained"},
                 margin=ZERO, padding={"top": spacing(padding), "bottom": spacing(padding)}, gap=spacing(gap))


def intro(title, text, center=False, level=2):
    inner = [heading(level, title, size="display-sm", center=center), paragraph(text, "is-style-lead", size="lg", center=center)]
    if center:
        return group(inner, align="wide", layout=narrow_layout("40rem"), gap=spacing("30"))
    return columns([column([inner[0]], width="58%", vertical_align="bottom"), column([inner[1]], width="42%", vertical_align="bottom")],
                   align="wide", vertical_align="bottom", gap=spacing("40"))


def initials(letters):
    return paragraph('<span aria-hidden="true">%s</span>' % translated(letters), "is-style-initials", raw=True)


def label(title, note, size="sm"):
    """Two tight lines: a name and what it is."""
    return group([strong_line(title, size), paragraph(note, "is-style-muted")], gap="0", layout=STACK)


def strong_line(text, size="sm", weight="500"):
    attributes = {"style": {"typography": {"fontWeight": weight, "lineHeight": "1.4"}}, "fontSize": size}
    return '%s\n<p class="has-%s-font-size" style="font-weight:%s;line-height:1.4">%s</p>\n<!-- /wp:paragraph -->' % (opening("paragraph", attributes), size, weight, translated(text))


def large_number(text, size="display-sm"):
    """A large number."""
    attributes = {"style": {"typography": {"fontWeight": "600"}}, "fontSize": size}
    return '%s\n<p class="has-%s-font-size" style="font-weight:600">%s</p>\n<!-- /wp:paragraph -->' % (opening("paragraph", attributes), size, translated(text))


def person(letters, name, role):
    return group([initials(letters), label(name, role)], layout=ROW, gap="0.75rem")


def line_item(left, right, first=False):
    return group([left, right], layout=BETWEEN, gap=spacing("30"),
                 **({} if first else {"border_top": True, "padding": {"top": "0.75rem"}}))


# Pieces of a made-up booking app. They stand in for a product shot.

def shot_bookings():
    rows = [
        ("PR", "Boiler service", "9:00 to 10:30, Priya", "Confirmed", "is-style-badge-secondary"),
        ("TW", "Kitchen wiring", "11:00 to 3:00, Tom", "On site", "is-style-badge"),
        ("AL", "Gutter repair", "3:30 to 5:00, Alma", "Waiting", "is-style-badge-outline"),
        ("PR", "Site visit, 12 Orchard Way", "4:00 to 4:30, Priya", "Confirmed", "is-style-badge-secondary"),
    ]
    head = group([label("Today", "Four jobs, three people out"), paragraph("Tuesday, May 12", "is-style-muted")], layout=BETWEEN)
    return group([head] + [line_item(person(letters, job, time), paragraph(status, badge)) for letters, job, time, status, badge in rows], "is-style-card", layout=STACK, gap="0.75rem")


def shot_invoice():
    lines = [("Labor, 14 hours", "$1,330.00"), ("Breaker panel", "$410.00"), ("Outlets and cable", "$100.00")]
    return group([
        group([label("Invoice 1042", "Kitchen wiring, Hale Street"), paragraph("Paid", "is-style-badge")], layout=BETWEEN),
        large_number("$1,840.00"),
        group([group([paragraph(item, "is-style-muted"), strong_line(amount)], "base-layr-name-value", layout=BETWEEN) for item, amount in lines], layout=STACK, gap=spacing("20")),
        buttons([button("Send receipt", "is-style-outline", full=True)]),
    ], "is-style-card", layout=STACK, gap=spacing("30"))


def shot_note(title, text, **options):
    return group([paragraph(title), paragraph(text)], "is-style-alert", **options)


def shot_total():
    return group([paragraph("Collected this month", "is-style-muted"), large_number("$18,240", "xxxl"), paragraph("Up 12% from April", "is-style-muted")],
                 "is-style-card", layout=STACK, gap=spacing("10"))


# Pieces of the shop sections.

PRODUCT_TITLE = {"isLink": True, "fontSize": "base", "__woocommerceNamespace": "woocommerce/product-title"}


def product_card(level=3):
    return group([
        "%s\n%s\n<!-- /wp:woocommerce/product-image -->" % (
            opening("woocommerce/product-image", {"showSaleBadge": False, "imageSizing": "thumbnail", "aspectRatio": "1"}),
            self_closing("woocommerce/product-sale-badge", {"align": "left"})),
        group([
            self_closing("post-title", {"level": level, **PRODUCT_TITLE}),
            self_closing("woocommerce/product-rating"),
            group([self_closing("woocommerce/product-price"), self_closing("woocommerce/product-button", {"className": "is-style-outline"})],
                  "base-layr-product-buy", layout={"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}, gap=spacing("20")),
        ], "base-layr-product-text", padding={side: spacing("30") for side in SIDES}, gap=spacing("10")),
    ], "is-style-card base-layr-product", padding={side: "0" for side in SIDES}, gap="0")


def product_row():
    """A product with its picture at the start of the line, and its summary."""
    return columns([
        column([
            "%s\n%s\n<!-- /wp:woocommerce/product-image -->" % (
                opening("woocommerce/product-image", {"showSaleBadge": False, "imageSizing": "thumbnail", "aspectRatio": "1"}),
                self_closing("woocommerce/product-sale-badge", {"align": "left"})),
        ], width="36%"),
        column([
            self_closing("post-title", {"level": 2, "fontSize": "xl", **{key: value for key, value in PRODUCT_TITLE.items() if key != "fontSize"}}),
            self_closing("woocommerce/product-rating"),
            self_closing("woocommerce/product-summary", {"showDescriptionIfEmpty": True, "summaryLength": 30}),
            group([self_closing("woocommerce/product-price"), self_closing("woocommerce/product-button", {"className": "is-style-outline"})],
                  "base-layr-product-buy", layout={"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}, gap=spacing("20")),
        ], width="64%", gap=spacing("20")),
    ], stacked=False, border_top=True, padding={"top": spacing("50")}, gap=spacing("40"))


def products(count, columns, order_by="date", order="desc", collection=None, align="wide", when_empty="", card=None, class_name="", query_id=None, after="", name=None, **query):
    attributes = {
        **({"metadata": {"name": php_text(name)}} if name else {}),
        **({"queryId": query_id} if query_id is not None else {}),
        "query": {
            "perPage": count, "pages": 1, "offset": 0, "postType": "product", "order": order, "orderBy": order_by,
            "search": "", "exclude": [], "inherit": False, "taxQuery": {}, "isProductCollectionBlock": True,
            "featured": False, "woocommerceOnSale": False, "woocommerceStockStatus": ["instock", "onbackorder"],
            "woocommerceAttributes": [], "woocommerceHandPickedProducts": [], "filterable": False, **query,
        },
        "tagName": "div",
        "displayLayout": {"type": "flex", "columns": columns, "shrinkColumns": True},
        "dimensions": {"widthType": "fill"},
        "queryContextIncludes": ["collection"],
        **({"collection": "woocommerce/product-collection/" + collection} if collection else {}),
        **({"align": align} if align else {}),
        **({"className": class_name} if class_name else {}),
    }
    return woocommerce_block("product-collection", [
        "<!-- wp:woocommerce/product-template -->\n%s\n<!-- /wp:woocommerce/product-template -->" % (card or product_card()),
    ] + [block for block in (after, when_empty) if block], attributes, class_names("align" + align if align else "", class_name))


def no_products_yet(from_edge_to_edge=False, title="No products yet", text="The first ones will show here."):
    message = [paragraph(title), paragraph(text)]
    return "<!-- wp:woocommerce/product-collection-no-results -->\n%s\n<!-- /wp:woocommerce/product-collection-no-results -->" % (
        group([group(message, "is-style-alert", align="wide")], layout={"type": "constrained"}) if from_edge_to_edge else group(message, "is-style-alert"))


NO_PRODUCTS_YET = no_products_yet()


def shop_button(text, class_name=""):
    return button(text, class_name, href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>")


def shop_heading(title, cta):
    """A heading with a way to the whole shop at the other end of the line."""
    link = shop_button(cta, "is-style-ghost")
    return group([heading(2, title, size="xxxl"), buttons([link])], "base-layr-shop-heading", align="wide", layout={**BETWEEN, "flexWrap": "wrap"}, gap=spacing("30"))


def terms(inner, class_name="", align=None, include=None):
    """Product categories: the four largest, or the ones to include."""
    attributes = {"termQuery": {"perPage": 4, "taxonomy": "product_cat", "order": "desc", "orderBy": "count", "include": include or [],
                                "hideEmpty": True, "showNested": False, "inherit": False},
                  **({"className": class_name} if class_name else {}), **({"align": align} if align else {})}
    return '%s\n<div class="%s"><!-- wp:term-template -->\n%s\n<!-- /wp:term-template --></div>\n<!-- /wp:terms-query -->' % (
        opening("terms-query", attributes), class_names("wp-block-terms-query", "align" + align if align else "", class_name), inner)


def category_terms():
    inner = group([
        group([self_closing("term-name", {"isLink": True, "level": 3, "fontSize": "base"}), self_closing("term-count", {"fontSize": "sm"})], layout=BETWEEN),
        self_closing("term-description", {"fontSize": "sm"}),
    ], layout=STACK, gap=spacing("10"))
    return terms(inner, "base-layr-category-band", align="wide")


ALL_REVIEWS = (
    '<!-- wp:woocommerce/all-reviews {"editMode":false,"reviewsOnPageLoad":3,"showLoadMore":false,"showOrderby":false,"className":"base-layr-reviews"} -->\n'
    '<div class="wp-block-woocommerce-all-reviews wc-block-all-reviews has-image has-name has-date has-rating has-content has-product-name base-layr-reviews" '
    'data-image-type="reviewer" data-orderby="most-recent" data-reviews-on-page-load="3" data-reviews-on-load-more="10" data-show-load-more="false" data-show-orderby="false"></div>\n'
    '<!-- /wp:woocommerce/all-reviews -->')


def hero():
    return section_pattern("hero", "Hero, Centered", "A centered introduction with a badge, a large heading, a lead paragraph and two buttons, above a wide frame of example cards. Its heading is the title of the page.",
        ["banner", "featured"], "hero, intro, landing, call to action, product",
        section([
            group([
                paragraph("New: text message reminders", "is-style-badge-outline", center=True),
                heading(1, "Run the whole job from one page", size="display-lg", center=True),
                paragraph("Bookings, quotes and invoices for trades and home services. Your crew sees the day, your customers see when you will arrive.", "is-style-lead", center=True),
                buttons([button("Start a free trial"), button("See how it works", "is-style-outline")], CENTER),
            ], align="wide", layout=narrow_layout("46rem"), gap=spacing("40")),
            group([columns([
                column([shot_bookings()], width="50%"),
                column([shot_invoice()]),
                column([shot_total(), shot_note("Reminder sent", "Mrs. Hale knows Tom arrives at 11:00."), shot_note("Quote accepted", "Orchard Way, $640.00.")], gap=spacing("30")),
            ], gap=spacing("30"))], "is-style-frame", align="wide"),
        ]))


def hero_split():
    return section_pattern("hero-split", "Hero, Split", "Text and buttons on one side, a framed product shot on the other. Swap the cards in the frame for an image of your own. Its heading is the title of the page." + YOUR_TERMS,
        ["banner", "featured"], "hero, split, product shot, screenshot, intro",
        section([columns([
            column([
                paragraph("For trades and home services", "is-style-badge-secondary"),
                heading(1, "Quotes out by lunch, paid by Friday", size="display-lg"),
                paragraph("Turn a site visit into a quote before you leave the driveway. When the customer accepts, the job is already in the calendar.", "is-style-lead"),
                buttons([button("Start a free trial"), button("Book a demo", "is-style-ghost")]),
                bullet_list(["Free for 30 days, no card needed", "Import customers from a spreadsheet", "Cancel [from the settings page]"]),
            ], width="46%", vertical_align="center", gap=spacing("40")),
            column([group([
                shot_invoice(),
                shot_note("Payment received", "$1,840.00 from Mrs. Hale, by card.", margin={"top": spacing("30")}),
            ], "is-style-frame")], width="54%", vertical_align="center"),
        ], align="wide", vertical_align="center", gap=spacing("70"))]))


def bento():
    def cell(visual, title, text, column_span=None):
        return group([
            group(visual, "is-style-muted", layout={**STACK, "verticalAlignment": "center"}, gap="0.75rem", style={"layout": {"selfStretch": "fill", "flexSize": None}}),
            group([heading(3, title, size="lg"), paragraph(text, "is-style-muted")], layout=STACK, gap=spacing("10")),
        ], "is-style-card", layout=STACK, column_span=column_span)

    def bubble(text, mine=False):
        b = paragraph(text, size="sm", background="primary" if mine else "background", color="primary-foreground" if mine else "foreground",
              radius="var:preset|border-radius|xl", padding={"top": "0.5rem", "right": "0.875rem", "bottom": "0.5rem", "left": "0.875rem"})
        return group([b], layout={"type": "flex", "flexWrap": "nowrap", "justifyContent": "right" if mine else "left"})

    return section_pattern("bento", "Bento Grid", "Four feature cards of different widths, each with a small example of the feature above its title.",
        ["featured", "services"], "bento, features, grid, cards, product",
        section([
            intro("One place for the work, the people and the money", "Four things your crew touches every day, made to work together."),
            group([
                cell([line_item(person("PR", "Boiler service", "9:00 to 10:30"), paragraph("Confirmed", "is-style-badge"), first=True),
                      line_item(person("TW", "Kitchen wiring", "11:00 to 3:00"), paragraph("On site", "is-style-badge-outline")),
                      line_item(person("AL", "Gutter repair", "3:30 to 5:00"), paragraph("Waiting", "is-style-badge-outline"))],
                     "A calendar the crew trusts", "Move a job and everyone on it knows. Travel time is added for you.", column_span=2),
                cell([paragraph("Collected this month", "is-style-muted"), large_number("$18,240", "display"), bullet_list(["12 invoices paid", "2 due this week"])],
                     "Money you can see", "What came in, what is due and who to call about it."),
                cell([icon("mobile"), strong_line("Hale Street, back door"), paragraph("Gate code, parking and the photos from the first visit, saved on the phone.", "is-style-muted")],
                     "Works without a signal", "Job notes stay on the phone and catch up later."),
                cell([bubble("Tom is on his way and should be with you by 11:00."), bubble("Great, the side gate is open.", mine=True), bubble("Thank you. He will knock first.")],
                     "Messages in one thread", "Texts, emails and notes sit with the job, so nobody asks the customer twice.", column_span=2),
            ], align="wide", layout=grid_layout(3, "17rem"), gap=spacing("30")),
        ]))


def feature_cards():
    feats = [
        ("calendar", "Shared calendar", "Day, week and crew views, with travel time between jobs."),
        ("receipt", "Quotes and invoices", "Start from your price list. Deposits and part payments included."),
        ("bell", "Reminders", "Customers hear from you the day before and when you set off."),
        ("map-marker", "Route order", "Put the day in an order that cuts the driving."),
        ("people", "Crew access", "Give each person the jobs they are on, and nothing else."),
        ("shield", "Daily backups", "Your records are copied every night and kept for a year."),
    ]

    return section_pattern("feature-cards", "Feature Grid", "Six short features in a grid of hairlines, each with an icon, a title and a sentence.",
        ["featured", "services"], "features, icons, grid, services, list",
        section([
            intro("The small things that save an afternoon", "Ready from the first day, with nothing to install."),
            group([group([icon(i), group([heading(3, t, size="base"), paragraph(d, "is-style-muted")], layout=STACK, gap=spacing("10"))], layout=STACK, gap=spacing("40")) for i, t, d in feats],
                  "is-style-hairline-grid", align="wide", layout=grid_layout(3, "16rem")),
        ]))


def stats():
    stats = [("2,400", "Crews", "From one van to sixty."), ("1.8M", "Jobs booked", "Since we opened in 2019."), ("6 days", "Average time to get paid", "It was 23 before."), ("99.98%", "Uptime this year", "Two short interruptions.")]
    return section_pattern("stats", "Stats Row", "Four large numbers in a row, each with a label and a line of context, on a muted band.",
        ["about", "featured"], "stats, numbers, metrics, results",
        section([
            intro("Six years of early mornings", "The numbers so far, updated each quarter."),
            group([group([large_number(n, "display"), label(title, d, "base")], layout=STACK, gap=spacing("30")) for n, title, d in stats],
                  "is-style-hairline-grid", align="wide", layout=grid_layout(4, "13rem")),
        ], "is-style-section-muted"))


def logo_cloud():
    # The measurements are those of Simple Logo Gallery for the files in assets/logos.
    # Measure them again in its editor when a file changes.
    logos = [
        ("home", "Hale & Sons", "hale-and-sons", {"w": 1.724, "h": 0.543, "dy": 0.057}),
        ("star-filled", "Brightside", "brightside", {"w": 2.516, "h": 0.429, "dy": -0.023}),
        ("store", "Millworks", "millworks", {"w": 2.989, "h": 0.328, "dy": 0.037}),
        ("shuffle", "Crosswire", "crosswire", {"w": 2.587, "h": 0.404, "dy": 0.052}),
        ("shield", "Keystone", "keystone", {"w": 1.402, "h": 0.9}),
        ("asterisk", "Fernhill", "fernhill", {"w": 2.246, "h": 0.471, "crop": [0, 0.0403, 1, 0.8306], "dy": 0.103}),
    ]
    row = group([group([icon(i, "", "1.5rem"), strong_line(n, "xl", "600")], layout=ROW, gap=spacing("20")) for i, n, _, _ in logos],
                align="wide", layout={**CENTER, "justifyContent": "space-between"}, color="muted-foreground", gap=spacing("50"))
    gallery = logo_gallery("base_layr_logos", align="wide")
    return section_pattern("logo-cloud", "Logo Cloud", "A line of text over a row of customer names with small marks. Replace them with your customers' logos.",
        ["featured"], "logos, customers, clients, brands, partners",
        section([
            paragraph("Used every day by crews at", "is-style-muted", center=True),
            if_block_registered("simple-logo-gallery/logo", gallery, row),
        ], gap="50", padding="60"),
        setup=logo_array("base_layr_logos", [(file, name, measured) for _, name, file, measured in logos]))


def testimonial_wall():
    def said(text, letters, name, role):
        return group([quote(text, size="base"), person(letters, name, role)], "is-style-card", layout=STACK, gap=spacing("40"))

    wall = [
        [("I used to do invoices on Sunday night. Now they go out before I leave the job, and Sunday is Sunday.", "MK", "Marcus Kerr", "Electrician, Kerr Electrical"),
         ("The gate codes alone were worth it.", "JO", "June Okada", "Owner, Okada Pools")],
        [("We went from a whiteboard and four group chats to one calendar in a week.", "SB", "Sofia Brandt", "Operations, Millworks"),
         ("Customers stopped calling to ask where we are. The text goes out when the van does, and that is the end of it. My office manager has her mornings back.", "DR", "Dele Rowan", "Founder, Brightside Heating")],
        [("Two of my crew are in their sixties and had their doubts. They had it working by lunch on the first day, and one of them now corrects me when I book things wrong.", "AP", "Ana Pires", "Manager, Fernhill Gardens"),
         ("Quotes look like they came from a bigger company.", "HL", "Henry Lund", "Carpenter, Lund & Daughter")],
    ]

    return section_pattern("testimonial-wall", "Testimonial Wall", "Six short quotes of different lengths in three columns, each with a name and a role.",
        ["testimonials"], "testimonials, reviews, quotes, masonry, customers",
        section([
            intro("What crews say after the first month", "Six customers, in their own words."),
            columns([column([said(*q) for q in col], gap=spacing("30")) for col in wall], align="wide", gap=spacing("30")),
        ]))


def testimonial_large(text="We booked forty more jobs this spring with the same three vans. The difference is that nobody spends the morning on the phone.",
                      who=("DR", "Dele Rowan", "Founder, Brightside Heating")):
    return section_pattern("testimonial-large", "Testimonial, Large", "One quote set large on an inverted section, with the person who said it.",
        ["testimonials"], "testimonial, quote, review, customer story",
        section([
            icon("quote", "", "2.5rem", "muted-foreground"),
            quote(text, size="display-sm", weight="500"),
            person(*who),
        ], "is-style-section-inverted", size="56rem", gap="50"))


def faq(lead="Something else on your mind? A person answers [the same working day].", ask=True, answers=None, questions=None):
    faqs = questions or [
        ("Can I try it with real jobs?", "Yes. The trial is the full product for 30 days. Anything you enter stays when you pick a plan."),
        ("Do my customers need an account?", "No. They get a link by text or email, where they can accept a quote, pay or change a time."),
        ("What happens to my data if I leave?", "You can export customers, jobs and invoices as spreadsheets at any time. We delete our copy 60 days after you close the account."),
        ("Does it work with my accounting software?", "It sends invoices and payments to the common accounting packages every night. You can also download them."),
        ("Is there a contract?", "No. Plans are monthly, or yearly with two months free, and you can cancel [from the settings page]."),
    ]

    return section_pattern("faq", "Questions and Answers", "A heading and a contact button beside a list of questions that open to show their answers." + YOUR_TERMS,
        ["text", "about"], "faq, questions, answers, accordion, help, support",
        section([columns([
            column([group([
                heading(2, "Questions people ask first", size="display-sm"),
                paragraph(lead, "is-style-lead", size="base"),
                *([buttons([button("Ask us", "is-style-outline")])] if ask else []),
            ], "base-layr-sticky", gap=spacing("30"))], width="38%"),
            column([group([details(q, (answers or {}).get(q, a), i == 0) for i, (q, a) in enumerate(faqs)], gap="0")], width="62%"),
        ], align="wide", gap=spacing("70"))]))


def pricing(level=2):
    plans = [
        ("Solo", "", "$0", "For one person and one van.", ["20 jobs a month", "Quotes and invoices", "Email support"], "Start for free", "is-style-outline", "is-style-card"),
        ("Crew", "Most popular", "$39", "For teams that share a calendar.", ["Unlimited jobs", "Up to 10 people", "Text message reminders", "Card payments", "Phone support"], "Start a free trial", "", "is-style-card-highlighted"),
        ("Company", "", "$119", "For several crews and an office.", ["Everything in Crew", "Unlimited people", "Accounting sync", "A named contact"], "Talk to sales", "is-style-outline", "is-style-card"),
    ]
    def plan(name, tag, price, note, items, cta, style, card):
        head = [heading(level + 1, name, size="lg")] + ([paragraph(tag, "is-style-badge")] if tag else [])
        return column([
            group(head, layout=BETWEEN),
            group([group([large_number(price, "display"), paragraph("per month", "is-style-muted")], layout={**ROW, "verticalAlignment": "bottom"}, gap=spacing("20")), paragraph(note, "is-style-muted")], gap=spacing("20")),
            buttons([button(cta, style, full=True)]),
            separator(),
            bullet_list(items),
        ], card)

    return section_pattern("pricing", "Pricing Cards", "Three plans as cards with a price, a button and what is included. The middle plan is highlighted." + YOUR_TERMS,
        ["call-to-action", "services"], "pricing, plans, cards, subscription, tiers",
        section([
            intro("Pay for the crew you have", "Paid plans start with 30 free days. Change or cancel [at any time].", center=True, level=level),
            columns([plan(*x) for x in plans], align="wide", gap=spacing("30")),
        ]))


def comparison():
    return section_pattern("comparison", "Comparison Table", "A table that compares three plans feature by feature, with the middle one highlighted.",
        ["services"], "compare, comparison, plans, table, features",
        section([
            intro("Compare the plans", "The same product throughout. The larger plans add people and the tools an office needs."),
            group([table(["Feature", "Solo", "Crew", "Company"], [
                ["Price per month", "$0", "$39", "$119"],
                ["People", "1", "10", "Unlimited"],
                ["Jobs per month", "20", "Unlimited", "Unlimited"],
                ["Quotes and invoices", "Yes", "Yes", "Yes"],
                ["Text message reminders", "No", "Yes", "Yes"],
                ["Card payments", "No", "Yes", "Yes"],
                ["Accounting sync", "No", "No", "Yes"],
                ["Support", "Email", "Phone", "Named contact"],
            ], "is-style-comparison", row_headers=True)], align="wide"),
        ]))


def changelog():
    entries = [
        ("May 6, 2026", "4.2", "Text message reminders", "Customers now get a text the day before and another when the van sets off. You can edit both messages.", ["Works on the Crew and Company plans", "Replies land in the job's thread"]),
        ("April 14, 2026", "4.1", "Part payments", "Take a deposit when a quote is accepted and the rest when the work is done.", ["Set the deposit as an amount or a percentage", "Invoices show what is left to pay"]),
        ("March 3, 2026", "4.0", "A faster calendar", "We rebuilt the week view. It opens in under a second with 60 people on it, and jobs can be dragged between crews.", []),
    ]

    return section_pattern("changelog", "Changelog", "Dated entries down a rail, newest first, each with a version badge, a title and what changed.",
        ["text"], "changelog, timeline, releases, updates, history, roadmap",
        section([
            intro("What changed lately", "We ship something every few weeks and write it down here."),
            group([columns([
                column([group([paragraph(v, "is-style-badge-secondary"), paragraph(d, "is-style-muted")], layout=ROW, gap="0.75rem")], width="25%"),
                column([heading(3, t, size="xl"), paragraph(x, color="muted-foreground")] + ([bullet_list(i)] if i else []), width="75%", gap=spacing("30")),
            ], gap=spacing("30")) for d, v, t, x, i in entries], "base-layr-timeline", align="wide", gap="0"),
        ]))


def team(level=2):
    team = [("NA", "Nadia Amari", "Founder", "Ran a heating company for eleven years first."), ("CB", "Caleb Boyd", "Engineering", "Keeps the calendar quick and the nights quiet."), ("IM", "Ines Moreau", "Design", "Tests everything with gloves on."), ("OT", "Owen Tate", "Support", "The voice on the phone, most mornings.")]
    return section_pattern("team", "Team Grid", "Four people in a grid, each with initials or a photo, a name, a role and a line about them.",
        ["team", "about"], "team, people, staff, about us",
        section([
            intro("The people who pick up the phone", "Twelve of us work on this. These four will probably be the ones you talk to.", level=level),
            group([group([initials(letters), group([heading(level + 1, n, size="base"), paragraph(r, "is-style-muted")], layout=STACK, gap="0"), paragraph(d, size="sm")], "is-style-card", layout=STACK, gap=spacing("30")) for letters, n, r, d in team],
                  align="wide", layout=grid_layout(4, "14rem"), gap=spacing("30")),
        ]))


def contact(level=2):
    def detail(i, title, text):
        return group([icon(i), label(title, text, "base")], layout={**ROW, "verticalAlignment": "center"}, gap=spacing("30"))

    def topic(title, text, cta):
        return group([label(title, text), buttons([button(cta, "is-style-outline")])], layout=BETWEEN, border_top=True, padding={"top": spacing("30")}, gap=spacing("30"))

    return section_pattern("contact", "Contact", "Contact details beside a card that sends people to the right place by topic. The card has room for a form block if you use one." + YOUR_TERMS,
        ["contact"], "contact, address, email, phone, form, support",
        section([columns([
            column([
                heading(level, "Talk to a person", size="display-sm"),
                paragraph("The office is open [Monday to Friday, 7:00 to 5:00]. Outside those hours, email is best.", "is-style-lead", size="lg"),
                group([detail("envelope", "[hello@example.com]", "We reply [the same working day]"), detail("mobile", "[(555) 010-0118]", "Press 1 for urgent job problems"), detail("map-marker", "[48 Foundry Lane, Unit 3]", "Visitors welcome, coffee provided")], layout=STACK, gap=spacing("40")),
            ], width="46%", gap=spacing("40")),
            column([group([
                group([heading(level + 1, "What is it about?", size="lg"), paragraph("Pick the closest one, so your message reaches the right desk.", "is-style-muted")], layout=STACK, gap=spacing("10")),
                topic("Trying it out", "A 20 minute call with a demo of your own jobs", "Book a call"),
                topic("Help with an account", "Billing, access and importing data", "Get help"),
                topic("Something is broken", "We check this inbox [around the clock]", "Report it"),
                separator(),
                paragraph("Prefer to write? Email us at any time and we will pass it on.", "is-style-muted"),
            ], "is-style-card", layout=STACK, gap=spacing("30"))], width="54%"),
        ], align="wide", gap=spacing("70"))]))


def newsletter():
    issues = [("Pricing small jobs without losing the afternoon", "April"), ("What to put in a quote, and what to leave out", "March"), ("Hiring your second van", "February")]
    return section_pattern("newsletter", "Newsletter Band", "An inset section that invites people to subscribe, beside the titles of recent issues. Swap the button for a form block if you use one.",
        ["call-to-action", "contact"], "newsletter, subscribe, email, signup",
        section([columns([
            column([
                heading(2, "One useful email a month", size="display-sm"),
                paragraph("Short notes on running a trade business: pricing, hiring and getting paid. Read by 9,000 owners.", "is-style-lead", size="lg"),
                buttons([button("Subscribe"), button("Read past issues", "is-style-ghost")]),
            ], width="50%", vertical_align="center", gap=spacing("30")),
            column([group([paragraph("Recent issues", "is-style-muted")] + [line_item(strong_line(t), paragraph(m, "is-style-badge-outline")) for t, m in issues], "is-style-muted", layout=STACK, gap="0.75rem")], width="50%", vertical_align="center"),
        ], align="wide", vertical_align="center", gap=spacing("60"))], "is-style-section-inset", padding="80"))


def cta(title="Your next job could already be in the calendar", text="Set it up tonight, use it tomorrow. The first 30 days are free.", links=("Start a free trial", "Talk to us")):
    return section_pattern("cta", "Call to Action", "A large closing line and two buttons on an inverted section.",
        ["call-to-action", "banner"], "cta, call to action, banner, signup, closing",
        section([
            heading(2, title, size="display", center=True),
            paragraph(text, "is-style-lead", center=True),
            buttons([button(links[0]), button(links[1], "is-style-outline")], CENTER),
        ], "is-style-section-inverted", size="44rem", gap="40"))


# The sections with pictures. They are in assets/pictures/, and bin/pictures/ makes them.

def picture_row(picture, title, text, side="right", level=2, items=None, links=None):
    """The picture comes first on a phone, whatever its side, so that rows under each other keep their order."""
    return media_text(*picture, [group([
        heading(level, title, size="display-lg" if level == 1 else "display-sm"),
        paragraph(text, "is-style-lead", **({} if level == 1 else {"size": "lg"})),
        *([bullet_list(items)] if items else []),
        *([buttons(links)] if links else []),
    ], gap=spacing("40" if level == 1 else "30"))], side, "base-layr-picture-row")


STATIONERY = ("stationery", "Placeholder picture of a folder, a letter and business cards with one logo")
BOOK = ("book", "Placeholder picture of two copies of a black book with a floor plan on the cover")
POSTER = ("poster", "Placeholder picture of a poster with a large number 19")
SCREEN = ("screen", "Placeholder picture of a tablet that shows the visits of the day")
MAGAZINE = ("magazine", "Placeholder picture of an open magazine")
BOXES = ("boxes", "Placeholder picture of a white box and a black box with large numbers")


def text_picture():
    return section_pattern("text-picture", "Text and Picture", "A heading, a paragraph and a button beside a large picture. The picture is a placeholder: select it and choose Replace. Show media on left puts the picture on the other side." + YOUR_TERMS,
        ["about", "featured", "services"], "text, picture, image, photo, media, split, side by side",
        section([picture_row(SCREEN, "We look at how you work before we name a price",
                             "Show us what you use today and what gets in the way. You get [one plan and one price, both in writing], and all the time you want to think about it.",
                             links=[button("How a project works", "is-style-outline")])]), since="1.1.0")


def steps():
    stages = [
        ("[20 minutes]", "A first call", "You say what you have in mind and by when. We say whether we are the right people for it, and who is if we are not."),
        ("Within [a week]", "A visit and a price", "We come by, look at what you have and ask questions. [A few days] later you have a plan and [one price in writing]."),
        ("On the days we agreed", "The work", "The same people come from the first day to the last. [Every Friday] you get a short note on what is done and what is next."),
        ("On the last day", "A walk through it", "We go through everything together. What is not right gets fixed [before you pay the last part]."),
    ]
    return section_pattern("steps", "Steps", "How it works, in four numbered steps from the first call to the last day, each with how long it takes, on a muted section." + YOUR_TERMS,
        ["services", "about"], "steps, process, how it works, timeline, numbers",
        section([
            intro("From the first call to the last day", "Four steps, whatever the size of the job. You always know which one comes next."),
            group([columns([
                column([large_number(str(number))], width="12%"),
                column([heading(3, title, size="xxl"), paragraph(when, "is-style-muted")], width="45%", gap=spacing("20")),
                column([paragraph(text, color="muted-foreground")], width="43%"),
            ], border_top=True, padding={"top": spacing("40")}, gap={"top": spacing("20"), "left": spacing("40")}) for number, (when, title, text) in enumerate(stages, 1)], align="wide", layout=STACK, gap=spacing("50")),
        ], "is-style-section-muted"), since="1.1.0")


def project(level, picture, ratio, title, text, kind, size="xl", wide=False):
    name = heading(level, title, size=size, href="#")
    about = [paragraph(text, color="muted-foreground"), paragraph(kind, "is-style-muted")]
    if wide:
        words = columns([column([name], width="58%"), column(about, width="42%", gap=spacing("20"))], gap={"top": spacing("20"), "left": spacing("60")})
    else:
        words = group([name, *about], gap=spacing("20"))
    return group([image(*picture, ratio), words], gap=spacing("40" if wide else "30"))


def selected_work(level=2):
    if level == 1:
        opening_words = group([
            heading(1, "A few jobs we are glad to show", size="display-lg"),
            paragraph("Books, boxes, posters and screens from the last three years. Most of them are still in use.", "is-style-lead"),
        ], align="wide", layout=narrow_layout("46rem", "left"), gap=spacing("30"))
    else:
        opening_words = group([heading(2, "Selected work", size="display-sm"), buttons([button("See all projects", "is-style-outline")])],
                              align="wide", layout={**BETWEEN, "flexWrap": "wrap"}, gap=spacing("30"))
    return section_pattern("selected-work", "Selected Work", "Three projects with large pictures: one across the whole width, then two of different shapes. The pictures are placeholders: select one and choose Replace.",
        ["portfolio", "featured"], "work, portfolio, projects, case studies, gallery, pictures",
        section([
            opening_words,
            group([
                project(level + 1, STATIONERY, "16/9", "A new face for Keystone",
                        "The old logo came in four versions, and nobody knew which was right. Now there is one, on every letter and card.", "Logo and stationery, 2026", "xxl", wide=True),
                columns([
                    column([project(level + 1, BOOK, "4/3", "Small Rooms, the book",
                                    "Forty homes with less space than most garages, each with its floor plan.", "Book design, 2025")], width="58%"),
                    column([project(level + 1, POSTER, "4/5", "Open days at Millworks",
                                    "One number, large enough to read from a bus.", "Poster, 2025")], width="42%"),
                ], gap=spacing("60")),
            ], align="wide", layout=STACK, gap=spacing("60")),
        ], gap="50"), since="1.1.0")


def latest_posts():
    """The button gets its link, or goes, when the page is shown: see base_layr_link_to_posts()."""
    card = group([
        self_closing("post-featured-image", {"isLink": True, "aspectRatio": "16/9"}),
        self_closing("post-date", {"isLink": True}),
        self_closing("post-title", {"level": 3, "isLink": True, "fontSize": "lg"}),
        self_closing("post-excerpt", {"excerptLength": 24}),
    ], "is-style-card")
    query = {"perPage": 3, "pages": 0, "offset": 0, "postType": "post", "order": "desc", "orderBy": "date", "author": "", "search": "", "exclude": [], "sticky": "ignore", "inherit": False}
    posts = '%s\n<div class="wp-block-query alignwide base-layr-latest-posts">%s\n%s\n<!-- /wp:post-template -->\n\n<!-- wp:query-no-results -->\n%s\n<!-- /wp:query-no-results --></div>\n<!-- /wp:query -->' % (
        opening("query", {"query": query, "align": "wide", "className": "base-layr-latest-posts", "layout": FLOW}),
        opening("post-template", {"layout": grid_layout(3, "17rem")}), card,
        group([paragraph("Nothing here yet"), paragraph("New posts will show here.")], "is-style-alert"))
    return section_pattern("latest-posts", "Latest Posts", "Your three newest posts as cards, with a button to all of them. The button finds the page of your posts by itself, and does not show while there is none.",
        ["posts"], "posts, blog, news, latest, articles, recent",
        section([
            group([heading(2, "Latest posts", size="display-sm"), buttons([button("See all posts", "is-style-outline base-layr-all-posts")])],
                  align="wide", layout={**BETWEEN, "flexWrap": "wrap"}, gap=spacing("30")),
            posts,
        ], gap="50"), since="1.1.0")


def joined(sections):
    """The body and the setup of a page. A section is a pattern, or markup made for that page alone."""
    return ("\n\n".join(section if isinstance(section, str) else section.body for section in sections),
            "\n\n".join(section.setup for section in sections if not isinstance(section, str) and section.setup))


def full_page(slug, title, description, keywords, sections):
    body, setup = joined(sections)
    return section_pattern("page-" + slug, title, description, [], keywords + ", full page", body, setup=setup, page=True, since="1.1.0")


def page_home():
    return full_page("home", "Home Page", "A front page: a hero, customer logos, features, a quote, numbers and a closing call to action. Its heading is the title of the page.",
                     "home, front page, landing", [hero(), logo_cloud(), bento(), testimonial_large(), stats(), cta()])


def page_about():
    return full_page("about", "About Page", "A page about your company: the team, numbers, what customers say and a closing call to action.",
                     "about, company, team", [team(level=1), stats(), testimonial_wall(), cta()])


def page_pricing():
    # The answers on their own do not know which plan has what.
    answers = {
        "Do my customers need an account?": "No. They get a link by text or email, where they can accept a quote or change a time. On the Crew and Company plans they can also pay there by card.",
        "Does it work with my accounting software?": "Yes, on the Company plan. It sends invoices and payments to the common accounting packages every night. On any plan you can download them.",
    }
    return full_page("pricing", "Pricing Page", "A page for your plans: pricing cards, a comparison table, questions and a closing call to action." + YOUR_TERMS,
                     "pricing, plans", [pricing(level=1), comparison(), faq(answers=answers), cta()])


def page_contact():
    # The contact section already says how to reach somebody, and how fast.
    return full_page("contact", "Contact Page", "A page to get in touch: contact details, common questions and a newsletter sign-up." + YOUR_TERMS,
                     "contact, support", [contact(level=1), faq("Short answers to what we hear most.", ask=False), newsletter()])


def page_services():
    opening_row = picture_row(BOOK, "Planned, made and looked after",
                              "Design for shops, makers and small offices. One team from the first call to the last check, and after it.",
                              level=1, links=[button("Book a first call"), button("See our work", "is-style-ghost")])
    services = [
        (MAGAZINE, "Plans you can read", "Sketches at their real size and no secret language. You see what changes, what stays and what each part costs.",
         ["A call and a visit", "[Two] versions to compare", "[One price in writing]"]),
        (SCREEN, "Built by the people who planned it", "Nobody has to explain your job to the next team. The person who drew the screen is there when it goes live.",
         ["One person to call", "A short note [every Friday]", "Dates that we keep, or call about"]),
        (BOXES, "Looked after once it is done", "Prices change and labels run out. We come back [once a year], check everything we made and fix what needs it.",
         ["A visit [every spring]", "[Small changes included]", "New files, ready to print"]),
    ]
    questions = [
        ("Do you take small jobs?", "Yes. About half of our jobs take [less than a week]. Small ones often fit between two large ones."),
        ("How soon can you start?", "Usually [four to six weeks] after you say yes. If the printer needs it sooner, call us and we look for a gap."),
        ("Who owns the files?", "You do. After the last payment you get [all of them, also the ones we worked in]."),
        ("What if the price changes?", "[It does not, unless you change the plan.] Then you get the new price first and decide."),
    ]
    rows = [picture_row(picture, title, text, side="left" if i % 2 == 0 else "right", items=items) for i, (picture, title, text, items) in enumerate(services)]
    return full_page("services", "Services Page", "A page for what you do: three services, each beside a picture, the steps from the first call to the last day, questions and a closing call to action. The pictures are placeholders: select one and choose Replace." + YOUR_TERMS,
                     "services, what we do, agency, studio, process",
                     [section([opening_row]), section(rows, gap="80"), steps(),
                      faq("Something else on your mind? Ask, and a person answers.", questions=questions),
                      cta("Tell us what needs doing", "A few words and a photo are enough to start. We call back within [two days].", ("Book a first call", "See our work"))])


def page_work():
    small_jobs = picture_row(BOXES, "Not every job makes a nice picture",
                             "A label that says what is in the box, a form that fits on one page, a sign people can find. Half of what we do takes less than a week, and we like that half too.",
                             side="left", links=[button("Ask about a small job", "is-style-outline")])
    return full_page("work", "Work Page", "A page for your projects: three of them with large pictures, a quote on an inverted section, a picture beside a few words and a closing call to action. The pictures are placeholders: select one and choose Replace." + YOUR_TERMS,
                     "work, portfolio, projects, case studies, agency, studio",
                     [selected_work(level=1),
                      testimonial_large("They told us which parts to leave alone. That saved us a month and most of the budget.", ("JO", "June Okada", "Owner, Okada Pools")),
                      section([small_jobs]),
                      cta("Yours could be the next one", "Tell us what you have and what you want to change. The first call is [free].", ("Start a project", "How we work"))])


def event_date(date, time, tickets=None):
    """A date reads as one sentence. The bold part of it is the large number, and a crossed out one is over."""
    words = "<?php /* translators: The strong tag holds the large number: the day in one or two digits. */ echo wp_kses_data( __( %s, 'base-layr' ) ); ?>" % php_string(date)
    link = paragraph('<a href="#">%s</a>' % translated(tickets), raw=True) if tickets else paragraph("Sold out")
    return group([heading(2, words, size="base", raw=True), paragraph(time), link], layout=STACK, gap=spacing("20"))


def page_event():
    dates = [
        ("Friday, March <strong><s>12</s></strong>", "2 PM to 6 PM"),
        ("Saturday, March <strong>13</strong>", "10 AM to 4 PM", "Tickets for Saturday, March 13"),
        ("Sunday, March <strong>14</strong>", "10 AM to 4 PM", "Tickets for Sunday, March 14"),
        ("Friday, March <strong>19</strong>", "2 PM to 9 PM", "Tickets for Friday, March 19"),
    ]
    facts = [
        ("Tickets", "[Price], or [price] for children. [Until when people can return a ticket, and how.]"),
        ("What to expect", "Doors open at [time]. Stay for ten minutes or until we close. There is [coffee, music, a table for children]."),
        ("Getting here", "[Street and number], near [stop or parking]. The way in is [without steps]. Questions? Call [phone number]."),
    ]
    return full_page("event", "Event Page", "A page for one event: every date is a very large number with its time and its tickets. Duplicate a date, or delete one. A date that is sold out or over is crossed out.",
                     "event, dates, tickets, theater, concert, workshop, market, open day",
                     [section([
                         group([heading(1, "Open Workshop", size="display-lg"), paragraph("Come in, look around and try a tool. [Place and town]", size="lg")],
                               align="wide", layout={"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between", "verticalAlignment": "bottom"}, gap=spacing("30")),
                         group([event_date(*date) for date in dates], "base-layr-dates", align="wide", layout={"type": "grid", "minimumColumnWidth": "9rem"}),
                         paragraph("Bring something that is broken. We look at it together, and some of it goes home mended.", align="wide", size="display-sm", weight="600"),
                         columns([column([heading(2, title, size="base"), paragraph(text)], gap=spacing("10")) for title, text in facts], align="wide", gap=spacing("50")),
                     ])])


def shop_product_hero(home=False):
    """On a home page, one button leads to the product, where people buy it."""
    view_product = "<!-- wp:read-more {\"content\":<?php echo serialize_block_attributes( __( 'View product', 'base-layr' ) ); ?>,\"className\":\"wp-element-button\"} /-->"
    way_on = view_product if home else self_closing("woocommerce/add-to-cart-with-options")
    return shop_pattern("product-hero", "Product Hero", "One product at full size: a large picture beside its name, price, summary and add to cart. Starts with your newest featured product; to pick another, edit the pattern and choose Edit selected product on its Product block. Its name is the title of the page.",
         "product, hero, single product, buy, featured",
         section([woocommerce_block("single-product", [columns([
             column([
                 "%s\n%s\n<!-- /wp:woocommerce/product-image -->" % (
                     opening("woocommerce/product-image", {"showSaleBadge": False, "aspectRatio": "1"}),
                     self_closing("woocommerce/product-sale-badge", {"align": "left"})),
             ], width="54%", vertical_align="center"),
             column([
                 *([] if home else [paragraph("The one to start with", "is-style-badge-secondary")]),
                 self_closing("post-title", {"level": 1, "isLink": True, "fontSize": "display-lg" if home else "display", "__woocommerceNamespace": "woocommerce/product-title"}),
                 self_closing("woocommerce/product-rating"),
                 self_closing("woocommerce/product-price", {"fontSize": "xxl"}),
                 self_closing("woocommerce/product-summary", {"showDescriptionIfEmpty": True, "summaryLength": 40}),
                 way_on,
             ], width="46%", vertical_align="center", gap=spacing("40" if home else "30")),
         ], "base-layr-product-main", align="wide", vertical_align="center", gap=spacing("70"))], {"productId": php_number("product"), "align": "wide"}, "woocommerce alignwide")], from_shop=True),
         setup="$base_layr_product = base_layr_newest_product_id();")


def shop_featured():
    return shop_pattern("featured", "Featured Products", "Four products you marked as featured, under a heading and a line of text. Shows once a product is featured.",
         "products, featured, collection, grid, shop",
         section([
             intro("Picked by us", "The things we would buy first."),
             products(4, 4, featured=True, collection="featured"),
         ], from_shop=True))


def shop_new_arrivals():
    return shop_pattern("new-arrivals", "New Arrivals", "The six newest products in three columns, with a link to the whole shop.",
         "products, new, latest, arrivals, grid, shop",
         section([shop_heading("New in the shop", "See all products"), products(6, 3, when_empty=NO_PRODUCTS_YET)], gap="50"))


def shop_best_sellers():
    return shop_pattern("best-sellers", "Best Sellers", "The four products that sell most, in one row on a muted section. Shows once something is sold.",
         "products, popular, best sellers, bestselling, row, shop",
         section([shop_heading("What people buy most", "See all products"), products(4, 4, order_by="popularity", collection="best-sellers")],
                 "is-style-section-muted", gap="50", from_shop=True))


def shop_categories():
    return shop_pattern("categories", "Category Grid", "Your largest product categories as pictures with their names, up to four in a row.",
         "categories, departments, grid, pictures, shop",
         section([
             shop_heading("Find your way around", "See all products"),
             group(["""<?php foreach ( $base_layr_categories as $base_layr_category ) : ?>
%s
<?php endforeach; ?>""" % ("%s\n%s\n<!-- /wp:woocommerce/featured-category -->" % (
                 opening("woocommerce/featured-category", {"categoryId": php_number("category"), "dimRatio": 0, "contentAlign": "left", "imageFit": "cover", "className": "base-layr-category"}),
                 self_closing("woocommerce/category-title", {"level": 3, "isLink": True, "backgroundColor": "background", "textColor": "foreground", "fontSize": "sm"})))],
                   "base-layr-categories base-layr-categories-fit", align="wide", layout=grid_layout(4, "9rem"), gap=spacing("30")),
         ], gap="50", from_shop=True),
         setup="""$base_layr_categories = base_layr_top_category_ids();
if ( ! $base_layr_categories ) {
	$base_layr_categories = array( 0 );
}""")


def shop_category_band():
    return shop_pattern("category-band", "Shop by Category", "A band of product categories with their descriptions and the number of products in each, divided by hairlines.",
         "categories, navigation, links, band, shop",
         section([
             intro("Shop by category", "Start with what you need it for."),
             category_terms(),
         ], "is-style-section-muted", gap="50", from_shop=True))


def shop_sale_banner():
    return shop_pattern("sale-banner", "Sale Banner", "An inverted section for the products on sale, beside two of them. Shows only while something is on sale.",
         "sale, discount, offer, banner, promotion, shop",
         section([columns([
             column([
                 paragraph("On sale", "is-style-badge"),
                 heading(2, "Some prices are down", size="display"),
                 paragraph("The price you see is already the lower one. No code to remember.", "is-style-lead", size="lg"),
                 buttons([shop_button("Shop the sale"), button("How returns work", "is-style-ghost")]),
             ], width="42%", vertical_align="center", gap=spacing("40")),
             column([products(2, 2, order_by="popularity", collection="on-sale", align=None, woocommerceOnSale=True)], width="58%", vertical_align="center"),
         ], align="wide", vertical_align="center", gap=spacing("60"))], "is-style-section-inverted", from_shop=True))


def shop_reviews():
    return shop_pattern("reviews", "Customer Reviews", "The three latest product reviews as cards, with the product each one is about. Shows once there is a review.",
         "reviews, ratings, testimonials, customers, stars, shop",
         section([
             intro("What customers say", "The latest reviews, straight from the product pages."),
             group([ALL_REVIEWS], align="wide"),
         ], from_shop=True))


def shop_help(home=False):
    # Terms in brackets, so that a shop cannot publish invented ones as its own.
    promises = [
        ("payment", "Free over [amount]", "[What standard shipping costs below that amount.]"),
        ("calendar", "Out the door in [time]", "[Which orders leave within that time.]"),
        ("shield", "[Number] days to change your mind", "[The state an item has to come back in, and what you refund.]"),
    ]
    questions = [
        ("How long does shipping take?", "[How long delivery takes at home and abroad, and whether there is a tracking link.]"),
        ("How do I return something?", "[How to start a return, who pays for it, and when the refund arrives.]"),
        ("Can I change an order?", "[Until when an order can be changed, and how to ask.]"),
        ("Which ways to pay do you take?", "[The ways to pay you accept.]"),
    ]

    promise_grid = group([group([icon(i), group([heading(3, t, size="base"), paragraph(d, "is-style-muted")], layout=STACK, gap=spacing("10"))], layout=STACK, gap=spacing("30")) for i, t, d in promises],
                         "is-style-hairline-grid", align="wide", layout=grid_layout(3, "16rem"), gap="1px")
    answers = columns([
        column([group([
            heading(2, "Shipping and returns", size="display-sm"),
            paragraph("[Who answers other questions, and how soon.]", "is-style-lead", size="base"),
            buttons([button("Contact us", "is-style-outline")]),
        ], gap=spacing("30"))], width="38%"),
        column([group([details(q, a, i == 0) for i, (q, a) in enumerate(questions)], gap="0")], width="62%"),
    ], align="wide", gap=spacing("70"))

    return shop_pattern("help", "Shipping and Returns", "Three promises about shipping and returns above a list of questions that open to show their answers. The text in brackets is a placeholder: put your own terms there before you publish.",
         "shipping, returns, faq, questions, delivery, help, shop",
         section([answers, promise_grid], "is-style-section-muted") if home else section([promise_grid, answers]))


def shop_page(slug, title, description, keywords, sections, **options):
    body, setup = joined(sections)
    return shop_pattern(slug, title, description, "shop, store, home, front page, landing, full page, " + keywords, body, setup=setup, page=True, **options)


def shop_home():
    return shop_page("home", "Shop Home Page", "A front page for a shop that leads with one product: its picture, name and price with a button to its page, then the categories and the newest products.",
                     "one product", [shop_product_hero(home=True), shop_category_band(), shop_new_arrivals()])


def shop_home_story():
    # Terms in brackets, so that a shop cannot publish an invented story as its own.
    facts = [("Run by", "[Your name]"), ("Based in", "[Your town]"), ("Since", "[Year]")]
    story = section([columns([
        column([group([
            heading(1, "Get to know the shop", size="display-lg"),
            paragraph("[What you sell, who it is for, and why you started.]", "is-style-lead"),
            group([group([paragraph(name, "is-style-muted"), strong_line(fact)], "base-layr-name-value", layout=BETWEEN, border_top=True, padding={"top": "0.75rem"}) for name, fact in facts], layout=STACK, gap="0.75rem"),
            buttons([shop_button("See all products")]),
        ], "base-layr-sticky", gap=spacing("40"))], width="38%"),
        column([products(4, 1, order_by="menu_order", order="asc", align=None, when_empty=NO_PRODUCTS_YET, card=product_row(), class_name="base-layr-product-list")], width="62%"),
    ], align="wide", gap=spacing("70"))])
    return shop_page("home-story", "Shop Home Page, Story", "A front page for a small shop: who you are and what you sell stay beside a list of your products, with shipping and returns below. The text in brackets is a placeholder: put your own words there before you publish.",
                     "about, story, list", [story, shop_help(home=True)], since="1.1.0")


def small_picture(size, **options):
    """A picture beside the name of its product. base_layr_small_picture() leaves it to the eye."""
    return self_closing("woocommerce/product-image", {"showProductLink": False, "showSaleBadge": False, "imageSizing": "thumbnail", "width": size, "aspectRatio": "1", "className": "base-layr-small-picture", **options})


def product_name(level, size=None, **options):
    return self_closing("post-title", {"level": level, "isLink": True, **({"fontSize": size} if size else {}), **options, "__woocommerceNamespace": "woocommerce/product-title"})


def shop_home_index():
    pages = "<!-- wp:query-pagination {\"paginationArrow\":\"arrow\",\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} -->\n%s\n<!-- /wp:query-pagination -->" % "\n\n".join(
        self_closing("query-pagination-" + part) for part in ("previous", "numbers", "next"))
    row = group([
        group([
            product_name(2, style={"typography": {"fontSize": "clamp(2.25rem, 7vw, 5.75rem)", "lineHeight": "1"}}),
            group([self_closing("woocommerce/product-stock-indicator", {"fontSize": "sm"}), self_closing("woocommerce/product-price", {"fontSize": "sm"})], layout=ROW, gap=spacing("20")),
        ], layout={"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}, gap=spacing("20"), style={"layout": {"selfStretch": "fill", "flexSize": None}}),
        small_picture("clamp(3.5rem, 6vw, 5rem)"),
    ], "base-layr-index-row base-layr-linked", layout=ROW, gap=spacing("30"), border_top=True, padding={"top": "0.75rem", "bottom": "0.75rem"})
    return shop_page("home-index", "Shop Home Page, Index", "A front page for a shop whose product names say enough: every product from A to Z in very large letters, with its price and a small picture. The text in brackets is a placeholder: put your own words there before you publish.",
                     "index, names, list, large text", [section([
                         group([heading(1, "Everything in the shop, A to Z", size="lg"), paragraph("[What you make, in one line.]", "is-style-muted")], align="wide", layout={**BETWEEN, "flexWrap": "wrap"}),
                         # base_layr_show_whole_list() makes it 30.
                         products(10, 1, order_by="title", order="asc", when_empty=NO_PRODUCTS_YET, card=row, class_name="base-layr-index base-layr-index-list base-layr-product-list", query_id=0, after=pages, pages=0,
                                  name="First 10 products, 30 a page on the site", woocommerceStockStatus=["instock", "onbackorder", "outofstock"]),
                     ], gap="40", padding="50")], since="1.1.0")


def shop_home_letter():
    # The products and categories are words of a sentence, and change with the shop.
    word = small_picture("1.05em") + "\n\n" + product_name(0, "display")

    def sentence(start, words):
        return group([paragraph(start), words], "base-layr-letter-line base-layr-shop-section")

    letter = group([
        heading(1, "Hello, and come in.", size="display"),
        paragraph("[Who you are, what you make, and why you started.]"),
        sentence("The latest to come in:", products(3, 1, collection="new-arrivals", align=None, card=word)),
        sentence("What people buy most:", products(1, 1, order_by="popularity", collection="best-sellers", align=None, card=word)),
        sentence("Only looking? Start with", terms(self_closing("term-name", {"isLink": True}), "base-layr-category-words")),
        paragraph("[Your name], [your town]"),
    ], "base-layr-letter", gap=spacing("40"), size="display", color="muted-foreground", weight="600")
    row = group([
        small_picture("4.5rem"),
        group([product_name(3, "base"), self_closing("woocommerce/product-price", {"fontSize": "sm"})], gap="0", layout=STACK),
    ], "base-layr-linked", layout=ROW, gap=spacing("30"))
    return shop_page("home-letter", "Shop Home Page, Letter", "A front page that is a letter from you. Your newest products, the one that sells most and your categories are words in it and stay up to date, with prices below. The text in brackets is a placeholder: put your own words there before you publish.",
                     "letter, story, text, personal", [
                         section([letter], size="60rem"),
                         section([
                             group([heading(2, "From the shop", size="lg"), buttons([shop_button("See all products", "is-style-ghost")])], "base-layr-shop-heading", layout={**BETWEEN, "flexWrap": "wrap"}),
                             products(4, 2, align=None, when_empty=NO_PRODUCTS_YET, card=row, class_name="base-layr-enclosed base-layr-product-list"),
                         ], "is-style-section-muted", from_shop=True, size="60rem", gap="40", padding="60"),
                     ], since="1.1.0")


def shop_home_price_list():
    rule = {"border": {"bottom": {"color": "var:preset|color|foreground", "width": "2px"}}, "spacing": {"padding": {"bottom": "0.75rem"}}}

    def title(text):
        """A heading on a rule. The text is PHP."""
        return '%s\n<h2 class="wp-block-heading has-lg-font-size" style="border-bottom-color:var(--wp--preset--color--foreground);border-bottom-width:2px;padding-bottom:0.75rem">%s</h2>\n<!-- /wp:heading -->' % (
            opening("heading", {"style": rule, "fontSize": "lg"}), text)

    line = group([
        self_closing("woocommerce/product-sku", {"prefix": "@@number@@", "fontSize": "xs"}).replace('"@@number@@"', "<?php echo serialize_block_attributes( _x( 'No.', 'Before the number (SKU) of a product', 'base-layr' ) ); ?>"),
        product_name(3, "base"),
        self_closing("woocommerce/product-price"),
        self_closing("woocommerce/product-button", {"className": "is-style-outline"}),
    ], "base-layr-price-row base-layr-linked")

    def lines(tax_query, class_name="base-layr-price-list", **options):
        # base_layr_show_whole_list() makes it 100.
        return products(2, 1, order_by="title", order="asc", align=None, card=line, class_name=class_name, taxQuery=tax_query, name="First 2 products, up to 100 on the site", **options)

    category = terms("\n\n".join([
        self_closing("term-name", {"level": 2, "style": rule, "fontSize": "lg"}),
        lines({"product_cat": php_json("family")}),
    ]), include=[php_number("category")])
    sheet = group([
        group([heading(1, "Price list", size="display-lg"), paragraph("[Month and year]", size="sm")], layout={**BETWEEN, "flexWrap": "wrap"}),
        group([
            "<?php foreach ( $base_layr_families as $base_layr_category => $base_layr_family ) : ?>\n%s\n<?php endforeach; ?>" % category,
            group([title("<?php echo esc_html( $base_layr_families ? __( 'Everything else', 'base-layr' ) : __( 'Products', 'base-layr' ) ); ?>"),
                   # The site reads the first, the editor the second.
                   lines(php_json("rest"), "base-layr-price-list base-layr-product-list", when_empty=no_products_yet(title="Nothing to order right now", text="Products show here once they are in stock."),
                         product_cat_exclude=php_json("listed"))], "base-layr-price-rest base-layr-shop-section", gap="0"),
            group([title(translated("Before you order")), *(paragraph(text, size="sm") for text in (
                "[What shipping costs, and when orders leave.]", "[How long somebody can return something.]", "[Where to ask, and how soon you answer.]"))], gap=spacing("20")),
        ], "base-layr-price-columns"),
        buttons([shop_button("See all products", "is-style-ghost")], layout={"type": "flex", "justifyContent": "right"}, class_name="base-layr-shop-link"),
    ], "is-style-card", align="wide", gap=spacing("50"), padding={side: "clamp(1.25rem, 5vw, 4rem)" for side in SIDES})
    return shop_page("home-price-list", "Shop Home Page, Price List", "A front page for a small shop people come back to: what you have in stock on one sheet, by category, without pictures. Every line has the number, name and price of a product, and a way to buy it. A list holds up to 100 products, and a button leads to the whole shop. The text in brackets is a placeholder: put your own terms there before you publish.",
                     "price list, order form, table, trade, wholesale", [Pattern("", "", section([sheet], "is-style-section-muted", padding="60"), """// The editor makes requests for every list, so only the largest categories get one.
$base_layr_families = base_layr_category_families( 8 );
$base_layr_listed   = array_merge( ...array_values( $base_layr_families ) );
$base_layr_rest     = $base_layr_listed ? array( 'exclude' => array( 'product_cat' => $base_layr_listed ) ) : (object) array();""")], since="1.1.0")


def shop_home_newest():
    tile = group([
        "%s\n%s\n<!-- /wp:woocommerce/product-image -->" % (
            opening("woocommerce/product-image", {"showProductLink": False, "showSaleBadge": False}),
            self_closing("woocommerce/product-sale-badge", {"align": "right"})),
        group([product_name(2, "sm"), self_closing("woocommerce/product-price", {"fontSize": "sm"})], "base-layr-newest-label",
              layout={"type": "flex", "flexWrap": "wrap", "verticalAlignment": "center"}, gap="0 0.75rem", background="background", radius="var:preset|border-radius|md", padding={"top": "0.375rem", "right": "0.75rem", "bottom": "0.375rem", "left": "0.75rem"}),
    ], "base-layr-newest-tile base-layr-linked")
    return shop_page("home-newest", "Shop Home Page, Newest Largest", "A front page for a shop with something new every few weeks. The newest product fills the window, and the ones before it get smaller row by row, from edge to edge.",
                     "new, pictures, wall, edge to edge", [group([
                         group([heading(1, "The newest is the largest", size="lg"), buttons([shop_button("See all products", "is-style-ghost")])], "base-layr-shop-heading", align="wide", layout={**BETWEEN, "flexWrap": "wrap"}, padding={"top": spacing("30"), "bottom": spacing("30")}),
                         products(10, 4, align="full", when_empty=no_products_yet(from_edge_to_edge=True), card=tile, class_name="base-layr-newest base-layr-product-list"),
                     ], align="full", layout={"type": "constrained"}, margin=ZERO, gap="0")], since="1.1.0")


PATTERNS = [
    hero,
    hero_split,
    bento,
    feature_cards,
    stats,
    logo_cloud,
    testimonial_wall,
    testimonial_large,
    faq,
    pricing,
    comparison,
    changelog,
    team,
    contact,
    newsletter,
    cta,
    text_picture,
    steps,
    selected_work,
    latest_posts,
    page_home,
    page_about,
    page_services,
    page_work,
    page_pricing,
    page_contact,
    page_event,
    shop_product_hero,
    shop_featured,
    shop_new_arrivals,
    shop_best_sellers,
    shop_categories,
    shop_category_band,
    shop_sale_banner,
    shop_reviews,
    shop_help,
    shop_home,
    shop_home_story,
    shop_home_index,
    shop_home_letter,
    shop_home_price_list,
    shop_home_newest,
]

# The heading level of the product cards in the patterns written by hand.
PRODUCT_CARD_LEVELS = {"hidden-shop-products": 2, "hidden-single-product": 3}


def with_product_cards(markup, level):
    """Puts the shared product card in every list of products."""
    markup, count = re.subn(
        r"(<!-- wp:woocommerce/product-template -->\n).*?(\n<!-- /wp:woocommerce/product-template -->)",
        lambda found: found[1] + product_card(level) + found[2], markup, flags=re.DOTALL)
    if not count:
        sys.exit("No list of products to put the card in")
    return markup


def main():
    root = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    folder = os.path.join(root, "patterns")
    for build in PATTERNS:
        slug, source, _, _ = build()
        with open(os.path.join(folder, slug + ".php"), "w") as file:
            file.write(source)
    for slug, level in PRODUCT_CARD_LEVELS.items():
        with open(os.path.join(folder, slug + ".php"), "r+") as file:
            source = with_product_cards(file.read(), level)
            file.seek(0)
            file.write(source)
            file.truncate()
    print("ok")


if __name__ == "__main__":
    main()
