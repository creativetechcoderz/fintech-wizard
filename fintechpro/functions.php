<?php
/**
 * FintechPro Theme Functions
 * Version 2.5.4
 */

defined('ABSPATH') || exit;

/* ─────────────────────────────────────────
   1. THEME SETUP
───────────────────────────────────────── */
function fintechpro_setup() {
    load_theme_textdomain('fintechpro', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');

    // Image sizes
    add_image_size('fw-hero',    1200, 450,  true);
    add_image_size('fw-card',    800,  450,  true);
    add_image_size('fw-thumb',   400,  225,  true);
    add_image_size('fw-square',  300,  300,  true);

    // Nav menus
    register_nav_menus([
        'primary'  => __('Primary Navigation',   'fintechpro'),
        'footer-1' => __('Footer: Intelligence', 'fintechpro'),
        'footer-2' => __('Footer: Company',      'fintechpro'),
        'footer-3' => __('Footer: Legal',        'fintechpro'),
    ]);
}
add_action('after_setup_theme', 'fintechpro_setup');

/* ─────────────────────────────────────────
   1b. CUSTOMIZER PREVIEW FIX
   Force theme stylesheet to load in the
   Customizer preview iframe
───────────────────────────────────────── */
function fintechpro_customize_preview_css(): void {
    wp_enqueue_style(
        'fintechpro-customize-preview',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
}
add_action( 'customize_preview_init', 'fintechpro_customize_preview_css' );

/* ─────────────────────────────────────────
   2. ENQUEUE SCRIPTS & STYLES
───────────────────────────────────────── */
function fintechpro_enqueue() {
    // Self-hosted fonts (no third-party request to Google)
    wp_enqueue_style(
        'fw-fonts',
        get_template_directory_uri() . '/assets/fonts/fonts.css',
        [],
        wp_get_theme()->get('Version')
    );

    // Main stylesheet
    wp_enqueue_style(
        'fintechpro-style',
        get_stylesheet_uri(),
        ['fw-fonts'],
        wp_get_theme()->get('Version')
    );

    // Main JS
    wp_enqueue_script(
        'fintechpro-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );

    // Localize script with REST API URL etc.
    wp_localize_script('fintechpro-main', 'FW', [
        'restUrl'  => esc_url(rest_url()),
        'nonce'    => wp_create_nonce('wp_rest'),
        'homeUrl'  => esc_url(home_url('/')),
        'ajaxUrl'  => admin_url('admin-ajax.php'),
        'blogUrl'  => esc_url(get_permalink(get_option('page_for_posts'))),
        'pricesUrl'=> esc_url_raw(rest_url('fintechpro/v1/prices')),
    ]);

}
add_action('wp_enqueue_scripts', 'fintechpro_enqueue');

function fintechpro_preload_fonts(): void {
    $base = get_template_directory_uri() . '/assets/fonts/';
    foreach (['playfair-display-normal-latin.woff2', 'dm-sans-normal-latin.woff2'] as $f) {
        printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($base . $f));
    }
}
add_action('wp_head', 'fintechpro_preload_fonts', 2);

/* ─────────────────────────────────────────
   3. WIDGET AREAS
───────────────────────────────────────── */
function fintechpro_widgets() {
    register_sidebar([
        'name'          => __('Sidebar – Market Pulse',   'fintechpro'),
        'id'            => 'sidebar-market',
        'description'   => __('Market data widget area',  'fintechpro'),
        'before_widget' => '<div id="%1$s" class="fw-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<div class="fw-wh"><span class="fw-wh-title">',
        'after_title'   => '</span></div>',
    ]);
    register_sidebar([
        'name'          => __('Sidebar – Trending',       'fintechpro'),
        'id'            => 'sidebar-trending',
        'description'   => __('Trending articles widget', 'fintechpro'),
        'before_widget' => '<div id="%1$s" class="fw-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<div class="fw-wh"><span class="fw-wh-title">',
        'after_title'   => '</span></div>',
    ]);
}
add_action('widgets_init', 'fintechpro_widgets');

/* ─────────────────────────────────────────
   4. HELPERS
───────────────────────────────────────── */

/**
 * Internal URL with a trailing slash for page paths ("/about" → "/about/"),
 * so links don't trigger a 301 redirect. Paths with a file extension,
 * query string or anchor, and absolute URLs, are left as they are.
 */
function fintechpro_url(string $path = '/'): string {
    if ($path === '' || $path === '/') return home_url('/');
    if (!str_starts_with($path, '/')) return $path;
    if (preg_match('/[?#]|\.[a-z0-9]{2,5}$/i', $path)) return home_url($path);
    return trailingslashit(home_url($path));
}

/** The seven topic categories, in display order. */
function fintechpro_topic_slugs(): array {
    return [
        'cryptocurrency-blockchain',
        'digital-payments',
        'banking-neobanks',
        'investment-wealthtech',
        'insurtech',
        'regtech-compliance',
        'ai-in-finance',
    ];
}

/**
 * Topic categories that exist and have at least one published post,
 * keyed by slug. Empty topics are hidden from navigation until they
 * have content; filter 'fintechpro_show_empty_topics' to show them.
 */
function fintechpro_topic_cats(): array {
    $show_empty = (bool) apply_filters('fintechpro_show_empty_topics', false);
    $out = [];
    foreach (fintechpro_topic_slugs() as $slug) {
        $cat = get_category_by_slug($slug);
        if ($cat && ($show_empty || $cat->count > 0)) $out[$slug] = $cat;
    }
    return $out;
}

/** True when an SEO plugin that outputs its own schema is active. */
function fintechpro_seo_plugin_active(): bool {
    return defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION')
        || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION');
}

/** Sitemap URL for the active SEO setup. */
function fintechpro_sitemap_url(): string {
    if (defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION')) return home_url('/sitemap_index.xml');
    return home_url('/wp-sitemap.xml');
}

/**
 * Returns the category colour class based on category slug.
 */
function fintechpro_cat_class(int $post_id = 0): string {
    if (!$post_id) $post_id = get_the_ID();
    $cats = get_the_category($post_id);
    if (empty($cats)) return 'general';
    $slug_map = [
        'cryptocurrency-blockchain' => 'crypto',
        'digital-payments'          => 'payments',
        'banking-neobanks'          => 'banking',
        'investment-wealthtech'     => 'wealth',
        'insurtech'                 => 'insurtech',
        'regtech-compliance'        => 'regtech',
        'ai-in-finance'             => 'ai',
    ];
    foreach ($cats as $cat) {
        if (isset($slug_map[$cat->slug])) return $slug_map[$cat->slug];
    }
    return 'general';
}

/**
 * Returns the emoji icon for a category slug.
 */
function fintechpro_cat_icon(string $slug = ''): string {
    $icons = [
        'cryptocurrency-blockchain' => '₿',
        'digital-payments'          => '💳',
        'banking-neobanks'          => '🏦',
        'investment-wealthtech'     => '📈',
        'insurtech'                 => '🛡️',
        'regtech-compliance'        => '⚖️',
        'ai-in-finance'             => '🤖',
    ];
    return $icons[$slug] ?? '📰';
}

/**
 * Returns the emoji icon for a post's primary category.
 */
function fintechpro_post_icon(int $post_id = 0): string {
    if (!$post_id) $post_id = get_the_ID();
    $cats = get_the_category($post_id);
    if (empty($cats)) return '📰';
    return fintechpro_cat_icon($cats[0]->slug);
}

/**
 * Returns the author initials (max 2 chars) for avatar fallback.
 */
function fintechpro_author_initials(int $user_id = 0): string {
    if (!$user_id) $user_id = (int) get_the_author_meta('ID');
    if (!$user_id) return 'FW';
    $first = (string) get_user_meta($user_id, 'first_name', true);
    $last  = (string) get_user_meta($user_id, 'last_name',  true);
    $up    = fn(string $t, int $n) => mb_strtoupper(mb_substr($t, 0, $n));
    if ($first && $last) return $up($first, 1) . $up($last, 1);
    if ($first)          return $up($first, 2);
    $display = trim((string) get_the_author_meta('display_name', $user_id));
    if ($display === '') return 'FW';
    $parts = preg_split('/\s+/', $display);
    if (count($parts) >= 2) return $up($parts[0], 1) . $up($parts[1], 1);
    return $up($display, 2);
}

/**
 * Returns estimated reading time in minutes.
 */
function fintechpro_read_time(int $post_id = 0): int {
    if (!$post_id) $post_id = get_the_ID();
    $content   = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    return max(1, (int) ceil($word_count / 200));
}

/**
 * Renders a post-category label span.
 */
function fintechpro_cat_label(int $post_id = 0, string $classes = ''): string {
    if (!$post_id) $post_id = get_the_ID();
    $cats = get_the_category($post_id);
    if (empty($cats)) return '';
    $cat   = $cats[0];
    $cls   = fintechpro_cat_class($post_id);
    $icon  = fintechpro_cat_icon($cat->slug);
    $extra = $classes ? ' ' . esc_attr($classes) : '';
    return sprintf(
        '<a href="%s" class="fw-ar-cat %s%s">%s %s</a>',
        esc_url(get_category_link($cat->term_id)),
        esc_attr($cls),
        $extra,
        esc_html($icon),
        esc_html($cat->name)
    );
}

/**
 * Outputs a market pulse row.
 */
function fintechpro_mkt_row(string $sym, string $name, string $price, string $chg, string $dir = 'up'): string {
    return sprintf(
        '<div class="fw-mkt-row">
            <div><div class="fw-mkt-sym">%s</div><div class="fw-mkt-name">%s</div></div>
            <div><div class="fw-mkt-price">%s</div><div class="fw-mkt-chg %s">%s</div></div>
        </div>',
        esc_html($sym), esc_html($name), esc_html($price), esc_attr($dir), esc_html($chg)
    );
}

/* ─────────────────────────────────────────
   5. CUSTOM EXCERPT
───────────────────────────────────────── */
function fintechpro_excerpt_length($length) { return 30; }
add_filter('excerpt_length', 'fintechpro_excerpt_length');

function fintechpro_excerpt_more($more) { return '…'; }
add_filter('excerpt_more', 'fintechpro_excerpt_more');

/* ─────────────────────────────────────────
   6. NEWSLETTER — see inc/subscribers.php
───────────────────────────────────────── */

/* ─────────────────────────────────────────
   7. BODY CLASSES
───────────────────────────────────────── */
function fintechpro_body_classes(array $classes): array {
    $classes[] = 'fw-theme';
    if (is_singular('post')) $classes[] = 'fw-single-post';
    if (is_home() || is_front_page()) $classes[] = 'fw-homepage';
    return $classes;
}
add_filter('body_class', 'fintechpro_body_classes');

/* ─────────────────────────────────────────
   8. CLEAN UP WP HEAD
───────────────────────────────────────── */
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

/* ─────────────────────────────────────────
   9. SCHEMA.ORG / JSON-LD
   Only used when no SEO plugin is active: Rank Math, Yoast and others
   already output Article + Organization schema, and a second copy from
   the theme creates conflicting duplicate markup.
───────────────────────────────────────── */
function fintechpro_logo_url(): string {
    $logo_id = (int) get_theme_mod('custom_logo');
    if ($logo_id) {
        $img = wp_get_attachment_image_src($logo_id, 'full');
        if ($img) return $img[0];
    }
    return (string) get_site_icon_url(512);
}

function fintechpro_schema_output() {
    if (fintechpro_seo_plugin_active()) return;
    if (!apply_filters('fintechpro_output_schema', true)) return;

    $logo   = fintechpro_logo_url();
    $org    = ['@type' => 'Organization', 'name' => get_bloginfo('name'), 'url' => home_url('/')];
    if ($logo) $org['logo'] = ['@type' => 'ImageObject', 'url' => $logo];
    $same_as = array_values(array_filter([fintechpro_setting('x_url'), fintechpro_setting('linkedin_url')]));

    if (is_singular('post')) {
        $post      = get_post();
        $author_id = (int) $post->post_author;
        $first     = get_user_meta($author_id, 'first_name', true);
        $last      = get_user_meta($author_id, 'last_name',  true);
        $name      = trim("$first $last") ?: get_the_author_meta('display_name', $author_id);
        $schema = [
            '@context'         => 'https://schema.org',
            '@type'            => 'Article',
            'headline'         => get_the_title(),
            'description'      => wp_strip_all_tags(get_the_excerpt()),
            'datePublished'    => get_the_date('c'),
            'dateModified'     => get_the_modified_date('c'),
            'author'           => ['@type' => 'Person', 'name' => $name, 'url' => get_author_posts_url($author_id)],
            'publisher'        => $org,
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => get_permalink()],
        ];
        if (has_post_thumbnail()) {
            $img = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
            if ($img) $schema['image'] = $img[0];
        }
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }

    if (is_front_page()) {
        $site = ['@context' => 'https://schema.org'] + $org + ['description' => get_bloginfo('description')];
        if ($same_as) $site['sameAs'] = $same_as;
        echo '<script type="application/ld+json">' . wp_json_encode($site, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
}
add_action('wp_head', 'fintechpro_schema_output');

/* ─────────────────────────────────────────
   10. FEATURED POST META BOX
───────────────────────────────────────── */
function fintechpro_add_meta_boxes() {
    add_meta_box(
        'fw_post_options',
        'FintechPro Post Options',
        'fintechpro_post_options_html',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'fintechpro_add_meta_boxes');

function fintechpro_post_options_html($post) {
    wp_nonce_field('fw_post_options', 'fw_meta_nonce');
    $featured   = get_post_meta($post->ID, '_fw_featured',    true);
    $kicker     = get_post_meta($post->ID, '_fw_kicker',      true);
    $hero_icon  = get_post_meta($post->ID, '_fw_hero_icon',   true);
    $author_init= get_post_meta($post->ID, '_fw_author_init', true);
    $author_role= get_post_meta($post->ID, '_fw_author_role', true);
    ?>
    <p>
        <label><input type="checkbox" name="fw_featured" value="1" <?php checked($featured, '1'); ?>>
        Mark as Editor's Pick / Featured</label>
    </p>
    <p>
        <label style="display:block;font-weight:600;margin-bottom:4px">Kicker label (optional)</label>
        <input type="text" name="fw_kicker" value="<?php echo esc_attr($kicker); ?>" style="width:100%" placeholder="e.g. Breaking · Analysis">
    </p>
    <p>
        <label style="display:block;font-weight:600;margin-bottom:4px">Hero emoji icon</label>
        <input type="text" name="fw_hero_icon" value="<?php echo esc_attr($hero_icon); ?>" style="width:100%" placeholder="e.g. 🤖 💳 ₿">
    </p>
    <p>
        <label style="display:block;font-weight:600;margin-bottom:4px">Author initials override</label>
        <input type="text" name="fw_author_init" value="<?php echo esc_attr($author_init); ?>" style="width:100%" placeholder="e.g. AK">
    </p>
    <p>
        <label style="display:block;font-weight:600;margin-bottom:4px">Author role override</label>
        <input type="text" name="fw_author_role" value="<?php echo esc_attr($author_role); ?>" style="width:100%" placeholder="e.g. Payments Editor">
    </p>
    <?php
}

function fintechpro_save_post_meta(int $post_id) {
    if (!isset($_POST['fw_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fw_meta_nonce'])), 'fw_post_options')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    update_post_meta($post_id, '_fw_featured',    isset($_POST['fw_featured']) ? '1' : '0');
    foreach (['kicker', 'hero_icon', 'author_init', 'author_role'] as $k) {
        update_post_meta($post_id, '_fw_' . $k, sanitize_text_field(wp_unslash($_POST['fw_' . $k] ?? '')));
    }
}
add_action('save_post', 'fintechpro_save_post_meta');

/* ─────────────────────────────────────────
   11. REST API – TRENDING POSTS ENDPOINT
───────────────────────────────────────── */
function fintechpro_register_api_routes() {
    register_rest_route('fintechpro/v1', '/trending', [
        'methods'             => 'GET',
        'callback'            => 'fintechpro_trending_posts',
        'permission_callback' => '__return_true',
    ]);
}
add_action('rest_api_init', 'fintechpro_register_api_routes');

function fintechpro_trending_posts(WP_REST_Request $request): WP_REST_Response {
    $posts = get_posts([
        'posts_per_page' => 5,
        'orderby'        => ['comment_count' => 'DESC', 'date' => 'DESC'],
        'ignore_sticky_posts' => true,
    ]);
    $out = [];
    foreach ($posts as $p) {
        $cats = get_the_category($p->ID);
        $out[] = [
            'id'       => $p->ID,
            'title'    => get_the_title($p->ID),
            'url'      => get_permalink($p->ID),
            'date'     => get_the_date('M j, Y', $p->ID),
            'readTime' => fintechpro_read_time($p->ID),
            'cat'      => $cats ? $cats[0]->name : '',
            'icon'     => $cats ? fintechpro_cat_icon($cats[0]->slug) : '📰',
        ];
    }
    return new WP_REST_Response($out, 200);
}

/* ─────────────────────────────────────────
   11b. AFTER A THEME UPDATE
   Runs once per new version (for example after a GitHub/FTP deploy,
   which doesn't trigger WordPress's theme-switch hooks): creates the
   subscribers table if needed and purges the LiteSpeed page cache so
   visitors see the new templates straight away.
───────────────────────────────────────── */
function fintechpro_after_update(): void {
    $version = (string) wp_get_theme(get_template())->get('Version');
    if (get_option('fintechpro_theme_version') === $version) return;
    update_option('fintechpro_theme_version', $version, true);
    if (function_exists('fintechpro_subs_install')) fintechpro_subs_install();
    do_action('litespeed_purge_all');
}
add_action('init', 'fintechpro_after_update', 20);

/* ─────────────────────────────────────────
   12. LOAD INCLUDES
───────────────────────────────────────── */
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/market-data.php';
require_once get_template_directory() . '/inc/subscribers.php';
require_once get_template_directory() . '/inc/reach.php';
require_once get_template_directory() . '/inc/theme-options.php';
require_once get_template_directory() . '/inc/homepage-metabox.php';
require_once get_template_directory() . '/inc/page-builder.php';
require_once get_template_directory() . '/inc/section-renderer.php';

/* ── Favicon fallback ──
 * WordPress Settings → General → Site Icon wins when set. Without one, the
 * theme's own FW icons are used, including for /favicon.ico requests. */
function fintechpro_favicon_tags(): void {
    if (has_site_icon()) return;
    $u = get_template_directory_uri() . '/assets/img/icons/';
    printf('<link rel="icon" href="%s" sizes="48x48">' . "\n", esc_url($u . 'favicon.ico'));
    printf('<link rel="icon" type="image/png" href="%s" sizes="32x32">' . "\n", esc_url($u . 'favicon-32.png'));
    printf('<link rel="icon" type="image/png" href="%s" sizes="192x192">' . "\n", esc_url($u . 'icon-192.png'));
    printf('<link rel="apple-touch-icon" href="%s">' . "\n", esc_url($u . 'apple-touch-icon.png'));
}
add_action('wp_head', 'fintechpro_favicon_tags', 2);
add_action('admin_head', 'fintechpro_favicon_tags');

add_action('do_faviconico', function () {
    if (has_site_icon()) return; // core redirects to the Site Icon
    wp_safe_redirect(get_template_directory_uri() . '/assets/img/icons/favicon.ico', 302);
    exit;
}, 5);

/* ── /page/2/ on the static front page duplicates the homepage: 301 to it ── */
add_action('template_redirect', function () {
    if (is_front_page() && !is_home() && (get_query_var('paged') > 1 || get_query_var('page') > 1)) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}, 1);

/* ── Contact Form 7: load its JS/CSS only on content that contains a form ── */
function fintechpro_has_cf7(): bool {
    if (!is_singular()) return false;
    $post = get_post();
    return $post && (has_shortcode($post->post_content, 'contact-form-7') || has_block('contact-form-7/contact-form-selector', $post));
}
add_filter('wpcf7_load_js',  function ($load) { return $load && fintechpro_has_cf7(); });
add_filter('wpcf7_load_css', function ($load) { return $load && fintechpro_has_cf7(); });

/* ── Rank Math schema touch-ups ──
 * 1. Static pages get only a BreadcrumbList from Rank Math (pages have no
 *    default schema type). Add WebSite, Organization and a WebPage node
 *    (AboutPage / ContactPage where it fits) so pages are part of the graph.
 * 2. Decode HTML entities (&amp; &#038;) in headline/name strings: JSON-LD
 *    is not HTML, so entities would be read literally. */
function fintechpro_decode_text($v) {
    // Titles can reach the schema encoded more than once (e.g. "&amp;amp;"): decode until stable.
    for ($i = 0; $i < 3; $i++) {
        $d = html_entity_decode($v, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($d === $v) break;
        $v = $d;
    }
    return $v;
}

function fintechpro_schema_decode($value) {
    if (is_array($value)) {
        foreach ($value as $k => $v) {
            $value[$k] = in_array($k, ['headline', 'name', 'description', 'alternativeHeadline'], true) && is_string($v)
                ? fintechpro_decode_text($v)
                : fintechpro_schema_decode($v);
        }
    }
    return $value;
}

add_filter('rank_math/json_ld', function ($data, $jsonld) {
    if (is_page() && !is_front_page()) {
        $has = [];
        foreach ($data as $node) {
            if (is_array($node) && isset($node['@type'])) $has[] = is_array($node['@type']) ? implode(',', $node['@type']) : $node['@type'];
        }
        $home = trailingslashit(home_url());
        $url  = get_permalink();
        if (!array_filter($has, fn($t) => str_contains($t, 'Organization'))) {
            $org = ['@type' => 'Organization', '@id' => $home . '#organization', 'name' => get_bloginfo('name'), 'url' => $home];
            $titles = get_option('rank-math-options-titles', []);
            if (!empty($titles['knowledgegraph_logo'])) {
                $org['logo'] = ['@type' => 'ImageObject', '@id' => $home . '#logo', 'url' => $titles['knowledgegraph_logo']];
            }
            if (!empty($titles['email'])) $org['email'] = $titles['email'];
            $data['fwOrganization'] = $org;
        }
        if (!in_array('WebSite', $has, true)) {
            $data['fwWebSite'] = ['@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home, 'name' => get_bloginfo('name'),
                'publisher' => ['@id' => $home . '#organization'], 'inLanguage' => get_bloginfo('language')];
        }
        if (!array_filter($has, fn($t) => str_contains($t, 'WebPage') || str_contains($t, 'AboutPage') || str_contains($t, 'ContactPage'))) {
            $slug = get_post_field('post_name', get_the_ID());
            $type = $slug === 'about' ? 'AboutPage' : ($slug === 'contact' ? 'ContactPage' : 'WebPage');
            $page = ['@type' => $type, '@id' => $url . '#webpage', 'url' => $url, 'name' => wp_strip_all_tags(get_the_title()),
                'isPartOf' => ['@id' => $home . '#website'], 'inLanguage' => get_bloginfo('language'),
                'datePublished' => get_the_date('c'), 'dateModified' => get_the_modified_date('c')];
            if (in_array('BreadcrumbList', $has, true)) $page['breadcrumb'] = ['@id' => $url . '#breadcrumb'];
            if ($type === 'AboutPage') $page['about'] = ['@id' => $home . '#organization'];
            $data['fwWebPage'] = $page;
        }
    }
    return fintechpro_schema_decode($data);
}, PHP_INT_MAX, 2);

/**
 * Rank Math encodes entities while printing its JSON-LD, after the json_ld filter.
 * Buffer its head output and decode text inside the ld+json script so names and
 * headlines read "Risks & Controls", not "Risks &amp; Controls".
 */
function fintechpro_walk_decode($v) {
    if (is_array($v)) return array_map('fintechpro_walk_decode', $v);
    return is_string($v) ? fintechpro_decode_text($v) : $v;
}
add_action('rank_math/head', function () { ob_start(); }, -9999);
add_action('rank_math/head', function () {
    if (!ob_get_level()) return;
    $html = ob_get_clean();
    echo preg_replace_callback(
        '#(<script type="application/ld\+json"[^>]*>)(.*?)(</script>)#s',
        function ($m) {
            $data = json_decode($m[2], true);
            if (!is_array($data)) return $m[0];
            $json = wp_json_encode(fintechpro_walk_decode($data), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
            return $json ? $m[1] . $json . $m[3] : $m[0];
        },
        $html
    );
}, PHP_INT_MAX);
