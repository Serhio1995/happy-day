<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'seo' => [
        'title' => 'Bar & Bat Mitzvah Balloons Toronto | Centerpieces & Backdrops',
    ],
    'schema' => ['name' => 'Bar & Bat Mitzvah Balloon Decoration', 'service_type' => 'Bar and Bat Mitzvah balloon decoration', 'offers' => ['garland', 'backdrop', 'latex', 'foil', 'numbers', 'letters']],
    'title' => 'Bar & Bat Mitzvah Balloon Decorations for a Milestone to Remember',    'intro' => [
        'Custom Bar and Bat Mitzvah balloon decorations in Toronto and across the GTA. Happy Day Toronto decorates receptions in banquet halls, restaurants, synagogues, community venues and private party spaces.',
        'Centerpieces, table decor, backdrops, arches, garlands and photo areas, all planned around the celebrant, your family\'s plans and the venue.',
    ],
    'hero_button' => 'Plan My Mitzvah Decor',
    'hero_image' => 84,
    'page_class' => 'hd-mitz',
    'card_asset' => 'assets/images/bar-bat-mitzvah-balloon-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Custom Bar & Bat Mitzvah Balloons',
            'image' => 142,
            'paragraphs' => [
                'A Bar or Bat Mitzvah is a family milestone, and the decor should feel like it was made for this celebrant. We decorate formal receptions, lively party rooms, themed events, family dinners, photo areas and venue entrances.',
                'The look can be clean and elegant, loud and party-ready, or fully themed. Most families include the celebrant\'s colours, their name or initials, custom signage, table displays and a backdrop for photos. The number 13 (or 12 for many Bat Mitzvahs) in ' . $link('services/number-rental', 'light-up marquee numbers') . ' is one of the most photographed pieces in the room.',
                'To build a complete setup, pair the balloons with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', ' . $link('services/balloon-ceiling-decor', 'balloon ceiling decor') . ', or ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . '.',
            ],
        ],
        [
            'title' => 'Bar Mitzvah & Bat Mitzvah Decorations for Party Spaces',
            'class' => 'service-age-section',
            'image' => 143,
            'paragraphs' => [
                'Some families want a polished reception. Others go for bold colours, sports, music, gaming, travel, metallics or a photo area guests can walk into. Bar Mitzvah and Bat Mitzvah balloons can share one palette or each have their own when siblings celebrate together.',
                'We plan each setup around the venue layout, where guests walk, where the tables stand, the entertainment schedule, your approved colours and the spots where family and friends will take photos.',
            ],
            'lead' => 'We create Bar and Bat Mitzvah decorations for:',
            'list' => [
                'Banquet hall celebrations',
                'Restaurant events',
                'Synagogue and community halls',
                'Private home celebrations',
                'Condo party rooms',
                'Themed party spaces',
                'Dessert and cake displays',
                'Entrances and welcome areas',
                'Photo zones and backdrops',
                'Dance floor and stage areas',
            ],
        ],
        [
            'title' => 'Bar & Bat Mitzvah Balloon Centerpieces',
            'class' => 'service-options-section',
            'paragraphs' => [
                'Centrepieces carry the design across the whole room, so the decor does not end at one big installation. They add colour and height to guest tables, the dessert display, the welcome table or the lounge, and we keep them low enough or high enough that guests can still see each other across the table.',
                'Each centerpiece follows the event palette and can hold a table number, a small sign, themed details, metallic or foil balloons, or custom accents. For a teen party they can look bright and fun; for a formal dinner, quieter and more polished.',
                'We match them to the backdrop, the entrance garland, the arch or the main feature wall, so the room looks like one design.',
            ],
            'lead' => 'Centerpiece options include:',
            'list' => [
                'Guest table arrangements',
                'Dessert table accents',
                'Welcome table displays',
                'Lounge area balloons',
                'Table numbers and signs',
                'Theme-matched metallic details',
            ],
        ],
        [
            'title' => 'Bar Mitzvah & Bat Mitzvah Table Decorations',
            'class' => 'service-themes-section',
            'image' => 144,
            'paragraphs' => [
                'Balloon details can go on guest tables, dessert displays, gift and sign-in tables, the buffet or the main family table, placed so they do not get in the way of dinner or the servers.',
                'Families usually choose from centerpieces, small table bouquets, dessert-table garlands, colour-matched accents, a name or initials display, decor around the welcome sign, cake-table styling, or smaller arrangements for a restaurant party.',
                'Table decor looks best when it repeats the colours and details of the main backdrop, the entrance piece or the photo zone.',
            ],
        ],
        [
            'title' => 'Bar & Bat Mitzvah Themes and Colours',
            'class' => 'service-room-section',
            'paragraphs' => [
                'We start from the celebrant, not from a fixed style. A setup can include organic garlands, photo backdrops, table decor, centerpieces, arches, shimmer walls, flowers and custom signs.',
                'Colours often come from the invitation, the celebrant\'s interests, the venue or the party theme. Popular Bar Mitzvah themes for boys are navy and gold, sports teams\' colours, gaming, music and travel; Bat Mitzvah themes for girls often go hot pink with neon signs, lilac and silver, or soft neutrals with gold. We also work with vivid mixes, metallics, branded graphics or a palette you bring. For a blue palette, our ' . $link('blog/blue-balloon-decoration-birthday', 'blue balloon decoration ideas') . ' show combinations that work at a party.',
                'We plan Bar Mitzvahs and Bat Mitzvahs the same careful way, and the result follows the celebrant, the family\'s traditions, the venue and the event format.',
            ],
        ],
        [
            'title' => 'Bar & Bat Mitzvah Balloon Arches, Backdrops & Photo Areas',
            'class' => 'service-backdrops-section',
            'image' => 145,
            'paragraphs' => [
                'Guests gather around the photo area all night, so the backdrop is usually the piece families plan first. It is where the family portraits and most of the candid photos happen.',
                'An arch can stand at the entrance, near the stage, around the backdrop or beside the dessert table. Garlands frame signs, walls, tables and photo areas. A backdrop with balloons can carry the colours, a name sign, initials, the age in numbers or themed props. Not sure whether you need an arch or a garland? See ' . $link('blog/balloon-arch-vs-balloon-garland', 'balloon arch vs balloon garland') . '.',
                'See our ' . $link('services/backdrop-rental', 'backdrop rental') . ' page for stands and panels, and the ' . $link('services/balloon-arch-garland', 'balloon arch and garland') . ' page for sizes and styles.',
            ],
            'lead' => 'Feature-area options include:',
            'list' => [
                'Entrance balloon arches',
                'Stage and dessert table decor',
                'Custom photo backdrops',
                'Name and initial signage',
                'Age-number displays',
                'Theme-matched props',
            ],
        ],
        [
            'title' => 'Bar & Bat Mitzvah Balloon Decoration Prices',
            'class' => 'service-prices-section',
            'paragraphs' => [
                'Starting prices in CAD. ' . hd_price_terms(),
                hd_price_factors() . ' Planning on a budget? Read ' . $link('blog/how-to-budget-for-balloon-decor', 'how to budget for balloon decor') . '. Send your venue and guest count and we will confirm the exact price before you book.',
            ],
            'price_table' => ['garland', 'backdrop', 'latex', 'foil', 'numbers', 'letters'],
            'combos' => [
                'title' => 'Example Prices',
                'intro' => 'Popular Bar and Bat Mitzvah setups and what they start at.',
                'note' => 'Estimates from our starting prices in CAD, before delivery. Your exact price is confirmed in the quote.',
                'items' => [
                    ['title' => 'Table Centerpieces', 'for' => 'Helium balloons for about 10 guest tables', 'items' => [['latex', 50, 'Latex helium balloons']]],
                    ['title' => '13 With a Garland', 'for' => 'The age in lights with a balloon garland', 'items' => [['garland', 1, 'Balloon garland'], ['numbers', 2, '4-ft marquee numbers']]],
                    ['title' => 'Photo Backdrop With the Age', 'for' => 'Main photo spot at the reception', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland'], ['numbers', 2, '4-ft marquee numbers']]],
                    ['title' => 'Full Reception', 'for' => 'Backdrop, the age in lights and table centerpieces', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland'], ['numbers', 2, '4-ft marquee numbers'], ['latex', 50, 'Latex helium balloons']]],
                ],
            ],
        ],
        [
            'title' => 'Bar & Bat Mitzvah Balloon Decorations in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto decorates Bar and Bat Mitzvahs in Toronto and across the Greater Toronto Area: banquet halls, restaurants, homes, condo party rooms, synagogues, community spaces and event venues.',
                'Send us the date, venue, theme, colours, the areas you want decorated and your ideas. We will suggest decor that fits the room and the event schedule.',
            ],
        ],
    ],
    'process_title' => 'How Bar & Bat Mitzvah Balloon Booking Works',
    'process' => [
        ['Share Your Celebration Details', 'Tell us the date, location, venue type, theme, colours and how many guest tables you have, and send any inspiration photos.'],
        ['Choose the Decor Style', 'Pick centerpieces, table decor, a backdrop, an arch, a garland, an entrance display or a full coordinated setup. We can help you decide.'],
        ['We Plan the Design', 'We work out the colours, table details, backdrop layout, installation plan and timing around your venue and schedule.'],
        ['We Set Up the Decor', 'We install everything before guests arrive, so the room is ready for photos when the party starts.'],
    ],
    'faq' => [],
    'cta_title' => 'Plan Your Bar or Bat Mitzvah Balloon Decorations',
    'event_type' => 'Bar / Bat Mitzvah',
    'cta_text' => [
        'Happy Day Toronto designs Bar and Bat Mitzvah balloon decorations in Toronto and the GTA: centerpieces, table decor, backdrops, arches, garlands, photo areas and themed party spaces.',
        'Tell us your date, venue, colours, theme and the decor you have in mind, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get a Mitzvah Balloon Decor Quote',
];
