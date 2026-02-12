<?php /* Template Name: Giving */ get_header(); stwilfrids_breadcrumbs(); ?>
<h1>Online Giving</h1>
<p><?php echo esc_html(stwilfrids_get_option('giving_intro', 'Thank you for partnering with us in ministry.')); ?></p>
<pre><?php echo esc_html(stwilfrids_get_option('giving_eft_details', "Bank: [BANK]\nAccount: [ACCOUNT]\nReference: Tithe")); ?></pre>
<?php get_footer(); ?>
