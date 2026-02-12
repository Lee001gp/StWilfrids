<?php
/**
 * Plugin Name: St Wilfrid's Core
 * Description: Core church functionality for St Wilfrid's Anglican Church.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) { exit; }

define('STWILFRIDS_CORE_PATH', plugin_dir_path(__FILE__));

require_once STWILFRIDS_CORE_PATH . 'includes/class-stwilfrids-core.php';

register_activation_hook(__FILE__, ['StWilfrids_Core', 'activate']);
StWilfrids_Core::init();
