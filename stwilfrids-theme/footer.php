</main>
<footer class="site-footer" role="contentinfo">
  <div class="container footer-columns">
    <section>
      <h2>Contact</h2>
      <p><?php echo esc_html(stwilfrids_get_option('address', 'St Wilfrid\'s Anglican Church, Pretoria East')); ?></p>
      <p><?php echo esc_html(stwilfrids_get_option('phone', '+27 [PHONE]')); ?></p>
      <p><?php echo esc_html(stwilfrids_get_option('email', '[EMAIL HERE]')); ?></p>
    </section>
    <section>
      <h2>Social</h2>
      <ul>
        <li><a href="<?php echo esc_url(stwilfrids_get_option('social_facebook_url', '#')); ?>">Facebook</a></li>
        <li><a href="<?php echo esc_url(stwilfrids_get_option('social_instagram_url', '#')); ?>">Instagram</a></li>
        <li><a href="<?php echo esc_url(stwilfrids_get_option('social_youtube_url', '#')); ?>">YouTube</a></li>
      </ul>
    </section>
    <section>
      <h2>Quicklinks</h2>
      <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'stwilfrids_main_navigation_fallback']); ?>
      <p>Created by leeapr@gmail.com</p>
    </section>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
