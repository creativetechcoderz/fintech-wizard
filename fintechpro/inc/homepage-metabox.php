<?php
/**
 * FintechPro – Homepage Meta Box
 *
 * Adds a "Homepage Content" panel inside Pages → Homepage
 * so all hero text, stats, trust bar, and newsletter copy
 * can be edited directly from the WordPress page editor.
 *
 * Usage in templates: fw_hpg( 'field_key' )
 */

defined('ABSPATH') || exit;

/* ── Helper: get a homepage field value with fallback ── */
function fw_hpg( string $key, string $fallback = '' ): string {
    $page_id = (int) get_option('page_on_front');
    if ( ! $page_id ) return $fallback;
    $val = get_post_meta( $page_id, '_fw_hp_' . $key, true );
    return $val !== '' && $val !== false ? (string) $val : $fallback;
}

/* ── Register the meta box ── */
function fw_hp_register_metabox(): void {
    // Only show on the page set as "Front Page" in Settings → Reading
    add_meta_box(
        'fw_homepage_content',
        '🏠 Homepage Content — Edit All Sections Here',
        'fw_hp_metabox_html',
        'page',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'fw_hp_register_metabox' );

/* ── Only render the meta box on the front page ── */
function fw_hp_metabox_html( WP_Post $post ): void {
    $front_id = (int) get_option('page_on_front');
    if ( $post->ID !== $front_id ) {
        echo '<p style="color:#666;font-style:italic">This panel only appears on the <strong>Front Page</strong>. '
           . 'Go to <a href="' . esc_url(admin_url('options-reading.php')) . '">Settings → Reading</a> '
           . 'and set your Homepage page there.</p>';
        return;
    }

    wp_nonce_field( 'fw_hp_save', 'fw_hp_nonce' );

    $fields = fw_hp_field_definitions();
    $vals   = [];
    foreach ( $fields as $section ) {
        foreach ( $section['fields'] as $f ) {
            $vals[ $f['key'] ] = get_post_meta( $post->ID, '_fw_hp_' . $f['key'], true );
        }
    }

    fw_hp_styles();

    foreach ( $fields as $section ) :
        echo '<div class="fwhp-section">';
        echo '<div class="fwhp-section-head">' . esc_html( $section['title'] ) . '</div>';
        foreach ( $section['fields'] as $f ) :
            $val = $vals[ $f['key'] ] ?? '';
            $id  = 'fwhp_' . $f['key'];
            echo '<div class="fwhp-row">';
            echo '<label for="' . esc_attr($id) . '">' . esc_html($f['label']) . '</label>';
            echo '<div class="fwhp-input-wrap">';
            if ( $f['type'] === 'textarea' ) {
                echo '<textarea id="' . esc_attr($id) . '" name="fw_hp[' . esc_attr($f['key']) . ']" '
                   . 'placeholder="' . esc_attr($f['placeholder'] ?? '') . '" '
                   . 'rows="' . ($f['rows'] ?? 3) . '">'
                   . esc_textarea($val) . '</textarea>';
            } else {
                echo '<input type="text" id="' . esc_attr($id) . '" '
                   . 'name="fw_hp[' . esc_attr($f['key']) . ']" '
                   . 'value="' . esc_attr($val) . '" '
                   . 'placeholder="' . esc_attr($f['placeholder'] ?? '') . '">';
            }
            if ( ! empty($f['hint']) ) {
                echo '<span class="fwhp-hint">' . esc_html($f['hint']) . '</span>';
            }
            echo '</div></div>';
        endforeach;
        echo '</div>';
    endforeach;
}

/* ── Save ── */
function fw_hp_save_metabox( int $post_id ): void {
    if ( ! isset($_POST['fw_hp_nonce']) ) return;
    if ( ! wp_verify_nonce( sanitize_text_field(wp_unslash($_POST['fw_hp_nonce'])), 'fw_hp_save' ) ) return;
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
    if ( ! current_user_can('edit_post', $post_id) ) return;
    if ( ! isset($_POST['fw_hp']) || ! is_array($_POST['fw_hp']) ) return;

    foreach ( $_POST['fw_hp'] as $key => $value ) {
        $key   = sanitize_key($key);
        $value = sanitize_textarea_field(wp_unslash($value));
        update_post_meta( $post_id, '_fw_hp_' . $key, $value );
    }
}
add_action( 'save_post_page', 'fw_hp_save_metabox' );

/* ── Field definitions ── */
function fw_hp_field_definitions(): array {
    return [

        [
            'title'  => '🦸 Hero — Headline & Intro',
            'fields' => [
                ['key' => 'kicker',      'label' => 'Eyebrow / Kicker',        'type' => 'text',     'placeholder' => 'Independent Fintech Analysis'],
                ['key' => 'h1_line1',    'label' => 'Headline Line 1',          'type' => 'text',     'placeholder' => 'The Fintech Industry',     'hint' => 'First line of the main H1'],
                ['key' => 'h1_line2',    'label' => 'Headline Line 2 (italic)', 'type' => 'text',     'placeholder' => 'Decoded for Professionals', 'hint' => 'Displayed in italic gold'],
                ['key' => 'h1_accent',   'label' => 'Gold accent word',         'type' => 'text',     'placeholder' => 'Fintech',                  'hint' => 'One word from Line 1 to highlight in gold'],
                ['key' => 'lead',        'label' => 'Lead paragraph',           'type' => 'textarea', 'placeholder' => 'Clear, sourced explainers on…', 'rows' => 3],
                ['key' => 'cta1_text',   'label' => 'Primary button text',      'type' => 'text',     'placeholder' => 'Read Latest Intelligence'],
                ['key' => 'cta1_url',    'label' => 'Primary button URL',       'type' => 'text',     'placeholder' => 'Leave blank = auto blog page URL'],
                ['key' => 'cta2_text',   'label' => 'Secondary button text',    'type' => 'text',     'placeholder' => '📬 Free Newsletter'],
                ['key' => 'cta2_url',    'label' => 'Secondary button URL',     'type' => 'text',     'placeholder' => '/newsletter'],
            ],
        ],

        [
            'title'  => '📊 Hero Stats (4 numbers below headline)',
            'fields' => [
                ['key' => 'stat1_num', 'label' => 'Stat 1 — Number', 'type' => 'text', 'placeholder' => 'Auto: published article count', 'hint' => 'Leave blank to count automatically'],
                ['key' => 'stat1_lbl', 'label' => 'Stat 1 — Label',  'type' => 'text', 'placeholder' => 'Articles Published'],
                ['key' => 'stat2_num', 'label' => 'Stat 2 — Number', 'type' => 'text', 'placeholder' => 'Auto: topics with articles', 'hint' => 'Leave blank to count automatically'],
                ['key' => 'stat2_lbl', 'label' => 'Stat 2 — Label',  'type' => 'text', 'placeholder' => 'Topics Covered'],
                ['key' => 'stat3_num', 'label' => 'Stat 3 — Number', 'type' => 'text', 'placeholder' => 'Optional', 'hint' => 'Only real figures you can verify (e.g. from Google Analytics). Blank = hidden.'],
                ['key' => 'stat3_lbl', 'label' => 'Stat 3 — Label',  'type' => 'text', 'placeholder' => 'Optional'],
                ['key' => 'stat4_num', 'label' => 'Stat 4 — Number', 'type' => 'text', 'placeholder' => 'Optional', 'hint' => 'Blank = hidden'],
                ['key' => 'stat4_lbl', 'label' => 'Stat 4 — Label',  'type' => 'text', 'placeholder' => 'Optional'],
            ],
        ],

        [
            'title'  => '📰 Articles Section',
            'fields' => [
                ['key' => 'articles_heading', 'label' => 'Section heading', 'type' => 'text', 'placeholder' => 'Fresh Intelligence', 'hint' => 'Label above the latest articles list'],
            ],
        ],

        [
            'title'  => '✅ Trust Bar — Item 1',
            'fields' => [
                ['key' => 'trust1_icon',  'label' => 'Icon (emoji)',  'type' => 'text',     'placeholder' => '🔍'],
                ['key' => 'trust1_title', 'label' => 'Title',         'type' => 'text',     'placeholder' => 'Sourced & Linked'],
                ['key' => 'trust1_desc',  'label' => 'Description',   'type' => 'textarea', 'placeholder' => 'We link to primary sources…', 'rows' => 2],
            ],
        ],
        [
            'title'  => '✅ Trust Bar — Item 2',
            'fields' => [
                ['key' => 'trust2_icon',  'label' => 'Icon (emoji)', 'type' => 'text',     'placeholder' => '🔍'],
                ['key' => 'trust2_title', 'label' => 'Title',        'type' => 'text',     'placeholder' => 'Dated & Updated'],
                ['key' => 'trust2_desc',  'label' => 'Description',  'type' => 'textarea', 'placeholder' => 'Every article shows when it was published and updated…', 'rows' => 2],
            ],
        ],
        [
            'title'  => '✅ Trust Bar — Item 3',
            'fields' => [
                ['key' => 'trust3_icon',  'label' => 'Icon (emoji)', 'type' => 'text',     'placeholder' => '🚫'],
                ['key' => 'trust3_title', 'label' => 'Title',        'type' => 'text',     'placeholder' => 'No Paid Editorial'],
                ['key' => 'trust3_desc',  'label' => 'Description',  'type' => 'textarea', 'placeholder' => 'Coverage is not for sale…', 'rows' => 2],
            ],
        ],
        [
            'title'  => '✅ Trust Bar — Item 4',
            'fields' => [
                ['key' => 'trust4_icon',  'label' => 'Icon (emoji)', 'type' => 'text',     'placeholder' => '⚠️'],
                ['key' => 'trust4_title', 'label' => 'Title',        'type' => 'text',     'placeholder' => 'Education, Not Advice'],
                ['key' => 'trust4_desc',  'label' => 'Description',  'type' => 'textarea', 'placeholder' => 'We explain how fintech works…', 'rows' => 2],
            ],
        ],

        [
            'title'  => '📬 Newsletter Section',
            'fields' => [
                ['key' => 'nl_badge',    'label' => 'Badge label', 'type' => 'text',     'placeholder' => '📬 Fintech Wizard Newsletter'],
                ['key' => 'nl_headline', 'label' => 'Headline',    'type' => 'text',     'placeholder' => 'Stay Ahead of Every Fintech Development'],
                ['key' => 'nl_subtext',  'label' => 'Subtext',     'type' => 'textarea', 'placeholder' => 'Get our latest analysis… (no subscriber numbers you can\'t verify)', 'rows' => 3],
            ],
        ],

    ];
}

/* ── Inline styles for the meta box ── */
function fw_hp_styles(): void {
    echo '
    <style>
    #fw_homepage_content .inside { padding: 0; }
    .fwhp-intro { padding: 12px 16px 0; color: #555; font-size: .85rem; }
    .fwhp-section { border-bottom: 1px solid #e0e0e0; }
    .fwhp-section:last-child { border-bottom: none; }
    .fwhp-section-head {
        background: #f6f7f7; border-bottom: 1px solid #e5e5e5;
        padding: 9px 16px; font-size: .8rem; font-weight: 700;
        color: #1d2327; letter-spacing: .03em; text-transform: uppercase;
    }
    .fwhp-row {
        display: grid; grid-template-columns: 180px 1fr;
        gap: 12px; align-items: start;
        padding: 10px 16px; border-bottom: 1px solid #f0f0f0;
    }
    .fwhp-row:last-child { border-bottom: none; }
    .fwhp-row label { font-size: .82rem; font-weight: 600; color: #1d2327; padding-top: 7px; line-height: 1.3; }
    .fwhp-input-wrap { display: flex; flex-direction: column; gap: 4px; }
    .fwhp-row input[type=text] {
        width: 100%; padding: 6px 10px; border: 1px solid #ddd;
        border-radius: 4px; font-size: .88rem; font-family: inherit;
    }
    .fwhp-row textarea {
        width: 100%; padding: 6px 10px; border: 1px solid #ddd;
        border-radius: 4px; font-size: .88rem; font-family: inherit;
        resize: vertical; min-height: 58px;
    }
    .fwhp-row input:focus, .fwhp-row textarea:focus {
        border-color: #2271b1; outline: none; box-shadow: 0 0 0 1px #2271b1;
    }
    .fwhp-hint { font-size: .72rem; color: #888; line-height: 1.3; }
    </style>';
}
