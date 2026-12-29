<?php
/**
 * FintechPro Newsletter Subscribers
 *
 * Saves every newsletter signup in its own database table, so no signup
 * is lost, and lists them under the "Subscribers" admin menu with CSV
 * export (for importing into Brevo, Mailchimp, MailerLite and so on).
 *
 * To also send signups straight to an email service, hook into:
 *   add_action('fintechpro_newsletter_subscribe', function (string $email) { ... });
 */

defined('ABSPATH') || exit;

const FINTECHPRO_SUBS_DB_VERSION = '1';

function fintechpro_subs_table(): string {
    global $wpdb;
    return $wpdb->prefix . 'fw_subscribers';
}

/* ── Create / upgrade the table ── */
function fintechpro_subs_install(): void {
    if (get_option('fintechpro_subs_db') === FINTECHPRO_SUBS_DB_VERSION) return;
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $table   = fintechpro_subs_table();
    $charset = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        email varchar(190) NOT NULL,
        source varchar(190) NOT NULL DEFAULT '',
        created_at datetime NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY email (email)
    ) {$charset};");
    update_option('fintechpro_subs_db', FINTECHPRO_SUBS_DB_VERSION, false);
}
add_action('after_switch_theme', 'fintechpro_subs_install');
add_action('admin_init', 'fintechpro_subs_install');

/* ── Simple per-visitor rate limit (IP is hashed, never stored) ── */
function fintechpro_rate_limited(string $bucket, int $max, int $window): bool {
    $ip  = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? ''));
    $key = 'fw_rl_' . $bucket . '_' . substr(wp_hash($ip), 0, 20);
    $hits = (int) get_transient($key);
    if ($hits >= $max) return true;
    set_transient($key, $hits + 1, $window);
    return false;
}

/**
 * Nonce check for public forms. Pages are served from the LiteSpeed page
 * cache for days, while WordPress nonces expire after 12–24 hours, so a
 * strict check makes forms on cached pages fail for every visitor. A nonce
 * only protects logged-in users against CSRF, so it is enforced for them;
 * anonymous submissions are protected by the honeypot and rate limit.
 */
function fintechpro_check_public_nonce(string $action, string $field): bool {
    if (!is_user_logged_in()) return true;
    return (bool) check_ajax_referer($action, $field, false);
}

/* ── AJAX: newsletter signup ── */
function fintechpro_newsletter_signup(): void {
    if (!fintechpro_check_public_nonce('fw_newsletter', 'nonce')) {
        wp_send_json_error(['message' => 'Your session expired. Please refresh the page and try again.']);
    }

    // Honeypot: real visitors never see or fill this field.
    if (!empty($_POST['fw_hp_website'])) {
        wp_send_json_success(['message' => "Thanks! You're on the list."]);
    }
    if (fintechpro_rate_limited('nl', 5, 10 * MINUTE_IN_SECONDS)) {
        wp_send_json_error(['message' => 'Too many attempts. Please try again in a few minutes.']);
    }

    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Please enter a valid email address.']);
    }

    fintechpro_subs_install();
    global $wpdb;
    $source = esc_url_raw(wp_get_referer() ?: '');
    $wpdb->query($wpdb->prepare(
        'INSERT IGNORE INTO ' . fintechpro_subs_table() . ' (email, source, created_at) VALUES (%s, %s, %s)',
        strtolower($email), substr($source, 0, 190), current_time('mysql', true)
    ));
    if ($wpdb->last_error) {
        wp_send_json_error(['message' => 'Sorry, we could not save your signup. Please try again later.']);
    }

    do_action('fintechpro_newsletter_subscribe', $email);
    wp_send_json_success(['message' => "Thanks! You're on the list."]);
}
add_action('wp_ajax_fw_newsletter',        'fintechpro_newsletter_signup');
add_action('wp_ajax_nopriv_fw_newsletter', 'fintechpro_newsletter_signup');

/** Number of saved subscribers. */
function fintechpro_subscriber_count(): int {
    global $wpdb;
    if (get_option('fintechpro_subs_db') !== FINTECHPRO_SUBS_DB_VERSION) return 0;
    return (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . fintechpro_subs_table());
}

/** Hidden anti-spam field + privacy note shared by every signup form. */
function fintechpro_newsletter_form_extras(): void {
    wp_nonce_field('fw_newsletter', 'fw_nl_nonce');
    echo '<input type="text" name="fw_hp_website" class="fw-hp" tabindex="-1" autocomplete="off" aria-hidden="true">';
}

function fintechpro_privacy_note(): string {
    $url = get_privacy_policy_url() ?: fintechpro_url('/privacy-policy');
    return 'By subscribing you agree to our <a href="' . esc_url($url) . '">Privacy Policy</a>.';
}

/* ── Admin: Subscribers page with CSV export and delete ── */
function fintechpro_subs_menu(): void {
    add_menu_page('Newsletter Subscribers', 'Subscribers', 'manage_options', 'fw-subscribers', 'fintechpro_subs_page', 'dashicons-email-alt', 26);
}
add_action('admin_menu', 'fintechpro_subs_menu');

function fintechpro_subs_actions(): void {
    if (!is_admin() || ($_GET['page'] ?? '') !== 'fw-subscribers' || !current_user_can('manage_options')) return;
    global $wpdb;
    $table = fintechpro_subs_table();

    if (isset($_GET['fw_export'])) {
        check_admin_referer('fw_subs_export');
        $rows = $wpdb->get_results("SELECT email, created_at, source FROM {$table} ORDER BY id ASC", ARRAY_A);
        nocache_headers();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=fintechwizard-subscribers-' . gmdate('Y-m-d') . '.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['email', 'subscribed_at_utc', 'source']);
        foreach ($rows as $r) fputcsv($out, $r);
        fclose($out);
        exit;
    }

    if (isset($_GET['fw_delete'])) {
        check_admin_referer('fw_subs_delete');
        $wpdb->delete($table, ['id' => absint($_GET['fw_delete'])], ['%d']);
        wp_safe_redirect(admin_url('admin.php?page=fw-subscribers&deleted=1'));
        exit;
    }
}
add_action('admin_init', 'fintechpro_subs_actions', 20);

function fintechpro_subs_page(): void {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $table = fintechpro_subs_table();
    $per   = 50;
    $paged = max(1, absint($_GET['paged'] ?? 1));
    $total = fintechpro_subscriber_count();
    $rows  = $total ? $wpdb->get_results($wpdb->prepare(
        "SELECT id, email, source, created_at FROM {$table} ORDER BY id DESC LIMIT %d OFFSET %d",
        $per, ($paged - 1) * $per
    )) : [];
    $export = wp_nonce_url(admin_url('admin.php?page=fw-subscribers&fw_export=1'), 'fw_subs_export');
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">Newsletter Subscribers</h1>
        <?php if ($total) : ?><a href="<?php echo esc_url($export); ?>" class="page-title-action">Export CSV</a><?php endif; ?>
        <hr class="wp-header-end">
        <?php if (isset($_GET['deleted'])) : ?><div class="notice notice-success is-dismissible"><p>Subscriber deleted.</p></div><?php endif; ?>
        <?php if (isset($_GET['reach_synced'])) : ?><div class="notice notice-info is-dismissible"><p>Sent <?php echo absint($_GET['reach_synced']); ?> of <?php echo absint($_GET['of'] ?? 0); ?> subscribers to Hostinger Reach.</p></div><?php endif; ?>
        <p><strong><?php echo esc_html(number_format_i18n($total)); ?></strong> subscriber<?php echo $total === 1 ? '' : 's'; ?>.
            Delete a row here when someone asks to have their data removed (and remove them in Reach too).</p>
        <?php if (function_exists('fintechpro_reach_status_html')) {
            echo wp_kses_post(fintechpro_reach_status_html());
            if ($total && fintechpro_reach_available()) {
                echo '<p><a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin.php?page=fw-subscribers&fw_reach_sync=1'), 'fw_reach_sync')) . '">Send all subscribers to Reach</a></p>';
            }
        } ?>
        <table class="widefat striped">
            <thead><tr><th>Email</th><th>Subscribed (UTC)</th><th>Signed up on</th><th></th></tr></thead>
            <tbody>
            <?php if (!$rows) : ?>
                <tr><td colspan="4">No subscribers yet.</td></tr>
            <?php else : foreach ($rows as $r) :
                $del = wp_nonce_url(admin_url('admin.php?page=fw-subscribers&fw_delete=' . (int) $r->id), 'fw_subs_delete'); ?>
                <tr>
                    <td><?php echo esc_html($r->email); ?></td>
                    <td><?php echo esc_html($r->created_at); ?></td>
                    <td><?php echo $r->source ? '<a href="' . esc_url($r->source) . '" target="_blank" rel="noopener">' . esc_html(wp_parse_url($r->source, PHP_URL_PATH) ?: '/') . '</a>' : '—'; ?></td>
                    <td><a href="<?php echo esc_url($del); ?>" onclick="return confirm('Delete this subscriber?')" style="color:#b32d2e">Delete</a></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
        <?php
        $pages = (int) ceil($total / $per);
        if ($pages > 1) {
            echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links([
                'base' => add_query_arg('paged', '%#%'), 'format' => '', 'current' => $paged, 'total' => $pages,
            ]) . '</div></div>';
        }
        ?>
    </div>
    <?php
}
