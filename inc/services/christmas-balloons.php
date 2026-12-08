<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'schema' => ['name' => 'Christmas Balloon Decoration', 'service_type' => 'Christmas balloon decoration', 'offers' => ['garland', 'backdrop', 'latex', 'foil']],
    'title' => 'Christmas Balloon Decorations for Offices, Shops & Homes',    'intro' => [
        'Christmas balloon decor in Toronto and across the GTA for office parties, family gatherings, store displays, restaurants and holiday photo areas. Happy Day Toronto designs it, brings it and installs it.',
        'Garlands, arches, backdrops, balloon Christmas trees and foil elves, Santas and stars, planned around your space and colours.',
    ],
    'hero_button' => 'Plan My Christmas Decor',
    'page_class' => 'hd-holiday hd-xmas',
    'hero_image' => 86,
    'card_asset' => 'assets/images/christmas-balloon-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Christmas Balloon Decorations and Foil Characters',
            'image' => 126,
            'paragraphs' => [
                'We decorate small family gatherings, office holiday parties, corporate events, store promotions, school celebrations, restaurants, banquet halls and private venues. Shops and cafés often ask for foil characters: elves sitting on a shelf, Santa riding a reindeer by the door, silver stars hanging from the ceiling. They look festive and take almost no floor space.',
                'The look can be quiet and elegant or bright and playful, with balloons, backdrops, garlands, props and signs. Colours go from classic red and green to winter white, gold and champagne, silver and blue, candy cane, black and gold, or your own palette. For more looks, browse our ' . $link('blog/christmas-balloon-decoration-ideas', 'Christmas balloon decoration ideas') . '.',
                'For a fuller setup, combine the balloons with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', ' . $link('services/balloon-ceiling-decor', 'balloon ceiling decor') . ', or ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . '.',
            ],
        ],
        [
            'title' => 'Xmas Balloon Decorations for Holiday Parties',
            'class' => 'ny-bg ny-bg-champagne',
            'list_style' => 'tags',
            'image' => 127,
            'paragraphs' => [
                'Xmas balloons work for private and business parties alike. They mark the main party area, give guests a photo spot, decorate the entrance or the dessert table, and turn a plain office into a holiday room for the evening.',
                'We size each setup to the venue, the guest count, your theme and how much detail you want.',
            ],
            'lead' => 'Popular holiday party setups include:',
            'list' => [
                'Christmas balloon garlands',
                'Office party balloon decor',
                'Entrance balloon arches',
                'Christmas balloon backdrops',
                'Photo-area balloon walls',
                'Dessert table decoration',
                'Merry Christmas displays',
                'Balloon Christmas trees',
                'Winter-themed displays',
                'Venue Christmas party decor',
            ],
        ],
        [
            'title' => 'Office & Family Christmas Party Balloon Decor',
            'class' => 'ny-bg ny-bg-ice',
            'list_style' => 'nice-list',
            'paragraphs' => [
                'For office holiday parties, most clients choose a clean palette, a few brand-colour accents, an entrance arch or a photo backdrop. If the party is in the office itself, read our tips on ' . $link('blog/office-party-balloon-decor-small-spaces', 'balloon decor for small office spaces') . '. Family parties usually go brighter, with Santa and snowman figures, candy cane colours and helium balloons for the kids.',
                'If the party needs one main photo spot, a backdrop with a balloon garland is the safest choice.',
            ],
            'lead' => 'We can decorate:',
            'list' => [
                'Office Christmas parties',
                'Corporate holiday events',
                'Family Christmas gatherings',
                'Restaurant holiday dinners',
                'Retail and store displays',
                'School Christmas events',
                'Community celebrations',
                'Banquet hall parties',
                'Private home celebrations',
                'Holiday photo areas',
            ],
        ],
        [
            'title' => 'Christmas Balloon Arches, Garlands & Backdrops',
            'class' => 'ny-bg ny-bg-pine',
            'image' => 128,
            'paragraphs' => [
                'An arch, a garland or a backdrop gives the room one clear feature area. People use a Christmas backdrop for guest photos, family pictures, company holiday portraits, photos with Santa, product displays and social media content.',
                'An arch frames an entrance, a stage, a photo area or the dessert table. A garland adds holiday colour along a sign, a wall, a fireplace mantel or a staircase railing. For a display that stays up through December, see ' . $link('blog/how-long-do-balloon-garlands-arches-last', 'how long garlands and arches last') . '.',
                'Popular palettes are below. For sizes and styles, see our ' . $link('services/balloon-arch-garland', 'balloon arch and garland') . ' page.',
            ],
            'palettes' => [
                ['name' => 'Red, green and white', 'note' => 'Classic Christmas', 'colors' => ['#c8323c', '#2f6b4f', '#ffffff']],
                ['name' => 'Gold, white and champagne', 'note' => 'Candlelight and ornaments', 'colors' => ['#d4af6a', '#ffffff', '#e6cc9a']],
                ['name' => 'Silver, blue and white', 'note' => 'Frost on the windows', 'colors' => ['#c3c9d4', '#5d8fc9', '#ffffff']],
                ['name' => 'Candy cane red and white', 'note' => 'Sweets on the tree', 'colors' => ['#c8323c', '#ffffff', '#e2525c']],
                ['name' => 'Winter wonderland tones', 'note' => 'Snow and ice', 'colors' => ['#bfe3f5', '#ffffff', '#c3c9d4']],
                ['name' => 'Neutral beige and gold', 'note' => 'Cozy and calm', 'colors' => ['#e8dcc6', '#d4af6a', '#f6efe2']],
                ['name' => 'Luxury black and gold', 'note' => 'Elegant holiday evening', 'colors' => ['#1d1f2b', '#d4af6a', '#2b2d3a']],
                ['name' => 'Custom brand colours', 'note' => 'Office and store events', 'colors' => ['outline', 'outline', 'outline']],
            ],
        ],
        [
            'title' => 'Balloon Christmas Trees',
            'class' => 'ny-bg ny-bg-rose',
            'placeholder' => true,
            'paragraphs' => [
                'A balloon Christmas tree is built from balloon clusters stacked into a cone, so it needs no pine needles, no water and no outlet. It suits offices, stores, venues, schools, restaurants, party rooms and photo areas, either as a playful piece or as part of a more polished installation.',
                'Trees are usually green with metallic accents, ornament-style balloons and a star on top, but they can also go candy cane, winter white or your brand colours. Use one on its own or next to a backdrop, garland or arch.',
                'We size the tree to the room: a tabletop tree for a reception desk, or a tall one for a lobby or the corner of a hall.',
            ],
        ],
        [
            'title' => 'Christmas Balloon Decor for Stores, Lobbies & Restaurants',
            'class' => 'ny-bg ny-bg-champagne ny-reverse',
            'image' => 129,
            'paragraphs' => [
                'Balloons give a business a festive look without buying and storing permanent decor. We install for a one-day event, a weekend promotion, a holiday party or the whole season.',
                'In business spaces we decorate entrances, lobbies, reception desks, product displays, staff parties, photo walls, store windows and branded holiday events.',
                'For branded displays, grand openings and company events the rest of the year, see our ' . $link('services/corporate-event-balloons', 'corporate event balloons') . ' page.',
            ],
            'menu' => [
                'title' => 'Holiday Menu',
                'subtitle' => 'Business holiday installations include',
                'items' => [
                    ['Lobby and reception displays', 'first thing guests see'],
                    ['Retail window decoration', 'street-facing windows'],
                    ['Branded holiday backdrops', 'in your logo colours'],
                    ['Office party photo areas', 'staff and guest photos'],
                    ['Product display accents', 'shelves and counters'],
                    ['Seasonal entrance decor', 'front doors'],
                ],
            ],
        ],
        [
            'title' => 'Christmas Balloon Decor Prices',
            'class' => 'ny-bg ny-bg-rose',
            'paragraphs' => [
                'Starting prices in CAD. ' . hd_price_terms(),
                hd_price_factors() . ' December weekends book up first, so send your date early. Balloon trees and large foil characters are quoted by size. For planning, read ' . $link('blog/how-to-budget-for-balloon-decor', 'how to budget for balloon decor') . '.',
            ],
            'price_table' => ['garland', 'backdrop', 'latex', 'foil'],
            'combos' => [
                'title' => 'Example Prices',
                'intro' => 'Popular Christmas setups and what they start at.',
                'note' => 'Estimates from our starting prices in CAD, before delivery. Your exact price is confirmed in the quote.',
                'items' => [
                    ['title' => 'Mantel or Staircase Garland', 'for' => 'Family Christmas at home', 'items' => [['garland', 1, 'Balloon garland']]],
                    ['title' => 'Store Window & Ceiling Stars', 'for' => 'Shops, salons and cafés', 'items' => [['garland', 1, 'Window or door garland'], ['foil', 20, 'Foil star balloons']]],
                    ['title' => 'Family Christmas Party', 'for' => 'Garland plus helium balloons for the kids', 'items' => [['garland', 1, 'Balloon garland'], ['latex', 30, 'Latex helium balloons']]],
                    ['title' => 'Office Party Photo Wall', 'for' => 'Holiday party photo spot', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland']]],
                    ['title' => 'Office Holiday Party', 'for' => 'Photo wall plus ceiling balloons', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland'], ['latex', 50, 'Helium ceiling balloons']]],
                ],
            ],
        ],
        [
            'title' => 'Christmas Balloon Decor in Toronto & GTA',
            'class' => 'service-gta-section ny-bg ny-bg-ice',
            'paragraphs' => [
                'Happy Day Toronto decorates for Christmas in Toronto and across the Greater Toronto Area: homes, restaurants, offices, stores, banquet halls, schools, community venues and event spaces.',
                'Send us your date, location, theme, colours and setup ideas, and we will suggest a setup that fits the space. Celebrating New Year too? See our ' . $link('services/new-year-balloons', 'New Year balloon decor') . '.',
            ],
        ],
    ],
    'process_title' => 'How Christmas Balloon Booking Works',
    'process' => [
        ['Share Your Holiday Event Details', 'Tell us the date, location, venue type, theme, colours and setup area, and send any inspiration photos.'],
        ['Choose the Christmas Setup Style', 'Pick a garland, an arch, a Christmas backdrop, a balloon tree, entrance decor, a photo area or a full holiday setup. We can help you decide.'],
        ['We Plan the Design', 'We work out the colours, layout, decor pieces, installation details and timing for your space and schedule.'],
        ['We Set Up the Decor', 'We arrive at your location and install the Christmas balloon decorations before guests, customers, staff, or family members arrive.'],
    ],
    'faq' => [
        ['Do you offer Christmas balloon decor in Toronto?', 'Yes. Happy Day Toronto offers Christmas balloon decor in Toronto and across the GTA for holiday parties, office events, family gatherings, retail displays, restaurants, schools, banquet halls, and private celebrations. We can create balloon garlands, arches, backdrops, balloon tree displays, photo areas, and full festive setups.'],
        ['What types of Christmas balloon decorations can you create?', 'We create Christmas balloon decorations for entrances, backdrops, dessert tables, office parties, photo zones, retail displays, family events, and holiday celebrations. Popular options include Christmas balloon garlands, Xmas balloon decorations, festive arches, Merry Christmas balloon decoration, balloon Christmas tree decorations, and seasonal balloon walls.'],
        ['Can you create Xmas balloon decoration for an office party?', 'Yes. Xmas balloon decoration works very well for office parties and corporate holiday events. We can create branded holiday backdrops, entrance balloon arches, company colour balloon garlands, photo areas, stage decor, and festive lobby displays for staff and guests.'],
        ['Do you create Christmas party balloon decor?', 'Yes. We create Christmas party balloon decor for homes, offices, restaurants, banquet halls, schools, and private venues. The setup can be playful, elegant, traditional, winter-themed, or customized around your event colours and location.'],
        ['Can you make balloon Christmas tree decorations?', 'Yes. We can create balloon Christmas tree decorations and Christmas tree balloon decorations for parties, offices, retail spaces, schools, and photo areas. A balloon tree can be designed in traditional green, red and white, winter colours, metallic tones, or custom colours.'],
        ['Can Christmas balloons be used for photo backdrops?', 'Yes. Christmas balloons are a great choice for photo backdrops because they create a festive and memorable focal point. A backdrop with balloons can be used for Santa photos, family portraits, office party photos, retail displays, guest pictures, or social media content.'],
        ['Can you match a specific Christmas colour theme?', 'Yes. We can match your Christmas balloon decoration to a specific colour palette, brand theme, venue style, or inspiration photo. Popular options include red and green, gold and white, silver and blue, candy cane colours, winter wonderland, black and gold, or soft neutral holiday tones.'],
        ['How far in advance should I book Christmas balloon decorations?', 'It is best to book Christmas balloon decorations early because the holiday season is usually busy. Office parties, weekend events, school celebrations, retail displays, and larger Christmas setups should be planned in advance so colours, timing, venue access, and installation details can be confirmed.'],
    ],
    'cta_title' => 'Plan Your Christmas Balloon Decor',
    'event_type' => 'Christmas Party',
    'cta_text' => [
        'Happy Day Toronto designs Christmas balloon decor in Toronto and the GTA for office parties, family gatherings, restaurants and stores: backdrops, arches, balloon trees and seasonal setups.',
        'Tell us your date, location, theme, colours and the decor you have in mind, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Christmas Balloon Decor Quote',
];
