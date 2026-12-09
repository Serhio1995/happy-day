<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'schema' => ['name' => 'Valentine’s Day Balloon Decoration', 'service_type' => 'Valentine’s Day balloon decoration', 'offers' => ['garland', 'backdrop', 'latex', 'foil', 'letters']],
    'title' => 'Valentine’s Day Balloons: Room Surprises, Bouquets & Backdrops',    'intro' => [
        'Valentine’s Day balloons in Toronto and across the GTA: surprise room setups at home or in a hotel, heart bouquets delivered to the door, and backdrops for restaurants, cafés and shops.',
        'We set everything up while your partner is out, or before your doors open, in the colours you choose.',
    ],
    'hero_button' => 'Plan My Valentine’s Day Decor',
    'hero_image' => 91,
    'page_class' => 'hd-val',
    'card_asset' => 'assets/images/valentines-day-balloon-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Valentine’s Balloon Decoration for Couples',
            'image' => 130,
            'paragraphs' => [
                'Most Valentine’s bookings we get are surprises: a condo living room filled with red ceiling balloons before she comes home, a candle-lit path of rose petals to the table, a hotel room ready before check-in. The other big group is gifts: a bouquet of foil hearts and helium balloons delivered in the morning, sometimes with a teddy bear sealed inside a clear balloon.',
                'The look can be soft and elegant, bold and romantic, or playful. Popular palettes are red and pink, red and white, blush and gold, black and red, champagne and nude, and white with rose gold. For timing a delivery so it lands before work, see our guide to a ' . $link('blog/surprise-your-loved-one-with-a-morning-balloon-bouquet-delivery', 'morning balloon bouquet delivery') . '.',
                'For a fuller setup, pair the balloons with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', or ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . '.',
            ],
        ],
        [
            'title' => 'Balloon Decoration for Valentine’s Day Events',
            'class' => 'service-age-section',
            'image' => 131,
            'paragraphs' => [
                'Valentine’s balloons are not only for couples. Restaurants, shops, salons, cafés and offices book them too, along with content shoots, pop-ups and Galentine’s parties. A good setup gives people a photo spot, marks the entrance or draws eyes to a product display.',
                'We size each setup to the location, the theme, the colours and the space you have.',
            ],
            'lead' => 'Valentine’s Day setups include:',
            'list' => [
                'Romantic room decorations',
                'Proposal balloon setups',
                'Valentine’s Day backdrops',
                'Heart balloon garlands',
                'Restaurant and cafe displays',
                'Retail and brand activations',
                'Photo zones and content areas',
                'Private dinner decor',
                'Valentine’s Day party decor',
                'Balloon and flower arrangements',
            ],
        ],
        [
            'title' => 'Valentine’s Balloon Arches, Garlands & Backdrops',
            'class' => 'service-options-section',
            'paragraphs' => [
                'A backdrop makes the setup look finished in photos, whether it is for a romantic dinner, a party, a restaurant display, a store event or a content shoot. A red and pink garland with foil hearts around a round panel is the look most people ask for.',
                'Garlands also frame walls, signs and dessert tables. Add foil hearts, flowers, a custom sign or ' . $link('services/number-rental', 'LOVE in light-up marquee letters') . ' to make it personal. For a proposal on Valentine’s Day, our ' . $link('services/engagement-balloons', 'engagement and proposal decor') . ' page covers the full setup.',
            ],
            'lead' => 'Popular setup styles include:',
            'list' => [
                'Red and pink balloon garlands',
                'Heart balloon backdrops',
                'Romantic room balloon decor',
                'Balloon walls for photos',
                'Proposal backdrops',
                'Dessert table decoration',
                'Balloon and flower decor',
                'Custom signs and messages',
                'Restaurant photo areas',
                'Brand display backdrops',
            ],
        ],
        [
            'title' => 'Valentine’s Room Decoration with Balloons',
            'class' => 'service-themes-section',
            'image' => 132,
            'paragraphs' => [
                'A room surprise is the most booked Valentine’s setup. We decorate around the bed, the wall above it, the floor, the table, the window and the ceiling, so the room changes completely when the door opens.',
                'A typical room has red or pink helium balloons covering the ceiling with ribbons hanging down, foil hearts, rose petals on the bed and floor, LED candles, and a letter balloon or sign. Hotel rooms need the front desk to give us access before check-in; see our ' . $link('blog/romantic-hotel-room-decoration-ideas', 'romantic hotel room decoration ideas') . ' and ' . $link('blog/valentines-day-room-surprise-ideas', 'Valentine’s room surprise ideas') . '.',
                'We use LED candles for anything near fabric or petals, and keep a path clear to the bed and the balcony door.',
            ],
        ],
        [
            'title' => 'Valentine’s Day Balloons for Restaurants, Cafés & Shops',
            'class' => 'service-room-section',
            'paragraphs' => [
                'February 14 is one of the busiest restaurant nights of the year, and a display at the door or by the window gets photographed all evening. Cafés, salons, boutiques and studios use the same idea to bring people in during the week before.',
                'Business setups include entrance decor, window displays, giant red balloons over the dessert table, branded backdrops, product photo areas and heart garlands. We install before opening or between lunch and dinner service.',
                'For branded displays the rest of the year, see our ' . $link('services/corporate-event-balloons', 'corporate event balloons') . ' page for more event display options.',
            ],
        ],
        [
            'title' => 'Valentine’s Day Colours & Styling',
            'class' => 'service-backdrops-section',
            'image' => 133,
            'paragraphs' => [
                'Red and pink is festive and classic. Blush, champagne, nude or rose gold look softer. Black, burgundy and gold suit a dramatic evening. Clear balloons with red confetti work in any of them.',
                'We match the balloons to the flowers, furniture, restaurant interior, hotel room, brand colours and lighting.',
            ],
            'lead' => 'Popular colour directions include:',
            'list' => [
                'Classic red and pink',
                'Red and white',
                'Blush and gold',
                'Black and red',
                'Champagne and nude',
                'White and rose gold',
                'Burgundy and gold',
                'Custom brand colours',
            ],
        ],
        [
            'title' => 'Valentine’s Day Balloon Prices',
            'class' => 'service-prices-section',
            'paragraphs' => [
                'Starting prices in CAD. ' . hd_price_terms(),
                hd_price_factors() . ' February 14 install and delivery slots fill up first, so send your time and address early.',
            ],
            'price_table' => ['garland', 'backdrop', 'latex', 'foil', 'letters'],
            'combos' => [
                'title' => 'Example Prices',
                'intro' => 'Popular Valentine’s setups and what they start at.',
                'note' => 'Estimates from our starting prices in CAD, before delivery. Rose petals and candles are added to the quote. Your exact price is confirmed in the quote.',
                'items' => [
                    ['title' => 'Heart Bouquet', 'for' => 'Delivered to home or the office', 'items' => [['foil', 6, 'Foil heart balloons'], ['latex', 6, 'Latex helium balloons']]],
                    ['title' => 'Romantic Room Surprise', 'for' => 'Bedroom, living room or hotel room', 'items' => [['latex', 50, 'Helium ceiling balloons'], ['foil', 10, 'Foil hearts']]],
                    ['title' => 'Restaurant or Shop Display', 'for' => 'Photo spot by the door or window', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland']]],
                    ['title' => 'LOVE in Lights', 'for' => 'Garland with LOVE in marquee letters', 'items' => [['garland', 1, 'Balloon garland'], ['letters', 4, 'Marquee letters “LOVE”']]],
                ],
            ],
        ],
        [
            'title' => 'Valentine’s Day Balloon Decor in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto decorates for Valentine’s Day in Toronto and across the Greater Toronto Area: homes, condos, hotel rooms, restaurants, cafés, stores, studios and event venues.',
                'Send us the date, time, address, colours and what you have in mind. For a surprise, tell us when the room will be empty and who will let us in.',
            ],
        ],
    ],
    'process_title' => 'How Valentine’s Day Balloon Booking Works',
    'process' => [
        ['Share Your Setup Details', 'Tell us the date, time, address, occasion and colours, and send any inspiration photos.'],
        ['Choose the Decor Style', 'Pick a room surprise, a heart bouquet, a garland, a backdrop, balloons with flowers or a full setup. We can help you decide.'],
        ['We Plan the Design', 'We work out the colours, layout, decor pieces and timing, and agree on how we get in for a surprise.'],
        ['We Set Up the Decor', 'We install everything before the surprise, the dinner or opening time, and leave quietly.'],
    ],
    'faq' => [
        ['Do you offer Valentine’s Day balloon decor in Toronto?', 'Yes. Happy Day Toronto offers Valentine’s Day balloon decor in Toronto and across the GTA for romantic room setups, proposals, private dinners, restaurants, cafes, retail displays, event venues, and Valentine’s Day parties. We can create balloon garlands, heart balloon backdrops, room decor, photo areas, and balloon and flower setups.'],
        ['What types of Valentine balloon decoration can you create?', 'We can create Valentine balloon decoration for homes, restaurants, hotels, retail spaces, cafes, studios, and private events. Popular options include heart balloon displays, romantic backdrops, balloon garlands, proposal setups, room decorations, photo walls, dessert table decor, and Valentine’s Day balloons decorations with flowers or signage.'],
        ['Can you create balloon decoration for Valentine’s Day proposals?', 'Yes. Balloon decoration for Valentine’s Day proposals can include a romantic backdrop, heart balloons, custom signage, flowers, balloon garlands, floor balloons, and a photo-ready setup. We can design the decor around your location, colours, and the type of surprise you want to create.'],
        ['Do you offer romantic room balloon setups?', 'Yes. We create romantic room balloon setups for Valentine’s Day, anniversaries, proposals, date nights, and private celebrations. A room setup can include heart balloons, garlands, ceiling balloons, flower accents, custom text, and a decorated photo corner.'],
        ['Can Valentine’s Day balloons be combined with flowers?', 'Yes. Valentine’s Day balloons can be combined with flowers for a softer and more romantic look. Balloon and flower decoration works well for backdrops, garlands, proposals, dinner setups, room decor, and photo areas.'],
        ['Do you decorate restaurants or businesses for Valentine’s Day?', 'Yes. We provide Valentine’s Day balloon decoration for restaurants, cafes, salons, boutiques, studios, retail stores, and branded seasonal displays. These setups can help create a festive atmosphere and give customers a photo-ready area for the holiday.'],
        ['What colours work best for Valentine’s Day balloon decor?', 'Popular colours for Valentine’s Day balloon decor include red, pink, blush, white, gold, rose gold, black, champagne, nude, and burgundy. We can also match the balloon colours to your brand, room style, restaurant decor, or event theme.'],
        ['How far in advance should I book Valentine’s Day balloon decorations?', 'It is best to book Valentine’s Day balloon decorations early because the holiday can be busy, especially for restaurants, proposals, weekend events, and custom room setups. Early booking gives more time to confirm colours, timing, location access, and installation details.'],
    ],
    'cta_title' => 'Plan Your Valentine’s Day Balloon Decor',
    'event_type' => 'Valentine’s Day',
    'cta_text' => [
        'Happy Day Toronto designs Valentine’s Day balloons in Toronto and the GTA: room surprises, heart bouquets, backdrops for restaurants and shops, and setups for date nights.',
        'Tell us your date, address, colours and what you have in mind, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Valentine’s Day Balloon Decor Quote',
];
