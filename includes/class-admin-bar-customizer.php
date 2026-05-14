<?php

if (! defined('ABSPATH')) {
    exit;
}

class Admin_Bar_Customizer
{
    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function __construct()
    {
        $this->init_hooks();
    }

    public function run()
    {
        $this->load_textdomain();
    }

    private function load_textdomain()
    {
        load_plugin_textdomain('admin-bar-customizer', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }

    private function init_hooks()
    {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_notices', [$this, 'show_admin_notices']);
        add_action('init', [$this, 'control_admin_bar_visibility']);
        add_action('admin_bar_menu', [$this, 'customize_admin_bar'], 999);
    }

    public function add_admin_menu()
    {
        add_menu_page(
            __('Admin Bar Customizer', 'admin-bar-customizer'),
            __('Admin Bar', 'admin-bar-customizer'),
            'manage_options',
            'admin-bar-customizer',
            [$this, 'settings_page_callback'],
            'dashicons-welcome-view-site',
            84
        );
    }

    public function register_settings()
    {
        register_setting(
            'abc_settings_group',
            'abc_options',
            [$this, 'sanitize_settings']
        );

        add_settings_section(
            'abc_general_section',
            __('General Settings', 'admin-bar-customizer'),
            null,
            'admin-bar-customizer'
        );

        add_settings_field(
            'abc_show_admin_bar',
            __('Show Admin Bar For', 'admin-bar-customizer'),
            [$this, 'show_admin_bar_callback'],
            'admin-bar-customizer',
            'abc_general_section'
        );

        add_settings_field(
            'abc_remove_nodes',
            __('Remove Default Nodes', 'admin-bar-customizer'),
            [$this, 'remove_nodes_callback'],
            'admin-bar-customizer',
            'abc_general_section'
        );
    }

    public function sanitize_settings($input)
    {
        $sanitized = [];
        $sanitized['show_for_roles'] = isset($input['show_for_roles']) ? array_map('sanitize_text_field', $input['show_for_roles']) : ['administrator'];
        $sanitized['remove_nodes'] = isset($input['remove_nodes']) ? array_map('sanitize_text_field', $input['remove_nodes']) : [];

        return $sanitized;
    }

    public function show_admin_bar_callback()
    {
        $options = get_option('abc_options', []);
        $selected_roles = isset($options['show_for_roles']) ? $options['show_for_roles'] : ['administrator'];
        $roles = wp_roles()->get_names();
?>
        <select name="abc_options[show_for_roles][]" multiple size="6" style="width:300px;">
            <?php foreach ($roles as $role => $name) : ?>
                <option value="<?php echo esc_attr($role); ?>" <?php echo in_array($role, $selected_roles) ? 'selected' : ''; ?>>
                    <?php echo esc_html($name); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="description"><?php esc_html_e('Hold Ctrl (Windows) or Command (Mac) to select multiple roles.', 'admin-bar-customizer'); ?></p>


    <?php

    }

    public function remove_nodes_callback()
    {
        $options = get_option('abc_options', []);
        $checked_nodes = isset($options['remove_nodes']) ? $options['remove_nodes'] : [];
        $nodes = [
            'wp-logo' => __('WP Logo', 'admin-bar-customizer'),
            'site-name' => __('Site Name', 'admin-bar-customizer'),
            'comments' => __('Comments', 'admin-bar-customizer'),
            'new-content' => __('New', 'admin-bar-customizer'),
            'updates' => __('Updates', 'admin-bar-customizer'),
            'users-menu' => __('My Profile', 'admin-bar-customizer'),
            'logout' => __('Logout', 'admin-bar-customizer'),
        ];

    ?>

        <?php foreach ($nodes as $key => $label) : ?>
            <label>
                <input type="checkbox" name="abc_options[remove_nodes]" value="<?php echo esc_attr($key); ?>" <?php echo in_array($key, $checked_nodes) ? 'checked' : ''; ?>>
                <?php echo esc_html($label); ?>

            </label><br>

        <?php endforeach; ?>

    <?php
    }

    /**
     * Control Admin Bar Visibility by Role
     */
    public function control_admin_bar_visibility()
    {
        $options = get_option('abc_options', []);
        $allowed_roles = isset($options['show_for_roles']) ? $options['show_for_roles'] : ['administrator'];

        if (is_user_logged_in()) {
            $user = wp_get_current_user();
            $show = false;

            foreach ($user->roles as $role) {
                if (in_array($role, $allowed_roles)) {
                    $show = true;
                    break;
                }
            }

            if (!$show) {
                add_filter('show_admin_bar', '__return_false');
            }
        }
    }

    /**
     * Customize Admin Bar Items
     */

    public function customize_admin_bar($wp_admin_bar)
    {
        $options = get_option('abc_options', []);
        $remove_nodes = isset($options['remove_nodes']) ? $options['remove_nodes'] : [];

        foreach ($remove_nodes as $node) {
            $wp_admin_bar->remove_node($node);
        }

        // Example: Add a custom link
        $wp_admin_bar->add_node(array(
            'id'    => 'abc_custom_link',
            'title' => 'Visit Site',
            'href'  => home_url(),
            'meta'  => array('target' => '_blank')
        ));
    }

    public function settings_page_callback()
    {
    ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('abc_settings_group');
                do_settings_sections('admin-bar-customizer');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function show_admin_notices()
    {
        if (isset($_GET['settings-updated']) && isset($_GET['page']) && $_GET['page'] === 'admin-bar-customizer') {
        ?>
            <div class="notice notice-success is-dismissible">
                <p><strong><?php esc_html_e('Settings saved successfully.', 'admin-bar-customizer'); ?></strong></p>
            </div>
<?php
        }
    }
}
