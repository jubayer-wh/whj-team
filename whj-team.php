<?php
/**
 * Plugin Name: WEBKIH Team Manager
 * Plugin URI:  https://webkih.com
 * Description: Manage team members with custom order, colors, and hiring card settings. Use [whj_team] to display.
 * Version:     1.6
 * Author:      Jubayer Hossain
 * Author URI:  https://jubayer.webkih.com
 * Text Domain: whj-team
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// 1. Register Custom Post Type
function whj_team_register_cpt() {
    register_post_type( 'whj_team', array(
        'labels'      => array( 'name' => 'Team Members', 'singular_name' => 'Team Member', 'menu_name' => 'WHJ Team', 'add_new' => 'Add New Member' ),
        'public'      => true,
        'menu_icon'   => 'dashicons-groups',
        'supports'    => array( 'title', 'thumbnail' ),
    ));
}
add_action( 'init', 'whj_team_register_cpt' );

// 2. Settings Page
function whj_team_register_settings() {
    add_submenu_page('edit.php?post_type=whj_team', 'Team Settings', 'Settings', 'manage_options', 'whj-team-settings', 'whj_team_settings_page');
}
add_action('admin_menu', 'whj_team_register_settings');

function whj_team_settings_page() {
    if (isset($_POST['whj_reset_settings'])) {
        delete_option('whj_team_primary_color');
        delete_option('whj_team_heading_color');
        delete_option('whj_team_subtext_color');
        delete_option('whj_team_name_color');
        delete_option('whj_team_role_color');
        delete_option('whj_team_icon_color');
        delete_option('whj_team_heading');
        echo '<div class="updated"><p>Settings reset to default.</p></div>';
    }

    if (isset($_POST['whj_save_settings'])) {
        update_option('whj_team_primary_color', sanitize_hex_color($_POST['whj_primary_color']));
        update_option('whj_team_heading_color', sanitize_hex_color($_POST['whj_heading_color']));
        update_option('whj_team_subtext_color', sanitize_hex_color($_POST['whj_subtext_color']));
        update_option('whj_team_name_color', sanitize_hex_color($_POST['whj_name_color']));
        update_option('whj_team_role_color', sanitize_hex_color($_POST['whj_role_color']));
        update_option('whj_team_icon_color', sanitize_hex_color($_POST['whj_icon_color']));
        update_option('whj_team_heading', sanitize_text_field($_POST['whj_heading']));
        update_option('whj_team_show_hiring', isset($_POST['whj_show_hiring']) ? 'yes' : 'no');
        update_option('whj_team_hiring_url', esc_url_raw($_POST['whj_hiring_url']));
        echo '<div class="updated"><p>Settings saved!</p></div>';
    }
    
    $primary    = get_option('whj_team_primary_color', '#011c39');
    $h_color    = get_option('whj_team_heading_color', '#011c39');
    $s_color    = get_option('whj_team_subtext_color', '#38bdf8');
    $n_color    = get_option('whj_team_name_color', '#ffffff');
    $r_color    = get_option('whj_team_role_color', '#38bdf8');
    $i_color    = get_option('whj_team_icon_color', '#ffffff');
    $heading    = get_option('whj_team_heading', 'Meet the Experts');
    $show_hiring = get_option('whj_team_show_hiring', 'yes');
    $hiring_url = get_option('whj_team_hiring_url', '#contact');
    ?>
    <div class="wrap">
        <h1>Team Showcase Settings</h1>
        <form method="post">
            <table class="form-table">
                <tr><th>Heading Title</th><td><input type="text" name="whj_heading" value="<?php echo esc_attr($heading); ?>" class="regular-text"></td></tr>
                <tr><th>Primary Accent</th><td><input type="color" name="whj_primary_color" value="<?php echo esc_attr($primary); ?>"></td></tr>
                <tr><th>Heading Color</th><td><input type="color" name="whj_heading_color" value="<?php echo esc_attr($h_color); ?>"></td></tr>
                <tr><th>Subtext Color</th><td><input type="color" name="whj_subtext_color" value="<?php echo esc_attr($s_color); ?>"></td></tr>
                <tr><th>Name Color</th><td><input type="color" name="whj_name_color" value="<?php echo esc_attr($n_color); ?>"></td></tr>
                <tr><th>Role Color</th><td><input type="color" name="whj_role_color" value="<?php echo esc_attr($r_color); ?>"></td></tr>
                <tr><th>Icon Color</th><td><input type="color" name="whj_icon_color" value="<?php echo esc_attr($i_color); ?>"></td></tr>
                <tr><th>Show Hiring Card</th><td><input type="checkbox" name="whj_show_hiring" value="yes" <?php checked($show_hiring, 'yes'); ?>></td></tr>
                <tr><th>Hiring Link URL</th><td><input type="url" name="whj_hiring_url" value="<?php echo esc_url($hiring_url); ?>" class="regular-text"></td></tr>
            </table>
            <?php submit_button('Save Changes', 'primary', 'whj_save_settings'); ?>
        </form>
    </div>
    <?php
}

// 3. Meta Boxes
add_action('add_meta_boxes', function() { add_meta_box('whj_team_details', 'Member Details', 'whj_team_metabox_callback', 'whj_team', 'normal', 'high'); });
function whj_team_metabox_callback($post) {
    $d = get_post_meta($post->ID, '_whj_designation', true);
    $l = get_post_meta($post->ID, '_whj_linkedin', true);
    $w = get_post_meta($post->ID, '_whj_website', true);
    $o = get_post_meta($post->ID, '_whj_order', true) ?: '0';
    echo '<p>Order: <input type="number" name="whj_order" value="'.esc_attr($o).'"></p>';
    echo '<p>Designation: <input type="text" name="whj_designation" value="'.esc_attr($d).'" style="width:100%"></p>';
    echo '<p>LinkedIn: <input type="url" name="whj_linkedin" value="'.esc_url($l).'" style="width:100%"></p>';
    echo '<p>Website: <input type="url" name="whj_website" value="'.esc_url($w).'" style="width:100%"></p>';
}
add_action('save_post', function($post_id) {
    if (isset($_POST['whj_order'])) update_post_meta($post_id, '_whj_order', intval($_POST['whj_order']));
    if (isset($_POST['whj_designation'])) update_post_meta($post_id, '_whj_designation', sanitize_text_field($_POST['whj_designation']));
    if (isset($_POST['whj_linkedin'])) update_post_meta($post_id, '_whj_linkedin', esc_url_raw($_POST['whj_linkedin']));
    if (isset($_POST['whj_website'])) update_post_meta($post_id, '_whj_website', esc_url_raw($_POST['whj_website']));
});

// 4. Assets & Dynamic CSS
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'wh-team-css', plugin_dir_url( __FILE__ ) . 'whj-team.css' );
    $p = get_option('whj_team_primary_color', '#011c39');
    $h = get_option('whj_team_heading_color', '#011c39');
    $s = get_option('whj_team_subtext_color', '#38bdf8');
    $n = get_option('whj_team_name_color', '#ffffff');
    $r = get_option('whj_team_role_color', '#38bdf8');
    $i = get_option('whj_team_icon_color', '#ffffff');

    $custom_css = "
        :root { --primary: {$p} !important; --accent: {$s} !important; }
        .wk-team-header h2 { color: {$h} !important; }
        .wk-team-header p { color: {$s} !important; }
        .wk-member-info h3 { color: {$n} !important; }
        .wk-member-info p { color: {$r} !important; }
        .wk-social-link { color: {$i} !important; }
    ";
    wp_add_inline_style('wh-team-css', $custom_css);
});

// 5. Updated Shortcode [whj_team] to match Image Design
add_shortcode( 'whj_team', function() {
    $heading = get_option('whj_team_heading', 'Meet the Experts');
    $show_hiring = get_option('whj_team_show_hiring', 'yes');
    $hiring_url = get_option('whj_team_hiring_url', '#contact');
    $query = new WP_Query(array('post_type' => 'whj_team', 'posts_per_page' => -1, 'meta_key' => '_whj_order', 'orderby' => 'meta_value_num', 'order' => 'ASC'));
    
    ob_start(); ?>
    <section class="wk-team-wrapper">
        <div class="wk-team-header">
            <h2><?php echo esc_html($heading); ?></h2>
        </div>
        <div class="wk-team-grid">
            <?php if ( $query->have_posts() ) : while ( $query->have_posts() ) : $query->the_post(); 
                $pid = get_the_ID();
                $img = get_the_post_thumbnail_url($pid, 'full') ?: 'https://via.placeholder.com/400x400';
                $role = get_post_meta($pid, '_whj_designation', true);
                $li = get_post_meta($pid, '_whj_linkedin', true);
                $web = get_post_meta($pid, '_whj_website', true);
            ?>
                <div class="wk-member-card">
                    <img src="<?php echo esc_url($img); ?>" class="wk-member-img" alt="<?php the_title(); ?>">
                    <div class="wk-member-info">
                        <div class="wk-info-top">
                            <h3><?php the_title(); ?></h3>
                            <p><?php echo esc_html($role); ?></p>
                        </div>
                        <div class="wk-member-social">
                            <?php if($li): ?><a href="<?php echo esc_url($li); ?>" class="wk-social-link" target="_blank">in</a><?php endif; ?>
                            <?php if($web): ?><a href="<?php echo esc_url($web); ?>" class="wk-social-link" target="_blank">✉</a><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); endif; ?>

            <?php if ($show_hiring === 'yes') : ?>
            <div class="wk-member-card" style="justify-content: center; align-items: center; min-height: 400px; border: 2px dashed #cbd5e1; box-shadow: none; background: transparent;">
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 3rem; color: #cbd5e1; margin-bottom: 10px;">+</div>
                    <h3 style="color: var(--primary); margin-bottom: 10px;">Join Our Team</h3>
                    <a href="<?php echo esc_url($hiring_url); ?>" style="font-weight: 700; color: var(--accent); text-decoration: none; text-transform: uppercase; font-size: 0.8rem;">View Openings &rarr;</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php return ob_get_clean();
});