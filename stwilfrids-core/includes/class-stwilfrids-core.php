<?php
if (!defined('ABSPATH')) { exit; }

class StWilfrids_Core {
    public static function init() {
        add_action('init', [__CLASS__, 'register_post_types']);
        add_action('init', [__CLASS__, 'register_taxonomies']);
        add_action('admin_menu', [__CLASS__, 'admin_menu']);
        add_action('admin_init', [__CLASS__, 'register_settings']);
        add_action('add_meta_boxes', [__CLASS__, 'register_meta_boxes']);
        add_action('save_post', [__CLASS__, 'save_meta_boxes']);
        add_action('init', [__CLASS__, 'register_shortcodes']);
        add_action('init', [__CLASS__, 'maybe_handle_form']);
        add_action('template_redirect', [__CLASS__, 'maybe_output_ics']);
        add_action('pre_get_posts', [__CLASS__, 'sermon_archive_filters']);
    }

    public static function activate() {
        global $wpdb;
        $table = $wpdb->prefix . 'stwilfrids_inbox';
        $charset = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS $table (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            form_type VARCHAR(20) NOT NULL,
            name VARCHAR(200) NOT NULL,
            email VARCHAR(200) NOT NULL,
            message LONGTEXT NOT NULL,
            created_at DATETIME NOT NULL,
            ip_address VARCHAR(64) DEFAULT ''
        ) $charset;";
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    public static function register_post_types() {
        register_post_type('sermon', ['label'=>'Sermons','public'=>true,'has_archive'=>true,'show_in_rest'=>true,'supports'=>['title','editor','excerpt','thumbnail']]);
        register_post_type('event', ['label'=>'Events','public'=>true,'has_archive'=>true,'show_in_rest'=>true,'supports'=>['title','editor','excerpt']]);
        register_post_type('ministry', ['label'=>'Ministries','public'=>true,'has_archive'=>true,'show_in_rest'=>true,'supports'=>['title','editor','excerpt','thumbnail']]);
        register_post_type('staff', ['label'=>'Staff','public'=>true,'has_archive'=>true,'show_in_rest'=>true,'supports'=>['title','editor','excerpt','thumbnail']]);
    }

    public static function register_taxonomies() {
        register_taxonomy('series', 'sermon', ['label' => 'Series', 'hierarchical' => true, 'show_in_rest' => true]);
        register_taxonomy('sermon_tag', 'sermon', ['label' => 'Sermon Tags', 'hierarchical' => false, 'show_in_rest' => true]);
    }

    public static function register_meta_boxes() {
        add_meta_box('sermon_meta', 'Sermon Details', [__CLASS__, 'sermon_meta_box'], 'sermon');
        add_meta_box('event_meta', 'Event Details', [__CLASS__, 'event_meta_box'], 'event');
        add_meta_box('ministry_meta', 'Ministry Details', [__CLASS__, 'ministry_meta_box'], 'ministry');
        add_meta_box('staff_meta', 'Staff Details', [__CLASS__, 'staff_meta_box'], 'staff');
    }

    public static function input($name, $label) {
        $value = get_post_meta(get_the_ID(), $name, true);
        echo '<p><label>' . esc_html($label) . '<br><input style="width:100%" type="text" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '"></label></p>';
    }

    public static function sermon_meta_box() {
        wp_nonce_field('stwilfrids_meta_nonce', 'stwilfrids_meta_nonce');
        self::input('date_preached', 'Date Preached');
        self::input('preacher', 'Preacher');
        self::input('passages', 'Passages');
        self::input('youtube_url', 'YouTube URL');
        self::input('video_mp4_url', 'MP4 URL');
        self::input('audio_mp3_url', 'MP3 URL');
        self::input('pdf_url', 'PDF URL');
        wp_editor(get_post_meta(get_the_ID(), 'summary', true), 'summary', ['textarea_name' => 'summary']);
    }

    public static function event_meta_box() {
        wp_nonce_field('stwilfrids_meta_nonce', 'stwilfrids_meta_nonce');
        self::input('start_datetime', 'Start DateTime (YYYY-MM-DD HH:MM)');
        self::input('end_datetime', 'End DateTime (YYYY-MM-DD HH:MM)');
        self::input('location', 'Location');
        self::input('registration_url', 'Registration URL');
        self::input('cost', 'Cost');
    }

    public static function ministry_meta_box() {
        wp_nonce_field('stwilfrids_meta_nonce', 'stwilfrids_meta_nonce');
        self::input('leader_name', 'Leader Name');
        self::input('contact_email', 'Contact Email');
        self::input('schedule', 'Schedule');
    }

    public static function staff_meta_box() {
        wp_nonce_field('stwilfrids_meta_nonce', 'stwilfrids_meta_nonce');
        self::input('role_title', 'Role Title');
        self::input('contact_email', 'Contact Email');
        wp_editor(get_post_meta(get_the_ID(), 'bio', true), 'bio', ['textarea_name' => 'bio']);
        echo '<p>[STAFF PHOTO HERE – set featured image on staff profile]</p>';
    }

    public static function save_meta_boxes($post_id) {
        if (!isset($_POST['stwilfrids_meta_nonce']) || !wp_verify_nonce($_POST['stwilfrids_meta_nonce'], 'stwilfrids_meta_nonce')) { return; }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
        $fields = ['date_preached','preacher','passages','youtube_url','video_mp4_url','audio_mp3_url','pdf_url','summary','start_datetime','end_datetime','location','registration_url','cost','leader_name','contact_email','schedule','role_title','bio'];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, wp_kses_post($_POST[$field]));
            }
        }
    }

    public static function register_settings() {
        register_setting('stwilfrids_settings_group', 'stwilfrids_settings', [__CLASS__, 'sanitize_settings']);
    }

    public static function sanitize_settings($settings) {
        if (!is_array($settings)) { return []; }
        foreach ($settings as $k => $v) {
            $settings[$k] = is_string($v) ? wp_kses_post($v) : $v;
        }
        $settings['live_toggle'] = empty($settings['live_toggle']) ? 0 : 1;
        $settings['live_comments_toggle'] = empty($settings['live_comments_toggle']) ? 0 : 1;

        $rows = [];
        if (!empty($settings['service_times_raw'])) {
            $lines = array_filter(array_map('trim', explode("\n", $settings['service_times_raw'])));
            foreach ($lines as $line) {
                [$day, $time, $note] = array_pad(array_map('trim', explode('|', $line)), 3, '');
                if ($day || $time || $note) {
                    $rows[] = ['day' => $day, 'time' => $time, 'note' => $note];
                }
            }
        }
        $settings['service_times'] = $rows;

        if (!empty($settings['featured_ministries']) && is_array($settings['featured_ministries'])) {
            $settings['featured_ministries'] = array_values(array_filter(array_map('absint', $settings['featured_ministries'])));
        } else {
            $settings['featured_ministries'] = [];
        }
        return $settings;
    }

    public static function admin_menu() {
        add_menu_page('St Wilfrid\'s Control Panel', 'St Wilfrid\'s Control Panel', 'manage_options', 'stwilfrids-control-panel', [__CLASS__, 'render_dashboard'], 'dashicons-admin-home', 3);
        $pages = [
            'Homepage' => 'render_homepage_settings',
            'Service Times' => 'render_service_times',
            'Live Streaming' => 'render_live_settings',
            'Giving' => 'render_giving_settings',
            'Staff Directory' => 'render_staff_manager',
            'Inbox' => 'render_inbox',
            'Weekly Checklist' => 'render_weekly_checklist'
        ];
        foreach ($pages as $title => $callback) {
            add_submenu_page('stwilfrids-control-panel', $title, $title, 'manage_options', 'stwilfrids-' . sanitize_title($title), [__CLASS__, $callback]);
        }
    }

    public static function settings_form_start($title) {
        echo '<div class="wrap"><h1>' . esc_html($title) . '</h1><form method="post" action="options.php">';
        settings_fields('stwilfrids_settings_group');
        return get_option('stwilfrids_settings', []);
    }

    public static function settings_form_end() {
        submit_button();
        echo '</form></div>';
    }

    public static function render_dashboard() {
        $sermons = wp_count_posts('sermon')->publish ?? 0;
        $events = wp_count_posts('event')->publish ?? 0;
        global $wpdb;
        $inbox = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}stwilfrids_inbox");
        echo '<div class="wrap"><h1>St Wilfrid\'s Control Panel</h1><p>Quick links for ministry operations.</p>';
        echo '<ul><li>Sermons: '.intval($sermons).'</li><li>Events: '.intval($events).'</li><li>Inbox: '.intval($inbox).'</li></ul></div>';
    }

    public static function setting_input($key, $label, $settings, $placeholder = '') {
        echo '<p><label>' . esc_html($label) . '<br><input type="text" style="width:100%" name="stwilfrids_settings[' . esc_attr($key) . ']" value="' . esc_attr($settings[$key] ?? '') . '" placeholder="' . esc_attr($placeholder) . '"></label></p>';
    }

    public static function setting_checkbox($key, $label, $settings) {
        echo '<p><label><input type="checkbox" name="stwilfrids_settings[' . esc_attr($key) . ']" value="1" ' . checked(!empty($settings[$key]), true, false) . '> ' . esc_html($label) . '</label></p>';
    }

    public static function render_homepage_settings() {
        $s = self::settings_form_start('Homepage Manager');
        self::setting_input('church_name','Church Name',$s);
        self::setting_input('address','Address',$s);
        self::setting_input('phone','Phone',$s);
        self::setting_input('email','Email',$s);
        self::setting_input('map_link_url','Map Link URL',$s);
        self::setting_input('hero_image_url','Hero Image URL',$s,'[HERO IMAGE HERE – select in settings]');
        self::setting_input('hero_title','Hero Title',$s);
        self::setting_input('hero_subtitle','Hero Subtitle',$s);
        self::setting_input('hero_cta_1_label','CTA 1 Label',$s);
        self::setting_input('hero_cta_1_link','CTA 1 Link',$s);
        self::setting_input('hero_cta_2_label','CTA 2 Label',$s);
        self::setting_input('hero_cta_2_link','CTA 2 Link',$s);
        self::setting_input('social_facebook_url','Facebook URL',$s);
        self::setting_input('social_instagram_url','Instagram URL',$s);
        self::setting_input('social_youtube_url','YouTube URL',$s);
        self::setting_input('inbox_notification_email','Inbox Notification Email',$s);

        $ministries = get_posts(['post_type' => 'ministry', 'numberposts' => -1]);
        echo '<h2>Featured Ministries</h2>';
        foreach ($ministries as $ministry) {
            $checked = in_array((int) $ministry->ID, $s['featured_ministries'] ?? [], true) ? 'checked' : '';
            echo '<p><label><input type="checkbox" name="stwilfrids_settings[featured_ministries][]" value="' . esc_attr($ministry->ID) . '" ' . $checked . '> ' . esc_html($ministry->post_title) . '</label></p>';
        }
        self::settings_form_end();
    }

    public static function render_service_times() {
        $s = self::settings_form_start('Service Times');
        echo '<p>Use one line per service in format: <code>Day | Time | Note</code></p>';
        echo '<p><label>Service Times (repeatable lines)<br><textarea name="stwilfrids_settings[service_times_raw]" rows="10" style="width:100%">'.esc_textarea($s['service_times_raw'] ?? "Sunday | 08:00 | Holy Communion\nSunday | 17:30 | Evening Service").'</textarea></label></p>';
        self::settings_form_end();
    }

    public static function render_live_settings() {
        $s = self::settings_form_start('Live Streaming Settings');
        self::setting_input('live_facebook_url','Facebook Live URL',$s);
        echo '<p><label>Embed Code<br><textarea name="stwilfrids_settings[live_embed_code]" rows="5" style="width:100%">'.esc_textarea($s['live_embed_code'] ?? '').'</textarea></label></p>';
        self::setting_checkbox('live_toggle','Live Toggle ON',$s);
        self::setting_checkbox('live_comments_toggle','Comments Toggle',$s);
        self::settings_form_end();
    }

    public static function render_giving_settings() {
        $s = self::settings_form_start('Giving');
        echo '<p><label>Giving Intro<br><textarea name="stwilfrids_settings[giving_intro]" rows="4" style="width:100%">'.esc_textarea($s['giving_intro'] ?? '').'</textarea></label></p>';
        echo '<p><label>EFT Details<br><textarea name="stwilfrids_settings[giving_eft_details]" rows="8" style="width:100%">'.esc_textarea($s['giving_eft_details'] ?? '').'</textarea></label></p>';
        self::settings_form_end();
    }

    public static function render_staff_manager() {
        $staff = get_posts(['post_type' => 'staff', 'numberposts' => -1]);
        echo '<div class="wrap"><h1>Staff Directory Manager</h1><p>Quick edit contacts and roles below.</p><table class="widefat"><thead><tr><th>Name</th><th>Role</th><th>Email</th><th>Actions</th></tr></thead><tbody>';
        foreach ($staff as $person) {
            echo '<tr><td>'.esc_html($person->post_title).'</td><td>'.esc_html(get_post_meta($person->ID, 'role_title', true)).'</td><td>'.esc_html(get_post_meta($person->ID, 'contact_email', true)).'</td><td><a href="'.esc_url(get_edit_post_link($person->ID)).'">Edit</a></td></tr>';
        }
        echo '</tbody></table><p><a class="button button-primary" href="'.esc_url(admin_url('post-new.php?post_type=staff')).'">Add Staff Profile</a></p></div>';
    }

    public static function render_inbox() {
        global $wpdb;
        $table = $wpdb->prefix . 'stwilfrids_inbox';
        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $rows = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC", ARRAY_A);
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename=stwilfrids-inbox.csv');
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','Type','Name','Email','Message','Created']);
            foreach ($rows as $row) { fputcsv($out, [$row['id'],$row['form_type'],$row['name'],$row['email'],$row['message'],$row['created_at']]); }
            exit;
        }
        $items = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC LIMIT 200");
        echo '<div class="wrap"><h1>Forms Inbox</h1><p><a class="button" href="?page=stwilfrids-inbox&export=csv">Export CSV</a></p><table class="widefat"><thead><tr><th>Type</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr></thead><tbody>';
        foreach ($items as $item) {
            echo '<tr><td>'.esc_html($item->form_type).'</td><td>'.esc_html($item->name).'</td><td>'.esc_html($item->email).'</td><td>'.esc_html($item->message).'</td><td>'.esc_html($item->created_at).'</td></tr>';
        }
        echo '</tbody></table></div>';
    }

    public static function recent_sermon_exists() {
        $q = new WP_Query([
            'post_type' => 'sermon',
            'posts_per_page' => 1,
            'date_query' => [['after' => '7 days ago']]
        ]);
        return $q->have_posts();
    }

    public static function upcoming_events_exist() {
        $q = new WP_Query([
            'post_type' => 'event',
            'posts_per_page' => 1,
            'meta_query' => [[
                'key' => 'start_datetime',
                'value' => [current_time('Y-m-d H:i'), gmdate('Y-m-d H:i', strtotime('+30 days'))],
                'compare' => 'BETWEEN',
                'type' => 'DATETIME'
            ]]
        ]);
        return $q->have_posts();
    }

    public static function render_weekly_checklist() {
        $history = get_option('stwilfrids_weekly_history', []);
        if (isset($_POST['stwilfrids_weekly_nonce']) && wp_verify_nonce($_POST['stwilfrids_weekly_nonce'], 'save_weekly_checklist')) {
            $checks = array_map('sanitize_text_field', $_POST['checks'] ?? []);
            $record = [
                'iso_week' => (int) wp_date('W'),
                'year' => (int) wp_date('Y'),
                'completed_by' => wp_get_current_user()->user_login,
                'timestamps' => current_time('mysql'),
                'sermon_link' => esc_url_raw($_POST['sermon_link'] ?? ''),
                'live_status' => sanitize_text_field($_POST['live_status'] ?? ''),
                'checks' => $checks,
                'sermon_recent_ok' => self::recent_sermon_exists() ? 'yes' : 'no',
                'events_30d_ok' => self::upcoming_events_exist() ? 'yes' : 'no',
                'no_notices_week' => empty($_POST['no_notices_week']) ? 'no' : 'yes',
                'no_events_week' => empty($_POST['no_events_week']) ? 'no' : 'yes',
                'not_streaming_week' => empty($_POST['not_streaming_week']) ? 'no' : 'yes',
            ];
            $history[] = $record;
            update_option('stwilfrids_weekly_history', $history);
            echo '<div class="updated"><p>Checklist marked complete.</p></div>';
        }

        echo '<div class="wrap"><h1>Weekly Checklist</h1><form method="post">';
        wp_nonce_field('save_weekly_checklist', 'stwilfrids_weekly_nonce');
        $steps = [
            'Confirm service times',
            'Publish sermon (within last 7 days)',
            'Add notices (within last 7 days) or select No notices this week',
            'Add/confirm events (next 30 days) or select No events this week',
            'Live toggle ON or select Not streaming this week',
            'Final review & Mark complete'
        ];
        foreach ($steps as $i => $step) {
            echo '<p><label><input type="checkbox" name="checks[]" value="'.esc_attr($step).'"> '.esc_html(($i+1).'. '.$step).'</label></p>';
        }
        echo '<p><label><input type="checkbox" name="no_notices_week" value="1"> No notices this week</label></p>';
        echo '<p><label><input type="checkbox" name="no_events_week" value="1"> No events this week</label></p>';
        echo '<p><label><input type="checkbox" name="not_streaming_week" value="1"> Not streaming this week</label></p>';
        echo '<p><label>Sermon Link <input type="url" name="sermon_link" style="width:100%"></label></p>';
        echo '<p><label>Live Status <input type="text" name="live_status" style="width:100%"></label></p>';
        submit_button('Mark complete');

        echo '</form><h2>History</h2><table class="widefat"><thead><tr><th>Year</th><th>Week</th><th>By</th><th>At</th><th>Sermon Link</th><th>Live</th><th>Sermon&lt;7d</th><th>Events30d</th></tr></thead><tbody>';
        foreach (array_reverse($history) as $row) {
            echo '<tr><td>'.esc_html($row['year']).'</td><td>'.esc_html($row['iso_week']).'</td><td>'.esc_html($row['completed_by']).'</td><td>'.esc_html($row['timestamps']).'</td><td>'.esc_html($row['sermon_link']).'</td><td>'.esc_html($row['live_status']).'</td><td>'.esc_html($row['sermon_recent_ok'] ?? '').'</td><td>'.esc_html($row['events_30d_ok'] ?? '').'</td></tr>';
        }
        echo '</tbody></table></div>';
    }

    public static function register_shortcodes() {
        add_shortcode('stwilfrids_contact_form', [__CLASS__, 'contact_form_shortcode']);
        add_shortcode('stwilfrids_prayer_form', [__CLASS__, 'prayer_form_shortcode']);
    }

    public static function form_markup($type) {
        $action = esc_url(add_query_arg('stwilfrids_form', $type, home_url('/')));
        ob_start(); ?>
        <form method="post" action="<?php echo $action; ?>">
            <?php wp_nonce_field('stwilfrids_form_' . $type, 'stwilfrids_nonce'); ?>
            <p><label>Name <input required type="text" name="name"></label></p>
            <p><label>Email <input required type="email" name="email"></label></p>
            <p><label>Message <textarea required name="message"></textarea></label></p>
            <p class="screen-reader-text"><label>Leave this empty <input type="text" name="website"></label></p>
            <button type="submit">Submit</button>
        </form>
        <?php return ob_get_clean();
    }

    public static function contact_form_shortcode() { return self::form_markup('contact'); }
    public static function prayer_form_shortcode() { return self::form_markup('prayer'); }

    public static function maybe_handle_form() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_GET['stwilfrids_form'])) { return; }
        $type = sanitize_key($_GET['stwilfrids_form']);
        if (!in_array($type, ['contact', 'prayer'], true)) { return; }
        if (!isset($_POST['stwilfrids_nonce']) || !wp_verify_nonce($_POST['stwilfrids_nonce'], 'stwilfrids_form_' . $type)) { return; }
        if (!empty($_POST['website'])) { wp_die('Spam detected'); }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $key = 'stwilfrids_rate_' . md5($type . $ip);
        if (get_transient($key)) { wp_die('Please wait before sending another request.'); }
        set_transient($key, 1, 60);

        $name = sanitize_text_field($_POST['name'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        $message = sanitize_textarea_field($_POST['message'] ?? '');

        global $wpdb;
        $wpdb->insert($wpdb->prefix . 'stwilfrids_inbox', [
            'form_type' => $type,
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'created_at' => current_time('mysql'),
            'ip_address' => sanitize_text_field($ip)
        ]);

        $settings = get_option('stwilfrids_settings', []);
        $notify = $settings['inbox_notification_email'] ?? get_option('admin_email');
        wp_mail($notify, 'New ' . ucfirst($type) . ' form submission', "Name: {$name}\nEmail: {$email}\n\n{$message}");

        wp_safe_redirect(add_query_arg('submitted', '1', wp_get_referer() ?: home_url('/')));
        exit;
    }

    public static function sermon_archive_filters($query) {
        if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive('sermon')) { return; }
        $meta_query = [];
        if (!empty($_GET['preacher'])) {
            $meta_query[] = ['key' => 'preacher', 'value' => sanitize_text_field($_GET['preacher']), 'compare' => 'LIKE'];
        }
        if ($meta_query) { $query->set('meta_query', $meta_query); }

        $tax_query = [];
        if (!empty($_GET['series'])) {
            $tax_query[] = ['taxonomy' => 'series', 'field' => 'slug', 'terms' => sanitize_text_field($_GET['series'])];
        }
        if (!empty($_GET['sermon_tag'])) {
            $tax_query[] = ['taxonomy' => 'sermon_tag', 'field' => 'slug', 'terms' => sanitize_text_field($_GET['sermon_tag'])];
        }
        if ($tax_query) { $query->set('tax_query', $tax_query); }
    }

    public static function maybe_output_ics() {
        if (empty($_GET['stwilfrids_ics'])) { return; }
        $event_id = absint($_GET['stwilfrids_ics']);
        if (get_post_type($event_id) !== 'event') { return; }
        $title = get_the_title($event_id);
        $start = get_post_meta($event_id, 'start_datetime', true);
        $end = get_post_meta($event_id, 'end_datetime', true);
        $location = get_post_meta($event_id, 'location', true);

        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename=event-' . $event_id . '.ics');
        echo "BEGIN:VCALENDAR\nVERSION:2.0\nPRODID:-//StWilfrids//EN\nBEGIN:VEVENT\nUID:" . esc_html($event_id) . "@stwilfrids\nDTSTAMP:" . gmdate('Ymd\\THis\\Z') . "\nDTSTART:" . gmdate('Ymd\\THis\\Z', strtotime($start)) . "\nDTEND:" . gmdate('Ymd\\THis\\Z', strtotime($end)) . "\nSUMMARY:" . self::ics_escape($title) . "\nLOCATION:" . self::ics_escape($location) . "\nEND:VEVENT\nEND:VCALENDAR";
        exit;
    }

    public static function ics_escape($value) {
        return str_replace([",", ";", "\n"], ["\\,", "\\;", "\\n"], $value);
    }
}
