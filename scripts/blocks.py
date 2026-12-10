"""
Малка библиотека за генериране на валиден Gutenberg блоков код (формат = save() на ядрото).
Ползва се от scripts/build_content.py за страниците в миграцията и патърните на темата.
"""
import json
import html as _html

UP = '/wp-content/uploads/'
ICONS = '/wp-content/themes/bapo/assets/icons/'


def _attrs(a):
    a = {k: v for k, v in (a or {}).items() if v not in (None, '', [], {})}
    return (' ' + json.dumps(a, ensure_ascii=False, separators=(',', ':'))) if a else ''


def _cls(*names):
    return ' '.join(n for n in names if n)


def _join(parts):
    return '\n\n'.join(p.strip() for p in parts if p and p.strip())


def esc(t):
    return _html.escape(t, quote=False)


def spacing_style(pad=None, margin_top=None):
    """pad: (top, bottom) като slug-ове от theme.json (напр. '80')."""
    style, attr = [], {}
    if pad:
        t, b = pad
        attr.setdefault('spacing', {})['padding'] = {'top': f'var:preset|spacing|{t}', 'bottom': f'var:preset|spacing|{b}'}
        style.append(f'padding-top:var(--wp--preset--spacing--{t});padding-bottom:var(--wp--preset--spacing--{b})')
    if margin_top:
        attr.setdefault('spacing', {})['margin'] = {'top': f'var:preset|spacing|{margin_top}'}
        style.insert(0, f'margin-top:var(--wp--preset--spacing--{margin_top})')
    return attr, ';'.join(style)


# ---------------------------------------------------------------- контейнери

def group(*inner, tag='div', align=None, cls=None, bg=None, layout='constrained', content_size=None,
          pad=None, margin_top=None, justify=None, orientation=None, wrap=None):
    a = {}
    if tag != 'div':
        a['tagName'] = tag
    if align:
        a['align'] = align
    if cls:
        a['className'] = cls
    s_attr, s_css = spacing_style(pad, margin_top)
    if s_attr:
        a['style'] = s_attr
    if bg:
        a['backgroundColor'] = bg
    lay = {'type': layout}
    if content_size:
        lay['contentSize'] = content_size
    if justify:
        lay['justifyContent'] = justify
    if orientation:
        lay['orientation'] = orientation
    if wrap:
        lay['flexWrap'] = wrap
    a['layout'] = lay
    classes = _cls('wp-block-group', f'align{align}' if align else '', cls,
                   f'has-{bg}-background-color has-background' if bg else '')
    style = f' style="{s_css}"' if s_css else ''
    return f'<!-- wp:group{_attrs(a)} -->\n<{tag} class="{classes}"{style}>{_join(inner)}</{tag}>\n<!-- /wp:group -->'


def section(*inner, cls='bapo-section-block', bg=None, tag='section', align='full'):
    return group(*inner, tag=tag, align=align, cls=cls, bg=bg)


def columns(*cols, align='wide', cls=None, valign=None):
    a = {}
    if valign:
        a['verticalAlignment'] = valign
    if align:
        a['align'] = align
    if cls:
        a['className'] = cls
    classes = _cls('wp-block-columns', f'are-vertically-aligned-{valign}' if valign else '', f'align{align}' if align else '', cls)
    return f'<!-- wp:columns{_attrs(a)} -->\n<div class="{classes}">{_join(cols)}</div>\n<!-- /wp:columns -->'


def column(*inner, width=None, cls=None, valign=None):
    a = {}
    if valign:
        a['verticalAlignment'] = valign
    if width:
        a['width'] = width
    if cls:
        a['className'] = cls
    classes = _cls('wp-block-column', f'is-vertically-aligned-{valign}' if valign else '', cls)
    style = f' style="flex-basis:{width}"' if width else ''
    return f'<!-- wp:column{_attrs(a)} -->\n<div class="{classes}"{style}>{_join(inner)}</div>\n<!-- /wp:column -->'


# ---------------------------------------------------------------- текст

def heading(text, level=2, align=None, cls=None):
    a = {}
    if align:
        a['textAlign'] = align
    if level != 2:
        a['level'] = level
    if cls:
        a['className'] = cls
    classes = _cls('wp-block-heading', f'has-text-align-{align}' if align else '', cls)
    return f'<!-- wp:heading{_attrs(a)} -->\n<h{level} class="{classes}">{text}</h{level}>\n<!-- /wp:heading -->'


def para(text, cls=None, align=None):
    a = {}
    if align:
        a['align'] = align
    if cls:
        a['className'] = cls
    classes = _cls(f'has-text-align-{align}' if align else '', cls)
    c = f' class="{classes}"' if classes else ''
    return f'<!-- wp:paragraph{_attrs(a)} -->\n<p{c}>{text}</p>\n<!-- /wp:paragraph -->'


def eyebrow(text, align=None):
    return para(esc(text), cls='is-style-eyebrow', align=align)


def lst(items, ordered=False, cls=None):
    a = {}
    if ordered:
        a['ordered'] = True
    if cls:
        a['className'] = cls
    tag = 'ol' if ordered else 'ul'
    lis = ''.join(f'<!-- wp:list-item -->\n<li>{it}</li>\n<!-- /wp:list-item -->' for it in items)
    return f'<!-- wp:list{_attrs(a)} -->\n<{tag} class="{_cls("wp-block-list", cls)}">{lis}</{tag}>\n<!-- /wp:list -->'


def button(text, href, style=None):
    a = {'className': f'is-style-{style}'} if style else {}
    cls = _cls('wp-block-button', f'is-style-{style}' if style else '')
    return (f'<!-- wp:button{_attrs(a)} -->\n<div class="{cls}"><a class="wp-block-button__link wp-element-button" '
            f'href="{href}">{esc(text)}</a></div>\n<!-- /wp:button -->')


def buttons(*btns, justify=None, cls=None):
    a = {}
    if cls:
        a['className'] = cls
    if justify:
        a['layout'] = {'type': 'flex', 'justifyContent': justify}
    return f'<!-- wp:buttons{_attrs(a)} -->\n<div class="{_cls("wp-block-buttons", cls)}">{"".join(btns)}</div>\n<!-- /wp:buttons -->'


def image(src, alt='', cls=None, size='large', width=None, height=None):
    a = {}
    if width:
        a['width'] = f'{width}px'
    if height:
        a['height'] = f'{height}px'
    a['sizeSlug'] = size
    a['linkDestination'] = 'none'
    if cls:
        a['className'] = cls
    dims = ''
    style = []
    if width:
        style.append(f'width:{width}px')
    if height:
        style.append(f'height:{height}px')
    if style:
        dims = f' style="{";".join(style)}"'
    classes = _cls('wp-block-image', f'size-{size}', 'is-resized' if width else '', cls)
    return (f'<!-- wp:image{_attrs(a)} -->\n<figure class="{classes}"><img src="{src}" alt="{_html.escape(alt)}"{dims}/></figure>\n'
            f'<!-- /wp:image -->')


def icon(name):
    return image(ICONS + name + '.svg', '', cls='bapo-icon-img', size='full')


def details(summary, *inner, cls=None):
    a = {'className': cls} if cls else {}
    return (f'<!-- wp:details{_attrs(a)} -->\n<details class="{_cls("wp-block-details", cls)}"><summary>{esc(summary)}</summary>'
            f'{_join(inner)}</details>\n<!-- /wp:details -->')


def separator():
    return '<!-- wp:separator -->\n<hr class="wp-block-separator has-alpha-channel-opacity"/>\n<!-- /wp:separator -->'


def shortcode(sc):
    return f'<!-- wp:shortcode -->\n{sc}\n<!-- /wp:shortcode -->'


def html_block(h):
    return f'<!-- wp:html -->\n{h}\n<!-- /wp:html -->'


def dynamic(name, align=None, margin_top=None, **attrs):
    a = dict(attrs)
    if align:
        a['align'] = align
    if margin_top:
        a['style'] = {'spacing': {'margin': {'top': f'var:preset|spacing|{margin_top}'}}}
    return f'<!-- wp:{name}{_attrs(a)} /-->'


# ---------------------------------------------------------------- съставни секции

def page_hero(eyebrow_text, title, lead=None, center=False):
    al = 'center' if center else None
    parts = [eyebrow(eyebrow_text, align=al), heading(esc(title), 1, align=al)]
    if lead:
        parts.append(para(lead, align=al))
    return group(*parts, tag='section', align='full', cls='bapo-page-hero' + (' has-text-align-center' if center else ''))


def section_head(eyebrow_text, title, lead=None, center=True):
    al = 'center' if center else None
    parts = [eyebrow(eyebrow_text, align=al), heading(esc(title), 2, align=al)]
    if lead:
        parts.append(para(lead, align=al))
    return group(*parts, cls='bapo-heading-center' if center else None)


def cta_band(eyebrow_text, title, text, btns):
    return section(
        group(
            eyebrow(eyebrow_text),
            heading(esc(title)),
            para(text),
            buttons(*btns),
            align='wide', cls='bapo-cta-band', bg='plum-900', layout='default',
        ),
        cls='bapo-section-block bapo-cta-wrap',
    )
