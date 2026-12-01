<?php
// Require after wp-load.php with the plugin active.
if (!has_filter('widget_text', 'wpsos_acy_replace_copyright_year')) throw new Exception('widget_text filter missing');
$year=date('Y');
if (apply_filters('widget_text', 'Copyright [wpsos_year]') !== "Copyright $year") throw new Exception('widget year replacement failed');
if (do_shortcode('[wpsos_year]') !== $year) throw new Exception('shortcode year failed');
do_action('wp_enqueue_scripts');
if (!wp_script_is('wpsos-copyright', 'enqueued')) throw new Exception('footer replacement script not enqueued');
echo "automatic-copyright-year WP hooks OK\n";
