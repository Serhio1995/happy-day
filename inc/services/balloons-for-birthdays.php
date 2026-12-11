<?php
if(!defined('ABSPATH')) exit;
$link=function($path,$label){return '<a href="'.esc_url(hd_local_url($path)).'">'.esc_html($label).'</a>';};
return [
'schema'=>['name'=>'Birthday Balloon Decoration','service_type'=>'Birthday balloon decoration','offers'=>['garland','backdrop','latex','foil','numbers']],
'title'=>'Birthday Balloon Decoration in Toronto for Kids & Adults','intro'=>[
'Birthday balloon decoration in Toronto and across the GTA: arches, garlands, backdrops, balloon columns and light-up numbers, set up at your home or venue before guests arrive.',
'We decorate first birthdays, kids’ parties, sweet 16s, 30ths, 50ths and surprise parties in homes, condos, restaurants and banquet halls.'
],
'hero_button'=>'Plan My Birthday Setup','hero_image'=>24,'page_class'=>'hd-bday','card_asset'=>'assets/images/birthday-balloon-decoration-toronto.webp',
'sections'=>[
['title'=>'Birthday Balloon Decor for Every Kind of Party','paragraphs'=>[
'Most birthday parties need one spot that clearly belongs to the birthday person: a garland behind the cake, an arch at the door or a column with their age. In the photo, a giant silver “5” sits on a red and green balloon column next to a turtle foil balloon, made for a five-year-old’s party.',
'We decorate living rooms, backyards, condo party rooms, restaurants, banquet halls and community centres. The look can be bright and playful for kids or soft and polished for adults.',
'For a bigger party, combine birthday balloons with '.$link('services/backdrop-rental','a backdrop rental').', '.$link('services/balloon-arch-garland','a balloon arch or garland').', '.$link('services/balloon-ceiling-decor','ceiling balloons').' or '.$link('services/balloon-and-flower-decoration','balloons with flowers').'.'
],'image_asset'=>'assets/images/birthday-balloons-that-set-the-scene.jpg','image_alt'=>'Silver number 5 foil balloon on a red and green balloon column with a turtle foil balloon'],
['title'=>'Birthday Balloon Decoration for Kids, Teens & Adults','class'=>'service-age-section','image'=>26,'paragraphs'=>[
'Each age calls for something different. A first birthday often gets soft colours and a cake table for photos. Teens usually want bold colours and a backdrop for selfies. Adult birthdays lean towards metallics, darker palettes or one big statement piece.',
'In the photo, “MAMA 65” is spelled out in '.$link('services/number-rental','light-up marquee letters and numbers').' inside a red balloon garland for a 65th birthday. For a 30th, 40th or 50th, the age in lights is often what guests remember.'
],'lead'=>'We decorate birthdays for:','list'=>[$link('blog/first-birthday-balloon-decoration-ideas','1st birthdays').' and kids’ parties',$link('blog/16th-birthday-balloon-decoration-ideas','Sweet 16 celebrations'),$link('blog/18th-birthday-balloon-decoration-ideas','18th birthday parties'),'30th, 40th, '.$link('blog/50th-birthday-balloon-decorations','50th').', '.$link('blog/60th-birthday-balloon-decorations','60th').', 75th and 80th birthdays','Surprise birthday parties',$link('blog/birthday-balloon-decoration-at-home','Home birthday setups'),'Restaurant and banquet hall birthdays','Outdoor birthday celebrations','Themed birthday parties']],
['title'=>'Popular Birthday Balloon Setups','class'=>'service-options-section','paragraphs'=>[
'Some parties need one focal point for photos. Others need decor in several places: the entrance, the cake table and the room itself.',
'If you are not sure what fits, send us the venue, the number of guests and a few photos you like, and we will suggest a setup for your space and budget.'
],'lead'=>'Popular options include:','list'=>['Birthday balloon garlands','Balloon arches for entrances or photo areas','Birthday balloon backdrops','Balloon columns with the age','Number balloons and marquee numbers','Cake table balloon decorations','Ceiling balloons for indoor parties','Themed birthday balloon decor','Balloon bouquets for the room','Balloon and flower accents']],
['title'=>'Kids’ Birthday Balloon Themes for Boys & Girls','class'=>'service-themes-section','image'=>27,'paragraphs'=>[
'A theme makes a kids’ birthday feel like their party. In the photo, blush pink and gold balloons wrap an arched backdrop with a rose gold “8” and a butterfly cut-out for an eighth birthday at home.',
'Popular themes include soft pastels, butterflies, '.$link('blog/princess-birthday-balloon-decoration-ideas','princess parties').', jungle and safari, sports, rainbow and red and blue '.$link('blog/superhero-birthday-balloon-decoration-ideas','superhero colours').'. For adults, black and gold, pink and gold, blue and silver or neutral beige work well.',
'We build each theme through colours, shapes, numbers and props. Browse our '.$link('blog/birthday-balloon-decoration-ideas','birthday balloon decoration ideas').' or send a photo of the invitation, and we will plan the decor around it.'
]],
['title'=>'Birthday Room & Home Decoration with Balloons','class'=>'service-room-section','paragraphs'=>[
'Balloons can change the feel of a living room, a condo or a hotel room. A room setup can include a garland on the wall, balloons around the table or window, a number in the corner or balloons on the ceiling.',
'This works well for surprise birthdays. We can set up while the birthday person is out, so the room is ready when they walk in. Tell us when the space is free and who will let us in.',
'For more home ideas, see our post on '.$link('blog/balloon-decoration-home-parties','balloon decoration for home parties').'.'
]],
['title'=>'Birthday Balloon Arch & Garland Backdrops','class'=>'service-backdrops-section','image_asset'=>'assets/images/birthday-backdrops-arches-garlands.jpg','image_alt'=>'Cream and beige birthday balloon garland with animal-print balloons in a living room','image_width'=>1000,'image_height'=>1778,'paragraphs'=>[
'Arches, garlands and backdrops are the most popular birthday decor because they give the party a main photo spot. In the photo, a cream and beige garland with animal-print balloons climbs the wall of a living room above the dessert table.',
'A garland can frame a backdrop or a table. An arch can welcome guests at the door. A backdrop with the name or age becomes the place for the cake photo. Not sure which one? Our post on '.$link('blog/balloon-arch-vs-balloon-garland','balloon arch vs garland').' compares them.',
'See more styles on our '.$link('services/balloon-arch-garland','balloon arch and garland').' and '.$link('services/backdrop-rental','backdrop rental').' pages.'
]],
['title'=>'Birthday Balloon Decoration Prices','paragraphs'=>[
'Starting prices in CAD. '.hd_price_terms(),
hd_price_factors().' Send your party details and we will confirm the exact price before you book.'
],'price_table'=>['garland','backdrop','latex','foil','numbers'],
'combos'=>['title'=>'Example Prices','intro'=>'Popular birthday setups and what they start at.','note'=>'Estimates from our starting prices in CAD, before delivery. Your exact price is confirmed in the quote.','items'=>[
['title'=>'Cake Table Garland','for'=>'Home party or small celebration','items'=>[['garland',1,'Balloon garland']]],
['title'=>'Kids’ Party','for'=>'Garland plus helium balloons for the room','items'=>[['garland',1,'Balloon garland'],['latex',20,'Latex helium balloons']]],
['title'=>'Age With a Garland','for'=>'Milestone birthday photo spot','items'=>[['garland',1,'Balloon garland'],['numbers',2,'4-ft marquee numbers']]],
['title'=>'First Birthday','for'=>'Backdrop, garland and the number 1','items'=>[['backdrop',1,'Backdrop'],['garland',1,'Balloon garland'],['numbers',1,'4-ft marquee number']]],
['title'=>'Full Photo Wall','for'=>'Restaurant or banquet hall birthday','items'=>[['backdrop',1,'Backdrop'],['garland',1,'Balloon garland'],['numbers',2,'4-ft marquee numbers']]],
]]],
['title'=>'Birthday Balloons Across Toronto & the GTA','class'=>'service-gta-section','paragraphs'=>[
'Happy Day Toronto installs birthday balloon decor in Toronto and across the GTA: homes and condos, backyards, restaurants, banquet halls, party rooms, schools and community centres.',
'Weekends book up first. Send us the date, the address, the age, your colours and a photo of the space, and we will confirm availability.'
]]
],
'process_title'=>'How Birthday Balloon Booking Works',
'process'=>[
['Tell Us About the Birthday','Share the event date, location, age, theme, colours, and any inspiration photos you have.'],
['Choose the Setup Style','We can help you choose between a balloon garland, arch, backdrop, room decoration, cake table decor, ceiling balloons, or a full birthday party setup.'],
['We Plan the Details','Our team prepares the design, colours, materials, and installation details based on your event space and schedule.'],
['We Set Up the Decor','We arrive at your location and install the birthday balloon decorations before guests arrive, so the space is ready for the celebration.']
],
'faq'=>[
['Do you offer birthday balloon decoration in Toronto?','Yes. Happy Day Toronto offers birthday balloon decoration in Toronto and across the GTA for kids, teens, adults, and milestone celebrations. We can decorate homes, condos, restaurants, banquet halls, party rooms, schools, community spaces, and event venues with custom birthday balloons designed around your theme and colours.'],
['What types of birthday balloon decorations can you create?','We create birthday balloon garlands, balloon arches, birthday backdrops, number balloon setups, cake table decorations, room balloon decoration, ceiling balloons, balloon walls, balloon bouquets, and full themed party setups. Your setup can be simple and elegant or more detailed with props, signage, flowers, and backdrop rental.'],
['Can you create balloon decoration for a birthday party at home?','Yes. We can create balloon decoration for birthday parties at home, including living rooms, dining areas, backyards, basements, condo party rooms, and small private spaces. Home setups can include a balloon garland, number balloons, birthday cake table decor, a photo backdrop, ceiling balloons, or a smaller room decoration setup.'],
['Do you decorate for milestone birthdays?','Yes. We provide balloon decoration for milestone birthdays, including 1st, 18th, 30th, 40th, 50th, 60th, 75th, and 80th birthday celebrations. Milestone setups often include number balloons, elegant balloon garlands, custom backdrops, metallic colours, cake table decor, and photo-ready displays.'],
['Can you match my birthday theme and colours?','Yes. We can design birthday balloon decor based on your colour palette, party theme, inspiration photos, age, venue, and overall celebration style. You can request bright colours, soft pastels, neutral tones, metallic balloons, character-inspired themes, elegant adult birthday styling, or a custom look.'],
['Do you offer birthday balloon decoration near me?','Happy Day Toronto serves Toronto and many areas across the Greater Toronto Area. Send us your event location and date, and we will confirm availability.'],
['Can birthday balloons be combined with a backdrop?','Yes. Birthday balloons can be combined with a backdrop rental to create a stronger photo area or cake table display. A backdrop with balloon garlands, number balloons, signage, flowers, or props is one of the most popular options for birthdays.'],
['How far in advance should I book birthday balloon decorations?','It is best to book birthday balloon decorations as early as possible, especially for weekends, holidays, and busy event seasons. Larger setups, custom themes, backdrop rentals, bouncy castle rentals, and milestone birthday decor may require more planning time. If your event is soon, contact us and we will let you know what is available.']
],
'cta_title'=>'Plan Your Birthday Balloon Decoration',
'event_type'=>'Birthday',
'cta_text'=>['Tell us the date, the location, the age and the colours or theme you have in mind.','We will suggest a birthday setup that fits your space, from one garland behind the cake to a full room.'],
'cta_button'=>'Get Birthday Balloon Decor Quote'
];
