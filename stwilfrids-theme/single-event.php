<?php get_header(); stwilfrids_breadcrumbs(); while (have_posts()) : the_post();
$start = get_post_meta(get_the_ID(), 'start_datetime', true);
$end = get_post_meta(get_the_ID(), 'end_datetime', true);
$location = get_post_meta(get_the_ID(), 'location', true);
$reg = get_post_meta(get_the_ID(), 'registration_url', true);
$cost = get_post_meta(get_the_ID(), 'cost', true);
?>
<article>
  <h1><?php the_title(); ?></h1>
  <ul>
    <li><strong>Start:</strong> <?php echo esc_html($start ?: 'TBC'); ?></li>
    <li><strong>End:</strong> <?php echo esc_html($end ?: 'TBC'); ?></li>
    <li><strong>Location:</strong> <?php echo esc_html($location ?: 'TBC'); ?></li>
    <li><strong>Cost:</strong> <?php echo esc_html($cost ?: 'Free'); ?></li>
  </ul>
  <?php if ($reg) : ?><p><a class="button" href="<?php echo esc_url($reg); ?>">Register</a></p><?php endif; ?>
  <?php the_content(); ?>
  <p><a href="<?php echo esc_url(add_query_arg(['stwilfrids_ics' => get_the_ID()], home_url('/'))); ?>">Download ICS</a></p>
</article>
<?php endwhile; get_footer(); ?>
