<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'seo' => [
        'title' => 'Halloween Balloons Toronto | Spooky Arches & Bouquets',
    ],
    'schema' => ['name' => 'Halloween Balloon Decoration', 'service_type' => 'Halloween party balloon decoration'],
    'title' => 'Halloween Balloon Decorations for Parties, Kids & Businesses',    'intro' => [
        'Halloween balloons in Toronto and across the GTA: spooky arches and garlands, giant foil characters, Halloween bouquets and balloon columns, installed before the party starts.',
        'We decorate homes, kids’ parties, schools, restaurants, bars, shops and offices, from cute pumpkins for little ones to black and gold decor for adults.',
    ],
    'hero_button' => 'Plan My Halloween Decor',
    'hero_image' => 90,
    'page_class' => 'hd-hall',
    'card_asset' => 'assets/images/halloween-balloon-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Halloween Balloon Decorations in Toronto',
            'image' => 169,
            'paragraphs' => [
                'Halloween decor works best when one piece sets the mood as soon as people walk in. In the photo, a giant skeleton-in-a-suit foil balloon greets guests in a restaurant, and it is easy to spot from across the room.',
                'Around a centrepiece like that we can add a garland, an arch over the entrance, bouquets on the tables or balloons on the ceiling. The look can be friendly, dramatic or styled to a business’s colours.',
                'For a fuller setup, combine Halloween balloons with ' . $link('services/backdrop-rental', 'a backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'a balloon arch or garland') . ' or ' . $link('services/balloon-ceiling-decor', 'ceiling balloons') . '.',
            ],
        ],
        [
            'title' => 'Halloween Party Balloons: Bouquets, Characters & Arches',
            'class' => 'service-age-section',
            'image' => 170,
            'paragraphs' => [
                'For a house party or a small office party, a few strong pieces are often enough. In the photo, two skeleton foil characters stand on either side of a “Happy Halloween” bouquet topped with a jack-o’-lantern in a witch hat.',
                'Helium bouquets can be placed on a bar, a dessert table or by the door, and foil characters can stand on their own. For a bigger party, add a garland behind the food table or an arch where guests take photos.',
            ],
            'lead' => 'Popular Halloween party balloons:',
            'list' => [
                'Halloween helium bouquets',
                'Giant foil character balloons',
                'Pumpkin balloon arches',
                'Spooky balloon garlands',
                'Balloon columns at the entrance',
                'Halloween balloon centerpieces',
            ],
        ],
        [
            'title' => 'Halloween Balloon Arch & Garland Backdrops',
            'class' => 'service-options-section',
            'paragraphs' => [
                'A Halloween balloon arch or garland gives guests one clear place for costume photos. It can frame the entrance, run along a dessert table or sit behind a sign with the party name.',
                'Black and orange is the classic palette. Purple, silver, green, dark red and metallic gold change the mood from playful to elegant, and pumpkins, bats or a spooky sign can be added to the garland.',
                'Not sure which one fits your space? Our post on ' . $link('blog/balloon-arch-vs-balloon-garland', 'balloon arch vs garland') . ' compares the two.',
            ],
            'lead' => 'Popular Halloween colour palettes:',
            'list' => [
                'Black and orange',
                'Black, purple and silver',
                'Orange, white and gold',
                'Black, green and purple',
                'White and black ghost theme',
                'Pumpkin orange and beige',
                'Dark red and black',
                'Custom brand colours',
            ],
        ],
        [
            'title' => 'Kids’ Halloween & Halloween Birthday Balloons',
            'class' => 'service-themes-section',
            'image' => 172,
            'paragraphs' => [
                'For children, Halloween should feel fun, not frightening. In the photo, a bouquet with a smiling jack-o’-lantern, ghosts and “Happy Halloween” balloons stands next to a scarecrow.',
                'Bright orange, purple and green, friendly pumpkins and cute ghosts work well for school, daycare and family parties. We adjust how spooky the decor gets to the children’s ages.',
                'Birthdays in late October often turn into Halloween birthdays. A Halloween birthday balloon arch or garland can include the child’s age and name, just like our other ' . $link('services/balloons-for-birthdays', 'birthday balloon decorations') . '.',
            ],
        ],
        [
            'title' => 'Halloween Balloon Decor for Restaurants, Shops & Offices',
            'class' => 'service-room-section',
            'paragraphs' => [
                'Restaurants, bars, cafes, salons, boutiques and offices use Halloween balloons to give customers and staff something to photograph. Window displays, entrance arches, a column by the counter or a backdrop for a staff party all work.',
                'For a display that stays up for several days, tell us the full period and where it will stand. Sunlight, heat and doors that open all the time affect how long balloons last, so we suggest a spot that keeps the decor looking good.',
                'For branded or corporate setups, see our ' . $link('services/corporate-event-balloons', 'corporate event balloons') . ' page and our ideas for ' . $link('blog/balloon-decor-ideas-for-restaurant-banquet-hall-events', 'restaurant and banquet hall decor') . '.',
            ],
        ],
        [
            'title' => 'Spooky Balloon Columns & Halloween Decor for Adults',
            'class' => 'service-backdrops-section',
            'image' => 171,
            'paragraphs' => [
                'Adult Halloween parties usually go darker and more stylish. In the photo, a column of black and chrome gold balloons is topped with a gold skull, with a dancing skeleton and a “Happy Halloween” balloon behind it.',
                'A pair of columns can frame a doorway or a bar, and they take up much less floor space than an arch. Late October can be cold and windy, so for porches and outdoor entrances read our notes on ' . $link('blog/helium-balloons-cold-weather', 'helium balloons in cold weather') . '.',
            ],
            'lead' => 'Details for a Halloween setup:',
            'list' => [
                'Skulls and skeleton foil balloons',
                'Pumpkins and friendly ghosts',
                'Bats, spiders and webs',
                'Black and metallic gold accents',
                'Candy table styling',
                'Spooky custom signage',
            ],
        ],
        [
            'title' => 'Halloween Balloons Across Toronto & the GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto installs Halloween balloon decor in Toronto and across the GTA: homes and condos, schools and daycares, restaurants, bars, shops, offices and event venues.',
                'The last weekends of October fill up first. Send us the date, the address, the kind of party, your colours and a photo of the space, and we will suggest a setup.',
            ],
        ],
    ],
    'process_title' => 'How Halloween Balloon Booking Works',
    'process' => [
        ['Share Your Event Details', 'Tell us your event date, location, event type, colour palette, setup area, and any inspiration photos you have.'],
        ['Choose the Halloween Setup Style', 'We can help you choose a Halloween balloon garland, arch, backdrop, photo area, entrance display, ceiling balloons, or full themed setup.'],
        ['We Plan the Design', 'Our team prepares the balloon colours, layout, decor elements, installation details, and timing based on your event space and schedule.'],
        ['We Set Up the Decor', 'We arrive at your location and install the Halloween balloon decorations before guests, customers, students, or family members arrive.'],
    ],
    'faq' => [
        ['Do you offer Halloween balloon decor in Toronto?', 'Yes. Happy Day Toronto offers Halloween balloon decor in Toronto and across the GTA for home parties, school events, restaurants, retail displays, offices, community celebrations, and private events. We can create balloon garlands, arches, backdrops, photo areas, entrance displays, and full Halloween-themed balloon setups.'],
        ['What types of Halloween balloon decorations can you create?', 'We can create Halloween balloon decorations for entrances, backdrops, dessert tables, photo zones, classrooms, retail spaces, restaurants, and party rooms. Popular options include black and orange balloon garlands, spooky arches, balloon walls, ghost-themed displays, pumpkin-inspired decor, and Halloween backdrops with balloons.'],
        ['Can Halloween balloons be used for a photo backdrop?', 'Yes. Halloween balloons work very well for photo backdrops because they create a clear themed area for guests, families, kids, staff, or customers to take pictures. A backdrop can be styled with balloon garlands, props, signage, spooky details, and custom colours.'],
        ['Do you decorate Halloween parties for kids?', 'Yes. We create Halloween balloon decor for kids’ parties, school celebrations, daycare events, family gatherings, and community events. Kids’ Halloween setups can be playful and friendly with pumpkins, ghosts, bats, spiders, bright colours, and cute spooky details.'],
        ['Do you offer Halloween balloon decor for businesses?', 'Yes. We provide Halloween balloon decoration for restaurants, cafes, salons, boutiques, offices, studios, retail stores, and branded seasonal displays. These setups can help create a festive atmosphere and give customers or staff a photo-ready area.'],
        ['What colours work best for Halloween balloon decor?', 'Popular colours for Halloween balloon decor include black, orange, purple, white, silver, green, dark red, and metallic accents. We can also match the balloon colours to your brand, venue, party theme, or inspiration photos.'],
        ['Can Halloween balloons be combined with backdrops or props?', 'Yes. Halloween balloons can be combined with backdrops, signs, props, dessert tables, ceiling balloons, arches, and themed decorative details. This creates a fuller Halloween event setup and makes the main display more photo-ready.'],
        ['How far in advance should I book Halloween balloon decorations?', 'It is best to book Halloween balloon decorations early because seasonal dates can fill quickly, especially for weekends, school events, business displays, and larger party setups. Early booking gives more time to confirm colours, venue access, setup timing, and custom decor details.'],
    ],
    'cta_title' => 'Plan Your Halloween Balloon Decor',
    'event_type' => 'Halloween Party',
    'cta_text' => [
        'Tell us the date, the location, who the party is for and how spooky it should be.',
        'We will suggest Halloween balloons that fit your space, from one bouquet on the bar to a full arch at the entrance.',
    ],
    'cta_button' => 'Get Halloween Balloon Decor Quote',
];
