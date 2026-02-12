<?php get_header(); stwilfrids_breadcrumbs(); ?>
<h1>Events</h1>
<section class="section">
  <h2>Upcoming Events</h2>
  <?php
  $upcoming = new WP_Query([
    'post_type' => 'event',
    'posts_per_page' => 20,
    'meta_key' => 'start_datetime',
    'orderby' => 'meta_value',
    'order' => 'ASC',
    'meta_query' => [[
      'key' => 'start_datetime',
      'value' => current_time('Y-m-d H:i'),
      'compare' => '>=',
      'type' => 'DATETIME'
    ]]
  ]);
  if ($upcoming->have_posts()) : while ($upcoming->have_posts()) : $upcoming->the_post(); ?>
    <article class="card"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></article>
  <?php endwhile; wp_reset_postdata(); else: ?>
    <article class="card">No upcoming events.</article>
  <?php endif; ?>
</section>
<section class="section">
  <h2>Past Events</h2>
  <?php
  $past = new WP_Query([
    'post_type' => 'event',
    'posts_per_page' => 20,
    'meta_key' => 'start_datetime',
    'orderby' => 'meta_value',
    'order' => 'DESC',
    'meta_query' => [[
      'key' => 'start_datetime',
      'value' => current_time('Y-m-d H:i'),
      'compare' => '<',
      'type' => 'DATETIME'
    ]]
  ]);
  if ($past->have_posts()) : while ($past->have_posts()) : $past->the_post(); ?>
    <article class="card"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></article>
  <?php endwhile; wp_reset_postdata(); else: ?>
    <article class="card">No past events yet.</article>
  <?php endif; ?>
</section>
<?php get_footer(); ?>
