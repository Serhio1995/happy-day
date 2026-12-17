<?php
/**
 * Call-to-action appended after every blog article by single.php.
 * Pulls the phone number from the Customizer contact helpers.
 */
if(!defined('ABSPATH')) exit;
$hd_cta=hd_blog_cta_copy();
$hd_cta_url=$hd_cta['url'];
?>
<aside class="hd-blog-cta" aria-labelledby="hd-blog-cta-title">
  <span class="hd-blog-cta-balloons" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
  <div class="hd-blog-cta-body">
    <p class="hd-blog-cta-eyebrow"><?php echo esc_html($hd_cta['eyebrow']); ?></p>
    <h2 id="hd-blog-cta-title"><?php echo esc_html($hd_cta['title']); ?></h2>
    <p class="hd-blog-cta-text"><?php echo esc_html($hd_cta['text']); ?></p>
    <div class="hd-blog-cta-actions">
      <a class="hd-btn" href="<?php echo esc_url($hd_cta_url); ?>"><?php echo esc_html($hd_cta['button']); ?> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      <?php if(hd_phone_href()): ?>
      <a class="hd-blog-cta-phone" href="<?php echo esc_url(hd_phone_href()); ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i><span><?php echo esc_html(hd_phone()); ?></span></a>
      <?php endif; ?>
    </div>
  </div>
</aside>
