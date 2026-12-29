<?php
/**
 * Hostinger Reach bridge.
 *
 * Sends every newsletter signup from the theme's forms to Hostinger Reach,
 * when the Hostinger Reach plugin is active and connected. Signups are
 * still saved in the theme's own Subscribers table first, so nothing is
 * lost if Reach is down or disconnected.
 *
 * Reach only accepts contacts for a form it knows. The theme uses the
 * Reach "subscription" block saved in a page (the Newsletter page) and
 * reads that block's formId. Override with:
 *   add_filter('fintechpro_reach_form_id', fn() => 'your-form-uuid');
 */
defined('ABSPATH') || exit;

const FINTECHPRO_REACH_ROUTE = '/hostinger-reach/v1/contact';

/** formId of the first Reach subscription block found in a published page. */
function fintechpro_reach_form_id(): string {
    $id = get_option('fintechpro_reach_form_id', null);
    if ($id === null) {
        global $wpdb;
        $id = '';
        $contents = $wpdb->get_col($wpdb->prepare(
            "SELECT post_content FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type IN ('page','post') AND post_content LIKE %s ORDER BY ID ASC LIMIT 5",
            '%' . $wpdb->esc_like('wp:hostinger-reach/subscription') . '%'
        ));
        foreach ($contents as $content) {
            if (preg_match('/<!-- wp:hostinger-reach\/subscription \{[^}]*"formId":"([a-f0-9-]{36})"/', $content, $m)) {
                $id = $m[1];
                break;
            }
        }
        update_option('fintechpro_reach_form_id', $id, false);
    }
    return (string) apply_filters('fintechpro_reach_form_id', $id);
}

/** Look for the form again whenever content is saved. */
add_action('save_post', function () { delete_option('fintechpro_reach_form_id'); });

function fintechpro_reach_available(): bool {
    if (!function_exists('rest_get_server')) return false;
    return fintechpro_reach_form_id() !== '' && isset(rest_get_server()->get_routes()[FINTECHPRO_REACH_ROUTE]);
}

/**
 * Add one email to Reach. Returns true on success.
 * Uses an internal REST request, so no HTTP round trip to our own site.
 */
function fintechpro_reach_add(string $email): bool {
    if (!fintechpro_reach_available()) return false;

    $req = new WP_REST_Request('POST', FINTECHPRO_REACH_ROUTE);
    $req->set_header('X-WP-Nonce', wp_create_nonce('wp_rest'));
    $req->set_param('id', fintechpro_reach_form_id());
    $req->set_param('email', $email);
    $req->set_param('group', 'WordPress');
    $req->set_param('metadata', ['plugin' => 'fintechpro']);

    $res = rest_do_request($req);
    $ok  = !$res->is_error() && $res->get_status() < 300;

    update_option('fintechpro_reach_last', [
        'time'   => time(),
        'ok'     => $ok,
        'status' => $res->get_status(),
        'error'  => $ok ? '' : substr(wp_json_encode($res->get_data()), 0, 300),
    ], false);
    return $ok;
}

add_action('fintechpro_newsletter_subscribe', 'fintechpro_reach_add');

/** One line of status for the Subscribers admin page. */
function fintechpro_reach_status_html(): string {
    if (!fintechpro_reach_available()) {
        return '<p><strong>Hostinger Reach:</strong> not linked. Activate and connect the Hostinger Reach plugin, then add its sign-up block to a published page (e.g. Newsletter).</p>';
    }
    $last = get_option('fintechpro_reach_last');
    $msg  = '<p><strong>Hostinger Reach:</strong> linked — new signups are sent to Reach automatically.';
    if (is_array($last)) {
        $when = human_time_diff((int) $last['time']) . ' ago';
        $msg .= $last['ok']
            ? ' Last sync ' . esc_html($when) . ': OK.'
            : ' <span style="color:#b32d2e">Last sync ' . esc_html($when) . ' failed (' . esc_html((string) $last['status']) . ').</span>';
    }
    return $msg . '</p>';
}

/** Admin action: send every saved subscriber to Reach (Reach ignores duplicates). */
add_action('admin_init', function () {
    if (($_GET['page'] ?? '') !== 'fw-subscribers' || !isset($_GET['fw_reach_sync']) || !current_user_can('manage_options')) return;
    check_admin_referer('fw_reach_sync');
    global $wpdb;
    $emails = $wpdb->get_col('SELECT email FROM ' . fintechpro_subs_table() . ' ORDER BY id ASC');
    $sent = 0;
    foreach ($emails as $e) {
        if (fintechpro_reach_add($e)) $sent++;
    }
    wp_safe_redirect(admin_url('admin.php?page=fw-subscribers&reach_synced=' . $sent . '&of=' . count($emails)));
    exit;
}, 21);
