"""Writes the section patterns of the theme (patterns/*.php).

Block markup is assembled from small helpers, so that the attributes in a block's
comment and its saved HTML cannot drift apart. Headers, footers, the component
showcase and the hidden-* template patterns are written by hand.
Run from the theme folder: python3 bin/build-patterns.py
(or pass another output folder as the first argument).
"""
import json, os, sys


def T(s):
    return "<?php esc_html_e( '%s', 'base-layr' ); ?>" % s.replace("\\", "\\\\").replace("'", "\\'")


def comment(name, attrs):
    return "<!-- wp:%s%s -->" % (name, " " + json.dumps(attrs, separators=(",", ":"), ensure_ascii=False) if attrs else "")


def cls(*parts):
    return " ".join(x for x in parts if x)


def preset(v):
    return "var(--wp--" + v[4:].replace("|", "--") + ")" if v.startswith("var:preset|") else v


def sp(slug):
    return "var:preset|spacing|" + slug


SIDES = ("top", "right", "bottom", "left")


class Box:
    """Collects a block's attributes, classes and inline style from one set of options."""

    def __init__(self, base="", c="", align=None, size=None, color=None, bg=None, center=False, weight=None,
                 pad=None, margin=None, gap=None, radius=None, border_top=False, span=None, layout=None, style=None):
        a, k, css = {}, [base], []
        st = {}
        if align:
            a["align"] = align
            k.append("align" + align)
        if c:
            a["className"] = c
        if radius:
            st["border"] = {"radius": radius}
            css.append("border-radius:" + preset(radius))
        if border_top:
            st.setdefault("border", {})["top"] = {"color": "var:preset|color|border", "width": "1px"}
            css += ["border-top-color:var(--wp--preset--color--border)", "border-top-width:1px"]
        spacing = {}
        if margin:
            spacing["margin"] = margin
            css += ["margin-%s:%s" % (s, preset(margin[s])) for s in SIDES if s in margin]
        if pad:
            spacing["padding"] = pad
            css += ["padding-%s:%s" % (s, preset(pad[s])) for s in SIDES if s in pad]
        if gap is not None:
            spacing["blockGap"] = gap
        if spacing:
            st["spacing"] = spacing
        typo = {}
        if center:
            typo["textAlign"] = "center"
            k.append("has-text-align-center")
        if weight:
            typo["fontWeight"] = weight
            css.append("font-weight:" + weight)
        if typo:
            st["typography"] = typo
        if span:
            st["layout"] = {"columnSpan": span}
        if style:
            st.update(style)
        if st:
            a["style"] = st
        k.append(c)
        if color:
            a["textColor"] = color
            k += ["has-%s-color" % color, "has-text-color"]
        if bg:
            a["backgroundColor"] = bg
            k += ["has-%s-background-color" % bg, "has-background"]
        if size:
            a["fontSize"] = size
            k.append("has-%s-font-size" % size)
        if layout:
            a["layout"] = layout
        self.attrs, self.cls, self.css = a, cls(*k), ";".join(css)

    def html(self):
        return (' class="%s"' % self.cls if self.cls else "") + (' style="%s"' % self.css if self.css else "")


def p(text, c="", raw=False, **o):
    b = Box("", c, **o)
    return "%s\n<p%s>%s</p>\n<!-- /wp:paragraph -->" % (comment("paragraph", b.attrs), b.html(), text if raw else T(text))


def h(level, text, c="", **o):
    b = Box("wp-block-heading", c, **o)
    a = {"level": level, **b.attrs} if level != 2 else b.attrs
    return "%s\n<h%d%s>%s</h%d>\n<!-- /wp:heading -->" % (comment("heading", a), level, b.html(), T(text), level)


FLOW = {"type": "default"}
ROW = {"type": "flex", "flexWrap": "nowrap"}
WRAP = {"type": "flex", "flexWrap": "wrap"}
CENTER = {"type": "flex", "flexWrap": "wrap", "justifyContent": "center"}
BETWEEN = {"type": "flex", "flexWrap": "nowrap", "justifyContent": "space-between"}
STACK = {"type": "flex", "orientation": "vertical", "justifyContent": "stretch"}


def grid(count, minimum):
    return {"type": "grid", "columnCount": count, "minimumColumnWidth": minimum}


def narrow(size, side=None):
    return {"type": "constrained", "contentSize": size, **({"justifyContent": side} if side else {})}


def group(inner, c="", layout=None, **o):
    b = Box("wp-block-group", c, layout=layout or FLOW, **o)
    return "%s\n<div%s>%s</div>\n<!-- /wp:group -->" % (comment("group", b.attrs), b.html(), "\n\n".join(inner))


def column(inner, c="", width=None, valign=None, **o):
    b = Box(cls("wp-block-column", "is-vertically-aligned-" + valign if valign else ""), c, **o)
    a = {**({"verticalAlignment": valign} if valign else {}), **({"width": width} if width else {}), **b.attrs}
    b.css = ";".join(x for x in (b.css, "flex-basis:" + width if width else "") if x)
    return "%s\n<div%s>%s</div>\n<!-- /wp:column -->" % (comment("column", a), b.html(), "\n\n".join(inner))


def columns(cols, c="", valign=None, **o):
    if o.get("gap"):
        o["gap"] = {"top": o["gap"], "left": o["gap"]}
    b = Box(cls("wp-block-columns", "are-vertically-aligned-" + valign if valign else ""), c, **o)
    a = {**({"verticalAlignment": valign} if valign else {}), **b.attrs}
    return "%s\n<div%s>%s</div>\n<!-- /wp:columns -->" % (comment("columns", a), b.html(), "\n\n".join(cols))


def button(text, c="", full=False, href="#"):
    a = {**({"width": 100} if full else {}), **({"className": c} if c else {})}
    k = cls("wp-block-button", "has-custom-width wp-block-button__width-100" if full else "", c)
    return '%s\n<div class="%s"><a class="wp-block-button__link wp-element-button" href="%s">%s</a></div>\n<!-- /wp:button -->' % (comment("button", a), k, href, T(text))


def buttons(items, layout=None):
    a = {"layout": layout} if layout else {}
    return '%s\n<div class="wp-block-buttons">%s</div>\n<!-- /wp:buttons -->' % (comment("buttons", a), "\n\n".join(items))


def ul(items, c="is-style-check", **o):
    b = Box("wp-block-list", c, **o)
    lis = "\n\n".join("<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->" % T(i) for i in items)
    return "%s\n<ul%s>%s</ul>\n<!-- /wp:list -->" % (comment("list", b.attrs), b.html(), lis)


def table(head, rows, c=""):
    a = {"className": c} if c else {}
    th = "<thead><tr>%s</tr></thead>" % "".join("<th>%s</th>" % T(x) for x in head)
    tb = "<tbody>%s</tbody>" % "".join("<tr>%s</tr>" % "".join("<td>%s</td>" % T(x) for x in r) for r in rows)
    return '%s\n<figure class="%s"><table class="has-fixed-layout">%s%s</table></figure>\n<!-- /wp:table -->' % (comment("table", a), cls("wp-block-table", c), th, tb)


def quote(text, cite=None, c="is-style-plain", **o):
    b = Box("wp-block-quote", c, **o)
    end = "<cite>%s</cite>" % T(cite) if cite else ""
    return "%s\n<blockquote%s>%s%s</blockquote>\n<!-- /wp:quote -->" % (comment("quote", b.attrs), b.html(), p(text), end)


def details(summary, text, opened=False):
    a = {"showContent": True} if opened else {}
    return '%s\n<details class="wp-block-details"%s><summary>%s</summary>%s</details>\n<!-- /wp:details -->' % (comment("details", a), " open" if opened else "", T(summary), p(text))


def icon(name, c="is-style-tile", width=None, color=None):
    a = {"icon": "core/" + name}
    if c:
        a["className"] = c
    if width:
        a["style"] = {"dimensions": {"width": width}}
    if color:
        a["textColor"] = color
    return "<!-- wp:icon %s /-->" % json.dumps(a, separators=(",", ":"))


def sep():
    return '<!-- wp:separator -->\n<hr class="wp-block-separator has-alpha-channel-opacity"/>\n<!-- /wp:separator -->'


ZERO = {"top": "0", "bottom": "0"}


def section(inner, c="", size=None, gap="60", pad=None):
    """A full-width band. Its margins are zero, so that bands with a background touch."""
    pad = pad or ("80" if c else "70")
    return group(inner, c, align="full", layout=narrow(size) if size else {"type": "constrained"},
                 margin=ZERO, pad={"top": sp(pad), "bottom": sp(pad)}, gap=sp(gap))


def intro(title, text, center=False, level=2):
    inner = [h(level, title, size="display-sm", center=center), p(text, "is-style-lead", size="lg", center=center)]
    if center:
        return group(inner, align="wide", layout=narrow("40rem"), gap=sp("30"))
    return columns([column([inner[0]], width="58%", valign="bottom"), column([inner[1]], width="42%", valign="bottom")],
                   align="wide", valign="bottom", gap=sp("40"))


def initials(letters):
    return p('<span aria-hidden="true">%s</span>' % T(letters), "is-style-initials", raw=True)


def label(title, note, size="sm"):
    """Two tight lines: a name and what it is."""
    return group([line(title, size), p(note, "is-style-muted")], gap="0", layout=STACK)


def line(text, size="sm", weight="500"):
    a = {"style": {"typography": {"fontWeight": weight, "lineHeight": "1.4"}}, "fontSize": size}
    return '%s\n<p class="has-%s-font-size" style="font-weight:%s;line-height:1.4">%s</p>\n<!-- /wp:paragraph -->' % (comment("paragraph", a), size, weight, T(text))


def figure(text, size="display-sm"):
    """A large number."""
    a = {"style": {"typography": {"fontWeight": "600"}}, "fontSize": size}
    return '%s\n<p class="has-%s-font-size" style="font-weight:600">%s</p>\n<!-- /wp:paragraph -->' % (comment("paragraph", a), size, T(text))


def person(letters, name, role):
    return group([initials(letters), label(name, role)], layout=ROW, gap="0.75rem")


def line_item(left, right, first=False):
    return group([left, right], layout=BETWEEN, gap=sp("30"),
                 **({} if first else {"border_top": True, "pad": {"top": "0.75rem"}}))


# Pieces of a made-up booking app. They stand in for a product shot.

def shot_bookings():
    rows = [
        ("PR", "Boiler service", "9:00 to 10:30, Priya", "Confirmed", "is-style-badge-secondary"),
        ("TW", "Kitchen wiring", "11:00 to 3:00, Tom", "On site", "is-style-badge"),
        ("AL", "Gutter repair", "3:30 to 5:00, Alma", "Waiting", "is-style-badge-outline"),
        ("PR", "Site visit, 12 Orchard Way", "4:00 to 4:30, Priya", "Confirmed", "is-style-badge-secondary"),
    ]
    head = group([label("Today", "Four jobs, three people out"), p("Tuesday, May 12", "is-style-muted")], layout=BETWEEN)
    return group([head] + [line_item(person(i, a, b), p(s, c)) for i, a, b, s, c in rows], "is-style-card", layout=STACK, gap="0.75rem")


def shot_invoice():
    lines = [("Labor, 14 hours", "$1,330.00"), ("Consumer unit", "$410.00"), ("Sockets and cable", "$100.00")]
    return group([
        group([label("Invoice 1042", "Kitchen wiring, Hale Street"), p("Paid", "is-style-badge")], layout=BETWEEN),
        figure("$1,840.00"),
        group([group([p(a, "is-style-muted"), line(b)], layout=BETWEEN) for a, b in lines], layout=STACK, gap=sp("20")),
        buttons([button("Send receipt", "is-style-outline", full=True)]),
    ], "is-style-card", layout=STACK, gap=sp("30"))


def shot_note(title, text, **o):
    return group([p(title), p(text)], "is-style-alert", **o)


def shot_total():
    return group([p("Collected this month", "is-style-muted"), figure("$18,240", "xxxl"), p("Up 12% on April", "is-style-muted")],
                 "is-style-card", layout=STACK, gap=sp("10"))


def pattern(slug, title, description, categories, keywords, body, width=1280):
    return slug, """<?php
/**
 * Title: %s
 * Slug: base-layr/%s
 * Categories: %s
 * Keywords: %s
 * Viewport width: %d
 * Description: %s
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
%s
""" % (title, slug, ", ".join(["base-layr"] + categories), keywords, width, description, body)


def build():
    out = []
    add = lambda *a, **k: out.append(pattern(*a, **k))

    add("hero", "Hero, Centered", "A centered introduction with a badge, a large heading, a lead paragraph and two buttons, above a wide frame of example cards.",
        ["banner", "featured"], "hero, intro, landing, call to action, product",
        section([
            group([
                p("New: text message reminders", "is-style-badge-outline", center=True),
                h(2, "Run the whole job from one page", size="display-lg", center=True),
                p("Bookings, quotes and invoices for trades and home services. Your crew sees the day, your customers see when you will arrive.", "is-style-lead", center=True),
                buttons([button("Start a free trial"), button("See how it works", "is-style-outline")], CENTER),
            ], align="wide", layout=narrow("46rem"), gap=sp("40")),
            group([columns([
                column([shot_bookings()], width="50%"),
                column([shot_invoice()]),
                column([shot_total(), shot_note("Reminder sent", "Mrs. Hale knows Tom arrives at 11:00."), shot_note("Quote accepted", "Orchard Way, $640.00.")], gap=sp("30")),
            ], gap=sp("30"))], "is-style-frame", align="wide"),
        ]))

    add("hero-split", "Hero, Split", "Text and buttons on one side, a framed product shot on the other. Swap the cards in the frame for an image of your own.",
        ["banner", "featured"], "hero, split, product shot, screenshot, intro",
        section([columns([
            column([
                p("For trades and home services", "is-style-badge-secondary"),
                h(2, "Quotes out by lunch, paid by Friday", size="display-lg"),
                p("Turn a site visit into a quote before you leave the driveway. When the customer accepts, the job is already in the calendar.", "is-style-lead"),
                buttons([button("Start a free trial"), button("Book a demo", "is-style-ghost")]),
                ul(["Free for 30 days, no card needed", "Import customers from a spreadsheet", "Cancel from the settings page"]),
            ], width="46%", valign="center", gap=sp("40")),
            column([group([
                shot_invoice(),
                shot_note("Payment received", "$1,840.00 from Mrs. Hale, by card.", margin={"top": sp("30")}),
            ], "is-style-frame")], width="54%", valign="center"),
        ], align="wide", valign="center", gap=sp("70"))]))

    def cell(visual, title, text, span=None):
        return group([
            group(visual, "is-style-muted", layout={**STACK, "verticalAlignment": "center"}, gap="0.75rem", style={"layout": {"selfStretch": "fill", "flexSize": None}}),
            group([h(3, title, size="lg"), p(text, "is-style-muted")], layout=STACK, gap=sp("10")),
        ], "is-style-card", layout=STACK, span=span)

    def bubble(text, mine=False):
        b = p(text, size="sm", bg="primary" if mine else "background", color="primary-foreground" if mine else "foreground",
              radius="var:preset|border-radius|xl", pad={"top": "0.5rem", "right": "0.875rem", "bottom": "0.5rem", "left": "0.875rem"})
        return group([b], layout={"type": "flex", "flexWrap": "nowrap", "justifyContent": "right" if mine else "left"})

    add("bento", "Bento Grid", "Four feature cards of different widths, each with a small example of the feature above its title.",
        ["featured", "services"], "bento, features, grid, cards, product",
        section([
            intro("One place for the work, the people and the money", "Four things your crew touches every day, made to work together."),
            group([
                cell([line_item(person("PR", "Boiler service", "9:00 to 10:30"), p("Confirmed", "is-style-badge"), first=True),
                      line_item(person("TW", "Kitchen wiring", "11:00 to 3:00"), p("On site", "is-style-badge-outline")),
                      line_item(person("AL", "Gutter repair", "3:30 to 5:00"), p("Waiting", "is-style-badge-outline"))],
                     "A calendar the crew trusts", "Move a job and everyone on it knows. Travel time is added for you.", span=2),
                cell([p("Collected this month", "is-style-muted"), figure("$18,240", "display"), ul(["12 invoices paid", "2 due this week"])],
                     "Money you can see", "What came in, what is due and who to call about it."),
                cell([icon("mobile"), line("Hale Street, back door"), p("Gate code, parking and the photos from the first visit, saved on the phone.", "is-style-muted")],
                     "Works without a signal", "Job notes stay on the phone and catch up later."),
                cell([bubble("Tom is on his way and should be with you by 11:00."), bubble("Great, the side gate is open.", mine=True), bubble("Thank you. He will knock first.")],
                     "Messages in one thread", "Texts, emails and notes sit with the job, so nobody asks the customer twice.", span=2),
            ], align="wide", layout=grid(3, "17rem"), gap=sp("30")),
        ]))

    feats = [
        ("calendar", "Shared calendar", "Day, week and crew views, with travel time between jobs."),
        ("receipt", "Quotes and invoices", "Start from your price list. Deposits and part payments included."),
        ("bell", "Reminders", "Customers hear from you the day before and when you set off."),
        ("map-marker", "Route order", "Put the day in an order that cuts the driving."),
        ("people", "Crew access", "Give each person the jobs they are on, and nothing else."),
        ("shield", "Daily backups", "Your records are copied every night and kept for a year."),
    ]
    add("feature-cards", "Feature Grid", "Six short features in a grid of hairlines, each with an icon, a title and a sentence.",
        ["featured", "services"], "features, icons, grid, services, list",
        section([
            intro("The small things that save an afternoon", "Included in every plan, with nothing to install."),
            group([group([icon(i), group([h(3, t, size="base"), p(d, "is-style-muted")], layout=STACK, gap=sp("10"))], layout=STACK, gap=sp("40")) for i, t, d in feats],
                  "is-style-hairline-grid", align="wide", layout=grid(3, "16rem")),
        ]))

    stats = [("2,400", "Crews", "From one van to sixty."), ("1.8M", "Jobs booked", "Since we opened in 2019."), ("6 days", "Average time to get paid", "It was 23 before."), ("99.98%", "Uptime this year", "Two short interruptions.")]
    add("stats", "Stats Row", "Four large numbers in a row, each with a label and a line of context, on a muted band.",
        ["about", "featured"], "stats, numbers, metrics, results",
        section([
            intro("Six years of early mornings", "Numbers from the past twelve months, updated each quarter."),
            group([group([figure(n, "display"), label(l, d, "base")], layout=STACK, gap=sp("30")) for n, l, d in stats],
                  "is-style-hairline-grid", align="wide", layout=grid(4, "13rem")),
        ], "is-style-section-muted"))

    logos = [("home", "Hale & Sons"), ("star-filled", "Brightside"), ("store", "Millworks"), ("shuffle", "Crosswire"), ("shield", "Keystone"), ("asterisk", "Fernhill")]
    add("logo-cloud", "Logo Cloud", "A line of text over a row of customer names with small marks. Replace them with your customers' logos.",
        ["featured"], "logos, customers, clients, brands, partners",
        section([
            p("Used every day by crews at", "is-style-muted", center=True),
            group([group([icon(i, "", "1.5rem"), line(n, "xl", "600")], layout=ROW, gap=sp("20")) for i, n in logos],
                  align="wide", layout={**CENTER, "justifyContent": "space-between"}, color="muted-foreground", gap=sp("50")),
        ], gap="50", pad="60"))

    def said(text, letters, name, role):
        return group([quote(text, size="base"), person(letters, name, role)], "is-style-card", layout=STACK, gap=sp("40"))

    wall = [
        [("I used to do invoices on Sunday night. Now they go out before I leave the job, and Sunday is Sunday.", "MK", "Marcus Kerr", "Electrician, Kerr Electrical"),
         ("The gate codes alone were worth it.", "JO", "June Okada", "Owner, Okada Pools")],
        [("We went from a whiteboard and four group chats to one calendar in a week.", "SB", "Sofia Brandt", "Operations, Millworks"),
         ("Customers stopped calling to ask where we are. The text goes out when the van does, and that is the end of it. My office manager has her mornings back.", "DR", "Dele Rowan", "Founder, Brightside Heating")],
        [("Two of my crew are in their sixties and were not keen. They had it working by lunch on the first day, and one of them now corrects me when I book things wrong.", "AP", "Ana Pires", "Manager, Fernhill Gardens"),
         ("Quotes look like they came from a bigger company.", "HL", "Henry Lund", "Joiner, Lund & Daughter")],
    ]
    add("testimonial-wall", "Testimonial Wall", "Six short quotes of different lengths in three columns, each with a name and a role.",
        ["testimonials"], "testimonials, reviews, quotes, masonry, customers",
        section([
            intro("What crews say after the first month", "Six customers, in their own words."),
            columns([column([said(*q) for q in col], gap=sp("30")) for col in wall], align="wide", gap=sp("30")),
        ]))

    add("testimonial-large", "Testimonial, Large", "One quote set large on an inverted section, with the person who said it.",
        ["testimonials"], "testimonial, quote, review, customer story",
        section([
            icon("quote", "", "2.5rem", "muted-foreground"),
            quote("We booked forty more jobs this spring with the same three vans. The difference is that nobody spends the morning on the phone.", size="display-sm", weight="500"),
            person("DR", "Dele Rowan", "Founder, Brightside Heating"),
        ], "is-style-section-inverted", size="56rem", gap="50"))

    faqs = [
        ("Can I try it with real jobs?", "Yes. The trial is the full product for 30 days. Anything you enter stays when you pick a plan."),
        ("Do my customers need an account?", "No. They get a link by text or email, where they can accept a quote, pay or change a time."),
        ("What happens to my data if I leave?", "You can export customers, jobs and invoices as spreadsheets at any time. We delete our copy 60 days after you close the account."),
        ("Does it work with my accounting software?", "It sends invoices and payments to the common accounting packages every night. You can also download them."),
        ("Is there a contract?", "No. Plans are monthly, or yearly with two months free, and you can cancel from the settings page."),
    ]
    add("faq", "Questions and Answers", "A heading and a contact button beside a list of questions that open to show their answers.",
        ["text", "about"], "faq, questions, answers, accordion, help, support",
        section([columns([
            column([group([
                h(2, "Questions people ask first", size="display-sm"),
                p("Something else on your mind? A person answers, usually within the hour.", "is-style-lead", size="base"),
                buttons([button("Ask us", "is-style-outline")]),
            ], "base-layr-sticky", gap=sp("30"))], width="38%"),
            column([group([details(q, a, i == 0) for i, (q, a) in enumerate(faqs)], gap="0")], width="62%"),
        ], align="wide", gap=sp("70"))]))

    plans = [
        ("Solo", "", "$0", "For one person and one van.", ["20 jobs a month", "Quotes and invoices", "Email support"], "Start for free", "is-style-outline", "is-style-card"),
        ("Crew", "Most popular", "$39", "For teams that share a calendar.", ["Unlimited jobs", "Up to 10 people", "Text message reminders", "Card payments", "Phone support"], "Start a free trial", "", "is-style-card-highlighted"),
        ("Company", "", "$119", "For several crews and an office.", ["Everything in Crew", "Unlimited people", "Accounting sync", "A named contact"], "Talk to sales", "is-style-outline", "is-style-card"),
    ]

    def plan(name, tag, price, note, items, cta, style, card):
        head = [h(3, name, size="lg")] + ([p(tag, "is-style-badge")] if tag else [])
        return column([
            group(head, layout=BETWEEN),
            group([group([figure(price, "display"), p("per month", "is-style-muted")], layout={**ROW, "verticalAlignment": "bottom"}, gap=sp("20")), p(note, "is-style-muted")], gap=sp("20")),
            buttons([button(cta, style, full=True)]),
            sep(),
            ul(items),
        ], card)

    add("pricing", "Pricing Cards", "Three plans as cards with a price, a button and what is included. The middle plan is highlighted.",
        ["call-to-action", "services"], "pricing, plans, cards, subscription, tiers",
        section([
            intro("Pay for the crew you have", "Every plan starts with 30 free days. Change or cancel at any time.", center=True),
            columns([plan(*x) for x in plans], align="wide", gap=sp("30")),
        ]))

    add("comparison", "Comparison Table", "A table that compares three plans feature by feature, with the middle one highlighted.",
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
            ], "is-style-comparison")], align="wide"),
        ]))

    entries = [
        ("May 6, 2026", "4.2", "Text message reminders", "Customers now get a text the day before and another when the van sets off. You can edit both messages.", ["Works on the Crew and Company plans", "Replies land in the job's thread"]),
        ("April 14, 2026", "4.1", "Part payments", "Take a deposit when a quote is accepted and the rest when the work is done.", ["Set the deposit as an amount or a percentage", "Invoices show what is left to pay"]),
        ("March 3, 2026", "4.0", "A faster calendar", "We rebuilt the week view. It opens in under a second with 60 people on it, and jobs can be dragged between crews.", []),
    ]
    add("changelog", "Changelog", "Dated entries down a rail, newest first, each with a version badge, a title and what changed.",
        ["text"], "changelog, timeline, releases, updates, history, roadmap",
        section([
            intro("What changed lately", "We ship something every few weeks and write it down here."),
            group([columns([
                column([group([p(v, "is-style-badge-secondary"), p(d, "is-style-muted")], layout=ROW, gap="0.75rem")], width="25%"),
                column([h(3, t, size="xl"), p(x, color="muted-foreground")] + ([ul(i)] if i else []), width="75%", gap=sp("30")),
            ], gap=sp("30")) for d, v, t, x, i in entries], "base-layr-timeline", align="wide", gap="0"),
        ]))

    team = [("NA", "Nadia Amari", "Founder", "Ran a heating company for eleven years first."), ("CB", "Caleb Boyd", "Engineering", "Keeps the calendar quick and the nights quiet."), ("IM", "Ines Moreau", "Design", "Tests everything with gloves on."), ("OT", "Owen Tate", "Support", "The voice on the phone, most mornings.")]
    add("team", "Team Grid", "Four people in a grid, each with initials or a photo, a name, a role and a line about them.",
        ["team", "about"], "team, people, staff, about us",
        section([
            intro("The people who pick up the phone", "Twelve of us work on this. These four will probably be the ones you talk to."),
            group([group([initials(l), group([h(3, n, size="base"), p(r, "is-style-muted")], layout=STACK, gap="0"), p(d, size="sm")], "is-style-card", layout=STACK, gap=sp("30")) for l, n, r, d in team],
                  align="wide", layout=grid(4, "14rem"), gap=sp("30")),
        ]))

    def detail(i, title, text):
        return group([icon(i), label(title, text, "base")], layout={**ROW, "verticalAlignment": "center"}, gap=sp("30"))

    def topic(title, text, cta):
        return group([label(title, text), buttons([button(cta, "is-style-outline")])], layout=BETWEEN, border_top=True, pad={"top": sp("30")}, gap=sp("30"))

    add("contact", "Contact", "Contact details beside a card that sends people to the right place by topic. The card has room for a form block if you use one.",
        ["contact"], "contact, address, email, phone, form, support",
        section([columns([
            column([
                h(2, "Talk to a person", size="display-sm"),
                p("The office is open Monday to Friday, 7:00 to 5:00. Outside those hours, email is best.", "is-style-lead", size="lg"),
                group([detail("envelope", "hello@example.com", "We reply the same working day"), detail("mobile", "(555) 010-0118", "Press 1 for urgent job problems"), detail("map-marker", "48 Foundry Lane, Unit 3", "Visitors welcome, coffee provided")], layout=STACK, gap=sp("40")),
            ], width="46%", gap=sp("40")),
            column([group([
                group([h(3, "What is it about?", size="lg"), p("Pick the closest one, so your message reaches the right desk.", "is-style-muted")], layout=STACK, gap=sp("10")),
                topic("Trying it out", "A 20 minute call with a demo of your own jobs", "Book a call"),
                topic("Help with an account", "Billing, access and importing data", "Get help"),
                topic("Something is broken", "We check this inbox around the clock", "Report it"),
                sep(),
                p("Prefer to write? Email us at any time and we will pass it on.", "is-style-muted"),
            ], "is-style-card", layout=STACK, gap=sp("30"))], width="54%"),
        ], align="wide", gap=sp("70"))]))

    issues = [("Pricing small jobs without losing the afternoon", "April"), ("What to put in a quote, and what to leave out", "March"), ("Hiring your second van", "February")]
    add("newsletter", "Newsletter Band", "An inset section that invites people to subscribe, beside the titles of recent issues. Swap the button for a form block if you use one.",
        ["call-to-action", "contact"], "newsletter, subscribe, email, signup",
        section([columns([
            column([
                h(2, "One useful email a month", size="display-sm"),
                p("Short notes on running a trade business: pricing, hiring and getting paid. Read by 9,000 owners.", "is-style-lead", size="lg"),
                buttons([button("Subscribe"), button("Read past issues", "is-style-ghost")]),
            ], width="50%", valign="center", gap=sp("30")),
            column([group([p("Recent issues", "is-style-muted")] + [line_item(line(t), p(m, "is-style-badge-outline")) for t, m in issues], "is-style-muted", layout=STACK, gap="0.75rem")], width="50%", valign="center"),
        ], align="wide", valign="center", gap=sp("60"))], "is-style-section-inset", pad="80"))

    add("cta", "Call to Action", "A large closing line and two buttons on an inverted section.",
        ["call-to-action", "banner"], "cta, call to action, banner, signup, closing",
        section([
            h(2, "Your next job could already be in the calendar", size="display", center=True),
            p("Set it up tonight, use it tomorrow. The first 30 days are free.", "is-style-lead", center=True),
            buttons([button("Start a free trial"), button("Talk to us", "is-style-outline")], CENTER),
        ], "is-style-section-inverted", size="44rem", gap="40"))

    return out


if __name__ == "__main__":
    root = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    for slug, content in build():
        with open(os.path.join(root, "patterns", slug + ".php"), "w") as f:
            f.write(content)
    print("ok")
