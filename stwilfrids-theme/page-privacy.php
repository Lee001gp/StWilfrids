<?php /* Template Name: Privacy */ get_header(); stwilfrids_breadcrumbs(); ?>
<h1>Privacy Policy</h1>
<?php if (have_posts()) { while (have_posts()) { the_post(); the_content(); } } ?>
<?php get_footer(); ?>
