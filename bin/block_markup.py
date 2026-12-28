"""Block markup for build-patterns.py.

Every function returns one block, and they nest: a group takes a list of blocks.
The attributes in a block's comment and its saved HTML come from the same
options, so they cannot drift apart. The options are those of BlockStyle.
"""
import json
import re

SIDES = ("top", "right", "bottom", "left")

FLOW = {"type": "default"}
ROW = {"type": "flex", "flexWrap": "nowrap"}
CENTER = {"type": "flex", "flexWrap": "wrap", "justifyContent": "center"}
BETWEEN = {"type": "flex", "flexWrap": "nowrap", "justifyContent": "space-between"}
STACK = {"type": "flex", "orientation": "vertical", "justifyContent": "stretch"}


def grid_layout(count, minimum):
    return {"type": "grid", "columnCount": count, "minimumColumnWidth": minimum}


def narrow_layout(size, side=None):
    return {"type": "constrained", "contentSize": size, **({"justifyContent": side} if side else {})}


def php_string(text):
    return "'%s'" % text.replace("\\", "\\\\").replace("'", "\\'")


def translated(text):
    return "<?php esc_html_e( %s, 'base-layr' ); ?>" % php_string(text)


def class_names(*names):
    return " ".join(name for name in names if name)


def spacing(slug):
    return "var:preset|spacing|" + slug


def css_value(value):
    """The value for a style attribute: a preset is written differently there."""
    return "var(--wp--" + value[4:].replace("|", "--") + ")" if value.startswith("var:preset|") else value


def opening(name, attributes):
    return "<!-- wp:%s%s -->" % (name, " " + json.dumps(attributes, separators=(",", ":"), ensure_ascii=False) if attributes else "")


def self_closing(name, attributes=None):
    """A block that WordPress or WooCommerce renders."""
    return opening(name, attributes or {}).replace(" -->", " /-->")


class BlockStyle:
    """Collects a block's attributes, classes and inline style from one set of options."""

    def __init__(self, base="", class_name="", align=None, size=None, color=None, background=None, center=False, weight=None,
                 padding=None, margin=None, gap=None, radius=None, border_top=False, column_span=None, layout=None, style=None):
        attributes, classes, css = {}, [base], []
        styles = {}
        if align:
            attributes["align"] = align
            classes.append("align" + align)
        if class_name:
            attributes["className"] = class_name
        if radius:
            styles["border"] = {"radius": radius}
            css.append("border-radius:" + css_value(radius))
        if border_top:
            styles.setdefault("border", {})["top"] = {"color": "var:preset|color|border", "width": "1px"}
            css += ["border-top-color:var(--wp--preset--color--border)", "border-top-width:1px"]
        spaces = {}
        if margin:
            spaces["margin"] = margin
            css += ["margin-%s:%s" % (side, css_value(margin[side])) for side in SIDES if side in margin]
        if padding:
            spaces["padding"] = padding
            css += ["padding-%s:%s" % (side, css_value(padding[side])) for side in SIDES if side in padding]
        if gap is not None:
            spaces["blockGap"] = gap
        if spaces:
            styles["spacing"] = spaces
        typography = {}
        if center:
            typography["textAlign"] = "center"
            classes.append("has-text-align-center")
        if weight:
            typography["fontWeight"] = weight
            css.append("font-weight:" + weight)
        if typography:
            styles["typography"] = typography
        if column_span:
            styles["layout"] = {"columnSpan": column_span}
        if style:
            styles.update(style)
        if "elements" in styles:
            classes.append("has-link-color")
        if styles:
            attributes["style"] = styles
        classes.append(class_name)
        if color:
            attributes["textColor"] = color
            classes += ["has-%s-color" % color, "has-text-color"]
        if background:
            attributes["backgroundColor"] = background
            classes += ["has-%s-background-color" % background, "has-background"]
        if size:
            attributes["fontSize"] = size
            classes.append("has-%s-font-size" % size)
        if layout:
            attributes["layout"] = layout
        self.attributes, self.classes, self.css = attributes, class_names(*classes), ";".join(css)

    def html(self):
        return (' class="%s"' % self.classes if self.classes else "") + (' style="%s"' % self.css if self.css else "")


def paragraph(text, class_name="", raw=False, **options):
    block = BlockStyle("", class_name, **options)
    return "%s\n<p%s>%s</p>\n<!-- /wp:paragraph -->" % (opening("paragraph", block.attributes), block.html(), text if raw else translated(text))


def heading(level, text, class_name="", href=None, raw=False, **options):
    """With an address the text is a link, in the color of the text around it."""
    if href:
        options["style"] = {"elements": {"link": {"color": {"text": "var:preset|color|foreground"}}}}
    block = BlockStyle("wp-block-heading", class_name, **options)
    attributes = {"level": level, **block.attributes} if level != 2 else block.attributes
    words = text if raw else translated(text)
    words = '<a href="%s">%s</a>' % (href, words) if href else words
    return "%s\n<h%d%s>%s</h%d>\n<!-- /wp:heading -->" % (opening("heading", attributes), level, block.html(), words, level)


def group(blocks, class_name="", layout=None, **options):
    block = BlockStyle("wp-block-group", class_name, layout=layout or FLOW, **options)
    return "%s\n<div%s>%s</div>\n<!-- /wp:group -->" % (opening("group", block.attributes), block.html(), "\n\n".join(blocks))


def column(blocks, class_name="", width=None, vertical_align=None, **options):
    block = BlockStyle(class_names("wp-block-column", "is-vertically-aligned-" + vertical_align if vertical_align else ""), class_name, **options)
    attributes = {**({"verticalAlignment": vertical_align} if vertical_align else {}), **({"width": width} if width else {}), **block.attributes}
    block.css = ";".join(rule for rule in (block.css, "flex-basis:" + width if width else "") if rule)
    return "%s\n<div%s>%s</div>\n<!-- /wp:column -->" % (opening("column", attributes), block.html(), "\n\n".join(blocks))


def columns(blocks, class_name="", vertical_align=None, stacked=True, **options):
    if isinstance(options.get("gap"), str):
        options["gap"] = {"top": options["gap"], "left": options["gap"]}
    block = BlockStyle(class_names("wp-block-columns", "are-vertically-aligned-" + vertical_align if vertical_align else "", "" if stacked else "is-not-stacked-on-mobile"), class_name, **options)
    attributes = {**({"verticalAlignment": vertical_align} if vertical_align else {}), **({} if stacked else {"isStackedOnMobile": False}), **block.attributes}
    return "%s\n<div%s>%s</div>\n<!-- /wp:columns -->" % (opening("columns", attributes), block.html(), "\n\n".join(blocks))


def button(text, class_name="", full=False, href="#"):
    attributes = {**({"className": class_name} if class_name else {}), **({"style": {"dimensions": {"width": "100%"}}} if full else {})}
    return '%s\n<div class="%s"><a class="wp-block-button__link wp-element-button" href="%s">%s</a></div>\n<!-- /wp:button -->' % (
        opening("button", attributes), class_names("wp-block-button", class_name), href, translated(text))


def buttons(items, layout=None, class_name=""):
    attributes = {**({"className": class_name} if class_name else {}), **({"layout": layout} if layout else {})}
    return '%s\n<div class="%s">%s</div>\n<!-- /wp:buttons -->' % (opening("buttons", attributes), class_names("wp-block-buttons", class_name), "\n\n".join(items))


def bullet_list(items, class_name="is-style-check", **options):
    block = BlockStyle("wp-block-list", class_name, **options)
    inner = "\n\n".join("<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->" % translated(item) for item in items)
    return "%s\n<ul%s>%s</ul>\n<!-- /wp:list -->" % (opening("list", block.attributes), block.html(), inner)


def table(head, rows, class_name="", row_headers=False):
    def cell(text, is_header):
        return ('<th scope="row">%s</th>' if is_header else "<td>%s</td>") % translated(text)

    attributes = {"className": class_name} if class_name else {}
    head_html = "".join("<th>%s</th>" % translated(text) for text in head)
    body_html = "".join("<tr>%s</tr>" % "".join(cell(text, row_headers and not i) for i, text in enumerate(row)) for row in rows)
    return '%s\n<figure class="%s"><table class="has-fixed-layout"><thead><tr>%s</tr></thead><tbody>%s</tbody></table></figure>\n<!-- /wp:table -->' % (
        opening("table", attributes), class_names("wp-block-table", class_name), head_html, body_html)


def quote(text, cite=None, class_name="is-style-plain", **options):
    block = BlockStyle("wp-block-quote", class_name, **options)
    end = "<cite>%s</cite>" % translated(cite) if cite else ""
    return "%s\n<blockquote%s>%s%s</blockquote>\n<!-- /wp:quote -->" % (opening("quote", block.attributes), block.html(), paragraph(text), end)


def details(summary, text, opened=False):
    attributes = {"showContent": True} if opened else {}
    return '%s\n<details class="wp-block-details"%s><summary>%s</summary>%s</details>\n<!-- /wp:details -->' % (
        opening("details", attributes), " open" if opened else "", translated(summary), paragraph(text))


def icon(name, class_name="is-style-tile", width=None, color=None):
    attributes = {"icon": "core/" + name}
    if class_name:
        attributes["className"] = class_name
    if width:
        attributes["style"] = {"dimensions": {"width": width}}
    if color:
        attributes["textColor"] = color
    return self_closing("icon", attributes)


def separator():
    return '<!-- wp:separator -->\n<hr class="wp-block-separator has-alpha-channel-opacity"/>\n<!-- /wp:separator -->'


def picture_attributes(file, text):
    """The address and the alternative text of a picture in assets/pictures/."""
    return """src="<?php echo esc_url( get_theme_file_uri( 'assets/pictures/%s.avif' ) ); ?>" alt="<?php esc_attr_e( %s, 'base-layr' ); ?>\"""" % (file, php_string(text))


def image(file, text, ratio, class_name="is-style-bordered"):
    attributes = {"aspectRatio": ratio, "scale": "cover", "sizeSlug": "full", "linkDestination": "none", "className": class_name}
    return '%s\n<figure class="%s"><img %s style="aspect-ratio:%s;object-fit:cover"/></figure>\n<!-- /wp:image -->' % (
        opening("image", attributes), class_names("wp-block-image size-full", class_name), picture_attributes(file, text), ratio)


def media_text(file, text, blocks, side="right", class_name=""):
    """A picture and blocks beside each other. The picture comes first in the markup when it is on the left."""
    attributes = {"align": "wide", **({"mediaPosition": "right"} if side == "right" else {}), "mediaType": "image", "verticalAlignment": "center", "className": class_name}
    classes = class_names("wp-block-media-text alignwide", "has-media-on-the-right" if side == "right" else "", "is-stacked-on-mobile is-vertically-aligned-center", class_name)
    parts = ['<div class="wp-block-media-text__content">%s</div>' % "\n\n".join(blocks),
             '<figure class="wp-block-media-text__media"><img %s/></figure>' % picture_attributes(file, text)]
    return '%s\n<div class="%s">%s</div>\n<!-- /wp:media-text -->' % (opening("media-text", attributes), classes, "".join(parts if side == "right" else reversed(parts)))


def logo_gallery(variable, align=None, gap=32, layout="wrap"):
    """The block of Simple Logo Gallery, with a logo for each set of attributes in a PHP array."""
    attributes = {"layout": layout, "gap": gap, "marqueePauseButton": False, **({"align": align} if align else {})}
    return """%s<?php foreach ( $%s as $base_layr_logo ) : ?>

<!-- wp:simple-logo-gallery/logo <?php echo serialize_block_attributes( $base_layr_logo ); ?> /-->
<?php endforeach; ?>
<!-- /wp:simple-logo-gallery/logo-gallery -->""" % (opening("simple-logo-gallery/logo-gallery", attributes), variable)


def logo_array(variable, logos):
    """PHP that sets the variable to the attributes of each logo (file, name, measurements)."""
    items = []
    for file, name, measured in logos:
        values = {"url": "get_theme_file_uri( 'assets/logos/%s.svg' )" % file, "alt": "__( %s, 'base-layr' )" % php_string(name)}
        for key, value in measured.items():
            values[key] = "array( %s )" % ", ".join(map(str, value)) if isinstance(value, list) else str(value)
        width = max(len(key) for key in values) + 2
        lines = "".join("\t\t%s => %s,\n" % (("'%s'" % key).ljust(width), value) for key, value in values.items())
        items.append("\tarray(\n%s\t),\n" % lines)
    return "$%s = array(\n%s);" % (variable, "".join(items))


def if_block_registered(name, then, otherwise):
    return "<?php if ( WP_Block_Type_Registry::get_instance()->is_registered( '%s' ) ) : ?>\n%s<?php else : ?>\n%s<?php endif; ?>" % (name, then, otherwise)


def woocommerce_block(name, blocks, attributes=None, class_name=""):
    return '%s\n<div class="%s">%s</div>\n<!-- /wp:woocommerce/%s -->' % (
        opening("woocommerce/" + name, attributes or {}), class_names("wp-block-woocommerce-" + name, class_name), "\n\n".join(blocks), name)


def php_number(name):
    """A number from the pattern's setup code, in a place where JSON expects a value."""
    return "@@%s@@" % name


def php_json(name):
    """A list or an object from the pattern's setup code, in a place where JSON expects a value."""
    return "@@json:%s@@" % name


def php_text(text):
    """A text that can be translated, in a place where JSON expects a value."""
    return "@@text:%s@@" % text


def with_php_values(markup):
    markup = re.sub(r'"@@text:(.*?)@@"', lambda found: "<?php echo serialize_block_attributes( __( %s, 'base-layr' ) ); ?>" % php_string(found[1]), markup)
    markup = re.sub(r'"@@(\w+)@@"', r"<?php echo (int) $base_layr_\1; ?>", markup)
    return re.sub(r'"@@json:(\w+)@@"', r"<?php echo wp_json_encode( $base_layr_\1 ); ?>", markup)
