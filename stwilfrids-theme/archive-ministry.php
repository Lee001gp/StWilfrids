<?php get_header(); stwilfrids_breadcrumbs(); ?>
<h1>Ministries</h1>
<div class="cards"><?php while (have_posts()) : the_post(); ?>
<article class="card"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2></article>
<?php endwhile; ?></div>
<?php get_footer(); ?>
