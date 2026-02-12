<?php /* Template Name: Plan a Visit */ get_header(); stwilfrids_breadcrumbs(); ?>
<h1>Plan a Visit</h1>
<p>Find service times, parking, children’s ministry and what to expect on Sundays.</p>
<?php if (have_posts()) { while (have_posts()) { the_post(); the_content(); } } ?>
<?php get_footer(); ?>
