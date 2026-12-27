"""Writes theme.json and every file in styles/ from shadcn/ui's own tokens.

Token sources, all in the shadcn-ui/ui repository (main):
- base colors: apps/v4/public/r/colors/{neutral,zinc,stone,slate}.json, cssVarsV4
- accents: apps/v4/registry/themes.ts ("blue", "violet", "rose", "orange", "emerald")
Run from the theme folder: python3 bin/build-theme-json.py
(or pass another output folder as the first argument).

How the choices split, so that they can be combined in the Site Editor:
- a palette (styles/colors/) is a base color with or without an accent. Every
  value holds its light and its dark side in light-dark(), so one palette serves
  both modes. Everything in it sits under a "color" key, which is what makes
  WordPress list it as a palette and leave the rest of the style alone.
- a style (styles/*.json) sets the mode, through color-scheme, and the corners.
"""
import itertools
import json
import sys
import os

out = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

def light_dark(light, dark):
    return light if light == dark else f"light-dark({light}, {dark})"

# Per base: shadcn's values by role, as (light, dark). "text" is foreground,
# "ink" is primary and the text on secondary and accent, "paper" is the text on
# primary, "soft" is secondary, muted and accent.
# "quiet" is muted-foreground. shadcn's light value is kept in "ring", where it
# colors the focus ring; as text it is darkened to L 0.54, because its own
# lightness gives about 4.35:1 on the muted surface.
# "edge" is the border of a text field: shadcn's ring hue at L 0.62 in light and
# its muted-foreground in dark, because its own input color is about 1.3:1.
BASES = {
    "neutral": {
        "title": "Neutral",
        "text": ("oklch(0.145 0 0)", "oklch(0.985 0 0)"),
        "ink": ("oklch(0.205 0 0)", "oklch(0.922 0 0)"),
        "paper": ("oklch(0.985 0 0)", "oklch(0.205 0 0)"),
        "soft": ("oklch(0.97 0 0)", "oklch(0.269 0 0)"),
        "quiet": ("oklch(0.54 0 0)", "oklch(0.708 0 0)"),
        "border": "oklch(0.922 0 0)",
        "shadcn-ring": ("oklch(0.708 0 0)", "oklch(0.556 0 0)"),
        "ring": ("oklch(0.556 0 0)", "oklch(0.708 0 0)"),
        "edge": ("oklch(0.62 0 0)", "oklch(0.556 0 0)"),
    },
    "zinc": {
        "title": "Zinc",
        "text": ("oklch(0.141 0.005 285.823)", "oklch(0.985 0 0)"),
        "ink": ("oklch(0.21 0.006 285.885)", "oklch(0.92 0.004 286.32)"),
        "paper": ("oklch(0.985 0 0)", "oklch(0.21 0.006 285.885)"),
        "soft": ("oklch(0.967 0.001 286.375)", "oklch(0.274 0.006 286.033)"),
        "quiet": ("oklch(0.54 0.016 285.938)", "oklch(0.705 0.015 286.067)"),
        "border": "oklch(0.92 0.004 286.32)",
        "shadcn-ring": ("oklch(0.705 0.015 286.067)", "oklch(0.552 0.016 285.938)"),
        "ring": ("oklch(0.552 0.016 285.938)", "oklch(0.705 0.015 286.067)"),
        "edge": ("oklch(0.62 0.015 286.067)", "oklch(0.552 0.016 285.938)"),
    },
    "stone": {
        "title": "Stone",
        "text": ("oklch(0.147 0.004 49.25)", "oklch(0.985 0.001 106.423)"),
        "ink": ("oklch(0.216 0.006 56.043)", "oklch(0.923 0.003 48.717)"),
        "paper": ("oklch(0.985 0.001 106.423)", "oklch(0.216 0.006 56.043)"),
        "soft": ("oklch(0.97 0.001 106.424)", "oklch(0.268 0.007 34.298)"),
        "quiet": ("oklch(0.54 0.013 58.071)", "oklch(0.709 0.01 56.259)"),
        "border": "oklch(0.923 0.003 48.717)",
        "shadcn-ring": ("oklch(0.709 0.01 56.259)", "oklch(0.553 0.013 58.071)"),
        "ring": ("oklch(0.553 0.013 58.071)", "oklch(0.709 0.01 56.259)"),
        "edge": ("oklch(0.62 0.01 56.259)", "oklch(0.553 0.013 58.071)"),
    },
    "slate": {
        "title": "Slate",
        "text": ("oklch(0.129 0.042 264.695)", "oklch(0.984 0.003 247.858)"),
        "ink": ("oklch(0.208 0.042 265.755)", "oklch(0.929 0.013 255.508)"),
        "paper": ("oklch(0.984 0.003 247.858)", "oklch(0.208 0.042 265.755)"),
        "soft": ("oklch(0.968 0.007 247.896)", "oklch(0.279 0.041 260.031)"),
        "quiet": ("oklch(0.54 0.046 257.417)", "oklch(0.704 0.04 256.788)"),
        "border": "oklch(0.929 0.013 255.508)",
        "shadcn-ring": ("oklch(0.704 0.04 256.788)", "oklch(0.551 0.027 264.364)"),
        "ring": ("oklch(0.554 0.046 257.417)", "oklch(0.704 0.04 256.788)"),
        "edge": ("oklch(0.62 0.04 256.788)", "oklch(0.554 0.046 257.417)"),
    },
}

# Per accent: "primary" and "paper" are shadcn's in light. In dark shadcn uses the
# theme's chart-5 as primary, which is 2.2:1 to 2.6:1 against the page, so a
# lighter step of the same theme stands in: chart-3 for blue, chart-3 raised from
# L 0.541 to 0.55 for violet, chart-4 for orange and emerald, and chart-4 raised
# from L 0.514 to 0.53 for rose. That gives 3:1 or more on the page, on a band and
# on cards, with the label at 4.5:1 or more.
# "text" is the accent as link text: primary in light, chart-1 in dark.
# "ring" is the focus ring: chart-3 in light, chart-2 in dark.
ACCENTS = {
    "blue": {
        "title": "Blue", "paper": "oklch(0.97 0.014 254.604)",
        "primary": ("oklch(0.488 0.243 264.376)", "oklch(0.546 0.245 262.881)"),
        "text": ("oklch(0.488 0.243 264.376)", "oklch(0.809 0.105 251.813)"),
        "ring": ("oklch(0.546 0.245 262.881)", "oklch(0.623 0.214 259.815)"),
    },
    "violet": {
        "title": "Violet", "paper": "oklch(0.969 0.016 293.756)",
        "primary": ("oklch(0.491 0.27 292.581)", "oklch(0.55 0.281 293.009)"),
        "text": ("oklch(0.491 0.27 292.581)", "oklch(0.811 0.111 293.571)"),
        "ring": ("oklch(0.541 0.281 293.009)", "oklch(0.606 0.25 292.717)"),
    },
    "rose": {
        "title": "Rose", "paper": "oklch(0.969 0.015 12.422)",
        "primary": ("oklch(0.514 0.222 16.935)", "oklch(0.53 0.222 16.935)"),
        "text": ("oklch(0.514 0.222 16.935)", "oklch(0.81 0.117 11.638)"),
        "ring": ("oklch(0.586 0.253 17.585)", "oklch(0.645 0.246 16.439)"),
    },
    "orange": {
        "title": "Orange", "paper": "oklch(0.98 0.016 73.684)",
        "primary": ("oklch(0.553 0.195 38.402)", "oklch(0.553 0.195 38.402)"),
        "text": ("oklch(0.553 0.195 38.402)", "oklch(0.837 0.128 66.29)"),
        "ring": ("oklch(0.646 0.222 41.116)", "oklch(0.705 0.213 47.604)"),
    },
    "emerald": {
        "title": "Emerald", "paper": "oklch(0.979 0.021 166.113)",
        "primary": ("oklch(0.508 0.118 165.612)", "oklch(0.508 0.118 165.612)"),
        "text": ("oklch(0.508 0.118 165.612)", "oklch(0.845 0.143 164.978)"),
        "ring": ("oklch(0.596 0.145 163.225)", "oklch(0.696 0.17 162.48)"),
    },
}

def tokens(base, accent=None):
    b = BASES[base]
    a = ACCENTS[accent] if accent else None
    card = light_dark("oklch(1 0 0)", b["paper"][1])
    text = light_dark(*b["text"])
    soft = light_dark(*b["soft"])
    on_soft = light_dark(b["ink"][0], b["text"][1])
    # The Styles panel draws a palette from its first four colors, so the ones that
    # tell palettes apart come first.
    return {
        "primary": light_dark(*(a["primary"] if a else b["ink"])),
        "muted-foreground": light_dark(*b["quiet"]),
        "foreground": text, "background": light_dark("oklch(1 0 0)", b["text"][0]),
        "card": card, "card-foreground": text,
        "popover": card, "popover-foreground": text,
        "primary-foreground": a["paper"] if a else light_dark(*b["paper"]),
        "secondary": soft, "secondary-foreground": on_soft,
        "muted": soft,
        "accent": soft, "accent-foreground": on_soft,
        # shadcn's light value is L 0.577, which is 4.35:1 as text on the muted surface.
        "destructive": light_dark("oklch(0.56 0.245 27.325)", "oklch(0.704 0.191 22.216)"),
        "border": light_dark(b["border"], "oklch(1 0 0 / 10%)"),
        "input": light_dark(b["border"], "oklch(1 0 0 / 15%)"),
        "ring": light_dark(*b["shadcn-ring"]),
    }

# "accent" is shadcn's name for the gray behind a hovered button or link. In the list
# of colors it would read as the accent of the palette, which is "primary".
NAMES = {
    "background": "Background", "foreground": "Foreground", "card": "Card",
    "card-foreground": "Card Foreground", "popover": "Popover",
    "popover-foreground": "Popover Foreground", "primary": "Primary",
    "primary-foreground": "Primary Foreground", "secondary": "Secondary",
    "secondary-foreground": "Secondary Foreground", "muted": "Muted",
    "muted-foreground": "Muted Foreground", "accent": "Hover",
    "accent-foreground": "Hover Foreground", "destructive": "Destructive",
    "border": "Border", "input": "Input", "ring": "Ring",
}

def palette(tokens):
    return [{"color": v, "name": NAMES[k], "slug": k} for k, v in tokens.items()]

def color(slug):
    return f"var(--wp--preset--color--{slug})"

def mix(slug, pct):
    return f"color-mix(in oklab, {color(slug)} {pct}%, transparent)"

def radius(slug):
    return f"var(--wp--preset--border-radius--{slug})"

def font_size(slug):
    return f"var(--wp--preset--font-size--{slug})"

def spacing(slug):
    return f"var(--wp--preset--spacing--{slug})"

# The focus ring and the edge of a text field have their own colors: shadcn's
# values fall short of 3:1 against the surfaces they sit on (see BASES).
FOCUS = "var(--wp--custom--color--focus-ring)"
FIELD_EDGE = "var(--wp--custom--color--input-border)"
RING = f"0 0 0 3px {FOCUS}"
SHADOW_XS = "var(--wp--preset--shadow--xs)"
SHADOW_SM = "var(--wp--preset--shadow--sm)"

def custom_color(base, accent=None):
    """The part of settings.custom that depends on the palette."""
    b = BASES[base]
    a = ACCENTS[accent] if accent else None
    return {
        "inputBorder": light_dark(*b["edge"]),
        "focusRing": light_dark(*(a["ring"] if a else b["ring"])),
        # Links in text. Without an accent they keep the color of their text.
        "link": light_dark(*a["text"]) if a else "currentColor",
        "primaryText": light_dark(*a["text"]) if a else color("primary"),
        # A translucent hover lightens the fill on a light page. The neutral
        # primary has contrast to spare for that; an accent does not.
        "primaryHover": light_dark("color-mix(in oklab, var(--wp--preset--color--primary) 90%, black)", mix("primary", 90)) if a else mix("primary", 90),
        "primaryActive": light_dark("color-mix(in oklab, var(--wp--preset--color--primary) 80%, black)", mix("primary", 80)) if a else mix("primary", 80),
    }

# Values that differ between light and dark beyond the palette itself.
# They mirror the `dark:` utilities on shadcn's Button, Input and Badge.
CUSTOM = {
    "colorScheme": "light",
    "colorSchemeInverse": "dark",
    "badgeRadius": radius("full"),
    "color": {
        **custom_color("neutral"),
        "outlineBackground": light_dark(color("background"), mix("input", 30)),
        "outlineHover": light_dark(color("accent"), mix("input", 50)),
        "outlineBorder": light_dark(color("border"), color("input")),
        "ghostHover": light_dark(color("accent"), mix("accent", 50)),
        # Mixed into the page color, not see-through: white text would not be
        # readable once a pale primary group showed through.
        "destructiveSurface": light_dark(color("destructive"), "color-mix(in oklab, var(--wp--preset--color--destructive) 60%, var(--wp--preset--color--background))"),
        "destructiveHover": light_dark(mix("destructive", 90), "color-mix(in oklab, var(--wp--preset--color--destructive) 65%, var(--wp--preset--color--background))"),
        "destructiveActive": light_dark("color-mix(in oklab, var(--wp--preset--color--destructive) 90%, black)", "color-mix(in oklab, var(--wp--preset--color--destructive) 70%, var(--wp--preset--color--background))"),
        "inputBackground": light_dark("transparent", mix("input", 30)),
        "band": light_dark(color("muted"), "color-mix(in oklab, var(--wp--preset--color--muted) 45%, var(--wp--preset--color--background))"),
    },
}

GEIST_LATIN = "U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD"
GEIST_LATIN_EXT = "U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF"

def face(family, path, style, rng):
    return {"fontFamily": family, "fontStyle": style, "fontWeight": "100 900",
            "fontDisplay": "swap", "unicodeRange": rng,
            "src": [f"file:./assets/fonts/{path}"]}

def radii(sm, md, lg, xl):
    return [
        {"name": "Small", "slug": "sm", "size": sm},
        {"name": "Medium", "slug": "md", "size": md},
        {"name": "Large", "slug": "lg", "size": lg},
        {"name": "X-Large", "slug": "xl", "size": xl},
        {"name": "Full", "slug": "full", "size": "9999px"},
    ]

# A link that is a title or a label rather than part of a sentence.
QUIET = {"color": {"text": "currentColor"}, "typography": {"textDecoration": "none"}}
QUIET_LINK = {"link": {**QUIET, ":hover": {"typography": {"textDecoration": "underline"}}}}

# WooCommerce blocks. WordPress skips these while WooCommerce is not active.
# What they have no theme.json support for is in assets/css/.
SHOP_MUTED = {"color": {"text": color("muted-foreground")}, "typography": {"fontSize": font_size("sm")}}
SHOP = {
    "woocommerce/breadcrumbs": SHOP_MUTED,
    "woocommerce/product-results-count": SHOP_MUTED,
    "woocommerce/product-sku": SHOP_MUTED,
    "woocommerce/product-review-date": SHOP_MUTED,
    "woocommerce/product-stock-indicator": {"typography": {"fontSize": font_size("sm"), "lineHeight": "1.25rem"}},
    "woocommerce/product-price": {"typography": {"fontWeight": "500", "lineHeight": "1.5rem"}},
    "woocommerce/product-image": {"border": {"radius": radius("xl")}},
    "woocommerce/product-rating": {"typography": {"fontSize": font_size("sm")}},
    "woocommerce/product-summary": {"color": {"text": color("muted-foreground")}, "typography": {"lineHeight": "1.6"}},
    "woocommerce/product-review-author-name": {"typography": {"fontSize": font_size("sm"), "fontWeight": "500"}, "elements": {"link": QUIET}},
    "woocommerce/product-review-content": {"typography": {"fontSize": font_size("sm"), "lineHeight": "1.6"}},
    "woocommerce/product-specifications": {"typography": {"fontSize": font_size("sm"), "lineHeight": "1.25rem"}},
    "woocommerce/product-categories": {"typography": {"fontSize": font_size("sm")}},
    "woocommerce/category-description": SHOP_MUTED,
}

button_padding = {"top": "calc(0.5rem - 1px)", "bottom": "calc(0.5rem - 1px)",
                  "left": "calc(1rem - 1px)", "right": "calc(1rem - 1px)"}

theme = {
    "$schema": "https://schemas.wp.org/trunk/theme.json",
    "version": 3,
    "settings": {
        "appearanceTools": True,
        "useRootPaddingAwareAlignments": True,
        "border": {
            "radiusSizes": radii("0.375rem", "0.5rem", "0.625rem", "0.875rem"),
        },
        "color": {
            "defaultDuotone": False, "defaultGradients": False, "defaultPalette": False,
            "palette": palette(tokens("neutral")),
        },
        "custom": CUSTOM,
        "layout": {"contentSize": "672px", "wideSize": "1152px"},
        "shadow": {
            "defaultPresets": False,
            "presets": [
                {"name": "Extra Small", "slug": "xs", "shadow": "0 1px 2px 0 rgb(0 0 0 / 0.05)"},
                {"name": "Small", "slug": "sm", "shadow": "0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1)"},
                {"name": "Medium", "slug": "md", "shadow": "0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)"},
            ],
        },
        "spacing": {
            "defaultSpacingSizes": False,
            "spacingSizes": [
                {"name": "2X-Small", "slug": "10", "size": "0.25rem"},
                {"name": "X-Small", "slug": "20", "size": "0.5rem"},
                {"name": "Small", "slug": "30", "size": "1rem"},
                {"name": "Medium", "slug": "40", "size": "1.5rem"},
                {"name": "Large", "slug": "50", "size": "2rem"},
                {"name": "X-Large", "slug": "60", "size": "3rem"},
                {"name": "2X-Large", "slug": "70", "size": "clamp(3rem, 6vw, 4rem)"},
                {"name": "3X-Large", "slug": "80", "size": "clamp(4rem, 9vw, 6rem)"},
            ],
            "units": ["%", "px", "em", "rem", "vh", "vw"],
        },
        "typography": {
            "defaultFontSizes": False,
            "fluid": False,
            "fontFamilies": [
                {
                    "name": "Geist", "slug": "sans",
                    "fontFamily": "Geist, ui-sans-serif, system-ui, -apple-system, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif",
                    "fontFace": [
                        face("Geist", "geist/geist-latin-wght-normal.woff2", "normal", GEIST_LATIN),
                        face("Geist", "geist/geist-latin-ext-wght-normal.woff2", "normal", GEIST_LATIN_EXT),
                        face("Geist", "geist/geist-latin-wght-italic.woff2", "italic", GEIST_LATIN),
                        face("Geist", "geist/geist-latin-ext-wght-italic.woff2", "italic", GEIST_LATIN_EXT),
                    ],
                },
                {
                    "name": "Geist Mono", "slug": "mono",
                    "fontFamily": "\"Geist Mono\", ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, \"Liberation Mono\", monospace",
                    "fontFace": [
                        face("Geist Mono", "geist-mono/geist-mono-latin-wght-normal.woff2", "normal", GEIST_LATIN),
                        face("Geist Mono", "geist-mono/geist-mono-latin-ext-wght-normal.woff2", "normal", GEIST_LATIN_EXT),
                    ],
                },
            ],
            "fontSizes": [
                {"name": "XS", "slug": "xs", "size": "0.75rem"},
                {"name": "Small", "slug": "sm", "size": "0.875rem"},
                {"name": "Base", "slug": "base", "size": "1rem"},
                {"name": "Large", "slug": "lg", "size": "1.125rem"},
                {"name": "XL", "slug": "xl", "size": "1.25rem"},
                {"name": "2XL", "slug": "xxl", "size": "1.5rem"},
                {"name": "3XL", "slug": "xxxl", "size": "1.875rem"},
                {"name": "4XL", "slug": "display-sm", "size": "2.25rem", "fluid": {"min": "1.875rem", "max": "2.25rem"}},
                {"name": "5XL", "slug": "display", "size": "3rem", "fluid": {"min": "2.25rem", "max": "3rem"}},
                {"name": "6XL", "slug": "display-lg", "size": "3.75rem", "fluid": {"min": "2.5rem", "max": "3.75rem"}},
            ],
        },
    },
    "styles": {
        "color": {"background": color("background"), "text": color("foreground")},
        "spacing": {
            "blockGap": spacing("40"),
            "padding": {"top": "0px", "bottom": "0px", "left": spacing("40"), "right": spacing("40")},
        },
        "typography": {
            "fontFamily": "var(--wp--preset--font-family--sans)",
            "fontSize": font_size("base"),
            "lineHeight": "1.75",
        },
        "elements": {
            "link": {
                "color": {"text": "var(--wp--custom--color--link)"},
                "typography": {"textDecoration": "underline"},
                ":hover": {"typography": {"textDecoration": "none"}},
                ":focus-visible": {
                    "outline": {"color": FOCUS, "style": "solid", "width": "2px", "offset": "2px"},
                    "border": {"radius": radius("sm")},
                },
            },
            "heading": {
                "color": {"text": color("foreground")},
                "typography": {"fontWeight": "600", "letterSpacing": "-0.025em", "lineHeight": "1.2"},
            },
            "h1": {"typography": {"fontSize": font_size("display-sm"), "lineHeight": "1.1"}},
            "h2": {"typography": {"fontSize": font_size("xxxl")}},
            "h3": {"typography": {"fontSize": font_size("xxl")}},
            "h4": {"typography": {"fontSize": font_size("xl")}},
            "h5": {"typography": {"fontSize": font_size("lg")}},
            "h6": {"typography": {"fontSize": font_size("base")}},
            "button": {
                "border": {"radius": radius("md"), "width": "1px", "style": "solid", "color": "transparent"},
                "color": {"background": color("primary"), "text": color("primary-foreground")},
                "spacing": {"padding": button_padding},
                "typography": {
                    "fontFamily": "inherit", "fontSize": font_size("sm"), "fontWeight": "500",
                    "lineHeight": "1.25rem", "textDecoration": "none",
                },
                ":hover": {"color": {"background": "var(--wp--custom--color--primary-hover)", "text": color("primary-foreground")}},
                ":focus-visible": {"border": {"color": FOCUS}, "shadow": RING},
                ":active": {"color": {"background": "var(--wp--custom--color--primary-active)", "text": color("primary-foreground")}},
            },
            "caption": {
                "color": {"text": color("muted-foreground")},
                "typography": {"fontSize": font_size("sm"), "lineHeight": "1.5"},
            },
            "cite": {
                "color": {"text": color("muted-foreground")},
                "typography": {"fontSize": font_size("sm"), "fontStyle": "normal"},
            },
            "label": {"typography": {"fontSize": font_size("sm"), "fontWeight": "500", "lineHeight": "1"}},
            "textInput": {
                "border": {"radius": radius("md"), "width": "1px", "style": "solid", "color": FIELD_EDGE},
                "color": {"background": "var(--wp--custom--color--input-background)", "text": color("foreground")},
                "shadow": SHADOW_XS,
                "spacing": {"padding": {"top": "calc(0.5rem - 1px)", "bottom": "calc(0.5rem - 1px)", "left": "0.75rem", "right": "0.75rem"}},
                "typography": {"fontFamily": "inherit", "fontSize": font_size("sm"), "lineHeight": "1.25rem"},
                "::placeholder": {"color": {"text": color("muted-foreground")}},
                ":focus-visible": {"border": {"color": FOCUS}, "shadow": RING},
            },
            "select": {
                "border": {"radius": radius("md"), "width": "1px", "style": "solid", "color": FIELD_EDGE},
                "color": {"background": "var(--wp--custom--color--input-background)", "text": color("foreground")},
                "shadow": SHADOW_XS,
                "spacing": {"padding": {"top": "calc(0.5rem - 1px)", "bottom": "calc(0.5rem - 1px)", "left": "0.75rem", "right": "0.75rem"}},
                "typography": {"fontFamily": "inherit", "fontSize": font_size("sm"), "lineHeight": "1.25rem"},
                ":focus-visible": {"border": {"color": FOCUS}, "shadow": RING},
            },
        },
        "blocks": {
            "core/avatar": {"border": {"radius": radius("full")}},
            "core/button": {
                "variations": {
                    "outline": {
                        "border": {"color": "var(--wp--custom--color--outline-border)", "width": "1px", "style": "solid"},
                        "color": {"background": "var(--wp--custom--color--outline-background)", "text": color("foreground")},
                        "shadow": SHADOW_XS,
                        "spacing": {"padding": button_padding},
                        ":hover": {"color": {"background": "var(--wp--custom--color--outline-hover)", "text": color("accent-foreground")}},
                        ":active": {"color": {"background": "var(--wp--custom--color--outline-hover)", "text": color("accent-foreground")}},
                        ":focus-visible": {"border": {"color": FOCUS}, "shadow": RING},
                    }
                }
            },
            "core/buttons": {"spacing": {"blockGap": spacing("20")}},
            "core/code": {
                "border": {"radius": radius("lg"), "width": "0"},
                "color": {"background": color("muted"), "text": color("foreground")},
                "spacing": {"padding": {"top": spacing("30"), "bottom": spacing("30"), "left": spacing("30"), "right": spacing("30")}},
                "typography": {"fontFamily": "var(--wp--preset--font-family--mono)", "fontSize": font_size("sm"), "lineHeight": "1.6"},
            },
            "core/columns": {"spacing": {"blockGap": spacing("40")}},
            "core/comment-author-name": {
                "typography": {"fontSize": font_size("sm"), "fontWeight": "500"},
                "elements": {"link": QUIET},
            },
            "core/comment-date": {
                "color": {"text": color("muted-foreground")},
                "typography": {"fontSize": font_size("sm")},
                "elements": {"link": QUIET},
            },
            "core/comment-edit-link": {"typography": {"fontSize": font_size("sm")}},
            "core/comment-reply-link": {"typography": {"fontSize": font_size("sm")}},
            "core/details": {
                "border": {"bottom": {"color": color("border"), "width": "1px", "style": "solid"}},
                "spacing": {"padding": {"top": spacing("30"), "bottom": spacing("30")}, "margin": {"top": "0", "bottom": "0"}},
                "typography": {"lineHeight": "1.5rem"},
            },
            "core/image": {"border": {"radius": radius("lg")}},
            # The list indent and the quote rule are in style.css, as logical properties: theme.json sides are physical.
            "core/list": {"css": "& li{margin-top:0.5rem;}"},
            "core/navigation": {
                "color": {"text": color("muted-foreground")},
                "typography": {"fontSize": font_size("sm"), "fontWeight": "500"},
                "elements": {
                    "link": {
                        "color": {"text": color("muted-foreground")},
                        "typography": {"textDecoration": "none"},
                        ":hover": {"color": {"text": color("foreground")}, "typography": {"textDecoration": "none"}},
                    }
                },
            },
            "core/post-author-name": {"color": {"text": color("muted-foreground")}, "typography": {"fontSize": font_size("sm")}},
            "core/post-date": {
                "color": {"text": color("muted-foreground")},
                "typography": {"fontSize": font_size("sm")},
                "elements": QUIET_LINK,
            },
            "core/post-excerpt": {"color": {"text": color("muted-foreground")}, "typography": {"fontSize": font_size("sm"), "lineHeight": "1.6"}},
            "core/post-featured-image": {"border": {"radius": radius("xl")}},
            "core/post-terms": {
                "typography": {"fontSize": font_size("sm")},
                "color": {"text": color("muted-foreground")},
                "elements": QUIET_LINK,
            },
            "core/post-title": {
                "elements": QUIET_LINK,
            },
            "core/post-navigation-link": {"typography": {"fontSize": font_size("sm"), "fontWeight": "500"}},
            "core/pullquote": {
                "border": {
                    "top": {"color": color("border"), "width": "1px", "style": "solid"},
                    "bottom": {"color": color("border"), "width": "1px", "style": "solid"},
                },
                "spacing": {"padding": {"top": spacing("50"), "bottom": spacing("50")}},
                "typography": {"fontSize": font_size("xxl"), "fontWeight": "600", "letterSpacing": "-0.025em", "lineHeight": "1.3"},
            },
            "core/query-pagination": {"typography": {"fontSize": font_size("sm"), "fontWeight": "500"}},
            "core/query-title": {"typography": {"fontSize": font_size("xxxl")}},
            "core/quote": {
                "typography": {"fontStyle": "italic"},
                "css": "& cite{display:block;margin-top:0.75rem;}",
            },
            "core/search": {
                "css": "& .wp-block-search__inside-wrapper{gap:0.5rem;} & .wp-block-search__input{flex:1 1 auto;min-width:0;height:2.25rem;appearance:none;} & .wp-block-search__button{margin:0;flex-shrink:0;} & .wp-block-search__label{display:block;margin-bottom:0.5rem;}",
            },
            "core/separator": {
                "color": {"text": color("border")},
                "css": "&{border:0;border-top:1px solid currentColor;height:0;opacity:1;} &:not(.is-style-dots){width:100%;}",
            },
            "core/site-title": {
                "typography": {"fontSize": font_size("base"), "fontWeight": "600", "letterSpacing": "-0.025em", "lineHeight": "1.5"},
                "elements": {"link": {**QUIET, ":hover": {"typography": {"textDecoration": "none"}}}},
            },
            "core/site-tagline": {"color": {"text": color("muted-foreground")}, "typography": {"fontSize": font_size("sm")}},
            "core/table": {
                "typography": {"fontSize": font_size("sm"), "lineHeight": "1.25rem"},
            },
            "core/term-description": {"color": {"text": color("muted-foreground")}},
            **SHOP,
        },
    },
    "customTemplates": [
        {"name": "page-no-title", "title": "Page, No Title", "postTypes": ["page"]},
    ],
    "templateParts": [
        {"area": "header", "name": "header", "title": "Header"},
        {"area": "header", "name": "checkout-header", "title": "Checkout Header"},
        {"area": "footer", "name": "footer", "title": "Footer"},
        {"area": "navigation-overlay", "name": "navigation-overlay", "title": "Navigation Overlay"},
    ],
}

def write(path, data):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w") as f:
        json.dump(data, f, indent="\t", ensure_ascii=False)
        f.write("\n")

write(os.path.join(out, "theme.json"), theme)

def style(fname, title, settings, styles=None):
    write(os.path.join(out, "styles", fname), {
        "$schema": "https://schemas.wp.org/trunk/theme.json",
        "version": 3, "title": title, "settings": settings,
        **({"styles": styles} if styles else {}),
    })

# The mode is one setting: style.css hands it to color-scheme, and light-dark()
# does the rest. The Styles panel draws its preview cards on the light admin page,
# where light-dark() gives the light side, so a dark style names its dark colors
# there and the palette's own everywhere else.
DARK = {"custom": {"colorScheme": "dark", "colorSchemeInverse": "light"}}
DARK_CARD = {"color": {
    "background": light_dark(BASES["neutral"]["text"][0], "var(--wp--preset--color--background, transparent)"),
    "text": light_dark(BASES["neutral"]["text"][1], "var(--wp--preset--color--foreground, currentColor)"),
}}
# shadcn's radius options 0 and 1rem, on its scale of -4px, -2px, 0 and +4px.
CORNERS = {
    "sharp": ("Sharp", radii("0", "0", "0", "0"), {"badgeRadius": "0"}),
    "round": ("Round", radii("0.75rem", "0.875rem", "1rem", "1.25rem"), {}),
}

style("01-dark.json", "Dark", DARK, DARK_CARD)
for i, (slug, (title, sizes, custom)) in enumerate(CORNERS.items()):
    border = {"border": {"radiusSizes": sizes}}
    style(f"0{2 * i + 2}-{slug}.json", title, {**border, **({"custom": custom} if custom else {})})
    style(f"0{2 * i + 3}-dark-{slug}.json", f"Dark, {title}", {**border, "custom": {**DARK["custom"], **custom}}, DARK_CARD)

order = 0
for base in BASES:
    for accent in (None, *ACCENTS):
        if (base, accent) == ("neutral", None):
            continue
        order += 1
        name = f"{base}-{accent}" if accent else base
        title = " ".join([BASES[base]["title"]] + ([ACCENTS[accent]["title"]] if accent else []))
        write(os.path.join(out, "styles", "colors", f"{order:02d}-{name}.json"), {
            "$schema": "https://schemas.wp.org/trunk/theme.json",
            "version": 3, "title": title,
            "settings": {
                "color": {"palette": palette(tokens(base, accent))},
                "custom": {"color": custom_color(base, accent)},
            },
        })

# Block style variations, one file each, as registered partials in styles/blocks/.
# The editor lists them by file name, so the files are numbered in the order of the
# calls: a style first, then its variants.
block_style_numbers = itertools.count(1)

def variation(fname, title, slug, block_types, styles):
    write(os.path.join(out, "styles", "blocks", f"{next(block_style_numbers):02d}-{fname}"), {
        "$schema": "https://schemas.wp.org/trunk/theme.json",
        "version": 3, "title": title, "slug": slug,
        "blockTypes": block_types, "styles": styles,
    })

variation("button-secondary.json", "Secondary", "secondary", ["core/button"], {
    "color": {"background": color("secondary"), "text": color("secondary-foreground")},
    ":hover": {"color": {"background": mix("secondary", 80), "text": color("secondary-foreground")}},
    ":active": {"color": {"background": mix("secondary", 70), "text": color("secondary-foreground")}},
})
variation("button-ghost.json", "Ghost", "ghost", ["core/button"], {
    "color": {"background": "transparent", "text": color("foreground")},
    ":hover": {"color": {"background": "var(--wp--custom--color--ghost-hover)", "text": color("accent-foreground")}},
    ":active": {"color": {"background": "var(--wp--custom--color--ghost-hover)", "text": color("accent-foreground")}},
})
variation("button-destructive.json", "Destructive", "destructive", ["core/button"], {
    "color": {"background": "var(--wp--custom--color--destructive-surface)", "text": "#fff"},
    ":hover": {"color": {"background": "var(--wp--custom--color--destructive-hover)", "text": "#fff"}},
    ":active": {"color": {"background": "var(--wp--custom--color--destructive-active)", "text": "#fff"}},
})
variation("button-link.json", "Link", "link", ["core/button"], {
    "color": {"background": "transparent", "text": "var(--wp--custom--color--primary-text)"},
    ":hover": {"color": {"background": "transparent", "text": "var(--wp--custom--color--primary-text)"}, "typography": {"textDecoration": "underline"}},
    ":active": {"color": {"background": "transparent", "text": "var(--wp--custom--color--primary-text)"}},
    "css": "& .wp-block-button__link{text-underline-offset:4px;}",
})

card = {
    "border": {"color": color("border"), "width": "1px", "style": "solid", "radius": radius("xl")},
    "color": {"background": color("card"), "text": color("card-foreground")},
    "shadow": SHADOW_SM,
    "spacing": {"padding": {"top": spacing("40"), "bottom": spacing("40"), "left": spacing("40"), "right": spacing("40")}, "blockGap": spacing("30")},
}
variation("group-card.json", "Card", "card", ["core/group", "core/column"], card)
variation("group-card-highlighted.json", "Card, Highlighted", "card-highlighted", ["core/group", "core/column"], {
    **card,
    "border": {**card["border"], "color": color("primary")},
    "shadow": f"0 0 0 1px {color('primary')}, var(--wp--preset--shadow--md)",
})
variation("group-frame.json", "Frame", "frame", ["core/group", "core/column"], {
    "border": {"color": color("border"), "width": "1px", "style": "solid", "radius": radius("xl")},
    "color": {"background": "var(--wp--custom--color--band)", "text": color("foreground")},
    "spacing": {"padding": {"top": "clamp(1rem, 4vw, 3rem)", "bottom": "clamp(1rem, 4vw, 3rem)", "left": "clamp(1rem, 4vw, 3rem)", "right": "clamp(1rem, 4vw, 3rem)"}},
})
variation("group-hairline-grid.json", "Hairline Grid", "hairline-grid", ["core/group"], {
    "border": {"color": color("border"), "width": "1px", "style": "solid", "radius": radius("xl")},
    "spacing": {"blockGap": "1px"},
})
variation("group-muted.json", "Panel, Muted", "muted", ["core/group", "core/column"], {
    "border": {"radius": radius("xl")},
    "color": {"background": color("muted"), "text": color("foreground")},
    "spacing": {"padding": {"top": spacing("40"), "bottom": spacing("40"), "left": spacing("40"), "right": spacing("40")}},
})
alert = {
    "border": {"color": color("border"), "width": "1px", "style": "solid", "radius": radius("lg")},
    "color": {"background": color("card"), "text": color("card-foreground")},
    "spacing": {"padding": {"top": "0.75rem", "bottom": "0.75rem", "left": spacing("30"), "right": spacing("30")}, "blockGap": "0.125rem"},
    "typography": {"fontSize": font_size("sm"), "lineHeight": "1.5"},
    "css": "& > :first-child{font-weight:500;letter-spacing:-0.025em;} & > :not(:first-child){color:var(--wp--preset--color--muted-foreground);}",
}
variation("group-alert.json", "Alert", "alert", ["core/group"], alert)
alert_d = json.loads(json.dumps(alert))
alert_d["color"]["text"] = color("destructive")
alert_d["css"] = "& > :first-child{font-weight:500;letter-spacing:-0.025em;} & > :not(:first-child){color:var(--wp--preset--color--destructive);}"
variation("group-alert-destructive.json", "Alert, Destructive", "alert-destructive", ["core/group"], alert_d)

# Section styles. Inverted flips color-scheme for everything inside it, so every
# token in the section takes its other side and no block needs a rule of its own.
# On a muted surface, secondary fills are the same gray as the surface, so they
# move one step further from the background.
def step(pct):
    return f"color-mix(in oklab, {color('foreground')} {pct}%, {color('background')})"

BAND_SOFT = light_dark(step(9), step(20))
SECTION_PADDING = {"top": spacing("80"), "bottom": spacing("80"), "left": spacing("40"), "right": spacing("40")}
SECTION = ["core/group"]
variation("section-inverted.json", "Section, Inverted", "section-inverted", SECTION, {
    "color": {"background": color("background"), "text": color("foreground")},
    "spacing": {"padding": SECTION_PADDING},
    "css": "&{color-scheme:var(--wp--custom--color-scheme-inverse);}",
})
variation("section-muted.json", "Section, Muted", "section-muted", SECTION, {
    "color": {"background": "var(--wp--custom--color--band)", "text": color("foreground")},
    "spacing": {"padding": SECTION_PADDING},
    "css": "&{--wp--preset--color--secondary:" + BAND_SOFT + ";--wp--custom--color--ghost-hover:" + BAND_SOFT + ";}",
})
variation("section-inset.json", "Section, Inset", "section-inset", SECTION, {
    "color": {"text": color("foreground")},
    "spacing": {"padding": {"top": "calc(var(--wp--preset--spacing--70) + 2rem)", "bottom": "calc(var(--wp--preset--spacing--70) + 2rem)", "left": "clamp(1.25rem, 5vw, 4rem)", "right": "clamp(1.25rem, 5vw, 4rem)"}},
})

def badge(bg, text, border="transparent"):
    return {
        "border": {"radius": "var(--wp--custom--badge-radius)", "width": "1px", "style": "solid", "color": border},
        "color": {"background": bg, "text": text},
        "spacing": {"padding": {"top": "0.125rem", "bottom": "0.125rem", "left": "0.5rem", "right": "0.5rem"}},
        "typography": {"fontSize": font_size("xs"), "fontWeight": "500", "lineHeight": "1rem"},
        "elements": {"link": {"color": {"text": "currentColor"}}},
        "css": "&{width:fit-content;flex-shrink:0;}",
    }
variation("badge.json", "Badge", "badge", ["core/paragraph"], badge(color("primary"), color("primary-foreground")))
variation("badge-secondary.json", "Badge, Secondary", "badge-secondary", ["core/paragraph"], badge(color("secondary"), color("secondary-foreground")))
variation("badge-outline.json", "Badge, Outline", "badge-outline", ["core/paragraph"], badge("transparent", f"var(--base-layr-badge-outline, {color('foreground')})", color("border")))
variation("badge-destructive.json", "Badge, Destructive", "badge-destructive", ["core/paragraph"], badge("var(--wp--custom--color--destructive-surface)", "#fff"))

variation("text-initials.json", "Initials", "initials", ["core/paragraph"], {
    "border": {"radius": radius("full"), "width": "1px", "style": "solid", "color": color("border")},
    "color": {"background": color("secondary"), "text": color("secondary-foreground")},
    "typography": {"fontSize": font_size("xs"), "fontWeight": "500", "lineHeight": "1"},
    "css": "&{display:grid;place-items:center;flex:none;width:2.5rem;height:2.5rem;box-sizing:border-box;}",
})
variation("quote-plain.json", "Plain", "plain", ["core/quote"], {
    "typography": {"fontStyle": "normal"},
})
variation("list-check.json", "Check", "check", ["core/list"], {
    "typography": {"fontSize": font_size("sm"), "lineHeight": "1.25rem"},
})
variation("icon-tile.json", "Tile", "tile", ["core/icon"], {
    "border": {"radius": radius("md"), "width": "1px", "style": "solid", "color": color("border")},
    "color": {"background": color("background"), "text": color("foreground")},
    "shadow": SHADOW_XS,
})
variation("text-lead.json", "Lead", "lead", ["core/paragraph"], {
    "color": {"text": color("muted-foreground")},
    "typography": {"fontSize": font_size("xl"), "lineHeight": "1.6"},
})
variation("text-muted.json", "Muted", "muted", ["core/paragraph", "core/list"], {
    "color": {"text": color("muted-foreground")},
    "typography": {"fontSize": font_size("sm"), "lineHeight": "1.5"},
})
variation("heading-section.json", "Section", "section", ["core/heading"], {
    "border": {"bottom": {"color": color("border"), "width": "1px", "style": "solid"}},
    "spacing": {"padding": {"bottom": spacing("20")}, "margin": {"top": spacing("60")}},
})
variation("separator-dashed.json", "Dashed", "dashed", ["core/separator"], {
    "css": "&{border-top-style:dashed;}",
})
variation("quote-card.json", "Card", "card", ["core/quote"], {
    "border": {"color": color("border"), "width": "1px", "style": "solid", "radius": radius("xl")},
    "color": {"background": color("card"), "text": color("card-foreground")},
    "shadow": SHADOW_SM,
    "spacing": {"padding": {"top": spacing("40"), "bottom": spacing("40"), "left": spacing("40"), "right": spacing("40")}},
    "typography": {"fontStyle": "normal"},
})
# The table internals live in style.css: the block's root selector is the inner
# table, and a theme.json css string cannot hold selector lists.
variation("table-bordered.json", "Bordered", "bordered", ["core/table"], {
    "typography": {"fontSize": font_size("sm")},
})
variation("table-comparison.json", "Comparison", "comparison", ["core/table"], {
    "typography": {"fontSize": font_size("sm")},
})
variation("search-outline.json", "Outline Button", "outline-button", ["core/search"], {
    "css": "& .wp-block-search__button{background-color:var(--wp--custom--color--outline-background);border-color:var(--wp--custom--color--outline-border);color:var(--wp--preset--color--foreground);box-shadow:var(--wp--preset--shadow--xs);} & .wp-block-search__button:hover{background-color:var(--wp--custom--color--outline-hover);color:var(--wp--preset--color--accent-foreground);} & .wp-block-search__button:focus-visible{border-color:var(--wp--custom--color--focus-ring);box-shadow:0 0 0 3px var(--wp--custom--color--focus-ring);}",
})
# The look of the button and its dialog is in assets/css/search.css, which loads with
# them. inc/search.php turns the block into the two.
variation("search-icon.json", "Icon", "icon", ["core/search"], {
    "css": "& .wp-block-search__button{background-color:transparent;color:inherit;} & .wp-block-search__button:hover{background-color:var(--wp--custom--color--ghost-hover);color:var(--wp--preset--color--accent-foreground);}",
})
variation("image-bordered.json", "Bordered", "bordered", ["core/image", "core/post-featured-image"], {
    "css": "& img{border:1px solid var(--wp--preset--color--border);border-radius:var(--wp--preset--border-radius--xl);}",
})
print("ok")
