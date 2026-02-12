<?php get_header(); stwilfrids_breadcrumbs(); while (have_posts()) : the_post(); ?>
<article>
  <h1><?php the_title(); ?></h1>
  <?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } else { echo '<div class="image-placeholder">[STAFF PHOTO HERE – set featured image on staff profile]</div>'; } ?>
  <p><strong>Role:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'role_title', true) ?: 'Leadership'); ?></p>
  <p><strong>Email:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'contact_email', true) ?: '[CONTACT EMAIL HERE]'); ?></p>
  <div><?php echo wp_kses_post(get_post_meta(get_the_ID(), 'bio', true)); ?></div>
  <?php the_content(); ?>
</article>
<?php endwhile; get_footer(); ?>
