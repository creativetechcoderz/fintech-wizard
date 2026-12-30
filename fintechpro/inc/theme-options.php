<?php
/**
 * FintechPro Theme Settings (Appearance → FintechPro Settings)
 *
 * Site-wide switches: crypto price ticker, market widget and social
 * profile links. Homepage text is edited on the front page itself, in
 * the "Homepage Content" panel (inc/homepage-metabox.php).
 *
 * This replaces the old "Homepage Settings" page, whose values were
 * saved but never used by the homepage.
 */

defined('ABSPATH') || exit;

function fintechpro_settings_defaults(): array {
    return [
        'show_ticker'        => '1',
        'show_market_widget' => '1',
        'x_url'              => '',
        'linkedin_url'       => '',
        'contact_email'      => 'admin@fintech-wizard.com',
    ];
}

/** Read one theme setting. */
function fintechpro_setting(string $key): string {
    $opts = get_option('fintechpro_settings', []);
    $defs = fintechpro_settings_defaults();
    return (string) ($opts[$key] ?? $defs[$key] ?? '');
}

function fwp_options_menu(): void {
    add_theme_page('FintechPro Settings', 'FintechPro Settings', 'edit_theme_options', 'fwp-settings', 'fwp_options_page_html');
}
add_action('admin_menu', 'fwp_options_menu');

function fwp_register_settings(): void {
    register_setting('fwp_settings_group', 'fintechpro_settings', [
        'sanitize_callback' => 'fwp_sanitize_options',
        'default'           => fintechpro_settings_defaults(),
    ]);
}
add_action('admin_init', 'fwp_register_settings');

function fwp_sanitize_options($input): array {
    $input = is_array($input) ? $input : [];
    return [
        'show_ticker'        => empty($input['show_ticker']) ? '0' : '1',
        'show_market_widget' => empty($input['show_market_widget']) ? '0' : '1',
        'x_url'              => esc_url_raw(trim((string) ($input['x_url'] ?? ''))),
        'linkedin_url'       => esc_url_raw(trim((string) ($input['linkedin_url'] ?? ''))),
        'contact_email'      => sanitize_email(trim((string) ($input['contact_email'] ?? ''))),
    ];
}

function fwp_options_page_html(): void {
    if (!current_user_can('edit_theme_options')) return;
    $o = wp_parse_args(get_option('fintechpro_settings', []), fintechpro_settings_defaults());
    $front = (int) get_option('page_on_front');
    ?>
    <div class="wrap">
        <h1>FintechPro Settings</h1>
        <?php if ($front) : ?>
        <p>Homepage text (headline, stats, trust bar, newsletter copy) is edited on the front page:
            <a href="<?php echo esc_url(get_edit_post_link($front)); ?>">Edit homepage → Homepage Content panel</a>.</p>
        <?php endif; ?>
        <form method="post" action="options.php">
            <?php settings_fields('fwp_settings_group'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">Crypto price ticker</th>
                    <td><label><input type="checkbox" name="fintechpro_settings[show_ticker]" value="1" <?php checked($o['show_ticker'], '1'); ?>>
                        Show the price bar above the header</label>
                        <p class="description">Real prices from CoinGecko, cached for 5 minutes and refreshed in the visitor's browser. Hidden automatically if prices can't be loaded.</p></td>
                </tr>
                <tr>
                    <th scope="row">Crypto prices widget</th>
                    <td><label><input type="checkbox" name="fintechpro_settings[show_market_widget]" value="1" <?php checked($o['show_market_widget'], '1'); ?>>
                        Show the prices box in the homepage sidebar</label></td>
                </tr>
                <tr>
                    <th scope="row"><label for="fw_x_url">X (Twitter) profile URL</label></th>
                    <td><input type="url" id="fw_x_url" class="regular-text" name="fintechpro_settings[x_url]" value="<?php echo esc_attr($o['x_url']); ?>" placeholder="https://x.com/yourhandle">
                        <p class="description">Leave blank to hide the icon. Only enter an account you own.</p></td>
                </tr>
                <tr>
                    <th scope="row"><label for="fw_li_url">LinkedIn page URL</label></th>
                    <td><input type="url" id="fw_li_url" class="regular-text" name="fintechpro_settings[linkedin_url]" value="<?php echo esc_attr($o['linkedin_url']); ?>" placeholder="https://www.linkedin.com/company/…">
                        <p class="description">Leave blank to hide the icon.</p></td>
                </tr>
                <tr>
                    <th scope="row"><label for="fw_contact_email">Contact email</label></th>
                    <td><input type="email" id="fw_contact_email" class="regular-text" name="fintechpro_settings[contact_email]" value="<?php echo esc_attr($o['contact_email']); ?>" placeholder="admin@fintech-wizard.com">
                        <p class="description">Shown in the site footer. Leave blank to hide it.</p></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * Remind editors when their public byline is a generic account name.
 * A real, named author with a bio is one of the strongest trust signals
 * Google looks for on finance content.
 */
function fintechpro_author_name_notice(): void {
    if (!current_user_can('edit_posts')) return;
    $user = wp_get_current_user();
    $generic = ['admin', 'administrator', 'site admin', 'editor', 'author', 'webmaster'];
    $is_generic = in_array(strtolower(trim($user->display_name)), $generic, true);
    $no_bio     = trim((string) get_user_meta($user->ID, 'description', true)) === '';
    if (!$is_generic && !$no_bio) return;
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($screen && !in_array($screen->base, ['dashboard', 'edit', 'post', 'profile'], true)) return;
    ?>
    <div class="notice notice-warning">
        <p><strong>FintechPro:</strong>
        <?php if ($is_generic) : ?>
            Your articles show the author as "<?php echo esc_html($user->display_name); ?>".
        <?php endif; ?>
        <?php if ($no_bio) : ?>
            Your profile has no bio.
        <?php endif; ?>
        Finance articles rank and convert better with a real named author and a short bio describing their experience.
        <a href="<?php echo esc_url(admin_url('profile.php')); ?>">Update your profile →</a></p>
    </div>
    <?php
}
add_action('admin_notices', 'fintechpro_author_name_notice');
