<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'seo' => [
        'title' => 'Balloon Arches & Garlands Toronto | Organic, Entrance & Columns',
    ],
    'schema' => ['name' => 'Balloon Arch and Garland Decoration', 'service_type' => 'Balloon arch and garland installation', 'offers' => ['garland', 'backdrop']],
    'title' => 'Balloon Arches & Garlands in Toronto, Designed and Installed',    'intro' => [
        'Balloon arches and garlands in Toronto and across the GTA, built on site and taken down after the event. Happy Day Toronto makes them for birthdays, weddings, baby and bridal showers, corporate events, graduations, grand openings and private parties.',
        'Organic garlands, full entrance arches, half and round arches and balloon columns, sized to your venue and in your colours.',
    ],
    'hero_button' => 'Plan My Balloon Arch Setup',
    'hero_image' => 81,
    'page_class' => 'hd-arch',
    'card_asset' => 'assets/images/balloon-arches-garlands-toronto.webp',
    'sections' => [
        [
            'title' => 'Custom Balloon Arches for Events',
            'image' => 150,
            'paragraphs' => [
                'An arch is the piece guests walk under, stand in front of and photograph. It can frame an entrance, a dessert or head table, a stage or a backdrop, and it shows up in almost every photo from the event.',
                'For a birthday it can be bold and colourful, for a wedding soft and romantic, for a corporate event clean and in brand colours. We choose the shape, size and balloon mix for your venue: a navy, blush and gold organic arch over a doorway is a very different build from a tidy white and gold arch around a greenery wall. Wondering how big yours should be? See ' . $link('blog/how-many-balloons-for-balloon-arch', 'how many balloons an arch or garland needs') . '.',
                'For a fuller setup, pair the arch with ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloons-for-birthdays', 'birthday balloon decoration') . ', ' . $link('services/wedding-balloons', 'wedding balloon decor') . ', ' . $link('services/baby-shower-balloons', 'baby shower balloons') . ', or ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . '.',
            ],
        ],
        [
            'title' => 'Organic Balloon Garlands',
            'class' => 'service-age-section',
            'image' => 151,
            'paragraphs' => [
                'Most of our garlands are organic: balloons of several sizes clustered unevenly, so the garland looks full and loose instead of a uniform tube. It fits almost anywhere: around a backdrop, across a wall, over a dessert table, around a welcome sign, by the entrance or along a staircase railing.',
                'A garland can be simple or full and dramatic, with chrome or metallic accents, confetti balloons, flowers, ribbons or signs worked in. Not sure which you need? Read ' . $link('blog/balloon-arch-vs-balloon-garland', 'balloon arch vs balloon garland') . ', or send us a photo of the space and we will suggest one.',
            ],
            'lead' => 'Popular balloon garland setups include:',
            'list' => [
                'Backdrop garlands',
                'Dessert table garlands',
                'Welcome sign garlands',
                'Half arch decoration',
                'Round arch decoration',
                'Entrance garlands',
                'Staircase balloon garlands',
                'Garlands with flowers',
                'Custom colour garlands',
                'Themed party garlands',
            ],
        ],
        [
            'title' => 'Entrance Arch Balloon Decoration',
            'class' => 'service-options-section',
            'paragraphs' => [
                'An arch over the door tells guests they are in the right place before they walk in, and we keep the full doorway clear for people and deliveries.',
                'They suit birthdays, weddings, showers, corporate events, grand openings, school events and seasonal parties, in soft, bold, brand or metallic colours.',
                'Where an arch does not fit, a pair of balloon columns on each side of the door does the same job in less space. For grand openings, the arch can frame the ribbon-cutting spot; for private parties, it can repeat the colours of the main backdrop. Outdoor arches need a plan for wind and sun; see ' . $link('blog/how-long-do-balloon-garlands-arches-last', 'how long garlands and arches last') . '.',
            ],
            'lead' => 'Entrance arches work well for:',
            'list' => [
                'Birthday parties',
                'Wedding entrances',
                'Balloon columns beside doors and stages',
                'Baby and bridal showers',
                'Corporate events',
                'Grand openings',
                'School celebrations',
                'Seasonal events',
                'Branded photo areas',
            ],
        ],
        [
            'title' => 'Half Arch & Round Arch Balloon Decoration',
            'class' => 'service-themes-section',
            'image' => 152,
            'paragraphs' => [
                'A half arch climbs up one side of a round backdrop, shimmer wall or sign and stops partway, which looks lighter and less formal. A round arch frames the whole circle, so the backdrop becomes a finished picture frame.',
                'Both work for birthdays, baby and bridal showers, weddings, engagements and photo areas. We style them in pastels, beige and white, gold or chrome accents, flowers, custom signs, number balloons or brand colours.',
                'A half arch is also the easy choice for a restaurant: it fits beside a table without blocking the aisle.',
            ],
        ],
        [
            'title' => 'Balloon Arches for Birthday Parties',
            'class' => 'service-room-section',
            'paragraphs' => [
                'At a birthday the arch usually goes over the cake table or around the age in numbers, because that is where the photos are taken. It can also mark the entrance or a separate photo area.',
                'We build birthday arches for kids, teens, adults, first birthdays, Sweet 16s and milestone birthdays: playful and colourful, neutral and elegant, metallic, or fully themed. A pink and white arch with a foil moon and stars over a banquet table is one example.',
                'More birthday options are on our ' . $link('services/balloons-for-birthdays', 'birthday balloon decoration') . ' page.',
            ],
        ],
        [
            'title' => 'Balloon Arches for Weddings',
            'class' => 'service-backdrops-section',
            'image' => 153,
            'paragraphs' => [
                'With a restrained palette, a balloon arch looks elegant at a wedding rather than like a party prop. It can go over the reception entrance, behind the sweetheart table, around the ceremony spot, by the stage or over the dessert table.',
                'Couples usually pick white, ivory, champagne, blush, nude, sage, gold, silver or soft neutrals, often with flowers or fabric worked in. For a ceremony arch outdoors, we plan the frame and anchoring around the site.',
                'For wedding-focused decor, visit our ' . $link('services/wedding-balloons', 'wedding balloon decor') . ' page. For softer floral styling, visit our ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . ' page.',
            ],
            'lead' => 'Wedding arch placements include:',
            'list' => [
                'Venue entrances',
                'Sweetheart tables',
                'Ceremony areas',
                'Wedding photo zones',
                'Stages and feature walls',
                'Dessert table displays',
            ],
        ],
        [
            'title' => 'Balloon Arch & Garland Prices',
            'class' => 'service-prices-section',
            'paragraphs' => [
                'Starting prices in CAD. ' . hd_price_terms(),
                hd_price_factors() . ' Planning the whole event budget? Read ' . $link('blog/how-to-budget-for-balloon-decor', 'how to budget for balloon decor') . '. Send your event details and we will confirm the exact price before you book.',
            ],
            'price_table' => true,
        ],
        [
            'title' => 'Balloon Arch & Garland Decoration in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto builds balloon arches and garlands in Toronto and across the Greater Toronto Area: homes, restaurants, banquet halls, offices, schools, community spaces, stores and event venues.',
                'Looking for balloon arch rental? Our price includes delivery-day installation and takedown, so you do not have to pick anything up or return a frame. Send your date, address, colours and setup ideas, and we will suggest the right arch or garland.',
            ],
        ],
    ],
    'process_title' => 'How Balloon Arch & Garland Booking Works',
    'process' => [
        ['Share Your Event Details', 'Tell us the date, address, event type, the space and colours, and send any inspiration photos.'],
        ['Choose the Setup Style', 'Pick an arch, a garland, a half or round arch, an entrance arch, columns or a full installation. We can help you decide.'],
        ['We Plan the Design', 'We choose the balloon colours and sizes, the frame and the size of the arch, and agree on the install time.'],
        ['We Set Up the Decor', 'We build the arch or garland on site before guests arrive and come back to take it down after the event.'],
    ],
    'faq' => [
        ['Do you offer balloon arch decoration in Toronto?', 'Yes. Happy Day Toronto offers balloon arch decoration in Toronto and across the GTA for birthdays, weddings, baby showers, bridal showers, corporate events, grand openings, graduations, and private celebrations. We can create entrance arches, backdrop arches, half arches, round arches, and custom balloon arch setups for different venues.'],
        ['What is the difference between a balloon arch and a balloon garland?', 'A balloon arch usually creates a more structured frame for an entrance, backdrop, stage, or photo area. A balloon garland is more flexible and can be placed around a sign, wall, table, backdrop, staircase, or display. Both options can be customized with colours, flowers, signs, and themed details.'],
        ['Can you create balloon garland decoration for my event?', 'Yes. We create balloon garland decoration for birthdays, baby showers, bridal showers, weddings, corporate events, holiday parties, and private celebrations. Garlands can be simple and clean or more detailed with different balloon sizes, metallic accents, flowers, signage, and themed elements.'],
        ['Do you offer balloon arch decor near me?', 'Happy Day Toronto serves Toronto and many areas across the Greater Toronto Area. If you are searching for balloon arch decor near me, balloon arch decorations near me, or balloon arch decorators near me, send us your event location and date so we can confirm availability.'],
        ['Can you create an entrance arch balloon decoration?', 'Yes. Entrance arch balloon decoration is a great option for welcoming guests and making the event feel more polished from the start. It works well for birthdays, weddings, baby showers, corporate events, grand openings, school events, and seasonal celebrations.'],
        ['Do you offer half arch and round arch balloon decoration?', 'Yes. We create half arch balloon decoration and round arch balloon decoration for backdrops, welcome signs, dessert tables, photo areas, and event displays. These styles are popular for birthdays, baby showers, bridal showers, weddings, engagements, and modern party setups.'],
        ['Can balloon arches be used for weddings?', 'Yes. Balloon arch wedding decorations can be designed in elegant colours and paired with flowers, fabric, signage, or backdrops. Wedding balloon arches can be used for entrances, sweetheart tables, ceremony areas, stages, and photo zones.'],
        ['Can balloon arches and garlands be combined with a backdrop?', 'Yes. Balloon arches and garlands are often combined with backdrops to create a stronger photo area or event focal point. A backdrop can be styled with a half arch, round arch, balloon garland, flowers, signage, props, or custom colours.'],
        ['How much does balloon arch decoration cost?', 'Balloon garlands start ' . lcfirst(hd_price('garland')) . '. ' . hd_price_terms() . ' ' . hd_price_factors() . ' Flowers, signage, or custom props are added to the quote. For an accurate price, send us your event date, location, setup area, and inspiration photos.'],
        ['How far in advance should I book balloon arch or garland decor?', 'It is best to book as early as possible, especially for weekends, holidays, and larger event setups. Early booking gives more time to confirm colours, backdrop needs, venue access, installation timing, and any custom decor details.'],
    ],
    'cta_title' => 'Plan Your Balloon Arch or Garland Setup',
    'event_type' => 'Balloon Arch & Garland',
    'cta_text' => [
        'Happy Day Toronto designs and installs balloon arches and garlands in Toronto and the GTA for birthdays, weddings, showers, corporate events, entrances, backdrops and photo areas.',
        'Tell us your date, address, colours and the arch or garland you have in mind, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Balloon Arch & Garland Quote',
];
