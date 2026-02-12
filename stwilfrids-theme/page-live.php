<?php /* Template Name: Live */ get_header(); stwilfrids_breadcrumbs();
$live_toggle = (bool) stwilfrids_get_option('live_toggle', false);
$embed = stwilfrids_get_option('live_embed_code', '');
$fb_url = stwilfrids_get_option('live_facebook_url', '');
?>
<h1>Live Streaming</h1>
<?php if ($live_toggle): ?>
<div class="embed-16x9"><?php echo $embed ? $embed : wp_oembed_get($fb_url); ?></div>
<?php if (stwilfrids_get_option('live_comments_toggle', false)) : ?><p>Comments are enabled during stream.</p><?php endif; ?>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>
<?php else: ?>
<div class="notice">We are not streaming live right now. Watch the latest sermon below.</div>
<?php $s = new WP_Query(['post_type'=>'sermon','posts_per_page'=>1]); if($s->have_posts()){ $s->the_post(); echo '<h2>'.esc_html(get_the_title()).'</h2>'; echo wp_oembed_get(get_post_meta(get_the_ID(),'youtube_url',true)); wp_reset_postdata(); } ?>
<?php endif; ?>
<?php get_footer(); ?>
