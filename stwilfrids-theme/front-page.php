<?php get_header(); ?>
<?php
$hero_title = stwilfrids_get_option('hero_title', 'Welcome to St Wilfrid\'s Anglican Church');
$hero_subtitle = stwilfrids_get_option('hero_subtitle', 'A Christ-centered church family in Pretoria East.');
$cta_1_label = stwilfrids_get_option('hero_cta_1_label', 'Plan a Visit');
$cta_1_link = stwilfrids_get_option('hero_cta_1_link', home_url('/plan-a-visit/'));
$cta_2_label = stwilfrids_get_option('hero_cta_2_label', 'Latest Sermon');
$cta_2_link = stwilfrids_get_option('hero_cta_2_link', get_post_type_archive_link('sermon'));
$hero_image = stwilfrids_get_option('hero_image_url', '');
$live_toggle = (bool) stwilfrids_get_option('live_toggle', false);
?>
<section class="hero" aria-labelledby="hero-title">
  <div class="container hero-grid">
    <div>
      <?php if ($hero_image) : ?>
        <img src="<?php echo esc_url($hero_image); ?>" alt="Church hero" />
      <?php else : ?>
        <div class="image-placeholder">[HERO IMAGE HERE – select in settings]</div>
      <?php endif; ?>
    </div>
    <div>
      <h1 id="hero-title"><?php echo esc_html($hero_title); ?></h1>
      <p><?php echo esc_html($hero_subtitle); ?></p>
      <a class="button" href="<?php echo esc_url($cta_1_link); ?>"><?php echo esc_html($cta_1_label); ?></a>
      <a class="button" href="<?php echo esc_url($cta_2_link); ?>"><?php echo esc_html($cta_2_label); ?></a>
      <?php if ($live_toggle) : ?>
        <div class="notice" role="status">We are live now. <a href="<?php echo esc_url(home_url('/live/')); ?>">Join Facebook Live</a>.</div>
      <?php endif; ?>
    </div>
  </div>
</section>
<section class="section">
  <h2>Service Times</h2>
  <?php $times = stwilfrids_get_option('service_times', []); if (!empty($times) && is_array($times)) : ?>
    <ul>
      <?php foreach ($times as $row) : ?>
        <li><strong><?php echo esc_html($row['day'] ?? 'Day'); ?>:</strong> <?php echo esc_html($row['time'] ?? 'Time'); ?> <?php echo esc_html($row['note'] ?? ''); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>Sunday 08:00 Holy Communion<br>Sunday 17:30 Evening Service</p>
  <?php endif; ?>
</section>
<section class="section">
  <h2>Latest Sermon</h2>
  <?php
  $latest_sermon = new WP_Query(['post_type' => 'sermon', 'posts_per_page' => 1]);
  if ($latest_sermon->have_posts()) :
    while ($latest_sermon->have_posts()) : $latest_sermon->the_post(); ?>
      <article class="card"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><?php the_excerpt(); ?></article>
    <?php endwhile;
    wp_reset_postdata();
  else : ?>
    <div class="card">No sermon posted yet.</div>
  <?php endif; ?>
</section>
<section class="section">
  <h2>Upcoming Events</h2>
  <div class="cards">
  <?php
  $events = new WP_Query(['post_type' => 'event', 'posts_per_page' => 3, 'meta_key' => 'start_datetime', 'orderby' => 'meta_value', 'order' => 'ASC']);
  if ($events->have_posts()) : while ($events->have_posts()) : $events->the_post(); ?>
    <article class="card"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></article>
  <?php endwhile; wp_reset_postdata(); else: ?>
    <article class="card">No upcoming events listed.</article>
  <?php endif; ?>
  </div>
</section>
<section class="section">
  <h2>Latest Notices</h2>
  <?php
  $notices = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'category_name' => 'notices']);
  if ($notices->have_posts()) : while ($notices->have_posts()) : $notices->the_post(); ?>
    <article class="card"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></article>
  <?php endwhile; wp_reset_postdata(); else: ?>
    <div class="card">No notices this week.</div>
  <?php endif; ?>
</section>
<section class="section">
  <h2>Ministries Highlights</h2>
  <div class="cards">
  <?php
  $ministry_ids = stwilfrids_get_option('featured_ministries', []);
  $ministries = new WP_Query(['post_type' => 'ministry', 'post__in' => is_array($ministry_ids) ? $ministry_ids : [], 'posts_per_page' => 3]);
  if ($ministries->have_posts()) : while ($ministries->have_posts()) : $ministries->the_post(); ?>
    <article class="card"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></article>
  <?php endwhile; wp_reset_postdata(); else: ?>
    <article class="card">[FEATURED MINISTRY IMAGE HERE – set as featured image on ministry]</article>
  <?php endif; ?>
  </div>
</section>
<section class="section">
  <h2>Location &amp; Contact</h2>
  <p><a href="<?php echo esc_url(stwilfrids_get_option('map_link_url', '#')); ?>">Open map</a></p>
  <p>Email: <?php echo esc_html(stwilfrids_get_option('email', '[EMAIL HERE]')); ?></p>
</section>
<?php get_footer(); ?>
