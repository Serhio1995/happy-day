<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'seo' => [
        'title' => 'Graduation Balloons Toronto | Grad Party Arches & Backdrops',
    ],
    'schema' => ['name' => 'Graduation Balloon Decoration', 'service_type' => 'Graduation party balloon decoration'],
    'title' => 'Graduation Balloon Decorations for Grad Parties & School Events',    'intro' => [
        'Graduation balloons in Toronto and across the GTA: arches, photo backdrops, garlands in school colours and personalized balloons with the graduate’s name and class year, installed before guests arrive.',
        'We decorate front entrances, backyards, restaurants, banquet halls and school stages for kindergarten, high school, college and university graduations.',
    ],
    'hero_button' => 'Plan My Graduation Decor',
    'hero_image' => 89,
    'page_class' => 'hd-grad',
    'card_asset' => 'assets/images/graduation-balloon-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Graduation Balloon Decorations in Toronto',
            'image' => 162,
            'paragraphs' => [
                'Most graduation parties need one place that clearly belongs to the graduate. That might be the front door the family walks through after the ceremony, a photo wall in the backyard or the stage at a school event.',
                'In the photo, a purple, white and gold garland climbs the railing up to the front door, with a printed “Graduation 2020” balloon and a “Proud of our Grad” sign on the lawn. A setup like that is ready before the family gets home, and it greets guests too.',
                'For a bigger party you can combine graduation balloons with ' . $link('services/backdrop-rental', 'a backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'a balloon arch or garland') . ', ' . $link('services/balloon-ceiling-decor', 'ceiling balloons') . ' or ' . $link('services/balloon-and-flower-decoration', 'balloons with flowers') . '.',
            ],
        ],
        [
            'title' => 'Grad Party Balloons for Home & Backyard Parties',
            'class' => 'service-age-section',
            'image' => 164,
            'paragraphs' => [
                'A lot of grad parties happen at home: a dinner in the dining room, a barbecue in the backyard or an open house for relatives and classmates. In the photo, a pink, black and gold arch is built over a backyard pergola, with a personalized “Graduation 2020” balloon near the top.',
                'We size the decor to the space you actually have. A condo party room may need one garland behind the cake table. A backyard can take a full arch over the seating area. For outdoor parties in June, we plan around sun, wind and a backup spot indoors.',
            ],
            'lead' => 'Popular grad party setups:',
            'list' => [
                'Front entrance and porch garlands',
                'Backyard balloon arches',
                'Cake and dessert table garlands',
                'Balloon centerpieces for tables',
                'Balloon bouquets',
                'Photo corners with the class year',
            ],
        ],
        [
            'title' => 'Graduation Balloon Arch & Photo Backdrop',
            'class' => 'service-options-section',
            'paragraphs' => [
                'The photo area is the part of graduation decor guests use most. Everyone wants a picture with the graduate in a cap and gown, so the backdrop needs to be wide enough for the family and tall enough that the name and class year stay visible behind people.',
                'A graduation balloon arch can frame that spot, or a garland can run along a backdrop with a sign. Black and gold is the classic look, but navy and gold, white and silver or the school’s own colours work just as well.',
                'For a lit-up class year, add ' . $link('services/number-rental', '4-ft marquee numbers') . '. If you are deciding between an arch and a garland, ' . $link('blog/balloon-arch-vs-balloon-garland', 'this comparison') . ' explains the difference.',
            ],
            'lead' => 'A graduation photo backdrop can include:',
            'list' => [
                'Balloon arch or organic garland',
                'Class year in numbers',
                'Graduate’s name on a sign',
                'School-colour balloons',
                'Flowers or greenery',
                'Photo props',
            ],
        ],
        [
            'title' => 'Personalized Grad Balloons with Name & Class Year',
            'class' => 'service-themes-section',
            'image' => 163,
            'paragraphs' => [
                'A personalized balloon is what makes the decor feel like it was made for this graduate. In the photo, a large white balloon reads “Graduation 2020” in the middle of a purple and gold cluster by the front steps.',
                'We can add the graduate’s name, the class year, the school or program, or a short message. Send the exact spelling, and for more than one graduate send each name the way it should appear.',
                'The same lettering can repeat on the backdrop, the cake table and the entrance so the decor reads as one set.',
            ],
        ],
        [
            'title' => 'School-Colour Graduation Balloon Decor',
            'class' => 'service-room-section',
            'paragraphs' => [
                'School colours are the easiest way to tie the decor to the graduate. We build garlands, arches and table accents from the colours of the school, college, university or program.',
                'Gold, black, white, silver, navy, red and green come up most often. Metallic chrome balloons add shine, and white or gold balloons help when two school colours look too similar in photos.',
                'A general description like “blue” is rarely enough. Send a gown photo, the school website or an invitation, and our guide to ' . $link('blog/how-to-choose-balloon-colours-for-your-event', 'choosing balloon colours') . ' can help if you are still deciding.',
            ],
        ],
        [
            'title' => 'Graduation Stage, Banquet Hall & School Event Decor',
            'class' => 'service-backdrops-section',
            'image' => 159,
            'paragraphs' => [
                'Larger graduations need decor that reads from across the room. For a banquet hall or restaurant, that can mean balloons hanging over the tables, like the purple and white ceiling in this photo, plus an arch at the entrance and centerpieces on the tables.',
                'For kindergarten and preschool graduations, a stage garland or an arch the children walk through works well. High school and university receptions usually need a photo wall and an entrance feature.',
                'School and venue installs depend on access times and the venue’s rules, so share the contact person and setup window early. More ideas for hall events are in our post on ' . $link('blog/balloon-decor-ideas-for-restaurant-banquet-hall-events', 'restaurant and banquet hall balloon decor') . '.',
            ],
            'lead' => 'For schools and venues:',
            'list' => [
                'Graduation stage decoration with balloons',
                'Kindergarten graduation balloon arch',
                'Entrance arches and columns',
                'Balloon centerpieces',
                'Ceiling balloons over tables',
                'Photo walls for receptions',
            ],
        ],
        [
            'title' => 'Graduation Balloons Across Toronto & the GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto installs graduation balloon decor in Toronto and across the GTA: homes and condos, backyards, restaurants, banquet halls, schools, community centres and event venues.',
                'June weekends fill up quickly because ceremonies and family parties land on the same dates. ' . $link('blog/how-far-in-advance-book-balloon-decorator', 'Book early') . ' and send us the date, address, school colours, the graduate’s name and class year, and a photo of the space.',
            ],
        ],
    ],
    'process_title' => 'How Graduation Balloon Booking Works',
    'process' => [
        ['Send the Graduation Details', 'Share the date, address, graduation level, school colours, the graduate’s name and any inspiration photos.'],
        ['Choose the Setup', 'Pick an arch, a garland, a photo backdrop, a cake table setup, personalized balloons or a mix of them.'],
        ['We Plan the Design', 'We work out the colours, size, layout and installation time for your space.'],
        ['We Install the Decor', 'We set everything up before the graduate and the guests arrive, so it is ready for photos.'],
    ],
    'faq' => [
        ['Do you offer graduation balloon decor in Toronto?', 'Yes. Happy Day Toronto offers graduation balloon decor in Toronto and across the GTA for home parties, restaurants, banquet halls, schools, community spaces, outdoor celebrations, and private venues. We can create graduation balloon garlands, arches, backdrops, cake table decor, photo areas, and full celebration setups.'],
        ['What types of graduation balloon decorations can you create?', 'We create graduation balloon decorations for entrances, backdrops, dessert tables, photo zones, school events, family parties, and venue celebrations. Popular options include balloon garlands, balloon arches, graduation backdrops, year number balloons, school-colour displays, balloon bouquets, and table accents.'],
        ['Can you create balloon decoration for a graduation party?', 'Yes. We create balloon decoration for graduation party setups in homes, restaurants, banquet halls, backyards, condo party rooms, schools, and event venues. The setup can be simple and elegant or more detailed with a backdrop, garland, arch, number balloons, signage, and themed details.'],
        ['Can you match school colours?', 'Yes. We can design graduation balloon decor around school colours, university colours, program colours, or the graduate’s preferred colour palette. You can send us colour references, inspiration photos, or school details, and we will help create a matching balloon setup.'],
        ['Can graduation balloons be combined with a backdrop?', 'Yes. Graduation balloons can be combined with a backdrop to create a polished photo area for the graduate, family, and guests. A backdrop can include balloon garlands, year numbers, custom signage, school colours, flowers, and themed props.'],
        ['Do you decorate for small graduation celebrations at home?', 'Yes. We can create graduation balloon decorations for home celebrations, including living rooms, dining rooms, backyards, condo party rooms, and small private spaces. Home setups can include a balloon garland, number balloons, a small backdrop, cake table decor, or a photo corner.'],
        ['Do you offer graduation party balloon decorations for schools?', 'Yes. We can provide graduation party balloon decorations for school events, ceremonies, receptions, classroom celebrations, community spaces, and group celebrations. The design can be customized for school colours, event size, venue layout, and photo areas.'],
        ['How far in advance should I book graduation balloon decorations?', 'It is best to book graduation balloon decorations early, especially during graduation season, weekends, and busy event dates. Early booking gives more time to confirm colours, backdrop rental, venue access, setup timing, and any custom decor details.'],
    ],
    'cta_title' => 'Plan Your Graduation Balloon Decor',
    'event_type' => 'Graduation',
    'cta_text' => [
        'Tell us the date, the location, the school colours and how the graduate’s name should appear.',
        'We will suggest a graduation balloon setup that fits your space, from a front door garland to a full stage and hall.',
    ],
    'cta_button' => 'Get Graduation Balloon Decor Quote',
];
