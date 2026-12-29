<?php
/**
 * FintechPro Theme Functions
 * Version 2.0.0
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
    // Google Fonts
    wp_enqueue_style(
        'fw-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;0,900;1,700&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap',
        [],
        null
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
    ]);

    // Comment reply
    if (is_singular() && comments_open()) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'fintechpro_enqueue');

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
    if (!$user_id) $user_id = get_the_author_meta('ID');
    $first = get_user_meta($user_id, 'first_name', true);
    $last  = get_user_meta($user_id, 'last_name',  true);
    if ($first && $last)   return strtoupper(substr($first,0,1) . substr($last,0,1));
    if ($first)            return strtoupper(substr($first,0,2));
    $display = get_the_author_meta('display_name', $user_id);
    $parts = explode(' ', trim($display));
    if (count($parts) >= 2) return strtoupper(substr($parts[0],0,1) . substr($parts[1],0,1));
    return strtoupper(substr($display,0,2));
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
   6. AJAX NEWSLETTER HANDLER
───────────────────────────────────────── */
function fintechpro_newsletter_signup() {
    check_ajax_referer('fw_newsletter', 'nonce');
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Please enter a valid email address.']);
    }
    // Hook your email service here (Mailchimp, ConvertKit, etc.)
    do_action('fintechpro_newsletter_subscribe', $email);
    wp_send_json_success(['message' => "You're subscribed! Check your inbox for confirmation."]);
}
add_action('wp_ajax_fw_newsletter',        'fintechpro_newsletter_signup');
add_action('wp_ajax_nopriv_fw_newsletter', 'fintechpro_newsletter_signup');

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
   9. SCHEMA.ORG / JSON-LD FOR GEO/AI
───────────────────────────────────────── */
function fintechpro_schema_output() {
    if (is_singular('post')) {
        $post = get_post();
        $author_id   = $post->post_author;
        $first       = get_user_meta($author_id, 'first_name', true);
        $last        = get_user_meta($author_id, 'last_name',  true);
        $author_name = trim("$first $last") ?: get_the_author_meta('display_name', $author_id);
        $schema = [
            '@context'         => 'https://schema.org',
            '@type'            => 'NewsArticle',
            'headline'         => get_the_title(),
            'description'      => get_the_excerpt(),
            'datePublished'    => get_the_date('c'),
            'dateModified'     => get_the_modified_date('c'),
            'author'           => ['@type' => 'Person', 'name' => $author_name],
            'publisher'        => [
                '@type' => 'Organization',
                'name'  => 'FintechWizard',
                'url'   => home_url('/'),
                'logo'  => ['@type' => 'ImageObject', 'url' => home_url('/wp-content/themes/fintechpro/assets/img/logo.png')],
            ],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => get_permalink()],
        ];
        if (has_post_thumbnail()) {
            $img = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
            if ($img) $schema['image'] = $img[0];
        }
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }

    if (is_front_page()) {
        $org = [
            '@context'   => 'https://schema.org',
            '@type'      => 'Organization',
            'name'       => 'FintechWizard',
            'url'        => home_url('/'),
            'logo'       => home_url('/wp-content/themes/fintechpro/assets/img/logo.png'),
            'sameAs'     => ['https://twitter.com/FintechWizard', 'https://linkedin.com/company/fintech-wizard'],
            'description'=> 'Independent fintech intelligence covering cryptocurrency, digital payments, AI in finance, neobanks, and RegTech since 2019.',
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($org, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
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
    if (!isset($_POST['fw_meta_nonce']) || !wp_verify_nonce($_POST['fw_meta_nonce'], 'fw_post_options')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    update_post_meta($post_id, '_fw_featured',    isset($_POST['fw_featured']) ? '1' : '0');
    update_post_meta($post_id, '_fw_kicker',      sanitize_text_field($_POST['fw_kicker']      ?? ''));
    update_post_meta($post_id, '_fw_hero_icon',   sanitize_text_field($_POST['fw_hero_icon']   ?? ''));
    update_post_meta($post_id, '_fw_author_init', sanitize_text_field($_POST['fw_author_init'] ?? ''));
    update_post_meta($post_id, '_fw_author_role', sanitize_text_field($_POST['fw_author_role'] ?? ''));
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
        'orderby'        => 'comment_count',
        'order'          => 'DESC',
        'meta_query'     => [
            'relation' => 'OR',
            ['key' => '_fw_featured', 'value' => '1', 'compare' => '='],
            ['key' => '_fw_featured', 'compare' => 'NOT EXISTS'],
        ],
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
   12. LOAD INCLUDES
───────────────────────────────────────── */
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/theme-options.php';
require_once get_template_directory() . '/inc/homepage-metabox.php';
require_once get_template_directory() . '/inc/page-builder.php';
require_once get_template_directory() . '/inc/section-renderer.php';
