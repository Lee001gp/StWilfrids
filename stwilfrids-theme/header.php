<?php if (!defined('ABSPATH')) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main-content">Skip to main content</a>
<header class="site-header" role="banner">
  <div class="container header-inner">
    <div>
      <?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
        <div class="logo-placeholder">[SITE LOGO HERE – upload &amp; set via Control Panel &gt; Homepage]</div>
      <?php } ?>
      <strong><?php bloginfo('name'); ?></strong>
    </div>
    <nav class="main-nav" aria-label="Main navigation">
      <?php
      wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
        'fallback_cb' => 'stwilfrids_main_navigation_fallback',
      ]);
      ?>
    </nav>
  </div>
</header>
<main id="main-content" class="container" role="main">
