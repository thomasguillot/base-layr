"""Writes theme.json and styles/dark.json from the shadcn/ui "neutral" tokens.

Token source: shadcn-ui/ui main, apps/v4/registry/themes.ts ("neutral" theme),
identical to apps/v4/public/r/colors/neutral.json cssVarsV4.
Run from the theme folder: python3 bin/build-theme-json.py
(or pass another output folder as the first argument).
"""
import json, sys, os

out = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

LIGHT = {
    "background": "oklch(1 0 0)", "foreground": "oklch(0.145 0 0)",
    "card": "oklch(1 0 0)", "card-foreground": "oklch(0.145 0 0)",
    "popover": "oklch(1 0 0)", "popover-foreground": "oklch(0.145 0 0)",
    "primary": "oklch(0.205 0 0)", "primary-foreground": "oklch(0.985 0 0)",
    "secondary": "oklch(0.97 0 0)", "secondary-foreground": "oklch(0.205 0 0)",
    "muted": "oklch(0.97 0 0)", "muted-foreground": "oklch(0.54 0 0)",
    "accent": "oklch(0.97 0 0)", "accent-foreground": "oklch(0.205 0 0)",
    "destructive": "oklch(0.577 0.245 27.325)",
    "border": "oklch(0.922 0 0)", "input": "oklch(0.922 0 0)", "ring": "oklch(0.708 0 0)",
}
DARK = {
    "background": "oklch(0.145 0 0)", "foreground": "oklch(0.985 0 0)",
    "card": "oklch(0.205 0 0)", "card-foreground": "oklch(0.985 0 0)",
    "popover": "oklch(0.205 0 0)", "popover-foreground": "oklch(0.985 0 0)",
    "primary": "oklch(0.922 0 0)", "primary-foreground": "oklch(0.205 0 0)",
    "secondary": "oklch(0.269 0 0)", "secondary-foreground": "oklch(0.985 0 0)",
    "muted": "oklch(0.269 0 0)", "muted-foreground": "oklch(0.708 0 0)",
    "accent": "oklch(0.269 0 0)", "accent-foreground": "oklch(0.985 0 0)",
    "destructive": "oklch(0.704 0.191 22.216)",
    "border": "oklch(1 0 0 / 10%)", "input": "oklch(1 0 0 / 15%)", "ring": "oklch(0.556 0 0)",
}
NAMES = {
    "background": "Background", "foreground": "Foreground", "card": "Card",
    "card-foreground": "Card Foreground", "popover": "Popover",
    "popover-foreground": "Popover Foreground", "primary": "Primary",
    "primary-foreground": "Primary Foreground", "secondary": "Secondary",
    "secondary-foreground": "Secondary Foreground", "muted": "Muted",
    "muted-foreground": "Muted Foreground", "accent": "Accent",
    "accent-foreground": "Accent Foreground", "destructive": "Destructive",
    "border": "Border", "input": "Input", "ring": "Ring",
}

def palette(tokens):
    return [{"color": v, "name": NAMES[k], "slug": k} for k, v in tokens.items()]

def c(slug):
    return f"var(--wp--preset--color--{slug})"

def mix(slug, pct):
    return f"color-mix(in oklab, {c(slug)} {pct}%, transparent)"

def r(slug):
    return f"var(--wp--preset--border-radius--{slug})"

def fs(slug):
    return f"var(--wp--preset--font-size--{slug})"

def sp(slug):
    return f"var(--wp--preset--spacing--{slug})"

# The focus ring and the edge of a text field are the two places where shadcn's
# own values fall short of 3:1 against the surfaces they sit on, so they have
# their own colours here (see CUSTOM_LIGHT and CUSTOM_DARK).
FOCUS = "var(--wp--custom--focus-ring)"
FIELD_EDGE = "var(--wp--custom--input-border)"
RING = f"0 0 0 3px {FOCUS}"
SHADOW_XS = "var(--wp--preset--shadow--xs)"
SHADOW_SM = "var(--wp--preset--shadow--sm)"

# Values that differ between light and dark beyond the palette itself.
# They mirror the `dark:` utilities on shadcn's Button, Input and Badge.
CUSTOM_LIGHT = {
    "colorScheme": "light",
    "outlineBackground": c("background"),
    "outlineHover": c("accent"),
    "outlineBorder": c("border"),
    "ghostHover": c("accent"),
    "destructiveSurface": c("destructive"),
    "destructiveHover": mix("destructive", 90),
    "destructiveActive": "color-mix(in oklab, var(--wp--preset--color--destructive) 90%, black)",
    "inputBackground": "transparent",
    "inputBorder": "oklch(0.62 0 0)",
    "focusRing": "oklch(0.556 0 0)",
}
CUSTOM_DARK = {
    "colorScheme": "dark",
    "outlineBackground": mix("input", 30),
    "outlineHover": mix("input", 50),
    "outlineBorder": c("input"),
    "ghostHover": mix("accent", 50),
    "destructiveSurface": mix("destructive", 60),
    "destructiveHover": mix("destructive", 70),
    "destructiveActive": mix("destructive", 75),
    "inputBackground": mix("input", 30),
    "inputBorder": "oklch(0.556 0 0)",
    "focusRing": "oklch(0.708 0 0)",
}

GEIST_LATIN = "U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD"
GEIST_LATIN_EXT = "U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF"

def face(family, path, style, rng):
    return {"fontFamily": family, "fontStyle": style, "fontWeight": "100 900",
            "fontDisplay": "swap", "unicodeRange": rng,
            "src": [f"file:./assets/fonts/{path}"]}

button_padding = {"top": "calc(0.5rem - 1px)", "bottom": "calc(0.5rem - 1px)",
                  "left": "calc(1rem - 1px)", "right": "calc(1rem - 1px)"}

theme = {
    "$schema": "https://schemas.wp.org/trunk/theme.json",
    "version": 3,
    "settings": {
        "appearanceTools": True,
        "useRootPaddingAwareAlignments": True,
        "border": {
            "radiusSizes": [
                {"name": "Small", "slug": "sm", "size": "0.375rem"},
                {"name": "Medium", "slug": "md", "size": "0.5rem"},
                {"name": "Large", "slug": "lg", "size": "0.625rem"},
                {"name": "X-Large", "slug": "xl", "size": "0.875rem"},
                {"name": "Full", "slug": "full", "size": "9999px"},
            ]
        },
        "color": {
            "defaultDuotone": False, "defaultGradients": False, "defaultPalette": False,
            "palette": palette(LIGHT),
        },
        "custom": CUSTOM_LIGHT,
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
        "color": {"background": c("background"), "text": c("foreground")},
        "spacing": {
            "blockGap": sp("40"),
            "padding": {"top": "0px", "bottom": "0px", "left": sp("40"), "right": sp("40")},
        },
        "typography": {
            "fontFamily": "var(--wp--preset--font-family--sans)",
            "fontSize": fs("base"),
            "lineHeight": "1.75",
        },
        "elements": {
            "link": {
                "color": {"text": "currentColor"},
                "typography": {"textDecoration": "underline"},
                ":hover": {"typography": {"textDecoration": "none"}},
                ":focus-visible": {
                    "outline": {"color": FOCUS, "style": "solid", "width": "2px", "offset": "2px"},
                    "border": {"radius": r("sm")},
                },
            },
            "heading": {
                "color": {"text": c("foreground")},
                "typography": {"fontWeight": "600", "letterSpacing": "-0.025em", "lineHeight": "1.2"},
            },
            "h1": {"typography": {"fontSize": fs("display-sm"), "fontWeight": "800", "lineHeight": "1.1"}},
            "h2": {"typography": {"fontSize": fs("xxxl")}},
            "h3": {"typography": {"fontSize": fs("xxl")}},
            "h4": {"typography": {"fontSize": fs("xl")}},
            "h5": {"typography": {"fontSize": fs("lg")}},
            "h6": {"typography": {"fontSize": fs("base")}},
            "button": {
                "border": {"radius": r("md"), "width": "1px", "style": "solid", "color": "transparent"},
                "color": {"background": c("primary"), "text": c("primary-foreground")},
                "spacing": {"padding": button_padding},
                "typography": {
                    "fontFamily": "inherit", "fontSize": fs("sm"), "fontWeight": "500",
                    "lineHeight": "1.25rem", "textDecoration": "none",
                },
                ":hover": {"color": {"background": mix("primary", 90), "text": c("primary-foreground")}},
                ":focus-visible": {"border": {"color": FOCUS}, "shadow": RING},
                ":active": {"color": {"background": mix("primary", 80), "text": c("primary-foreground")}},
            },
            "caption": {
                "color": {"text": c("muted-foreground")},
                "typography": {"fontSize": fs("sm"), "lineHeight": "1.5"},
            },
            "cite": {
                "color": {"text": c("muted-foreground")},
                "typography": {"fontSize": fs("sm"), "fontStyle": "normal"},
            },
            "label": {"typography": {"fontSize": fs("sm"), "fontWeight": "500", "lineHeight": "1"}},
            "textInput": {
                "border": {"radius": r("md"), "width": "1px", "style": "solid", "color": FIELD_EDGE},
                "color": {"background": "var(--wp--custom--input-background)", "text": c("foreground")},
                "shadow": SHADOW_XS,
                "spacing": {"padding": {"top": "calc(0.5rem - 1px)", "bottom": "calc(0.5rem - 1px)", "left": "0.75rem", "right": "0.75rem"}},
                "typography": {"fontFamily": "inherit", "fontSize": fs("sm"), "lineHeight": "1.25rem"},
                "::placeholder": {"color": {"text": c("muted-foreground")}},
                ":focus-visible": {"border": {"color": FOCUS}, "shadow": RING},
            },
            "select": {
                "border": {"radius": r("md"), "width": "1px", "style": "solid", "color": FIELD_EDGE},
                "color": {"background": "var(--wp--custom--input-background)", "text": c("foreground")},
                "shadow": SHADOW_XS,
                "spacing": {"padding": {"top": "calc(0.5rem - 1px)", "bottom": "calc(0.5rem - 1px)", "left": "0.75rem", "right": "0.75rem"}},
                "typography": {"fontFamily": "inherit", "fontSize": fs("sm"), "lineHeight": "1.25rem"},
                ":focus-visible": {"border": {"color": FOCUS}, "shadow": RING},
            },
        },
        "blocks": {
            "core/avatar": {"border": {"radius": r("full")}},
            "core/button": {
                "variations": {
                    "outline": {
                        "border": {"color": "var(--wp--custom--outline-border)", "width": "1px", "style": "solid"},
                        "color": {"background": "var(--wp--custom--outline-background)", "text": c("foreground")},
                        "shadow": SHADOW_XS,
                        "spacing": {"padding": button_padding},
                        ":hover": {"color": {"background": "var(--wp--custom--outline-hover)", "text": c("accent-foreground")}},
                        ":active": {"color": {"background": "var(--wp--custom--outline-hover)", "text": c("accent-foreground")}},
                        ":focus-visible": {"border": {"color": FOCUS}, "shadow": RING},
                    }
                }
            },
            "core/buttons": {"spacing": {"blockGap": sp("20")}},
            "core/code": {
                "border": {"radius": r("lg"), "width": "0"},
                "color": {"background": c("muted"), "text": c("foreground")},
                "spacing": {"padding": {"top": sp("30"), "bottom": sp("30"), "left": sp("30"), "right": sp("30")}},
                "typography": {"fontFamily": "var(--wp--preset--font-family--mono)", "fontSize": fs("sm"), "lineHeight": "1.6"},
            },
            "core/columns": {"spacing": {"blockGap": sp("40")}},
            "core/comment-author-name": {
                "typography": {"fontSize": fs("sm"), "fontWeight": "500"},
                "elements": {"link": {"typography": {"textDecoration": "none"}}},
            },
            "core/comment-date": {
                "color": {"text": c("muted-foreground")},
                "typography": {"fontSize": fs("sm")},
                "elements": {"link": {"typography": {"textDecoration": "none"}}},
            },
            "core/comment-edit-link": {"typography": {"fontSize": fs("sm")}},
            "core/comment-reply-link": {"typography": {"fontSize": fs("sm")}},
            "core/details": {
                "border": {"bottom": {"color": c("border"), "width": "1px", "style": "solid"}},
                "spacing": {"padding": {"top": sp("30"), "bottom": sp("30")}, "margin": {"top": "0", "bottom": "0"}},
                "typography": {"fontSize": fs("sm")},
                "css": "& summary{font-weight:500;cursor:pointer;} & summary:hover{text-decoration:underline;text-underline-offset:4px;} & > :not(summary){color:var(--wp--preset--color--muted-foreground);margin-block:0.5rem 0;}",
            },
            "core/image": {"border": {"radius": r("lg")}},
            # The list indent and the quote rule are in style.css, as logical properties: theme.json sides are physical.
            "core/list": {"css": "& li{margin-top:0.5rem;}"},
            "core/navigation": {
                "typography": {"fontSize": fs("sm"), "fontWeight": "500"},
                "elements": {
                    "link": {
                        "color": {"text": c("muted-foreground")},
                        "typography": {"textDecoration": "none"},
                        ":hover": {"color": {"text": c("foreground")}, "typography": {"textDecoration": "none"}},
                    }
                },
            },
            "core/post-author-name": {"color": {"text": c("muted-foreground")}, "typography": {"fontSize": fs("sm")}},
            "core/post-date": {
                "color": {"text": c("muted-foreground")},
                "typography": {"fontSize": fs("sm")},
                "elements": {"link": {"typography": {"textDecoration": "none"}, ":hover": {"typography": {"textDecoration": "underline"}}}},
            },
            "core/post-excerpt": {"color": {"text": c("muted-foreground")}, "typography": {"fontSize": fs("sm"), "lineHeight": "1.6"}},
            "core/post-featured-image": {"border": {"radius": r("xl")}},
            "core/post-terms": {
                "typography": {"fontSize": fs("sm")},
                "color": {"text": c("muted-foreground")},
                "elements": {"link": {"typography": {"textDecoration": "none"}, ":hover": {"typography": {"textDecoration": "underline"}}}},
            },
            "core/post-title": {
                "elements": {"link": {"typography": {"textDecoration": "none"}, ":hover": {"typography": {"textDecoration": "underline"}}}},
            },
            "core/post-navigation-link": {"typography": {"fontSize": fs("sm"), "fontWeight": "500"}},
            "core/pullquote": {
                "border": {
                    "top": {"color": c("border"), "width": "1px", "style": "solid"},
                    "bottom": {"color": c("border"), "width": "1px", "style": "solid"},
                },
                "spacing": {"padding": {"top": sp("50"), "bottom": sp("50")}},
                "typography": {"fontSize": fs("xxl"), "fontWeight": "600", "letterSpacing": "-0.025em", "lineHeight": "1.3"},
            },
            "core/query-pagination": {"typography": {"fontSize": fs("sm"), "fontWeight": "500"}},
            "core/query-title": {"typography": {"fontSize": fs("xxxl")}},
            "core/quote": {
                "typography": {"fontStyle": "italic"},
                "css": "& cite{display:block;margin-top:0.75rem;}",
            },
            "core/search": {
                "css": "& .wp-block-search__inside-wrapper{gap:0.5rem;} & .wp-block-search__input{flex:1 1 auto;min-width:0;height:2.25rem;appearance:none;} & .wp-block-search__button{margin:0;flex-shrink:0;} & .wp-block-search__label{display:block;margin-bottom:0.5rem;}",
            },
            "core/separator": {
                "color": {"text": c("border")},
                "css": "&{border:0;border-top:1px solid currentColor;height:0;opacity:1;} &:not(.is-style-dots){width:100%;}",
            },
            "core/site-title": {
                "typography": {"fontSize": fs("base"), "fontWeight": "600", "letterSpacing": "-0.025em", "lineHeight": "1.5"},
                "elements": {"link": {"typography": {"textDecoration": "none"}, ":hover": {"typography": {"textDecoration": "none"}}}},
            },
            "core/site-tagline": {"color": {"text": c("muted-foreground")}, "typography": {"fontSize": fs("sm")}},
            "core/table": {
                "typography": {"fontSize": fs("sm"), "lineHeight": "1.25rem"},
            },
            "core/term-description": {"color": {"text": c("muted-foreground")}},
        },
    },
    "templateParts": [
        {"area": "header", "name": "header", "title": "Header"},
        {"area": "footer", "name": "footer", "title": "Footer"},
        {"area": "navigation-overlay", "name": "navigation-overlay", "title": "Navigation Overlay"},
    ],
}

dark = {
    "$schema": "https://schemas.wp.org/trunk/theme.json",
    "version": 3,
    "title": "Dark",
    "settings": {"color": {"palette": palette(DARK)}, "custom": CUSTOM_DARK},
}

def write(path, data):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w") as f:
        json.dump(data, f, indent="\t", ensure_ascii=False)
        f.write("\n")

write(os.path.join(out, "theme.json"), theme)
write(os.path.join(out, "styles", "dark.json"), dark)

# Block style variations, one file each, as registered partials in styles/blocks/.
def variation(fname, title, slug, block_types, styles):
    write(os.path.join(out, "styles", "blocks", fname), {
        "$schema": "https://schemas.wp.org/trunk/theme.json",
        "version": 3, "title": title, "slug": slug,
        "blockTypes": block_types, "styles": styles,
    })

variation("button-secondary.json", "Secondary", "secondary", ["core/button"], {
    "color": {"background": c("secondary"), "text": c("secondary-foreground")},
    ":hover": {"color": {"background": mix("secondary", 80), "text": c("secondary-foreground")}},
    ":active": {"color": {"background": mix("secondary", 70), "text": c("secondary-foreground")}},
})
variation("button-ghost.json", "Ghost", "ghost", ["core/button"], {
    "color": {"background": "transparent", "text": c("foreground")},
    ":hover": {"color": {"background": "var(--wp--custom--ghost-hover)", "text": c("accent-foreground")}},
    ":active": {"color": {"background": "var(--wp--custom--ghost-hover)", "text": c("accent-foreground")}},
})
variation("button-destructive.json", "Destructive", "destructive", ["core/button"], {
    "color": {"background": "var(--wp--custom--destructive-surface)", "text": "#fff"},
    ":hover": {"color": {"background": "var(--wp--custom--destructive-hover)", "text": "#fff"}},
    ":active": {"color": {"background": "var(--wp--custom--destructive-active)", "text": "#fff"}},
})
variation("button-link.json", "Link", "link", ["core/button"], {
    "color": {"background": "transparent", "text": c("primary")},
    ":hover": {"color": {"background": "transparent", "text": c("primary")}, "typography": {"textDecoration": "underline"}},
    ":active": {"color": {"background": "transparent", "text": c("primary")}},
    "css": "& .wp-block-button__link{text-underline-offset:4px;}",
})

card = {
    "border": {"color": c("border"), "width": "1px", "style": "solid", "radius": r("xl")},
    "color": {"background": c("card"), "text": c("card-foreground")},
    "shadow": SHADOW_SM,
    "spacing": {"padding": {"top": sp("40"), "bottom": sp("40"), "left": sp("40"), "right": sp("40")}, "blockGap": sp("30")},
}
variation("group-card.json", "Card", "card", ["core/group", "core/column"], card)
variation("group-muted.json", "Muted", "muted", ["core/group", "core/column"], {
    "border": {"radius": r("xl")},
    "color": {"background": c("muted"), "text": c("foreground")},
    "spacing": {"padding": {"top": sp("40"), "bottom": sp("40"), "left": sp("40"), "right": sp("40")}},
})
alert = {
    "border": {"color": c("border"), "width": "1px", "style": "solid", "radius": r("lg")},
    "color": {"background": c("card"), "text": c("card-foreground")},
    "spacing": {"padding": {"top": "0.75rem", "bottom": "0.75rem", "left": sp("30"), "right": sp("30")}, "blockGap": "0.125rem"},
    "typography": {"fontSize": fs("sm"), "lineHeight": "1.5"},
    "css": "& > :first-child{font-weight:500;letter-spacing:-0.025em;} & > :not(:first-child){color:var(--wp--preset--color--muted-foreground);}",
}
variation("group-alert.json", "Alert", "alert", ["core/group"], alert)
alert_d = json.loads(json.dumps(alert))
alert_d["color"]["text"] = c("destructive")
alert_d["css"] = "& > :first-child{font-weight:500;letter-spacing:-0.025em;} & > :not(:first-child){color:var(--wp--preset--color--destructive);}"
variation("group-alert-destructive.json", "Alert Destructive", "alert-destructive", ["core/group"], alert_d)

def badge(bg, text, border="transparent"):
    return {
        "border": {"radius": r("full"), "width": "1px", "style": "solid", "color": border},
        "color": {"background": bg, "text": text},
        "spacing": {"padding": {"top": "0.125rem", "bottom": "0.125rem", "left": "0.5rem", "right": "0.5rem"}},
        "typography": {"fontSize": fs("xs"), "fontWeight": "500", "lineHeight": "1rem"},
        "css": "&{width:fit-content;white-space:nowrap;}",
    }
variation("badge.json", "Badge", "badge", ["core/paragraph"], badge(c("primary"), c("primary-foreground")))
variation("badge-secondary.json", "Badge Secondary", "badge-secondary", ["core/paragraph"], badge(c("secondary"), c("secondary-foreground")))
variation("badge-outline.json", "Badge Outline", "badge-outline", ["core/paragraph"], badge("transparent", c("foreground"), c("border")))
variation("badge-destructive.json", "Badge Destructive", "badge-destructive", ["core/paragraph"], badge("var(--wp--custom--destructive-surface)", "#fff"))

variation("text-lead.json", "Lead", "lead", ["core/paragraph"], {
    "color": {"text": c("muted-foreground")},
    "typography": {"fontSize": fs("xl"), "lineHeight": "1.6"},
})
variation("text-muted.json", "Muted", "muted", ["core/paragraph", "core/list"], {
    "color": {"text": c("muted-foreground")},
    "typography": {"fontSize": fs("sm"), "lineHeight": "1.5"},
})
variation("heading-section.json", "Section", "section", ["core/heading"], {
    "border": {"bottom": {"color": c("border"), "width": "1px", "style": "solid"}},
    "spacing": {"padding": {"bottom": sp("20")}, "margin": {"top": sp("60")}},
})
variation("separator-dashed.json", "Dashed", "dashed", ["core/separator"], {
    "css": "&{border-top-style:dashed;}",
})
variation("quote-card.json", "Card", "card", ["core/quote"], {
    "border": {"color": c("border"), "width": "1px", "style": "solid", "radius": r("xl")},
    "color": {"background": c("card"), "text": c("card-foreground")},
    "shadow": SHADOW_SM,
    "spacing": {"padding": {"top": sp("40"), "bottom": sp("40"), "left": sp("40"), "right": sp("40")}},
    "typography": {"fontStyle": "normal"},
})
# The table internals live in style.css: the block's root selector is the inner
# table, and a theme.json css string cannot hold selector lists.
variation("table-bordered.json", "Bordered", "bordered", ["core/table"], {
    "typography": {"fontSize": fs("sm")},
})
variation("search-outline.json", "Outline Button", "outline-button", ["core/search"], {
    "css": "& .wp-block-search__button{background-color:var(--wp--custom--outline-background);border-color:var(--wp--custom--outline-border);color:var(--wp--preset--color--foreground);box-shadow:var(--wp--preset--shadow--xs);} & .wp-block-search__button:hover{background-color:var(--wp--custom--outline-hover);color:var(--wp--preset--color--accent-foreground);} & .wp-block-search__button:focus-visible{border-color:var(--wp--custom--focus-ring);box-shadow:0 0 0 3px var(--wp--custom--focus-ring);}",
})
variation("image-bordered.json", "Bordered", "bordered", ["core/image", "core/post-featured-image"], {
    "css": "& img{border:1px solid var(--wp--preset--color--border);border-radius:var(--wp--preset--border-radius--xl);}",
})
print("ok")
