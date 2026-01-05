<?php
class IGILatestPosts {

    public function init() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_shortcode('latest_posts', [$this, 'display_latest_posts']);
    }

    public function add_admin_menu() {
        add_options_page(
            'Settings Latest Posts', 
            'Latest Posts Settings', 
            'manage_options', 
            'igi-latest-posts', 
            [$this, 'settings_page_html']
        );
    }

    public function register_settings() {
        register_setting('igi_settings_group', 'igi_post_count');
    }

    public function settings_page_html() {
        $count = get_option('igi_post_count', 5); 
        ?>
        <div class="wrap">
            <h1>Latest Posts Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('igi_settings_group'); ?>
                <table class="form-table">
                    <tr>
                        <th>Jumlah Postingan:</th>
                        <td><input type="number" name="igi_post_count" value="<?php echo esc_attr($count); ?>" min="1" /></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    public function display_latest_posts() {
        $post_count = get_option('igi_post_count', 5);
        
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => $post_count,
            'post_status'    => 'publish',
        ];

        $query = new WP_Query($args);
        $output = '<ul class="igi-latest-posts">';

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $output .= sprintf(
                    '<li>
                        <strong><a href="%s">%s</a></strong><br>
                        <small>Tanggal: %s</small>
                    </li><br>',
                    get_permalink(),
                    get_the_title(),
                    get_the_date()
                );
            }
            wp_reset_postdata();
        } else {
            $output .= '<li>Tidak ada postingan.</li>';
        }

        $output .= '</ul>';
        return $output;
    }
}