<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'schema' => ['name' => 'Bridal Shower Balloon Decoration', 'service_type' => 'Bridal shower balloon decoration', 'offers' => ['garland', 'backdrop', 'latex', 'foil', 'letters']],
    'title' => 'Bridal Shower Balloons & Bride-to-Be Decor',    'intro' => [
        'Bridal shower balloons in Toronto and across the GTA, designed and installed before the guests arrive. Happy Day Toronto decorates bridal showers, bride-to-be parties and bachelorettes at home, at a restaurant brunch, in banquet halls and private venues.',
        'Garlands, arches with flowers, backdrops and bouquets, in the colours you picked for the shower.',
    ],
    'hero_button' => 'Plan My Bridal Shower Decor',
    'hero_image' => 85,
    'page_class' => 'hd-bride',
    'card_asset' => 'assets/images/bridal-shower-balloon-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Bridal Shower Balloon Decor for Home, Brunch or Hall',
            'image' => 118,
            'paragraphs' => [
                'Hosts usually come to us with one of a few looks in mind: soft and romantic, modern neutral, a luxury display, garden florals, or a playful bride-to-be party with hearts and foil lips. A restaurant brunch needs something compact that goes up quickly; a hall can take an arch and a full photo wall.',
                'The smallest setup is a garland around the welcome sign or the dessert table. A bigger one adds a backdrop, an arch, a balloon wall, flowers, a custom sign and a photo area. We plan it around the room, where guests will stand and the photos you want.',
                'For a fuller setup, pair the balloons with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . ', or ' . $link('services/wedding-balloons', 'wedding balloon decor') . '.',
            ],
        ],
        [
            'title' => 'Bridal Shower Balloon Arch',
            'class' => 'service-age-section',
            'image' => 119,
            'paragraphs' => [
                'An arch is where the bride and her friends will take most of the photos. It can go over the entrance, behind the dessert table, by the gift area or around the main photo spot. For more shapes, see our ' . $link('blog/bridal-shower-balloon-arch-ideas', 'bridal shower balloon arch ideas') . '.',
                'An arch can be light and minimal or full and dramatic, depending on the venue. Popular colours are white, blush, nude, champagne, gold, silver, sage, pink, lavender, ivory and pearl tones. Organic arches in soft yellow and white work well outdoors on a deck or in a garden.',
                'Arches with flowers are the most requested version; they also pair well with a welcome sign, a bride-to-be sign, a shimmer wall, a round backdrop or the dessert table. To size one for your space, see ' . $link('blog/how-many-balloons-for-balloon-arch', 'how many balloons an arch needs') . '.',
            ],
            'lead' => 'A bridal shower arch can frame:',
            'list' => [
                'The event entrance',
                'A bride-to-be backdrop',
                'The dessert table',
                'The gift area',
                'A welcome sign',
                'The main photo zone',
            ],
        ],
        [
            'title' => 'Bridal Shower Balloon Garland & Backdrop',
            'class' => 'service-options-section',
            'paragraphs' => [
                'A garland fits almost anywhere: around a backdrop, along the welcome sign, across the dessert table, over the bride\'s chair, or as a soft photo corner. Mixing chrome gold with pink and burgundy on a wooden backdrop is one look that photographs well.',
                'For stands and panels, see our ' . $link('services/backdrop-rental', 'backdrop rental') . ' page. "MRS" or the bride\'s initials in ' . $link('services/number-rental', 'light-up marquee letters') . ' turn a garland into the main photo spot.',
            ],
            'lead' => 'Popular options include:',
            'list' => [
                'Bridal shower balloon garlands',
                'Bridal shower balloon arches',
                'Bridal shower balloon backdrops',
                'Backdrop and balloon combinations',
                'Balloon walls for photos',
                'Balloon bouquets and table accents',
                'Bridal shower centerpieces',
                'Balloon and flower decoration',
                'Bride-to-be balloon decoration',
                'Welcome signs with balloons',
            ],
        ],
        [
            'title' => 'Bride-to-Be & Bachelorette Balloons',
            'class' => 'service-themes-section',
            'image' => 120,
            'paragraphs' => [
                'Bride-to-be decor gives the group a place for photos, gifts, cake and toasts. It can be a bride-to-be sign with a garland, a backdrop, helium bouquets, flowers and colour-matched pieces.',
                'For a classic shower we keep it soft. For a bachelorette it can go louder: bouquets of red foil hearts, stars and lips, gold crowns on balloon columns at the door, metallic finishes and a bright photo area for the whole group. Bride balloons can carry her name, initials or the wedding date.',
                'We build each setup for this bride, this venue and this party, so it does not look copied from a catalogue.',
            ],
        ],
        [
            'title' => 'Bridal Shower Balloon Centerpieces, Bouquets & Table Decor',
            'class' => 'service-room-section',
            'paragraphs' => [
                'Not every shower needs a big installation. Centerpieces and helium bouquets on tables, at the entrance, by the gifts or at the dessert table make the room look decorated without taking floor space.',
                'Bouquets can stand on their own or go with a main backdrop or garland. On the tables we add small balloon arrangements, flowers, mini signs, ribbons and metallic accents in your colours.',
                'This is usually the best choice for small rooms, restaurant brunches, condo party rooms and showers at home.',
            ],
        ],
        [
            'title' => 'Bridal Shower Balloon Ideas by Theme',
            'class' => 'service-backdrops-section',
            'image' => 121,
            'paragraphs' => [
                'Some hosts want clean and elegant; others want fun, bright, floral, romantic or modern. A "Queen for a day" shower with gold crowns and purple is as easy to build as a white and champagne brunch. For more inspiration, browse our ' . $link('blog/wedding-balloon-decoration-ideas', 'wedding balloon decoration ideas') . '.',
                'Send us inspiration photos, colours or just the theme name, and we will turn it into a setup that fits your venue.',
            ],
            'lead' => 'Popular bridal shower themes include:',
            'list' => [
                'She Said Yes',
                'Bride-to-Be',
                'Miss to Mrs.',
                'Champagne brunch',
                'Garden and floral shower',
                'Pink and gold',
                'White and champagne',
                'Boho neutral',
                'Pearls and bows',
                'Romantic blush and ivory',
            ],
        ],
        [
            'title' => 'Bridal Shower Balloon Decor Prices',
            'class' => 'service-prices-section',
            'paragraphs' => [
                'Starting prices in CAD. ' . hd_price_terms(),
                hd_price_factors() . ' Flowers are added to the quote by type and amount. For planning, read ' . $link('blog/how-to-budget-for-balloon-decor', 'how to budget for balloon decor') . '.',
            ],
            'price_table' => ['garland', 'backdrop', 'latex', 'foil', 'letters'],
            'combos' => [
                'title' => 'Example Prices',
                'intro' => 'Popular bridal shower setups and what they start at.',
                'note' => 'Estimates from our starting prices in CAD, before delivery and flowers. Your exact price is confirmed in the quote.',
                'items' => [
                    ['title' => 'Welcome Sign Garland', 'for' => 'Home shower or restaurant brunch', 'items' => [['garland', 1, 'Balloon garland']]],
                    ['title' => 'Bachelorette Bouquets', 'for' => 'Foil hearts and stars plus helium balloons', 'items' => [['foil', 10, 'Foil hearts, stars or lips'], ['latex', 20, 'Latex helium balloons']]],
                    ['title' => 'Backdrop With a Garland', 'for' => 'Main photo spot', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland']]],
                    ['title' => 'Miss to Mrs Photo Wall', 'for' => 'Backdrop, garland and MRS in lights', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland'], ['letters', 3, 'Marquee letters “MRS”']]],
                ],
            ],
        ],
        [
            'title' => 'Bridal Shower Balloons in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto decorates bridal showers in Toronto and across the Greater Toronto Area: homes, condos, restaurants, banquet halls, party rooms, private venues, community spaces and backyards.',
                'Send us your date, location, colours, theme and inspiration photos, and we will suggest a setup that fits. Planning the engagement party too? See our ' . $link('services/engagement-balloons', 'engagement balloon decor') . '.',
            ],
        ],
    ],
    'process_title' => 'How Bridal Shower Balloon Booking Works',
    'process' => [
        ['Share Your Bridal Shower Details', 'Tell us the date, location, theme, colours and venue, and send any inspiration photos.'],
        ['Choose the Setup Style', 'Pick an arch, a garland, a backdrop, bouquets, table decor, balloons with flowers or a full shower setup. We can help you decide.'],
        ['We Plan the Design', 'We work out the colours, decor pieces, size, installation details and timing for your space.'],
        ['We Set Up the Decor', 'We install everything before the guests and the bride arrive, so the room is ready for photos.'],
    ],
    'faq' => [
        ['Do you offer bridal shower balloons in Toronto?', 'Yes. Happy Day Toronto offers bridal shower balloons in Toronto and across the GTA for home celebrations, restaurants, banquet halls, condo party rooms, private venues, and outdoor events. We can create balloon arches, garlands, backdrops, balloon bouquets, centerpieces, table decor, and full bridal shower setups.'],
        ['What types of bridal shower balloon decor can you create?', 'We create bridal shower balloon arches, balloon garlands, balloon backdrops, bridal shower balloon walls, balloon bouquets, centerpieces, dessert table decor, welcome sign decor, photo zones, balloon and flower decoration, and bride-to-be balloon setups. Each design can be customized around your colours, venue, and theme.'],
        ['Can you create a bridal shower balloon arch?', 'Yes. A bridal shower balloon arch is one of the most requested options. It can be used around a backdrop, entrance, dessert table, gift area, welcome sign, or photo zone. Balloon arches can be designed in blush, white, champagne, gold, silver, nude, pink, lavender, sage, or any custom colour palette.'],
        ['Do you create bridal shower balloon garlands?', 'Yes. Bridal shower balloon garlands are a beautiful option for dessert tables, backdrops, welcome signs, bride-to-be chairs, photo walls, and gift areas. A garland can be simple and elegant or fuller with flowers, signage, props, and themed accents.'],
        ['Can you create a bridal shower backdrop with balloons?', 'Yes. A bridal shower backdrop with balloons is a great choice for photos and main event styling. We can combine a backdrop with balloon garlands, balloon bouquets, floral accents, custom text, bride-to-be signage, and decor details that match the event theme.'],
        ['Do you offer bride-to-be balloons decoration?', 'Yes. We create bride-to-be balloons decoration for bridal showers, pre-wedding celebrations, and bride-focused parties. These setups can include a bride-to-be sign, balloon garland, backdrop, heart balloons, floral accents, metallic balloons, and photo-ready decor.'],
        ['Can bridal shower balloons be combined with flowers?', 'Yes. Bridal shower balloons can be combined with flowers for a softer and more elegant look. Floral accents work well on balloon garlands, arches, backdrops, table displays, balloon walls, and photo areas.'],
        ['Do you offer bridal shower balloons near me?', 'Happy Day Toronto serves Toronto and many areas across the Greater Toronto Area. If you are looking for bridal shower balloons near me, send us your event location and date, and we will confirm availability for your celebration.'],
        ['How far in advance should I book bridal shower balloon decor?', 'It is best to book as early as possible, especially for weekends, holidays, and larger bridal shower setups. Early booking gives more time to confirm the theme, colours, backdrop rental, floral details, venue access, and installation timing.'],
    ],
    'cta_title' => 'Plan Your Bridal Shower Balloons',
    'event_type' => 'Bridal Shower',
    'cta_text' => [
        'Happy Day Toronto designs bridal shower balloons in Toronto and the GTA: arches, garlands, backdrops, bouquets, centerpieces, table decor and bride-to-be photo areas.',
        'Tell us your date, location, colours, theme and the setup you have in mind, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Bridal Shower Balloon Quote',
];
