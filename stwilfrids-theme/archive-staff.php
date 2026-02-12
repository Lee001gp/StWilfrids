<?php get_header(); stwilfrids_breadcrumbs(); ?>
<h1>Staff & Leadership</h1>
<div class="cards">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article class="card">
    <?php if (has_post_thumbnail()) { the_post_thumbnail('medium'); } else { echo '<div class="image-placeholder">[STAFF PHOTO HERE – set featured image on staff profile]</div>'; } ?>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <p><?php echo esc_html(get_post_meta(get_the_ID(), 'role_title', true)); ?></p>
  </article>
<?php endwhile; else: ?>
  <article class="card">No staff profiles yet.</article>
<?php endif; ?>
</div>
<?php get_footer(); ?>
