<?php
/**
 * FintechPro Market Data
 *
 * Real crypto prices for the header ticker and the sidebar widget, from
 * the free CoinGecko API (no key needed). Prices are fetched server-side,
 * cached for 5 minutes, and refreshed in the browser through
 * /wp-json/fintechpro/v1/prices so pages served from the page cache still
 * show current numbers. Nothing is shown if no real data has ever been
 * fetched: the theme never displays made-up prices.
 */

defined('ABSPATH') || exit;

const FINTECHPRO_PRICES_TRANSIENT = 'fintechpro_prices_v1';
const FINTECHPRO_PRICES_BACKUP    = 'fintechpro_prices_last_good';

/** CoinGecko id => [symbol, name]. Filter 'fintechpro_ticker_coins' to change. */
function fintechpro_ticker_coins(): array {
    return apply_filters('fintechpro_ticker_coins', [
        'bitcoin'     => ['BTC', 'Bitcoin'],
        'ethereum'    => ['ETH', 'Ethereum'],
        'solana'      => ['SOL', 'Solana'],
        'ripple'      => ['XRP', 'XRP'],
        'binancecoin' => ['BNB', 'BNB'],
        'cardano'     => ['ADA', 'Cardano'],
        'dogecoin'    => ['DOGE', 'Dogecoin'],
    ]);
}

/** Fetch fresh prices from CoinGecko. Returns null on failure. */
function fintechpro_fetch_prices(): ?array {
    $coins = fintechpro_ticker_coins();
    $url   = add_query_arg([
        'ids'                     => implode(',', array_keys($coins)),
        'vs_currencies'           => 'usd',
        'include_24hr_change'     => 'true',
        'include_last_updated_at' => 'true',
    ], 'https://api.coingecko.com/api/v3/simple/price');

    $res = wp_remote_get($url, ['timeout' => 4, 'headers' => ['Accept' => 'application/json']]);
    if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) return null;

    $json = json_decode(wp_remote_retrieve_body($res), true);
    if (!is_array($json)) return null;

    $items   = [];
    $updated = 0;
    foreach ($coins as $id => [$sym, $name]) {
        if (!isset($json[$id]['usd'])) continue;
        $items[] = [
            'sym'    => $sym,
            'name'   => $name,
            'price'  => (float) $json[$id]['usd'],
            'change' => isset($json[$id]['usd_24h_change']) ? (float) $json[$id]['usd_24h_change'] : null,
        ];
        $updated = max($updated, (int) ($json[$id]['last_updated_at'] ?? 0));
    }
    if (!$items) return null;

    return ['items' => $items, 'updated' => $updated ?: time()];
}

/**
 * Cached prices. With $allow_fetch false (page rendering) no remote call
 * is made, so a slow API can never delay a page; the browser refreshes
 * the numbers through the REST endpoint instead.
 */
function fintechpro_get_prices(bool $allow_fetch = false): ?array {
    $cached = get_transient(FINTECHPRO_PRICES_TRANSIENT);
    if (is_array($cached)) return $cached;

    if ($allow_fetch) {
        $fresh = fintechpro_fetch_prices();
        if ($fresh) {
            set_transient(FINTECHPRO_PRICES_TRANSIENT, $fresh, 5 * MINUTE_IN_SECONDS);
            update_option(FINTECHPRO_PRICES_BACKUP, $fresh, false);
            return $fresh;
        }
        // API failed: back off for a minute so we don't hammer it.
        $backup = get_option(FINTECHPRO_PRICES_BACKUP);
        if (is_array($backup)) set_transient(FINTECHPRO_PRICES_TRANSIENT, $backup, MINUTE_IN_SECONDS);
        return is_array($backup) ? $backup : null;
    }

    $backup = get_option(FINTECHPRO_PRICES_BACKUP);
    return is_array($backup) ? $backup : null;
}

function fintechpro_format_price(float $p): string {
    if ($p >= 1000) return '$' . number_format($p, 0);
    if ($p >= 1)    return '$' . number_format($p, 2);
    return '$' . number_format($p, 4);
}

function fintechpro_format_change(?float $c): array {
    if ($c === null) return ['', 'flat'];
    $dir = $c >= 0 ? 'up' : 'dn';
    return [($c >= 0 ? '▲ ' : '▼ ') . number_format(abs($c), 1) . '%', $dir];
}

/* ── REST endpoint used by main.js to refresh prices on cached pages ── */
function fintechpro_register_price_route(): void {
    register_rest_route('fintechpro/v1', '/prices', [
        'methods'             => 'GET',
        'callback'            => 'fintechpro_rest_prices',
        'permission_callback' => '__return_true',
    ]);
}
add_action('rest_api_init', 'fintechpro_register_price_route');

function fintechpro_rest_prices(): WP_REST_Response {
    $data = fintechpro_get_prices(true);
    $res  = new WP_REST_Response($data ?: ['items' => [], 'updated' => 0], $data ? 200 : 503);
    $res->header('Cache-Control', 'public, max-age=120');
    $res->header('X-LiteSpeed-Cache-Control', 'public,max-age=120');
    return $res;
}
