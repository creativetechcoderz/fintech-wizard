<?php
/**
 * FintechPro Theme Options
 * Adds a "Homepage Settings" admin page under Appearance
 * so editors can update all homepage text without touching code.
 */

defined('ABSPATH') || exit;

/* ── Register the admin menu ── */
function fwp_options_menu() {
    add_theme_page(
        'Homepage Settings',          // Page title
        '🏠 Homepage Settings',       // Menu label
        'edit_theme_options',         // Capability
        'fwp-homepage-settings',      // Slug
        'fwp_options_page_html'       // Callback
    );
}
add_action('admin_menu', 'fwp_options_menu');

/* ── Register settings ── */
function fwp_register_settings() {
    register_setting('fwp_homepage_group', 'fwp_homepage', [
        'sanitize_callback' => 'fwp_sanitize_options',
        'default'           => fwp_defaults(),
    ]);
}
add_action('admin_init', 'fwp_register_settings');

/* ── Default values ── */
function fwp_defaults(): array {
    return [
        // Hero
        'hero_kicker'      => 'Expert Fintech Intelligence · Since 2019',
        'hero_h1_line1'    => 'The Fintech Industry',
        'hero_h1_line2'    => 'Decoded for Professionals',
        'hero_h1_accent'   => 'Fintech',           // word to highlight in gold
        'hero_lead'        => 'Independent analysis on cryptocurrency, digital payments, AI in finance, neobanks, and RegTech — written by former bankers, analysts, and regulators. Not a content farm.',
        'hero_cta1_text'   => 'Read Latest Intelligence',
        'hero_cta1_url'    => '',                  // empty = auto blog page URL
        'hero_cta2_text'   => '📬 Free Weekly Digest',
        'hero_cta2_url'    => '/newsletter',
        // Hero stats
        'stat1_num'        => '500+',
        'stat1_lbl'        => 'Expert Articles',
        'stat2_num'        => '50K+',
        'stat2_lbl'        => 'Monthly Readers',
        'stat3_num'        => '140+',
        'stat3_lbl'        => 'Countries Reached',
        'stat4_num'        => '7',
        'stat4_lbl'        => 'Topic Areas',
        // Articles section
        'articles_heading' => 'Fresh Intelligence',
        // Trust bar
        'trust1_icon'  => '🎓', 'trust1_title' => 'Expert-Written Only',   'trust1_desc' => 'Every article written by CFA charterholders, former bankers, or licensed compliance officers — never generic content writers.',
        'trust2_icon'  => '🔍', 'trust2_title' => 'Fact-Checked & Sourced', 'trust2_desc' => 'Every claim verified against primary sources — regulatory filings, peer-reviewed research, and direct expert interviews.',
        'trust3_icon'  => '🚫', 'trust3_title' => 'Zero Sponsored Editorial','trust3_desc' => 'No payment accepted for editorial coverage or rankings. Sponsored content is clearly labelled and kept completely separate.',
        'trust4_icon'  => '🔄', 'trust4_title' => 'Regularly Updated',      'trust4_desc' => 'Published analysis reviewed quarterly — so you\'re always reading accurate information, not outdated coverage.',
        // Newsletter section
        'nl_badge'     => '📬 FintechWizard Weekly',
        'nl_headline'  => 'Stay Ahead of Every Fintech Development',
        'nl_subtext'   => 'Join 25,000+ fintech professionals who receive our curated Monday digest — top news, regulatory updates, expert analysis, and the tools reshaping finance.',
        // Footer disclaimer
        'footer_disclaimer' => '⚠️ Content is for informational purposes only and does not constitute financial advice.',
    ];
}

/* ── Sanitize callback ── */
function fwp_sanitize_options( $input ): array {
    $clean    = [];
    $defaults = fwp_defaults();
    foreach ( $defaults as $key => $default ) {
        $clean[ $key ] = isset( $input[ $key ] )
            ? sanitize_text_field( wp_unslash( $input[ $key ] ) )
            : $default;
    }
    return $clean;
}

/* ── Helper: get a single option with fallback ── */
function fwp_opt( string $key ): string {
    $opts = get_option( 'fwp_homepage', [] );
    $defs = fwp_defaults();
    return $opts[ $key ] ?? $defs[ $key ] ?? '';
}

/* ── Admin page HTML ── */
function fwp_options_page_html() {
    if ( ! current_user_can('edit_theme_options') ) return;
    $saved = isset($_GET['settings-updated']) && $_GET['settings-updated'];
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:10px">
            <span style="font-size:1.4rem">🏠</span> Homepage Settings
        </h1>
        <p style="color:#666;margin-top:4px">
            Edit all homepage text here. Changes are live immediately after saving.
            The homepage layout and articles are controlled automatically by your WordPress posts.
        </p>

        <?php if ($saved) : ?>
        <div class="notice notice-success is-dismissible" style="margin:16px 0">
            <p><strong>✅ Homepage settings saved successfully!</strong> <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank">View homepage →</a></p>
        </div>
        <?php endif; ?>

        <form method="post" action="options.php">
            <?php settings_fields('fwp_homepage_group'); ?>

            <?php fwp_section('🦸 Hero Section', [
                ['hero_kicker',    'Kicker / Eyebrow text',       'text',     'Small label above the headline'],
                ['hero_h1_line1',  'Headline — Line 1',           'text',     'First line of the main H1'],
                ['hero_h1_line2',  'Headline — Line 2',           'text',     'Second line (italicised)'],
                ['hero_h1_accent', 'Gold accent word',            'text',     'The word in gold — must appear in Line 1'],
                ['hero_lead',      'Lead paragraph',              'textarea', 'The description paragraph below the headline'],
                ['hero_cta1_text', 'Primary button text',         'text',     ''],
                ['hero_cta1_url',  'Primary button URL',          'text',     'Leave blank to use your Blog page URL automatically'],
                ['hero_cta2_text', 'Secondary button text',       'text',     ''],
                ['hero_cta2_url',  'Secondary button URL',        'text',     'Relative (/newsletter) or absolute URL'],
            ]); ?>

            <?php fwp_section('📊 Hero Stats (4 numbers)', [
                ['stat1_num', 'Stat 1 — Number', 'text', ''],
                ['stat1_lbl', 'Stat 1 — Label',  'text', ''],
                ['stat2_num', 'Stat 2 — Number', 'text', ''],
                ['stat2_lbl', 'Stat 2 — Label',  'text', ''],
                ['stat3_num', 'Stat 3 — Number', 'text', ''],
                ['stat3_lbl', 'Stat 3 — Label',  'text', ''],
                ['stat4_num', 'Stat 4 — Number', 'text', ''],
                ['stat4_lbl', 'Stat 4 — Label',  'text', ''],
            ]); ?>

            <?php fwp_section('📰 Articles Section', [
                ['articles_heading', 'Section heading', 'text', 'Label above the latest articles list'],
            ]); ?>

            <?php fwp_section('✅ Trust Bar (4 items)', [
                ['trust1_icon',  'Trust 1 — Icon',  'text', 'Emoji'],
                ['trust1_title', 'Trust 1 — Title', 'text', ''],
                ['trust1_desc',  'Trust 1 — Desc',  'textarea', ''],
                ['trust2_icon',  'Trust 2 — Icon',  'text', 'Emoji'],
                ['trust2_title', 'Trust 2 — Title', 'text', ''],
                ['trust2_desc',  'Trust 2 — Desc',  'textarea', ''],
                ['trust3_icon',  'Trust 3 — Icon',  'text', 'Emoji'],
                ['trust3_title', 'Trust 3 — Title', 'text', ''],
                ['trust3_desc',  'Trust 3 — Desc',  'textarea', ''],
                ['trust4_icon',  'Trust 4 — Icon',  'text', 'Emoji'],
                ['trust4_title', 'Trust 4 — Title', 'text', ''],
                ['trust4_desc',  'Trust 4 — Desc',  'textarea', ''],
            ]); ?>

            <?php fwp_section('📬 Newsletter Section', [
                ['nl_badge',    'Badge label',    'text',     'Small badge above the headline'],
                ['nl_headline', 'Headline',       'text',     ''],
                ['nl_subtext',  'Subtext',        'textarea', 'Description paragraph'],
            ]); ?>

            <?php fwp_section('⚠️ Footer', [
                ['footer_disclaimer', 'Disclaimer text', 'textarea', 'Shown in footer and at bottom of homepage newsletter section'],
            ]); ?>

            <div style="background:#fff;border:1px solid #ddd;border-radius:6px;padding:20px 24px;margin-top:24px">
                <?php submit_button('💾 Save Homepage Settings', 'primary large', 'submit', false); ?>
                <span style="margin-left:16px;color:#666;font-size:.85rem">
                    Changes go live immediately on <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank">fintech-wizard.com</a>
                </span>
            </div>
        </form>
    </div>

    <style>
    .fwp-section { background:#fff; border:1px solid #ddd; border-radius:6px; margin-bottom:24px; overflow:hidden; }
    .fwp-section-head { background:#f8f9fa; border-bottom:1px solid #ddd; padding:14px 20px; display:flex; align-items:center; gap:8px; }
    .fwp-section-head h2 { font-size:1rem; margin:0; }
    .fwp-row { display:grid; grid-template-columns:200px 1fr; gap:16px; align-items:start; padding:14px 20px; border-bottom:1px solid #f0f0f0; }
    .fwp-row:last-child { border-bottom:none; }
    .fwp-row label { font-weight:600; font-size:.875rem; padding-top:6px; color:#1d2327; }
    .fwp-row .fwp-hint { font-size:.75rem; color:#777; margin-top:3px; }
    .fwp-row input[type=text] { width:100%; padding:7px 10px; border:1px solid #ddd; border-radius:4px; font-size:.9rem; }
    .fwp-row textarea { width:100%; padding:7px 10px; border:1px solid #ddd; border-radius:4px; font-size:.9rem; min-height:72px; resize:vertical; }
    .fwp-row input:focus, .fwp-row textarea:focus { border-color:#2271b1; outline:none; box-shadow:0 0 0 1px #2271b1; }
    </style>
    <?php
}

/* ── Helper: render a settings section ── */
function fwp_section( string $title, array $fields ): void {
    $opts = get_option('fwp_homepage', []);
    $defs = fwp_defaults();
    echo '<div class="fwp-section">';
    echo '<div class="fwp-section-head"><h2>' . esc_html($title) . '</h2></div>';
    foreach ( $fields as [$key, $label, $type, $hint] ) {
        $val = $opts[$key] ?? $defs[$key] ?? '';
        echo '<div class="fwp-row">';
        echo '<label for="fwp_' . esc_attr($key) . '">' . esc_html($label) . ($hint ? '<div class="fwp-hint">' . esc_html($hint) . '</div>' : '') . '</label>';
        echo '<div>';
        if ($type === 'textarea') {
            echo '<textarea id="fwp_' . esc_attr($key) . '" name="fwp_homepage[' . esc_attr($key) . ']" rows="3">' . esc_textarea($val) . '</textarea>';
        } else {
            echo '<input type="text" id="fwp_' . esc_attr($key) . '" name="fwp_homepage[' . esc_attr($key) . ']" value="' . esc_attr($val) . '">';
        }
        echo '</div></div>';
    }
    echo '</div>';
}
