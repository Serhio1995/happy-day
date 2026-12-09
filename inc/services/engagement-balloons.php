<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'schema' => ['name' => 'Proposal and Engagement Balloon Decoration', 'service_type' => 'Proposal and engagement party balloon decoration'],
    'title' => 'Engagement & Proposal Balloon Decor in Toronto',    'intro' => [
        'Proposal and engagement balloon decor in Toronto and across the GTA. Happy Day Toronto sets up Marry Me surprises at home, in hotel rooms and restaurants, and decorates engagement parties afterwards.',
        'Marry Me in light-up letters, red heart balloons, roses, candles and backdrops, installed quietly before the big moment.',
    ],
    'hero_button' => 'Plan My Engagement Decor',
    'hero_image' => 88,
    'page_class' => 'hd-eng',
    'card_asset' => 'assets/images/engagement-balloon-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Balloon Decor for Proposals and Engagement Parties',
            'image' => 165,
            'paragraphs' => [
                'We do two kinds of engagement jobs. The first is the proposal itself: a private, timed surprise where everything has to be ready before your partner walks in. The second is the engagement party a few weeks later, with family, friends and a photo wall.',
                'A proposal can be as small as a few bouquets of red foil hearts and clear balloons in the living room, or as big as a room with heart balloons on the ceiling, red roses, candles and MARRY ME glowing on the floor. For the party, most couples choose a backdrop with a garland in champagne, blush or chrome, sometimes with their names or the ring date. Looking for a place to propose? See our ' . $link('blog/proposal-ideas-toronto', 'proposal ideas in Toronto') . '.',
                'For a fuller setup, pair the balloons with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . ', or ' . $link('services/wedding-balloons', 'wedding balloon decor') . '.',
            ],
        ],
        [
            'title' => 'Proposal Balloon Decoration',
            'class' => 'service-age-section',
            'image' => 166,
            'paragraphs' => [
                'The decor gives the question a place to happen: the spot where you kneel, framed so the photos come out. We set up at home, in hotel rooms, at restaurants, on rooftops and at private venues. For a hotel, the front desk needs to let us in before you arrive; our ' . $link('blog/hotel-room-proposal-ideas-toronto', 'hotel room proposal ideas') . ' cover how that works.',
                'Send us your plan and any inspiration photos, and tell us who will let us in and when the room has to be ready.',
            ],
            'lead' => 'Popular proposal setups include:',
            'list' => [
                'Romantic balloon backdrops',
                'Marry Me balloon displays',
                'Heart balloon garlands',
                'Proposal photo areas',
                'Balloon and flower arrangements',
                'Custom names and messages',
                'Romantic colour palettes',
                'Ring-inspired balloon accents',
                'Room balloon setups',
                'Backdrop and balloon combinations',
            ],
        ],
        [
            'title' => 'Marry Me Balloons & Light-Up Letters',
            'class' => 'service-options-section',
            'paragraphs' => [
                'Nothing says it more clearly than the words themselves. MARRY ME in ' . $link('services/number-rental', '4-ft light-up marquee letters') . ' glows when the lights go down, and red heart balloons above and roses at the base finish the scene. For a smaller room, a Marry Me sign or foil letter balloons do the same job.',
                'It works in homes, hotel rooms, restaurants, private dining rooms, rooftops, gardens and photo studios. Afterwards, the same letters can be swapped for SHE SAID YES or the couple\'s initials at the engagement party.',
                'We also make Will You Marry Me displays with custom text or a larger feature wall.',
            ],
            'lead' => 'A Marry Me setup can include:',
            'list' => [
                'Custom proposal signage',
                'Heart balloon details',
                'Romantic floral accents',
                'Candles and floor decor',
                'Photo-ready backdrops',
                'Garlands and feature displays',
            ],
        ],
        [
            'title' => 'Engagement Party Balloon Decor',
            'class' => 'service-themes-section',
            'image' => 167,
            'paragraphs' => [
                'At the engagement party the balloons go where the guests are: the entrance, the dessert table, the couple\'s table, the photo area, the stage, the backyard or the restaurant room. Heart and clear balloon bouquets over a long banquet table are a quick way to decorate a restaurant party.',
                'Party setups include garlands, arches, backdrops, dessert table decor, photo walls, balloons with flowers, couple-name signs and table accents.',
                'If you only pick one piece, make it a backdrop with a garland: that is where everyone will take photos.',
            ],
        ],
        [
            'title' => 'Engagement Party Balloon Arches & Backdrops',
            'class' => 'service-room-section',
            'paragraphs' => [
                'A backdrop frames the couple at the proposal or becomes the main display at the party. A champagne and chrome half arch around a round panel, with candles and petals on the floor, is the look we are asked for most.',
                'Garlands also go around a welcome sign, the dessert table or the entrance; flowers, fabric and signs soften them. Black and white arches are popular for evening parties.',
                'Popular colours are white, ivory, blush, champagne, gold, silver, nude, red, burgundy, black and soft pink. For arch sizes and styles, see our ' . $link('services/balloon-arch-garland', 'balloon arch and garland') . ' page, and for panels and stands, our ' . $link('services/backdrop-rental', 'backdrop rental') . ' page.',
            ],
        ],
        [
            'title' => 'Engagement Decoration with Balloons & Flowers',
            'class' => 'service-backdrops-section',
            'image' => 168,
            'paragraphs' => [
                'Red roses at the base of MARRY ME, or white roses tucked into a blush garland, make a proposal setup look finished. Flowers work for proposals, engagement parties, backdrops, arches and photo corners.',
                'We add them to garlands, around signs, on backdrops, along the floor or around the dessert table, for couples who want something softer than balloons alone.',
                'For floral-style setups, visit our ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . ' page.',
            ],
            'lead' => 'Floral balloon details include:',
            'list' => [
                'Flower-accented garlands',
                'Romantic proposal backdrops',
                'Floral balloon arches',
                'Sign and floor arrangements',
                'Dessert table accents',
                'Soft photo-corner styling',
            ],
        ],
        [
            'title' => 'Engagement Balloon Decoration in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto sets up proposals and engagement parties in Toronto and across the Greater Toronto Area: homes, condos, hotel rooms, restaurants, banquet halls, private venues, rooftops and backyards.',
                'Send us the date, time, address, colours and your idea. For a surprise, tell us who will give us access and when the space has to be ready.',
            ],
        ],
    ],
    'process_title' => 'How Engagement Balloon Booking Works',
    'process' => [
        ['Share Your Event Details', 'Tell us the date, time, address and colours, and whether it is a proposal or an engagement party.'],
        ['Choose the Setup Style', 'Pick a Marry Me setup, heart bouquets, a garland, an arch, a party backdrop or balloons with flowers. We can help you decide.'],
        ['We Plan the Design', 'We work out the layout, letters, flowers and timing, and agree on how we get in without spoiling the surprise.'],
        ['We Set Up the Decor', 'We install everything before the proposal or the party and leave before anyone arrives.'],
    ],
    'faq' => [
        ['Do you offer engagement balloon decoration in Toronto?', 'Yes. Happy Day Toronto offers engagement balloon decoration in Toronto and across the GTA for proposals, engagement parties, Marry Me setups, restaurant celebrations, home surprises, hotel room setups, banquet halls, and private venues. We can create balloon garlands, backdrops, arches, romantic photo areas, and balloon and flower setups.'],
        ['What types of engagement balloon decorations can you create?', 'We create engagement balloon decorations for proposals, engagement parties, backdrops, dessert tables, entrances, photo areas, and romantic room setups. Popular options include balloon garlands, Marry Me balloon displays, engagement backdrops, heart balloons, balloon arches, floral balloon decor, and custom signage.'],
        ['Can you create proposal balloon decoration?', 'Yes. Proposal balloon decoration can include a romantic backdrop, Marry Me sign, heart balloons, flowers, balloon garlands, floor balloons, candles, and a photo-ready setup. We can design the decor around your proposal location, colours, and surprise plan.'],
        ['Do you offer Marry Me balloons decoration?', 'Yes. We create Marry Me balloons decoration for proposals in homes, restaurants, hotel rooms, rooftops, private venues, and event spaces. A Marry Me setup can be simple and elegant or more detailed with a backdrop, flowers, heart balloons, and custom decorative details.'],
        ['Can you create will you marry me balloon decoration?', 'Yes. We can create Will You Marry Me balloon decoration with custom text, proposal signage, balloon garlands, flowers, and romantic colours. This style is ideal when you want the proposal message to be the main visual focus of the setup.'],
        ['Do you decorate engagement parties?', 'Yes. We offer engagement party balloon decor for home parties, restaurants, banquet halls, backyards, private rooms, and event venues. Engagement party decor can include balloon arches, garlands, backdrops, dessert table decor, photo areas, and balloon and flower decoration.'],
        ['Can engagement balloons be combined with flowers?', 'Yes. Engagement balloons can be combined with flowers for a softer, more romantic look. Floral accents work well on balloon garlands, arches, backdrops, proposal displays, dessert tables, and photo areas.'],
        ['What colours work best for engagement balloon decoration?', 'Popular colours for engagement balloon decoration include white, ivory, blush, champagne, gold, silver, nude, red, burgundy, black, and soft pink. We can also match the setup to your venue, outfit colours, proposal theme, or future wedding palette.'],
        ['How far in advance should I book engagement balloon decor?', 'It is best to book engagement balloon decor as early as possible, especially for weekends, restaurant proposals, hotel room setups, and larger engagement parties. Early booking gives more time to confirm colours, location access, setup timing, signage, flowers, and installation details.'],
    ],
    'cta_title' => 'Plan Your Engagement Balloon Decoration',
    'event_type' => 'Engagement',
    'cta_text' => [
        'Happy Day Toronto designs proposal and engagement balloon decor in Toronto and the GTA: Marry Me setups, heart balloons, backdrops, garlands and party decor.',
        'Tell us your date, address, colours and your idea, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Engagement Balloon Decor Quote',
];
