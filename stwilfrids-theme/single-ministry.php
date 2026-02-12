<?php get_header(); stwilfrids_breadcrumbs(); while (have_posts()) : the_post(); ?>
<article>
  <h1><?php the_title(); ?></h1>
  <?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } else { echo '<div class="image-placeholder">[FEATURED MINISTRY IMAGE HERE – set as featured image on ministry]</div>'; } ?>
  <ul>
    <li><strong>Leader:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'leader_name', true) ?: 'TBC'); ?></li>
    <li><strong>Contact:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'contact_email', true) ?: '[CONTACT EMAIL HERE]'); ?></li>
    <li><strong>Schedule:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'schedule', true) ?: 'See announcements'); ?></li>
  </ul>
  <?php the_content(); ?>
</article>
<?php endwhile; get_footer(); ?>
