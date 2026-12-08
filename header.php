<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="header-brand-bar<?php echo HD_HOLIDAY_BAR ? ' is-holiday' : ''; ?>">
    <?php if (HD_HOLIDAY_BAR): ?>
    <div class="hd-wrap header-brand-bar-inner is-holiday">
      <a href="<?php echo esc_url(hd_local_url('services/christmas-balloons')); ?>"><svg class="hb-ico" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1l2.6 4H9.2l3 4H10.6l3.2 4.2H2.2L5.4 9H3.8l3-4H5.4z" fill="#7fd3a0"/><rect x="7" y="13" width="2" height="2.4" fill="#c9965a"/><circle cx="8" cy="1.6" r="1.3" fill="#ffd36e"/></svg> Christmas decor</a>
      <span class="header-brand-message">Homes <i></i> Office parties <i></i> Restaurants &amp; venues <i></i> Dates are filling up</span>
      <span class="header-brand-message hb-short"><b class="hb-spark" aria-hidden="true"></b> Dates are filling up <b class="hb-spark" aria-hidden="true"></b></span>
      <a href="<?php echo esc_url(hd_local_url('services/new-year-balloons')); ?>"><svg class="hb-ico" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 2h4l-.4 4.2A1.6 1.6 0 0 1 5 7.6V12h1.4v1H2.6v-1H4V7.6A1.6 1.6 0 0 1 2.4 6.2zM9 2h4l.6 4.2A1.6 1.6 0 0 1 12 7.6V12h1.4v1H9.6v-1H11V7.6a1.6 1.6 0 0 1-1.6-1.4z" fill="#ffd36e"/></svg> New Year’s Eve decor</a>
    </div>
    <?php else: ?>
    <div class="hd-wrap header-brand-bar-inner">
      <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Toronto &amp; the GTA</span>
      <span class="header-brand-message">Custom decor <i></i> Thoughtful setup <i></i> Photo-ready moments</span>
      <a href="<?php echo esc_url(hd_email_href()); ?>"><i class="fa-solid fa-envelope" aria-hidden="true"></i> Let’s plan your event</a>
    </div>
    <?php endif; ?>
  </div>
  <div class="header-main">
    <div class="hd-wrap header-row">
      <div class="site-branding"><?php if (has_custom_logo()) { the_custom_logo(); } else { ?><a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">HAPPY DAY<span>TORONTO</span></a><?php } ?></div>
      <nav class="site-nav" id="site-nav" aria-label="Primary navigation">
        <div class="mobile-menu-top">
          <div class="mobile-menu-logo"><?php if(has_custom_logo()){the_custom_logo();}else{?><a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">HAPPY DAY<span>TORONTO</span></a><?php } ?></div>
          <span>Explore Happy Day</span>
        </div>
        <?php wp_nav_menu(['theme_location'=>'primary','container'=>false,'fallback_cb'=>'hd_fallback_menu']); ?>
        <div class="mobile-menu-bottom">
          <a class="mobile-menu-phone" href="<?php echo esc_url(hd_phone_href()); ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i><span><small>Call us</small><?php echo esc_html(hd_phone()); ?></span></a>
          <a class="hd-btn mobile-menu-quote" href="<?php echo esc_url(hd_local_url('contact')); ?>">Request a Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </nav>
      <div class="header-actions">
        <a class="phone icon-link" href="<?php echo esc_url(hd_phone_href()); ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i><span><?php echo esc_html(hd_phone()); ?></span></a>
        <a class="hd-btn" href="<?php echo esc_url(hd_local_url('contact')); ?>">Request a Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        <button class="mobile-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu"><span class="mobile-toggle-lines" aria-hidden="true"><i></i><i></i></span></button>
      </div>
    </div>
  </div>
</header>
<main class="site-main">
