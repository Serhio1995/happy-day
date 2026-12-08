<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'schema' => ['name' => 'Balloon and Flower Decoration', 'service_type' => 'Balloon and flower event decoration', 'offers' => ['garland', 'backdrop', 'latex', 'foil', 'numbers']],
    'title' => 'Balloon and Flower Decoration for Birthdays, Weddings & Showers',    'intro' => [
        'Balloons and flowers in one setup, designed and installed in Toronto and across the GTA. Happy Day Toronto decorates birthdays, weddings, baby showers, bridal showers, engagements, anniversaries and private dinners.',
        'Floral balloon garlands, arches, flower walls, backdrops and table centrepieces, matched to your colours and venue.',
    ],
    'hero_button' => 'Plan My Balloon & Flower Setup',
    'hero_image' => 80,
    'page_class' => 'hd-flor',
    'gallery_title' => 'Balloon and Flower Setups',
    'card_asset' => 'assets/images/balloon-and-flower-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Flower Balloon Decor for Events',
            'image' => 173,
            'paragraphs' => [
                'Flowers tucked into a balloon garland change how it looks up close: the round shapes get texture, and the setup reads softer and more finished in photos. On guest tables, a low flower arrangement next to a few balloons keeps the colours going across the room, as in the restaurant parties on this page.',
                'Families choose this style when photos matter: birthdays, weddings, baby and bridal showers, engagements, anniversaries and private dinners. Flowers can be the main feature, or an accent on a backdrop, arch, garland, table, wall or entrance. Wondering whether to spend on balloons or flowers? Read ' . $link('blog/balloon-decor-vs-fresh-flowers', 'balloon decor vs fresh flowers') . '.',
                'For a complete setup, pair it with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', ' . $link('services/wedding-balloons', 'wedding balloon decor') . ', ' . $link('services/balloons-for-birthdays', 'birthday balloon decoration') . ', or ' . $link('services/baby-shower-balloons', 'baby shower balloons') . '.',
            ],
        ],
        [
            'title' => 'Floral Balloon Garlands, Arches & Backdrops',
            'class' => 'service-age-section',
            'image' => 174,
            'paragraphs' => [
                'Backdrops and photo areas are where flowers pay off most, because that is where every guest takes a picture. We usually place flower clusters where the garland starts and ends, or where it crosses a sign, so they sit at camera height.',
                'A floral balloon arch or garland can look soft and romantic, bright and playful, neutral and modern, or bold and luxurious, depending on the event.',
            ],
            'lead' => 'Popular backdrop styles include:',
            'list' => [
                'Garlands with floral accents',
                'Flower balloon backdrops',
                'Balloon flower walls',
                'Balloon and flower arches',
                'Floral balloon photo areas',
                'Dessert table decoration',
                'Balloon and flower wall displays',
                'Custom signs with florals',
                'Event entrance arrangements',
                'Colour-matched backdrop setups',
            ],
        ],
        [
            'title' => 'Balloon Flower Wall Decoration',
            'class' => 'service-options-section',
            'paragraphs' => [
                'A flower wall with a balloon garland over it gives you one main photo spot. Put it behind the dessert table, near the entrance, beside the seating area, or use it as the main backdrop.',
                'It works for birthdays, weddings, baby and bridal showers, engagements, anniversaries, corporate events and private parties. The wall can carry artificial flowers, a garland, a custom sign, metallic accents or softer floral details.',
                'Pick one colour direction for the whole wall, so the balloons, flowers, sign and venue do not compete.',
            ],
            'lead' => 'Popular wall colour combinations:',
            'list' => [
                'White and blush',
                'Cream and gold',
                'Pink and champagne',
                'Sage and ivory',
                'Lavender and white',
                'Red and pink',
                'Neutral beige tones',
                'Custom event palettes',
            ],
        ],
        [
            'title' => 'Balloon and Flower Decoration for Birthdays',
            'class' => 'service-themes-section',
            'image' => 175,
            'paragraphs' => [
                'Flowers make a birthday setup look more grown-up and photogenic. We add them for kids\' birthdays, first birthdays, adult and milestone birthdays, Sweet 16 parties and birthday dinners.',
                'A birthday setup with flowers can include a garland, a backdrop, a cake table display, the age in numbers, a flower wall, or balloons and small bouquets around the room. At a kids\' party, tulips or roses on the tables next to balloon columns are an easy way to start.',
                'The style suits princess and pastel themes, adult dinners, milestone birthdays and restaurant parties. For all birthday options, see our ' . $link('services/balloons-for-birthdays', 'birthday balloon decoration') . ' page.',
            ],
        ],
        [
            'title' => 'Balloon and Flower Decorations for Weddings',
            'class' => 'service-room-section',
            'paragraphs' => [
                'With a restrained palette and careful placement, balloons and flowers look romantic rather than casual at a wedding. We decorate receptions, sweetheart tables, ceremony areas, bridal showers, engagement parties, wedding backdrops and photo areas.',
                'Couples most often ask for soft garlands with flowers, neutral backdrops, floral arches, sweetheart table displays and champagne and ivory palettes. If your florist is doing the bouquets, send us their palette and flower list so the balloons match. More looks are in our ' . $link('blog/wedding-balloon-decoration-ideas', 'wedding balloon decoration ideas') . '.',
                'The style can be modern, minimal, classic or luxurious. For everything wedding-related, see our ' . $link('services/wedding-balloons', 'wedding balloon decor') . ' page. For bridal showers, visit our ' . $link('services/bridal-shower-balloons', 'bridal shower balloons') . ' page.',
            ],
        ],
        [
            'title' => 'Balloon and Flower Decoration at Home, Restaurants & Halls',
            'class' => 'service-backdrops-section',
            'image' => 176,
            'paragraphs' => [
                'We decorate whole venues or just one focal point. The right size depends on the room, the event, where guests walk and where they will take photos.',
                'In a banquet hall, flowers and balloons usually frame the stage or the main display. At home or in a private restaurant room, a compact garland with flowers or a few table arrangements is often enough. For surprise setups at home, see our ' . $link('blog/anniversary-balloon-decoration-at-home', 'anniversary decoration at home') . ' ideas.',
            ],
            'lead' => 'Common setup areas include:',
            'list' => [
                'Event entrances',
                'Dessert and cake tables',
                'Backdrops and flower walls',
                'Photo zones',
                'Sweetheart tables',
                'Gift tables',
                'Restaurant walls',
                'Home party rooms',
                'Banquet hall stages',
                'Private event spaces',
            ],
        ],
        [
            'title' => 'Balloon and Flower Decoration Prices',
            'class' => 'service-prices-section',
            'paragraphs' => [
                'Starting prices in CAD for the balloon part of the setup. ' . hd_price_terms(),
                'Flowers are added to the quote by type and amount: a few clusters on a garland cost far less than a full flower wall. ' . hd_price_factors() . ' For planning, read ' . $link('blog/how-to-budget-for-balloon-decor', 'how to budget for balloon decor') . '.',
            ],
            'price_table' => ['garland', 'backdrop', 'latex', 'foil', 'numbers'],
            'combos' => [
                'title' => 'Example Prices',
                'intro' => 'Popular setups and what the balloon part starts at.',
                'note' => 'Estimates from our starting prices in CAD, before delivery and flowers. Your exact price is confirmed in the quote.',
                'items' => [
                    ['title' => 'Garland for Floral Accents', 'for' => 'Cake table or sweetheart table', 'items' => [['garland', 1, 'Balloon garland']]],
                    ['title' => 'Restaurant Party', 'for' => 'Garland plus helium balloons for the tables', 'items' => [['garland', 1, 'Balloon garland'], ['latex', 30, 'Latex helium balloons']]],
                    ['title' => 'Floral Photo Backdrop', 'for' => 'Shower, engagement or dinner', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland']]],
                    ['title' => 'Birthday With the Age', 'for' => 'Backdrop, garland and the age in lights', 'items' => [['backdrop', 1, 'Backdrop'], ['garland', 1, 'Balloon garland'], ['numbers', 1, '4-ft marquee number']]],
                ],
            ],
        ],
        [
            'title' => 'Balloon and Flower Decoration in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto decorates with balloons and flowers in Toronto and across the Greater Toronto Area: homes, condos, restaurants, banquet halls, event venues, party rooms, offices and stores.',
                'Send us your date, location, colours, theme and inspiration photos, and we will suggest a setup that fits the space and your budget.',
            ],
        ],
    ],
    'process_title' => 'How Balloon and Flower Decoration Booking Works',
    'process' => [
        ['Share Your Event Details', 'Tell us the date, location, event type, colours and venue, and send any inspiration photos.'],
        ['Choose the Setup Style', 'Pick a floral backdrop, garland, arch, flower wall, room setup, table decor or a full installation. We can help you decide.'],
        ['We Plan the Design', 'We choose the balloon colours and flowers and work out the layout, size and installation time for your space.'],
        ['We Set Up the Decor', 'We install everything before guests arrive, with the flowers added last so they look fresh for photos.'],
    ],
    'faq' => [
        ['Do you offer balloon and flower decoration in Toronto?', 'Yes. Happy Day Toronto offers balloon and flower decoration in Toronto and across the GTA for birthdays, weddings, baby showers, bridal showers, engagements, anniversaries, and private events. We can create balloon garlands with flowers, floral balloon backdrops, balloon flower wall decoration, arches, table displays, and photo-ready event setups.'],
        ['What is flower balloon decor?', 'Flower balloon decor combines balloons with floral accents to create a softer and more elegant event look. Flowers can be added to balloon garlands, arches, backdrops, walls, table displays, or photo areas. This style is popular for romantic events, birthdays, weddings, baby showers, bridal showers, and luxury party setups.'],
        ['Can you create a balloon flower wall decoration?', 'Yes. We can create balloon flower wall decoration for birthdays, weddings, baby showers, bridal showers, engagements, and photo areas. A balloon flower wall can include floral panels, balloon garlands, custom signage, colour-matched decor, and themed details.'],
        ['Can you create flower balloon decoration for birthdays?', 'Yes. We create flower balloon decoration for birthday celebrations, including first birthdays, kids’ parties, adult birthdays, milestone birthdays, Sweet 16 parties, and restaurant events. Birthday balloon flower decoration can include backdrops, cake table displays, garlands, number balloons, and room decor.'],
        ['Do you offer balloon and flower decorations for weddings?', 'Yes. We create balloon and flower decorations for weddings, receptions, engagement parties, bridal showers, sweetheart tables, backdrops, arches, and photo areas. Wedding-style balloon and flower decor can be designed in soft, romantic, neutral, or luxury colour palettes.'],
        ['Can balloons and flowers be used for room decoration?', 'Yes. Room decoration with balloons and flowers works well for birthdays, proposals, anniversaries, bridal showers, baby showers, romantic setups, and private celebrations. A room setup can include balloon garlands, flowers, table decor, wall displays, backdrops, and photo areas.'],
        ['Can balloon and flower decoration be used on a stage?', 'Yes. Stage decoration with balloons and flowers can work well for weddings, birthdays, corporate events, school events, cultural celebrations, and private venue setups. A stage display can include balloon garlands, floral accents, backdrops, signage, and colour-matched decor.'],
        ['How far in advance should I book balloon and flower decoration?', 'It is best to book as early as possible, especially for weekends, weddings, large backdrops, flower wall setups, and custom floral details. Early booking gives more time to confirm colours, venue access, installation timing, floral accents, and setup design.'],
    ],
    'cta_title' => 'Plan Your Balloon & Flower Setup',
    'event_type' => 'Balloon & Flower Decoration',
    'cta_text' => [
        'Happy Day Toronto designs balloon and flower decoration in Toronto and the GTA for birthdays, weddings, baby and bridal showers, engagements and private dinners: backdrops, garlands, flower walls and table decor.',
        'Tell us your date, location, colours, theme and the setup you have in mind, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Balloon & Flower Decor Quote',
];
