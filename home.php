<?php get_header(); ?>
<div class="blog-page">
  <section class="blog-hero"><div class="hd-wrap blog-hero-inner"><span class="blog-kicker">Happy Day Toronto blog</span><h1>Party Decoration Ideas &amp; Planning Tips</h1><p>Guides for birthdays, weddings, showers, proposals, holidays and work events, plus help with colours, budget and booking. From the Happy Day Toronto team.</p></div><span class="blog-hero-curve" aria-hidden="true"></span></section>
  <section class="blog-index"><div class="hd-wrap">
    <div class="blog-index-head"><div><span>All guides</span><h2>Find Ideas for Your Event</h2></div><p>New to planning? Start with <a href="<?php echo esc_url(home_url('/blog/how-to-budget-for-balloon-decor/')); ?>">what decor costs by event size</a>, <a href="<?php echo esc_url(home_url('/blog/how-far-in-advance-book-balloon-decorator/')); ?>">how early to book</a> and <a href="<?php echo esc_url(home_url('/blog/how-to-choose-balloon-colours-for-your-event/')); ?>">how to choose colours</a>.</p></div>
    <?php if (have_posts()): ?><div class="blog-grid"><?php while(have_posts()): the_post(); get_template_part('template-parts/post-card'); endwhile; ?></div>
      <nav class="blog-pagination" aria-label="Blog pagination"><?php the_posts_pagination(['mid_size'=>1,'prev_text'=>'← Previous','next_text'=>'Next →']); ?></nav>
    <?php else: ?><div class="blog-empty"><h2>New stories are coming soon.</h2><p>Check back for balloon decor ideas and event planning inspiration.</p></div><?php endif; ?>
  </div></section>
</div>
<?php get_footer(); ?>
