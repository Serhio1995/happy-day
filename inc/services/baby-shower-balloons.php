<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'schema' => ['name' => 'Baby Shower Balloon Decoration', 'service_type' => 'Baby shower balloon decoration', 'offers' => ['garland', 'backdrop', 'latex', 'foil', 'letters']],
    'title' => 'Baby Shower Balloons & Decor for a Sweet Welcome',    'intro' => [
        'Soft, photo-ready baby shower balloons in Toronto and across the GTA. Happy Day Toronto designs and installs balloon decor for baby showers, gender celebrations and family gatherings, at home, in restaurants or at the venue you booked.',
        'You pick the colours and the theme, and we plan the arch, garland or backdrop around your room.',
    ],
    'hero_button' => 'Plan My Baby Shower Decor',
    'hero_image' => 78,
    'hero_alt' => 'Baby shower balloon decoration in Toronto',
    'page_class' => 'hd-baby',
    'card_asset' => 'assets/images/baby-shower-balloon-decor-toronto.webp',
    'sections' => [
        [
            'title' => 'Baby Shower Balloon Decoration Made for Your Party',
            'image_asset' => 'assets/images/beautiful-baby-shower-balloon-decor.jpg',
            'image_alt' => 'Baby shower balloon decor with a pastel garland and backdrop',
            'paragraphs' => [
                'Most baby showers we decorate fall into a few looks: soft neutrals, pastels, a baby girl or baby boy palette, a gender-neutral mix, or a fuller luxury setup. Some families want something playful instead, with props and brighter colours.',
                'A small shower may need one balloon garland over the dessert table. A larger one can have a backdrop, an arch, flowers, signage and a separate photo spot. We plan the size around the room, where guests will stand, and the photos you want to take.',
                'To build a complete setup, pair the balloons with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', ' . $link('services/balloon-ceiling-decor', 'balloon ceiling decor') . ', or ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . '.',
            ],
        ],
        [
            'title' => 'Baby Shower Balloon Arch',
            'class' => 'service-age-section',
            'image_asset' => 'assets/images/baby-shower-balloon-arch.jpg',
            'image_alt' => 'Baby shower balloon arch over a decorated table',
            'paragraphs' => [
                'An arch is the most requested piece for baby showers because guests see it first and gather under it for photos. It can stand at the entrance, around a backdrop, behind the dessert table, next to the gift area or over the main photo zone.',
                'A small room suits a light, airy arch; a banquet hall can take a fuller one with more balloon sizes. Popular colours are white, cream, beige, blush, pink, blue, sage, gold, silver, lavender, peach and pastel mixes. If you are choosing between shapes, read ' . $link('blog/balloon-arch-vs-balloon-garland', 'balloon arch vs balloon garland') . ', and see ' . $link('blog/how-many-balloons-for-balloon-arch', 'how many balloons an arch needs') . '.',
                'Arches pair well with a welcome sign, a custom backdrop, flowers, a teddy bear or moon and stars theme, or the baby\'s name in ' . $link('services/number-rental', 'light-up marquee letters') . '.',
            ],
            'lead' => 'A baby shower arch can frame:',
            'list' => [
                'The main event entrance',
                'A custom photo backdrop',
                'The dessert table',
                'The gift and welcome area',
                'Baby name signage',
                'A themed feature wall',
            ],
        ],
        [
            'title' => 'Baby Shower Balloon Garlands & Backdrops',
            'class' => 'service-options-section',
            'paragraphs' => [
                'A garland bends to fit almost any spot. It can frame a backdrop, run along the dessert table, wrap around a sign, mark the gift table or soften a photo corner. Garlands also hold up well through a long afternoon; ' . $link('blog/how-long-do-balloon-garlands-arches-last', 'here is how long they last') . '.',
                'If the backdrop is the main piece, see our ' . $link('services/backdrop-rental', 'backdrop rental') . ' page for stands and panels.',
            ],
            'lead' => 'Popular setup options include:',
            'list' => [
                'Baby shower balloon garlands',
                'Entrance and photo-area arches',
                'Baby shower balloon backdrops',
                'Balloon bouquets and table accents',
                'Dessert table balloon decoration',
                'Baby name and welcome signage',
                'Balloon and flower decoration',
                'Soft pastel balloon displays',
                'Neutral baby shower setups',
                'Girl baby shower balloon decor',
            ],
        ],
        [
            'title' => 'Baby Shower Balloon Ideas by Theme',
            'class' => 'service-themes-section',
            'image_asset' => 'assets/images/balloons-for-baby-shower-themes.jpg',
            'image_alt' => 'Themed balloon decoration for a baby shower',
            'paragraphs' => [
                'Some clients want a quiet, elegant look. Others want a cute themed setup with props, signs, animal figures and brighter colours. We can do either.',
                'Themes we are asked for most: teddy bear, baby in bloom, moon and stars, Oh Baby, little princess, little gentleman, safari, jungle and boho neutral. Colour-led showers usually go pink, blue, sage and beige, or white, gold and cream; our guide to ' . $link('blog/pastel-balloon-colour-palettes-baby-showers', 'pastel balloon colour palettes for baby showers') . ' has ready combinations. A hot air balloon shower is another favourite, and our ' . $link('blog/hot-air-balloon-party-decorations', 'hot air balloon party decorations') . ' guide has ideas for it.',
                'Send us inspiration photos, your colours or just the theme name, and we will turn it into a setup that fits your venue.',
            ],
        ],
        [
            'title' => 'Baby Shower Balloon Bouquets & Table Decor',
            'class' => 'service-room-section',
            'paragraphs' => [
                'Bouquets are the lighter option when you do not need a full backdrop or arch. Put them by the gift table, the dessert table, the entrance, the seating area or a photo corner.',
                'They also fill out a bigger setup. A main backdrop with a few bouquets around the room makes the whole space look decorated, so the decor does not stop at one wall.',
                'On the tables we add small balloon arrangements, number or letter balloons, soft flowers and colour-matched pieces around the cake, sweets and favours.',
            ],
        ],
        [
            'title' => 'Baby Shower Balloons for a Girl, Boy or Gender-Neutral Shower',
            'class' => 'service-backdrops-section',
            'image_asset' => 'assets/images/baby-shower-balloons-for-girls-and-boys.jpg',
            'image_alt' => 'Baby shower balloons in girl and boy colour palettes',
            'paragraphs' => [
                'We decorate showers for baby girls and baby boys, and plenty where the parents keep it neutral.',
                'Baby girl showers usually go blush, pink, white, lavender, peach and gold, or another soft pastel mix. These colours suit princess, floral, butterfly, teddy bear, cloud and modern elegant themes.',
                'For baby boy showers, clients often choose blue, white, beige, sage, silver, navy or sky tones, with teddy bears, clouds, stars, moons, jungle animals or a classic blue-and-white look.',
                'Not sure which palette to pick? We will suggest colours that work with your venue, your backdrop and the theme you have in mind.',
            ],
            'lead' => 'Colour and theme ideas:',
            'list' => [
                'Blush, pink and soft pastels',
                'Blue, white and sky tones',
                'Sage, beige and neutral palettes',
                'Princess and floral themes',
                'Teddy bear and cloud themes',
                'Modern gender-neutral decor',
            ],
        ],
        [
            'title' => 'Baby Shower Balloon Decoration Prices',
            'class' => 'service-prices-section',
            'paragraphs' => [
                'Starting prices in CAD. ' . hd_price_terms(),
                hd_price_factors() . ' Planning the whole shower budget? Read ' . $link('blog/how-to-budget-for-balloon-decor', 'how to budget for balloon decor') . '. Send your shower details and we will confirm the exact price before you book.',
            ],
            'price_table' => ['garland', 'backdrop', 'latex', 'foil', 'letters'],
            'combos' => [
                'title' => 'Example Prices',
                'intro' => 'Popular baby shower setups and what they start at.',
                'note' => 'Estimates from our starting prices in CAD, before delivery. Your exact price is confirmed in the quote.',
                'items' => [
                    ['title' => 'Dessert Table Garland', 'for' => 'Home or condo shower', 'items' => [['garland', 1, 'Balloon garland']]],
                    ['title' => 'Garland & Bouquets', 'for' => 'Garland plus helium balloons for the room', 'items' => [['garland', 1, 'Balloon garland'], ['latex', 15, 'Latex helium balloons']]],
                    ['title' => 'Backdrop With a Garland', 'for' => 'Main photo spot', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland']]],
                    ['title' => 'Oh Baby Photo Wall', 'for' => 'Restaurant or banquet hall shower', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland'], ['letters', 4, 'Marquee letters “BABY”']]],
                ],
            ],
        ],
        [
            'title' => 'Baby Shower Balloons in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto decorates baby showers in Toronto and across the Greater Toronto Area: homes, condos, restaurants, banquet halls, party rooms, private venues and outdoor spaces.',
                'Send us your date, location, theme, colours and the setup you have in mind. We will confirm availability and suggest decor that fits the space.',
            ],
        ],
    ],
    'process_title' => 'How Baby Shower Balloon Booking Works',
    'process' => [
        ['Share Your Baby Shower Details', 'Tell us the date, location, theme, colours and venue type, and send any inspiration photos you have.'],
        ['Choose the Setup Style', 'Pick a balloon arch, garland, backdrop, bouquets, table decor, balloons with flowers, or a full shower setup. We can help you decide.'],
        ['We Plan the Design', 'We work out the colours, decor pieces, size, installation details and timing for your space.'],
        ['We Set Up the Decor', 'We arrive before your guests and install everything, so the room is ready for photos when the shower starts.'],
    ],
    'faq' => [
        ['Do you offer baby shower balloons in Toronto?', 'Yes. We decorate baby showers in Toronto and across the GTA: homes, restaurants, banquet halls, condo party rooms, private venues and outdoor spaces. We make balloon arches, garlands, backdrops, bouquets, table decor and full shower setups.'],
        ['How much does baby shower balloon decor cost?', 'A balloon garland starts at $250 and a backdrop at $200, with installation included and delivery priced by distance. A backdrop with a garland starts at $450. Helium latex balloons are $6 each and marquee letters are $100 per letter. The exact price depends on the size of the setup and your venue, and we confirm it before you book.'],
        ['What types of baby shower balloon decor can you create?', 'Arches, garlands, balloon backdrops, bouquets, dessert table decor, entrance displays, photo zones, balloons with flowers and themed setups. Each one is planned around your colours, theme and venue.'],
        ['Can you create a baby shower balloon arch?', 'Yes, it is one of our most requested pieces. An arch can go around a backdrop, over the entrance, behind the dessert table, by the gift area or over a photo zone, in pastels, neutrals, pink, blue, gold, white, sage or your own palette.'],
        ['Do you create baby shower balloon garlands?', 'Yes. Garlands work on dessert tables, backdrops, welcome signs, photo walls and gift areas. Keep it simple, or add flowers, signage, props or themed accents for a fuller look.'],
        ['Can you make balloons for a baby shower girl theme?', 'Yes. Girl themes usually use pink, blush, white, lavender, peach, gold and soft neutrals, with garlands, arches, backdrops, bouquets, floral accents and custom signs.'],
        ['Do you offer gender-neutral baby shower balloons?', 'Yes. Gender-neutral showers look good in beige, cream, white, sage green, gold, yellow, brown, terracotta or pastels. These colours suit boho, teddy bear, baby in bloom, moon and stars and modern setups.'],
        ['Can baby shower balloons be combined with flowers?', 'Yes. Flowers soften the look and work on garlands, arches, backdrops, dessert table displays and photo areas.'],
        ['How far in advance should I book baby shower balloon decor?', 'Book as early as you can, especially for weekends, holidays and larger setups. That leaves time to confirm the theme, colours, backdrop rental, flowers, venue access and installation time.'],
    ],
    'cta_title' => 'Plan Your Baby Shower Balloons',
    'event_type' => 'Baby Shower',
    'cta_text' => [
        'Happy Day Toronto designs baby shower balloons in Toronto and the GTA: arches, garlands, backdrops, bouquets, photo areas, table decor and themed setups.',
        'Tell us your date, location, colours, theme and the setup you have in mind, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Baby Shower Balloon Quote',
];
