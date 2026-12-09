<?php
if (!defined('ABSPATH')) exit;

$link = function ($path, $label) {
    return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

return [
    'schema' => ['name' => 'Balloon Ceiling Decoration', 'service_type' => 'Helium and hanging ceiling balloon decoration'],
    'title' => 'Ceiling Balloon Decoration for Parties, Halls & Homes',    'intro' => [
        'Balloon ceiling decor in Toronto and across the GTA: helium balloons with ribbons, hanging clusters, giant balloons and setups without helium, installed before the party.',
        'We decorate living rooms, restaurants, banquet halls, party rooms and venues for birthdays, weddings, showers and holiday parties.',
    ],
    'hero_button' => 'Plan My Ceiling Balloon Setup',
    'hero_image' => 82,
    'page_class' => 'hd-ceil',
    'card_asset' => 'assets/images/balloon-ceiling-decoration-toronto.webp',
    'sections' => [
        [
            'title' => 'Helium Ceiling Balloons with Ribbons',
            'image' => 154,
            'paragraphs' => [
                'The classic ceiling is helium balloons floating up against the ceiling with ribbons hanging down over the tables. It decorates the whole room at once and takes no floor space, which is why restaurants and banquet halls book it for birthdays and weddings.',
                'Colours set the mood: blush, lilac and white for a soft evening, gold and white for a birthday in a hall, silver foil under coloured lights for a party. We fill the balloons on the day so they are still up when the party ends; for winter events and how long they float, see ' . $link('blog/helium-balloons-cold-weather', 'helium balloons in cold weather') . '.',
                'For a fuller setup, combine the ceiling with ' . $link('services/balloons-for-birthdays', 'birthday balloon decoration') . ', ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-arch-garland', 'balloon arch and garland setups') . ', or ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . '.',
            ],
        ],
        [
            'title' => 'Ceiling Balloon Decoration for Birthday Parties',
            'class' => 'service-age-section',
            'image' => 155,
            'paragraphs' => [
                'For a birthday, a ceiling full of balloons makes the room look like a party the second people walk in, even without a big backdrop.',
                'We decorate living rooms, condo party rooms, banquet halls, restaurants, playrooms and schools, in one palette or a themed mix that matches the cake table.',
                'For birthday-specific event styling, visit our ' . $link('services/balloons-for-birthdays', 'birthday balloon decoration') . ' page.',
            ],
            'lead' => 'Popular birthday ceiling setups include:',
            'list' => [
                'Party room ceiling balloons',
                'Hanging balloon decoration',
                'Birthday ceiling displays',
                'Balloons above the main table',
                'Kids’ party ceiling decor',
                'Ceiling balloons with ribbons',
                'Photo-friendly room decor',
                'Helium-free ceiling balloons',
                'Colour-themed displays',
                'Ceiling and backdrop combinations',
            ],
        ],
        [
            'title' => 'Balloon Ceiling Decor Without Helium',
            'class' => 'service-options-section',
            'paragraphs' => [
                'Yes, a ceiling can be decorated without helium. Air-filled balloons are hung from the ceiling in clusters or garlands, or attached in a way the venue allows. They do not float away or sink overnight, so this option also suits decor that has to stay up for several days.',
                'What works depends on the ceiling surface, its height, the venue rules and how long the decor has to stay. More ideas are in our guide to ' . $link('blog/balloon-decoration-ideas-without-helium', 'balloon decoration without helium') . '.',
                'Send us photos of the room and the ceiling, and we will tell you which option fits.',
            ],
            'lead' => 'Possible setup methods include:',
            'list' => [
                'Hanging balloon arrangements',
                'Ceiling-safe attached balloons',
                'Ribbon-based installations',
                'Structured decor elements',
                'Helium-free ceiling effects',
                'Venue-specific solutions',
            ],
        ],
        [
            'title' => 'Ceiling Balloon Decoration at Home',
            'class' => 'service-themes-section',
            'image' => 445,
            'paragraphs' => [
                'At home, ceiling balloons are the quickest way to change a room for a surprise party, a kids\' birthday, an anniversary or a romantic evening. Pink and white balloons over the staircase greet guests at the door; white ones over the bed or the living room make a surprise.',
                'We decorate living rooms, dining rooms, basements, bedrooms, playrooms and condo party rooms. Tell us the ceiling height and whether there are ceiling fans or smoke detectors in the way.',
                'Keep it to balloons and ribbons, or add a backdrop, a garland, a cake table or the age in numbers.',
            ],
        ],
        [
            'title' => 'Hanging Balloon Clusters & Giant Balloons',
            'class' => 'service-room-section',
            'paragraphs' => [
                'Instead of covering the whole ceiling, we can hang clusters or single giant balloons at different heights: white and chrome clusters over a long dinner table, giant white balloons above banquet tables in pink uplighting. It looks lighter and more designed than a full ceiling.',
                'Hanging decor works above tables, dance floors, play areas, dessert tables and photo corners, and helps when the walls are not good for a backdrop.',
                'We plan the heights around the ceiling, the lighting and where guests stand, so nobody walks into a balloon.',
            ],
        ],
        [
            'title' => 'Balloon Ceilings for Weddings, Halls & Restaurants',
            'class' => 'service-backdrops-section',
            'image' => 157,
            'paragraphs' => [
                'In a banquet hall or restaurant the ceiling is the biggest surface in the room, and decorating it changes every photo. At weddings it often goes over the dance floor; see our ' . $link('services/wedding-balloons', 'wedding balloon decor') . '. For New Year\'s Eve, gold, silver and clear confetti balloons are the usual mix; see ' . $link('services/new-year-balloons', 'New Year balloon decor') . '.',
                'It can be the main decor or support arches, garlands, backdrops and table decor, and we can match it to the entrance, the stage or the main backdrop.',
            ],
            'lead' => 'Ceiling decor works well for:',
            'list' => [
                'Birthday parties',
                'Kids’ celebrations',
                'School events',
                'Home parties',
                'Restaurant events',
                'Banquet hall parties',
                'Private indoor gatherings',
                'Holiday parties',
                'Baby and bridal showers',
                'Corporate celebrations',
            ],
        ],
        [
            'title' => 'Balloon Ceiling Decor in Toronto & GTA',
            'class' => 'service-gta-section',
            'paragraphs' => [
                'Happy Day Toronto decorates ceilings in Toronto and across the Greater Toronto Area: homes, condos, restaurants, banquet halls, schools, community spaces, venues and party rooms.',
                'Send us the date, address, room photos, ceiling height and colours, and we will suggest helium, hanging or air-filled decor for your space.',
            ],
        ],
    ],
    'process_title' => 'How Balloon Ceiling Decor Booking Works',
    'process' => [
        ['Share Your Event Details', 'Tell us the date, address, event type, ceiling height, room size and colours, and send inspiration photos.'],
        ['Confirm the Ceiling Setup Area', 'We check the ceiling type, the venue rules and access, and what can work safely in your room.'],
        ['Choose the Decor Style', 'Pick helium balloons with ribbons, hanging clusters, giant balloons, decor without helium or a full party setup.'],
        ['We Install the Decor', 'We install the ceiling before guests arrive.'],
    ],
    'faq' => [
        ['Do you offer balloon ceiling decor in Toronto?', 'Yes. Happy Day Toronto offers balloon ceiling decor in Toronto and across the GTA for birthdays, home parties, kids’ celebrations, indoor venues, restaurants, banquet halls, schools, and private events. We can create ceiling balloon decoration with ribbons, hanging balloons, floating-style effects, colour themes, and coordinated party decor.'],
        ['What types of balloon ceiling decoration can you create?', 'We can create balloon ceiling decoration for indoor parties, birthday rooms, kids’ events, home celebrations, party rooms, and event venues. Popular options include balloons on ceiling decor, ceiling hanging balloon decoration, birthday balloon ceiling decor, balloons in ceiling decor, and ceiling decoration with balloons above tables or photo areas.'],
        ['Can you create balloon ceiling decor without helium?', 'Yes. Balloon ceiling decor without helium may be possible depending on the ceiling type, installation area, venue rules, and setup method. We can review your space and recommend whether hanging balloons, attached balloons, or another ceiling-safe option will work for your event.'],
        ['Can you decorate a ceiling for a birthday party at home?', 'Yes. Balloon decoration on ceiling at home is a popular option for birthdays, surprise parties, kids’ celebrations, and private events. We can decorate living rooms, dining areas, basements, bedrooms, condo party rooms, and other indoor home spaces depending on access and ceiling conditions.'],
        ['Do ceiling balloons work for small rooms?', 'Yes. Ceiling balloons can work well in small rooms because they add decoration without using much floor space. For smaller rooms, we usually recommend a cleaner setup with a controlled colour palette so the decor feels festive but not overcrowded.'],
        ['Can ceiling balloon decor be combined with a backdrop?', 'Yes. Ceiling balloon decor can be combined with a backdrop, balloon garland, balloon arch, cake table decor, or photo area. This creates a more complete event look and helps connect the ceiling decoration with the rest of the party setup.'],
        ['What colours work best for balloon ceiling decor?', 'The best colours depend on the event theme. Popular options include pastels for kids’ parties, white and gold for elegant events, bright colours for birthdays, pink and blush for bridal showers, blue and white for baby showers, and custom colours for themed celebrations.'],
        ['How far in advance should I book balloon ceiling decoration?', 'It is best to book balloon ceiling decoration as early as possible, especially for weekends, holidays, and larger indoor setups. Early booking gives more time to review the ceiling type, venue rules, installation access, colours, and setup timing.'],
    ],
    'cta_title' => 'Plan Your Balloon Ceiling Decor',
    'event_type' => 'Balloon Ceiling Decor',
    'cta_text' => [
        'Happy Day Toronto designs balloon ceiling decor in Toronto and the GTA for birthdays, home parties, weddings, restaurants and banquet halls.',
        'Tell us your date, address, room details and colours, and we will help you plan the next step.',
    ],
    'cta_button' => 'Get Balloon Ceiling Decor Quote',
];
