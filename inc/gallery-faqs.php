<?php
if (!defined('ABSPATH')) exit;

/*
 * FAQ copy for the Gallery page ("Balloon Decoration Photos & Pictures").
 *
 * The page targets "balloon decoration photos / pictures / gallery". The
 * "balloon decoration ideas" query belongs to the blog article, so questions
 * here stay about the photos and link to that article once. Answers link
 * outward to the style pages and contact.
 */

$link = static function ($path, $label) {
  return '<a href="' . esc_url(hd_local_url($path)) . '">' . esc_html($label) . '</a>';
};

$instagram_url = function_exists('hd_instagram_url') ? hd_instagram_url() : '';
$instagram = $instagram_url
  ? '<a href="' . esc_url($instagram_url) . '" target="_blank" rel="noopener">Instagram</a>'
  : 'Instagram';

return [
  [
    'q' => 'What types of balloon decorations are in these photos?',
    'a' => 'Organic balloon garlands around backdrops, tables and doorways, balloon arches at entrances and photo spots, balloon walls, number balloons and light-up letters for milestones, ceiling installations for rooms with little floor space, and balloon-and-flower accents. See more about each on the pages for ' . $link('services/balloon-arch-garland', 'balloon arch and garland') . ', ' . $link('services/backdrop-rental', 'backdrop rental') . ', ' . $link('services/balloon-ceiling-decor', 'balloon ceiling decor') . ', ' . $link('services/number-rental', 'marquee number rental') . ' and ' . $link('services/balloon-and-flower-decoration', 'balloon and flower decoration') . '.',
  ],
  [
    'q' => 'Are these real balloon decoration pictures, and can you recreate one?',
    'a' => 'Yes, they are pictures of installations our team set up for events across Toronto and the GTA, not stock or supplier catalogue images. We can recreate the style, proportions and mood of any photo. The finished piece adapts to your venue, ceiling height, event date and the balloon colours available at the time, so your setup becomes its own version and not an exact copy. Send the photo with your details through ' . $link('contact', 'the contact page') . '.',
  ],
  [
    'q' => 'How do I order a setup like one in a photo?',
    'a' => 'Send us the photo with pictures and rough measurements of your room, your date, guest count and colours. We use them to resize the design, change the colours if needed and confirm what will fit, then send a quote. ' . $link('contact', 'Start a quote') . ' with as much of that information as you have.',
  ],
  [
    'q' => 'Will a decoration from a photo suit a smaller room?',
    'a' => 'Usually, once it is rescaled. In a condo, home or small party room a compact garland on one side or a small freestanding piece works without blocking furniture or walkways. An open banquet hall can take a full arch with a backdrop or a longer garland. Send the width of the wall, the ceiling height and where guests will gather, and we will recommend a size.',
  ],
  [
    'q' => 'Can I combine details from several pictures?',
    'a' => 'Yes. Choose one main feature and let the rest be accents, keep to two or three balloon colours plus a metallic or neutral, and avoid two large pieces competing for the same wall. Send every picture you like and tell us what you like about each one. For more planning help, read our ' . $link('blog/balloon-decoration-ideas', 'balloon decoration ideas') . ' guide.',
  ],
  [
    'q' => 'Can the indoor setups shown here go outside?',
    'a' => 'Some can, with changes. Wind, direct sun, heat and cold affect how balloons look, move and last, so outdoor decor usually needs heavier bases or frames and shaded placement. Tell us the location and timing when you ' . $link('contact', 'request a quote') . ' and we will suggest what works and what to do if the weather turns.',
  ],
  [
    'q' => 'Where can I see your newest balloon decoration photos?',
    'a' => 'We add gallery photos after events, including seasonal work around Valentine\'s Day, graduation season, Halloween and Christmas. Recent installations usually show up first on our ' . $instagram . '. If you are planning a specific holiday or theme, ask us for recent examples that are not in the gallery yet.',
  ],
  [
    'q' => 'Why do the balloons in the photos look so full and richly coloured?',
    'a' => 'We build with premium latex balloons, mostly Italian-made, from trusted Canadian suppliers. Higher-grade latex holds a rounder shape and a more saturated colour than bargain balloons, which is why the garlands, arches and backdrops photograph cleanly. We use the same balloons on every booked event.',
  ],
];
