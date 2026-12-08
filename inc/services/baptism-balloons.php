<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'schema' => ['name' => 'Baptism Balloon Decoration', 'service_type' => 'Baptism and christening balloon decoration', 'offers' => ['garland', 'backdrop', 'latex', 'foil']],
    'title' => 'Baptism & Christening Balloon Decor for a Family Moment',    'intro' => [
        'Soft, photo-ready baptism balloon decor in Toronto and across the GTA. Happy Day Toronto designs and installs balloons for baptisms, christenings and first communions, in church halls, restaurants, banquet halls and family homes.',
        'We build the garland, backdrop or table decor around your colours, the venue and your family\'s traditions.',
    ],
    'hero_button' => 'Plan My Baptism Decor',
    'hero_image' => 83,
    'page_class' => 'hd-bapt',
    'card_asset' => 'assets/images/baptism-balloon-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Baptism Balloon Decoration for the Family Celebration',
            'image' => 122,
            'paragraphs' => [
                'A baptism is a milestone for the child and the whole family, and most parents ask us for decor that looks calm and respectful rather than loud. A setup can be as simple as one soft garland, or include a backdrop, floral accents, signage, a cross, table decor and a separate photo area.',
                'We decorate homes, churches, restaurants, banquet halls, condo party rooms, community spaces and private venues. Classic palettes are white, ivory and gold, with silver, blush, blue, beige, sage or pastels as accents.',
                'To build a complete setup, pair the balloons with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', or ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . '.',
            ],
        ],
        [
            'title' => 'Christening Balloon Decorations',
            'class' => 'service-age-section',
            'image' => 123,
            'paragraphs' => [
                'Christening decor usually stays in soft colours with a few elegant details. We place it on the main family table, the dessert or cake table, the entrance, the backdrop or the photo zone. Helium bouquets tied to the guest tables are a simple way to fill a hall without a large installation.',
                'If you have a theme, a colour palette or an inspiration photo, send it to us and we will turn it into a clean balloon setup.',
            ],
            'lead' => 'Popular christening decor options include:',
            'list' => [
                'Backdrop balloon garlands',
                'Entrance and photo-area arches',
                'Soft floral accents',
                'Christening party table decor',
                'Helium balloon bouquets and centerpieces',
                'Balloon angel figures',
                'Cross-themed balloon backdrops',
                'White, gold and neutral palettes',
                'Cake table balloon decoration',
                'Family photo areas',
                'Banquet hall baptism decor',
            ],
        ],
        [
            'title' => 'Baptism Balloon Backdrops, Garlands & Arches',
            'class' => 'service-options-section',
            'paragraphs' => [
                'Families gather in front of the backdrop for photos, so it is usually the piece to plan first. It can stand behind the dessert table, near the entrance, beside the main table or in its own photo corner.',
                'A garland softens the backdrop and adds colour without making it look busy. An arch can frame an entrance, a stage or the photo zone. For a more delicate look, we combine balloons with flowers, fabric, signage or religious details. Not sure which to choose? Compare a ' . $link('blog/balloon-arch-vs-balloon-garland', 'balloon arch vs a balloon garland') . '.',
                'See our ' . $link('services/backdrop-rental', 'backdrop rental') . ' page for stands and panels, and the ' . $link('services/balloon-arch-garland', 'balloon arch and garland') . ' page for sizes and styles.',
            ],
            'lead' => 'Backdrop and feature-area options:',
            'list' => [
                'Dessert table backdrops',
                'Family photo zones',
                'Entrance balloon arches',
                'Stage-area garlands',
                'Fabric and balloon combinations',
                'Floral and religious details',
            ],
        ],
        [
            'title' => 'First Communion Balloon Decorations',
            'class' => 'service-themes-section',
            'image' => 124,
            'paragraphs' => [
                'We also decorate first communion and first holy communion celebrations in Toronto and the GTA. These parties look best in soft colours with one clean backdrop for photos.',
                'A communion setup can include a garland, an arch, a backdrop, cake table decor, a cross, flowers, custom signage and table styling. Keep it minimal for a small family lunch, or add more pieces for a hall with a bigger guest list.',
                'We plan baptism, christening and first communion decor the same way: start from what the day means to your family, then match the colours and the size to the room.',
            ],
        ],
        [
            'title' => 'Baptism Balloon Decor for Church Halls, Restaurants & Homes',
            'class' => 'service-room-section',
            'paragraphs' => [
                'The setup has to fit the room. In a restaurant or banquet hall, a backdrop with a garland usually becomes the main family photo spot. At home, a smaller garland or a decorated table is often enough. In a church or community hall, a few simple balloon pieces mark the celebration space after the ceremony.',
                'We decorate homes and condo party rooms, restaurants and private dining rooms, banquet halls, church halls and community spaces, from the dessert and cake tables to entrances, welcome areas and family photo zones.',
                'The balloons should make the day feel special while the ceremony stays at the centre of it.',
            ],
        ],
        [
            'title' => 'Baptism Balloon Colours for Boys & Girls',
            'class' => 'service-backdrops-section',
            'image' => 125,
            'paragraphs' => [
                'For a baby boy\'s baptism, families most often choose white with baby blue, sage or silver. For a girl, white with blush, light pink, lilac or gold. Ivory, cream and gold work for either. We match the balloons to the venue, your family\'s preferences, religious details, flowers, signage and the dessert table. Our ' . $link('blog/pastel-balloon-colour-palettes-baby-showers', 'pastel balloon colour palettes') . ' guide has combinations that suit baptisms too.',
                'Keep it to one focal area, or carry the same colours through a larger family celebration.',
            ],
            'lead' => 'Popular design details include:',
            'list' => [
                'White, ivory and cream balloons',
                'Gold and silver accents',
                'Blush and light pink palettes',
                'Baby blue and sage tones',
                'Cross details and custom signage',
                'Flowers and soft fabric accents',
                'Cake table styling',
                'Coordinated photo-area decor',
            ],
        ],
        [
            'title' => 'Baptism Balloon Decoration Prices',
            'class' => 'service-prices-section',
            'paragraphs' => [
                'Starting prices in CAD. ' . hd_price_terms(),
                hd_price_factors() . ' For a full party budget, read ' . $link('blog/how-to-budget-for-balloon-decor', 'how to budget for balloon decor') . '. Send your event details and we will confirm the exact price before you book.',
            ],
            'price_table' => ['garland', 'backdrop', 'latex', 'foil'],
            'combos' => [
                'title' => 'Example Prices',
                'intro' => 'Popular baptism and christening setups and what they start at.',
                'note' => 'Estimates from our starting prices in CAD, before delivery. Your exact price is confirmed in the quote.',
                'items' => [
                    ['title' => 'Cake Table Garland', 'for' => 'Family lunch at home', 'items' => [['garland', 1, 'Balloon garland']]],
                    ['title' => 'Garland & Table Bouquets', 'for' => 'Garland plus helium balloons for guest tables', 'items' => [['garland', 1, 'Balloon garland'], ['latex', 20, 'Latex helium balloons']]],
                    ['title' => 'Cross Backdrop With a Garland', 'for' => 'Main family photo spot', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland']]],
                    ['title' => 'Banquet Hall Setup', 'for' => 'Backdrop, garland and table bouquets', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland'], ['latex', 30, 'Latex helium balloons']]],
                ],
            ],
        ],
        [
            'title' => 'Baptism Balloon Decor in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto decorates baptisms, christenings and first communions in Toronto and across the Greater Toronto Area: homes, restaurants, banquet halls, church halls, community spaces and private venues.',
                'Send us your date, location, colours and setup ideas, and we will help you choose the right balloon decor for the celebration.',
            ],
        ],
    ],
    'process_title' => 'How Baptism Balloon Booking Works',
    'process' => [
        ['Share Your Event Details', 'Tell us the date, location, venue type, colours and style, and send any inspiration photos you have.'],
        ['Choose the Setup Style', 'Pick a garland, backdrop, arch, cake table setup, balloons with flowers, or a full baptism setup. We can help you decide.'],
        ['We Plan the Design', 'We work out the colours, decor pieces, size, installation details and timing for your space.'],
        ['We Set Up the Decor', 'We arrive before your guests and install everything, so the room is ready for family photos when you come back from the ceremony.'],
    ],
    'faq' => [
        ['Do you offer baptism balloon decor in Toronto?', 'Yes. We decorate baptisms in Toronto and across the GTA: homes, restaurants, banquet halls, church halls, community spaces and private venues. We make garlands, arches, backdrops, cake table decor, photo areas and balloons with flowers.'],
        ['How much does baptism balloon decor cost?', 'A balloon garland starts at $250 and a backdrop at $200, with installation included and delivery priced by distance. A backdrop with a garland starts at $450. Helium latex balloons for table bouquets are $6 each. The exact price depends on the size of the setup and your venue, and we confirm it before you book.'],
        ['What types of baptism balloon decorations can you create?', 'Garlands, arches, baptism backdrops, cross-themed decor, table bouquets, balloon angel figures, floral accents and colour-matched setups for dessert tables, photo areas, entrances, cake tables and event halls.'],
        ['Do you create balloon christening decorations?', 'Yes, for the family celebration after the ceremony. A christening setup can include a soft garland, a backdrop, an entrance arch, cake table decor, flowers, signage and a photo area for guests.'],
        ['Can you decorate a christening party at a restaurant or hall?', 'Yes. We set up in restaurants, homes, banquet halls, church halls and private venues. Keep it simple with a garland, or add a backdrop, flowers, signage and table decor.'],
        ['Do you offer first communion balloon decorations?', 'Yes. We decorate first communion and first holy communion celebrations in Toronto and the GTA, including backdrops, cake tables, family photo areas and entrances.'],
        ['What colours work best for baptism balloon decor?', 'White, ivory, cream, beige, gold, silver, blush, light pink, baby blue, sage and soft neutrals. Boys\' baptisms often use white with blue or sage; girls\' use white with blush, pink or gold. We match the palette to the venue, flowers and dessert table.'],
        ['Can baptism balloons be combined with flowers?', 'Yes. Flowers soften the look and work on garlands, arches, backdrops, table displays and photo areas.'],
        ['How far in advance should I book baptism balloon decorations?', 'Book as early as you can, especially for weekends, holidays and larger family celebrations. That leaves time to confirm colours, backdrop rental, flowers, venue access and setup time.'],
    ],
    'cta_title' => 'Plan Your Baptism Balloon Decor',
    'event_type' => 'Baptism',
    'cta_text' => [
        'Happy Day Toronto designs baptism balloon decor in Toronto and the GTA for baptisms, christenings and first communions, in restaurants, banquet halls, homes and private venues.',
        'Tell us your date, location, colours, venue type and the setup you have in mind, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Baptism Balloon Decor Quote',
];
