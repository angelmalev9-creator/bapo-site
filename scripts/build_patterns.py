#!/usr/bin/env python3
"""Генерира патърните на темата (theme/bapo/patterns/*.php) от scripts/blocks.py."""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *  # noqa
from blocks import _join  # noqa

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, 'theme', 'bapo', 'patterns')
os.makedirs(OUT, exist_ok=True)
PH = '/wp-content/themes/bapo/assets/img/placeholder.svg'

def write(slug, title, desc, cats, content, keywords='', block_types=''):
    head = ['<?php', '/**', f' * Title: {title}', f' * Slug: bapo/{slug}', f' * Description: {desc}', f' * Categories: {cats}']
    if keywords:
        head.append(f' * Keywords: {keywords}')
    if block_types:
        head.append(f' * Block Types: {block_types}')
    head += [' * Viewport Width: 1400', ' *', ' * @package bapo', ' */', '?>']
    with open(os.path.join(OUT, slug + '.php'), 'w', encoding='utf-8') as f:
        f.write('\n'.join(head) + '\n' + content.strip() + '\n')

write('hero-home', 'Хиро: заглавие, текст, бутони и снимка', 'Голяма първа секция за начална или ключова страница.', 'bapo-sections, featured',
    group(columns(
        column(eyebrow('Етикет над заглавието'), heading('Ясно заглавие, което казва с какво помагаме', 1),
               para('Един-два реда, които обясняват за кого е страницата и какво ще намери посетителят тук.', cls='bapo-hero__lead'),
               buttons(button('Основно действие', '/kontakt/'), button('Второ действие', '/za-bapo/', 'outline')),
               width='54%', valign='center'),
        column(image(PH, ''), group(para('<strong>Кратък акцент</strong>Една линия пояснение'), cls='bapo-hero__badge'),
               width='46%', valign='center', cls='bapo-hero__media'),
        valign='center'), tag='section', align='full', cls='bapo-hero'), 'хиро, начало, заглавие')

write('page-hero', 'Заглавна лента на страница', 'Лавандулова лента с етикет, заглавие и въвеждащ текст. Слагайте я най-горе.', 'bapo-sections, header',
    page_hero('Раздел', 'Заглавие на страницата', 'Въвеждащ текст в едно-две изречения.'), 'хедър, заглавие, страница')

write('section-heading', 'Заглавие на секция (центрирано)', 'Етикет, заглавие и кратък текст, центрирани.', 'bapo-sections, text',
    section_head('Етикет', 'Заглавие на секцията', 'Кратко пояснение към секцията.'), 'заглавие')

write('cards-images', 'Три карти със снимки', 'Карти със снимка, заглавие, текст и линк — за аудитории, услуги, раздели.', 'bapo-sections',
    section(section_head('Етикет', 'Заглавие на секцията', 'Кратко пояснение.'),
        columns(*[column(image(PH, ''), heading(f'Заглавие на картата {i}', 3), para('Две-три изречения за съдържанието на картата.'),
                         buttons(button('Научете повече', '/', 'link')), cls='is-style-card') for i in (1, 2, 3)], cls='bapo-cards'),
        bg='lav'), 'карти, услуги, аудитории')

write('cards-icons', 'Карти с икони', 'Три карти с икона, заглавие и текст. Иконата се сменя с друга от /assets/icons.', 'bapo-sections',
    section(columns(*[column(icon(ic), heading(t, 3), para('Кратко описание на предимството или услугата.'), cls='is-style-card')
                      for ic, t in (('heart', 'Подкрепа'), ('users', 'Общност'), ('graduation', 'Обучение'))], cls='bapo-cards bapo-cards--plain')),
    'икони, предимства, услуги')

write('steps', 'Етапи 01 · 02 · 03', 'Текст вляво и номерирани етапи вдясно.', 'bapo-sections',
    section(columns(
        column(eyebrow('Етикет'), heading('Заглавие на секцията'), para('Пояснение към етапите.'), buttons(button('Научете повече', '/', 'link')), width='42%'),
        column(group(*[group(heading(t, 3), para('Едно-две изречения за този етап.'), cls='bapo-step') for t in ('Първи етап', 'Втори етап', 'Трети етап')],
                     cls='bapo-steps', layout='grid'), width='58%'),
        valign='center', cls='bapo-split')), 'стъпки, етапи, процес')

write('split-image-text', 'Снимка и текст', 'Снимка от едната страна, текст и бутон от другата.', 'bapo-sections, media',
    section(columns(column(image(PH, '', cls='is-style-framed'), width='45%'),
                    column(eyebrow('Етикет'), heading('Заглавие'), para('Текст към снимката. Може да е няколко абзаца.'),
                           lst(['Първа точка', 'Втора точка', 'Трета точка'], cls='is-style-checks'),
                           buttons(button('Действие', '/kontakt/')), width='55%'),
                    valign='center', cls='bapo-split')), 'снимка, текст, медия')

write('cta-band', 'Покана (тъмна лента)', 'Тъмна лента с покана за действие — членство, записване, контакт.', 'bapo-sections, call-to-action',
    cta_band('Етикет', 'Покана към посетителя', 'Едно изречение защо да направи следващата стъпка.',
             [button('Основно действие', '/kontakt/', 'light'), button('Второ действие', '/za-bapo/', 'outline')]), 'покана, cta, бутон')

write('faq', 'Въпроси и отговори (акордеон)', 'Списък с въпроси, които се разгъват.', 'bapo-sections',
    section(section_head('Въпроси', 'Често задавани въпроси'),
            group(*[details(f'Въпрос {i}?', para('Отговор на въпроса.')) for i in (1, 2, 3)]), bg='lav'), 'въпроси, faq, акордеон')

write('trainings', 'Обучения (предстоящи и минали)', 'Списъците се подреждат сами според датите в „Обучения“.', 'bapo-sections',
    _join([section(section_head('Записване', 'Предстоящи обучения'), dynamic('bapo/trainings', align='wide', show='upcoming'), bg='lav'),
           section(section_head('Архив', 'Минали обучения'), dynamic('bapo/trainings', align='wide', show='past'))]), 'обучения, курсове')

write('latest-posts', 'Последни публикации', 'Три последни публикации от блога и бутон към всички.', 'bapo-sections',
    section(section_head('Блог и новини', 'Последни публикации'), dynamic('bapo/posts', align='wide', count=3),
            buttons(button('Всички публикации', '/novini/', 'outline'), justify='center')), 'блог, новини, публикации')

write('members', 'Членове / Управителен съвет', 'Мрежа с членовете — в настройките на блока изберете „Всички“ или „Управителен съвет“.', 'bapo-sections',
    section(heading('Членове'), dynamic('bapo/members', align='wide', margin_top='50')), 'членове, екип, управителен съвет')

write('contact', 'Контакти и форма', 'Адрес, имейл и работно време + място за форма.', 'bapo-sections',
    section(columns(
        column(group(icon('map-pin'), heading('Адрес', 3), para('гр. София, ул. Фритьоф Нансен 23'), cls='is-style-card'),
               group(icon('mail'), heading('Имейл', 3), para('<a href="mailto:info@bapo.bg">info@bapo.bg</a>'), cls='is-style-card'),
               group(icon('clock'), heading('Работно време', 3), para('Понеделник – Петък, 08:00–18:00'), cls='is-style-card'),
               width='38%', cls='bapo-contact-cards'),
        column(group(heading('Изпратете запитване', 3), shortcode('[gravityform id="1" title="false" description="false" ajax="true"]'), cls='is-style-card'), width='62%'))),
    'контакт, форма')

write('page-basic', 'Страница: заглавие + текст + покана', 'Начало за нова страница.', 'bapo-pages',
    _join([page_hero('Раздел', 'Заглавие на страницата', 'Въвеждащ текст.'),
           section(group(heading('Подзаглавие'), para('Текст на страницата.'))),
           cta_band('Контакт', 'Имате въпроси?', 'Пишете ни — ще отговорим.', [button('Свържете се с нас', '/kontakt/', 'light')])]),
    'страница, шаблон', block_types='core/post-content')
print('patterns:', sorted(os.listdir(OUT)))
