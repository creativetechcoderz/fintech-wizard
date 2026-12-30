<?php
/**
 * FintechPro Section Renderer
 * Outputs the front-end HTML for every page builder section.
 * Call: fw_render_sections( $post_id )
 */

defined('ABSPATH') || exit;

/* Enqueue page-builder CSS as a separate stylesheet (never cached with main theme) */
function fw_pb_enqueue_styles(): void {
    if ( ! is_page() ) return;
    $post_id  = get_queried_object_id();
    $sections = fw_get_page_sections( $post_id );
    if ( empty($sections) ) return;

    // Register inline CSS directly — no file needed, always fresh
    wp_register_style( 'fw-page-builder', false, ['fintechpro-style'] );
    wp_enqueue_style(  'fw-page-builder' );
    wp_add_inline_style( 'fw-page-builder', fw_pb_css() );
}
add_action( 'wp_enqueue_scripts', 'fw_pb_enqueue_styles', 20 );

function fw_render_sections( int $post_id = 0 ): void {
    if ( ! $post_id ) $post_id = get_the_ID();
    $sections = fw_get_page_sections( $post_id );
    if ( empty($sections) ) {
        echo '<div class="fw-page-content fw-wrap" style="max-width:800px;margin:0 auto;padding:56px 24px">';
        the_content();
        echo '</div>';
        return;
    }
    // Pages need exactly one H1. Only the hero section outputs one; without a
    // hero first, a first newsletter or CTA section is promoted to H1.
    $GLOBALS['fw_pb_need_h1'] = ( $sections[0]['type'] ?? '' ) !== 'hero';
    foreach ( $sections as $section ) {
        $fn = 'fw_render_' . $section['type'];
        if ( function_exists($fn) ) $fn( $section['data'] ?? [] );
        $GLOBALS['fw_pb_need_h1'] = false; // only the first section may take the H1
    }
}

/* All page-builder CSS in one place — injected inline so it's always fresh */
function fw_pb_css(): string { return <<<'CSS'

/* ── Utility classes (duplicated inline to survive cache) ── */
.fw-stat-n{font:800 1.55rem/1 "Playfair Display",Georgia,serif;color:#f0ead8;display:block}
.fw-stat-l{font:400 .68rem/1 "JetBrains Mono","Courier New",monospace;letter-spacing:.06em;text-transform:uppercase;color:#687888;display:block;margin-top:5px}
.fw-section-border{border-bottom:1px solid rgba(255,255,255,.06)}
.fw-bg-2{background:#0d1c2e}
.fw-rule{display:flex;align-items:center;gap:14px;margin-bottom:28px}
.fw-rule-t{font:500 .63rem/1 "JetBrains Mono","Courier New",monospace;letter-spacing:.14em;text-transform:uppercase;color:#c9a84c;white-space:nowrap}
.fw-rule-l{flex:1;height:1px;background:rgba(255,255,255,.06)}
.fw-sh{font:700 clamp(1.4rem,2.5vw,1.9rem)/1.2 "Playfair Display",Georgia,serif;color:#f0ead8;letter-spacing:-.015em;margin-bottom:6px}
.fw-kicker{display:inline-flex;align-items:center;gap:10px;margin-bottom:22px;font:500 .65rem/1 "JetBrains Mono","Courier New",monospace;letter-spacing:.15em;text-transform:uppercase;color:#c9a84c}
.fw-kicker::before{content:"";width:28px;height:1px;background:#c9a84c;opacity:.6}
.fw-nl-section{position:relative;padding:72px 24px;text-align:center;background:#07111e;border-top:1px solid rgba(255,255,255,.06);overflow:hidden}
.fw-nl-wrap{max-width:600px;margin:0 auto;position:relative;z-index:2}
.fw-nl-badge{display:inline-block;font:500 .62rem/1 "JetBrains Mono","Courier New",monospace;letter-spacing:.14em;text-transform:uppercase;color:#c9a84c;padding:5px 12px;border:1px solid rgba(201,168,76,.22);border-radius:2px;background:rgba(201,168,76,.12);margin-bottom:18px}
.fw-nl-hl{font:800 clamp(1.5rem,3vw,2.2rem)/1.2 "Playfair Display",Georgia,serif;color:#f0ead8;margin-bottom:12px}
.fw-nl-sub{font:400 .9rem/1.75 "DM Sans",system-ui,sans-serif;color:#687888;margin-bottom:28px}
.fw-nl-form-lg{display:flex;gap:0;max-width:480px;margin:0 auto}
.fw-nl-form-lg input{flex:1;padding:12px 16px;background:#0d1c2e;border:1px solid rgba(255,255,255,.11);border-right:none;border-radius:3px 0 0 3px;color:#c8d4df;font:400 .88rem/1 "DM Sans",system-ui,sans-serif;outline:none}
.fw-nl-form-lg button{padding:12px 20px;background:#c9a84c;color:#07111e;border:none;border-radius:0 3px 3px 0;font:600 .84rem/1 "DM Sans",system-ui,sans-serif;cursor:pointer;transition:background .15s;white-space:nowrap}
.fw-nl-form-lg button:hover{background:#dfc070}
.fw-nl-proof{display:flex;gap:20px;justify-content:center;flex-wrap:wrap;margin-top:16px;font:400 .72rem/1 "DM Sans",system-ui,sans-serif;color:#687888}
.fw-faq-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;margin-top:28px;border:1px solid rgba(255,255,255,.06);border-radius:10px;overflow:hidden}
.fw-faq-item{border-bottom:1px solid rgba(255,255,255,.06);border-right:1px solid rgba(255,255,255,.06)}
.fw-faq-item:nth-child(even){border-right:none}
.fw-faq-q{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;padding:18px 20px;cursor:pointer;transition:background .15s}
.fw-faq-q:hover{background:rgba(255,255,255,.03)}
.fw-faq-qtxt{font:700 .85rem/1.4 "Playfair Display",Georgia,serif;color:#e2d8c2;flex:1}
.fw-faq-icon{font:400 1.1rem/1 "DM Sans",system-ui,sans-serif;color:#c9a84c;flex-shrink:0;transition:transform .2s;margin-top:2px}
.fw-faq-item.open .fw-faq-icon{transform:rotate(45deg)}
.fw-faq-a{display:none;padding:0 20px 16px;font:400 .82rem/1.7 "DM Sans",system-ui,sans-serif;color:#687888}
.fw-faq-item.open .fw-faq-a{display:block}

/* ── Wrappers ── */
.fw-pb-section{padding:64px 0;border-bottom:1px solid rgba(255,255,255,.06)}
.fw-pb-wrap{max-width:1200px;margin:0 auto;padding:0 24px}
.fw-pb-lead{font:400 1.05rem/1.82 "DM Sans",system-ui,sans-serif;color:#a8b4c0;max-width:640px;margin:0 auto 28px;text-align:center}
.fw-pb-lead-sm{font:400 .9rem/1.78 "DM Sans",system-ui,sans-serif;color:#687888;max-width:600px;margin-bottom:28px}

/* ── Buttons ── */
.fw-pb-btn-gold{display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:3px;background:#c9a84c;color:#07111e;font:600 .84rem/1 "DM Sans",system-ui,sans-serif;border:none;text-decoration:none;transition:all .2s;cursor:pointer}
.fw-pb-btn-gold:hover{background:#dfc070;transform:translateY(-2px);box-shadow:0 8px 24px rgba(201,168,76,.28);color:#07111e}
.fw-pb-btn-ghost{display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:3px;background:transparent;color:#c8d4df;font:500 .84rem/1 "DM Sans",system-ui,sans-serif;border:1px solid rgba(255,255,255,.11);text-decoration:none;transition:all .15s}
.fw-pb-btn-ghost:hover{border-color:rgba(255,255,255,.2);background:rgba(255,255,255,.04);color:#c8d4df}

/* ── Hero ── */
.fw-pb-hero{position:relative;overflow:hidden;padding:72px 0 64px;text-align:center;border-bottom:1px solid rgba(255,255,255,.06)}
.fw-pb-hero-bg{position:absolute;inset:0;pointer-events:none}
.fw-pb-hero-glow{position:absolute;inset:0;background:radial-gradient(ellipse 70% 60% at 50% 0%,rgba(201,168,76,.065) 0%,transparent 60%),radial-gradient(ellipse 50% 50% at 20% 100%,rgba(23,185,171,.04) 0%,transparent 55%)}
.fw-pb-hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.017) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.017) 1px,transparent 1px);background-size:52px 52px;-webkit-mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,black 20%,transparent 100%);mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,black 20%,transparent 100%)}
.fw-pb-hero-inner{max-width:720px;margin:0 auto;padding:0 24px;position:relative;z-index:2}
.fw-pb-h1{font:900 clamp(2rem,5vw,3.2rem)/1.1 "Playfair Display",Georgia,serif;color:#f0ead8;letter-spacing:-.025em;margin-bottom:18px}
.fw-pb-hero-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:28px}

/* ── Stats row ── */
.fw-pb-stats-row{padding:0;border-bottom:1px solid rgba(255,255,255,.06);background:#0d1c2e}
.fw-pb-stats-inner{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr)}
.fw-pb-stat{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;padding:28px 20px;text-align:center;border-right:1px solid rgba(255,255,255,.06)}
.fw-pb-stat:last-child{border-right:none}

/* ── Two col ── */
.fw-pb-two-col{display:grid;grid-template-columns:1fr 1fr;gap:52px;align-items:start}
.fw-pb-two-left p{font:400 .92rem/1.82 "DM Sans",system-ui,sans-serif;color:#a8b4c0;margin-bottom:20px}
.fw-pb-panel{background:#122436;border:1px solid rgba(255,255,255,.06);border-radius:10px;overflow:hidden}
.fw-pb-panel-head{padding:14px 18px;border-bottom:1px solid rgba(255,255,255,.06);font:700 .82rem/1 "Playfair Display",Georgia,serif;color:#f0ead8}
.fw-pb-panel-body{padding:8px 0}
.fw-pb-panel-item{padding:9px 18px;font:400 .82rem/1.5 "DM Sans",system-ui,sans-serif;color:#a8b4c0;border-bottom:1px solid rgba(255,255,255,.06)}
.fw-pb-panel-item:last-child{border-bottom:none}

/* ── Cards ── */
.fw-pb-cards-3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:28px}
.fw-pb-cards-4{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:28px}
.fw-pb-card{background:#0d1c2e;border:1px solid rgba(255,255,255,.06);border-radius:10px;padding:22px 20px;transition:border-color .2s}
.fw-pb-card:hover{border-color:rgba(201,168,76,.22)}
.fw-pb-card-icon{font-size:1.5rem;margin-bottom:10px}
.fw-pb-card-title{font:700 .9rem/1.2 "Playfair Display",Georgia,serif;color:#f0ead8;margin-bottom:8px}
.fw-pb-card-desc{font:400 .78rem/1.65 "DM Sans",system-ui,sans-serif;color:#687888}

/* ── Contact ── */
.fw-pb-contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:52px;align-items:start}
.fw-pb-email-list{margin-top:20px;border:1px solid rgba(255,255,255,.06);border-radius:10px;overflow:hidden}
.fw-pb-email-item{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-bottom:1px solid rgba(255,255,255,.06)}
.fw-pb-email-item:last-child{border-bottom:none}
.fw-pb-email-label{font:500 .72rem/1 "JetBrains Mono","Courier New",monospace;color:#687888}
.fw-pb-email-val{font:500 .82rem/1 "DM Sans",system-ui,sans-serif;color:#c9a84c;transition:color .15s;text-decoration:none}
.fw-pb-email-val:hover{color:#dfc070}
.fw-pb-resp-note{font:400 .78rem/1 "DM Sans",system-ui,sans-serif;color:#687888;margin-top:16px}

/* Contact form */
.fw-pb-form{display:flex;flex-direction:column;gap:10px}
.fw-pb-form-row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.fw-pb-form-full{grid-template-columns:1fr!important}
.fw-pb-form input[type=text],
.fw-pb-form input[type=email],
.fw-pb-form select,
.fw-pb-form textarea{width:100%;padding:11px 14px;background:#122436;border:1px solid rgba(255,255,255,.11);border-radius:6px;color:#c8d4df;font:400 .88rem/1.5 "DM Sans",system-ui,sans-serif;outline:none;transition:border-color .15s;-webkit-appearance:none;appearance:none;box-sizing:border-box}
.fw-pb-form input::placeholder,.fw-pb-form textarea::placeholder{color:#687888}
.fw-pb-form input:focus,.fw-pb-form select:focus,.fw-pb-form textarea:focus{border-color:rgba(201,168,76,.4)}
.fw-pb-form select{color:#a8b4c0;cursor:pointer}
.fw-pb-form select option{background:#0d1c2e}
.fw-pb-form textarea{resize:vertical;line-height:1.6;min-height:100px}
.fw-pb-form .fw-pb-btn-gold{padding:12px 28px;font-size:.9rem;margin-top:4px;width:auto}

/* ── Packages ── */
.fw-pb-pkgs{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:32px;align-items:start}
.fw-pb-pkg{background:#0d1c2e;border:1px solid rgba(255,255,255,.06);border-radius:10px;padding:28px 22px 22px;display:flex;flex-direction:column;gap:14px;position:relative;transition:border-color .2s}
.fw-pb-pkg:hover{border-color:rgba(255,255,255,.11)}
.fw-pb-pkg--featured{border-color:rgba(201,168,76,.35);background:#122436}
.fw-pb-pkg-tag{position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:#c9a84c;color:#07111e;font:600 .62rem/1 "JetBrains Mono","Courier New",monospace;letter-spacing:.08em;text-transform:uppercase;padding:5px 12px;border-radius:2px;white-space:nowrap}
.fw-pb-pkg-name{font:700 1rem/1 "Playfair Display",Georgia,serif;color:#f0ead8}
.fw-pb-pkg-price{font:800 1.6rem/1 "Playfair Display",Georgia,serif;color:#c9a84c}
.fw-pb-pkg-list{margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex:1}
.fw-pb-pkg-list li{font:400 .8rem/1.55 "DM Sans",system-ui,sans-serif;color:#687888;padding-left:16px;position:relative}
.fw-pb-pkg-list li::before{content:"✓";position:absolute;left:0;color:#c9a84c;font-size:.75rem;top:2px;font-weight:700}

/* ── Team grid ── */
.fw-pb-team{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}

/* ── Text block ── */
.fw-pb-text-body{font:400 .92rem/1.85 "DM Sans",system-ui,sans-serif;color:#a8b4c0;max-width:800px}
.fw-pb-text-body strong{color:#c8d4df;font-weight:600}
.fw-pb-text-body h2,.fw-pb-text-body h3{color:#f0ead8;font-family:"Playfair Display",Georgia,serif;margin:24px 0 10px}

/* ── Responsive ── */
@media(max-width:1024px){
  .fw-pb-stats-inner{grid-template-columns:repeat(2,1fr)}
  .fw-pb-cards-4{grid-template-columns:repeat(2,1fr)}
  .fw-pb-pkgs{grid-template-columns:repeat(2,1fr)}
  .fw-pb-team{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:768px){
  .fw-pb-section{padding:48px 0}
  .fw-pb-two-col{grid-template-columns:1fr;gap:32px}
  .fw-pb-contact-grid{grid-template-columns:1fr;gap:36px}
  .fw-pb-cards-3{grid-template-columns:1fr}
  .fw-pb-cards-4{grid-template-columns:repeat(2,1fr)}
  .fw-pb-pkgs{grid-template-columns:1fr}
  .fw-pb-team{grid-template-columns:1fr}
  .fw-pb-form-row{grid-template-columns:1fr}
  .fw-pb-hero-btns{flex-direction:column;align-items:center}
  .fw-pb-stats-inner{grid-template-columns:repeat(2,1fr)}
  .fw-pb-stat{border-bottom:1px solid rgba(255,255,255,.06)}
}
@media(max-width:480px){
  .fw-pb-stats-inner{grid-template-columns:1fr}
  .fw-pb-cards-4{grid-template-columns:1fr}
  .fw-pb-hero{padding:48px 0 40px}
  .fw-pb-pkgs{grid-template-columns:1fr}
}
/* ── Team grid (6-up with tags) ── */
.fw-pb-team-6{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:28px}
.fw-pb-tc{background:#0d1c2e;border:1px solid rgba(255,255,255,.06);border-radius:10px;overflow:hidden;transition:border-color .2s}
.fw-pb-tc:hover{border-color:rgba(201,168,76,.22)}
.fw-pb-tc-top{display:flex;align-items:flex-start;gap:14px;padding:20px 18px 16px}
.fw-pb-tc-av{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font:700 1rem/1 "Playfair Display",Georgia,serif;color:#fff;flex-shrink:0}
.fw-pb-tc-info{flex:1;min-width:0}
.fw-pb-tc-name{font:700 .88rem/1.2 "Playfair Display",Georgia,serif;color:#f0ead8;margin-bottom:3px}
.fw-pb-tc-role{font:500 .72rem/1.3 "JetBrains Mono","Courier New",monospace;color:#c9a84c;letter-spacing:.01em;margin-bottom:4px}
.fw-pb-tc-cred{font:400 .68rem/1.4 "DM Sans",system-ui,sans-serif;color:#687888}
.fw-pb-tc-body{padding:0 18px 18px;border-top:1px solid rgba(255,255,255,.06)}
.fw-pb-tc-bio{font:400 .78rem/1.68 "DM Sans",system-ui,sans-serif;color:#687888;padding-top:14px;margin-bottom:12px}
.fw-pb-tc-tags{display:flex;flex-wrap:wrap;gap:5px}
.fw-pb-tc-tag{font:500 .6rem/1 "JetBrains Mono","Courier New",monospace;color:#a8b4c0;padding:4px 8px;border:1px solid rgba(255,255,255,.08);border-radius:2px;letter-spacing:.04em}

/* ── Timeline ── */
.fw-pb-tl-grid{display:grid;grid-template-columns:280px 1fr;gap:60px;align-items:start}
.fw-pb-tl-right{position:relative;padding-left:20px}
.fw-pb-tl-right::before{content:"";position:absolute;left:0;top:8px;bottom:8px;width:1px;background:rgba(255,255,255,.08)}
.fw-pb-tl-item{position:relative;padding:0 0 28px 28px}
.fw-pb-tl-item:last-child{padding-bottom:0}
.fw-pb-tl-dot{position:absolute;left:-6px;top:6px;width:12px;height:12px;border-radius:50%;background:#c9a84c;box-shadow:0 0 0 3px rgba(201,168,76,.18)}
.fw-pb-tl-year{font:600 .65rem/1 "JetBrains Mono","Courier New",monospace;letter-spacing:.12em;text-transform:uppercase;color:#c9a84c;display:block;margin-bottom:5px}
.fw-pb-tl-title{font:700 .9rem/1.3 "Playfair Display",Georgia,serif;color:#f0ead8;margin-bottom:6px}
.fw-pb-tl-desc{font:400 .8rem/1.65 "DM Sans",system-ui,sans-serif;color:#687888}

/* ── Standards grid ── */
.fw-pb-std-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:2px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.06);border-radius:10px;overflow:hidden}
.fw-pb-std{background:#07111e;padding:24px 22px;transition:background .2s}
.fw-pb-std:hover{background:#0d1c2e}
.fw-pb-std-num{font:700 1.6rem/1 "JetBrains Mono","Courier New",monospace;color:#c9a84c;opacity:.22;margin-bottom:10px}
.fw-pb-std-icon{font-size:1.3rem;margin-bottom:8px}
.fw-pb-std-title{font:700 .85rem/1.2 "Playfair Display",Georgia,serif;color:#e2d8c2;margin-bottom:7px}
.fw-pb-std-desc{font:400 .77rem/1.68 "DM Sans",system-ui,sans-serif;color:#687888}

/* ── Values grid ── */
.fw-pb-vals{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}
.fw-pb-val{background:#0d1c2e;border:1px solid rgba(255,255,255,.06);border-radius:10px;padding:26px 22px;transition:border-color .2s}
.fw-pb-val:hover{border-color:rgba(201,168,76,.22)}
.fw-pb-val-icon{font-size:1.6rem;margin-bottom:12px}
.fw-pb-val-title{font:700 1rem/1.2 "Playfair Display",Georgia,serif;color:#f0ead8;margin-bottom:8px}
.fw-pb-val-desc{font:400 .82rem/1.7 "DM Sans",system-ui,sans-serif;color:#687888}

/* ── Responsive: About sections ── */
@media(max-width:1024px){
  .fw-pb-team-6{grid-template-columns:repeat(2,1fr)}
  .fw-pb-tl-grid{grid-template-columns:1fr;gap:32px}
  .fw-pb-std-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:768px){
  .fw-pb-team-6{grid-template-columns:1fr}
  .fw-pb-std-grid{grid-template-columns:1fr}
  .fw-pb-vals{grid-template-columns:1fr}
}
CSS;
}

/* ── Shared helpers ── */
function fw_url( string $url ): string {
    if ( ! $url ) return '#';
    if ( str_starts_with($url, '#') ) return esc_attr($url);
    return esc_url( fintechpro_url($url) );
}
function fw_btn( string $text, string $url, string $style = 'gold' ): string {
    if ( ! $text ) return '';
    $cls = $style === 'gold' ? 'fw-pb-btn-gold' : 'fw-pb-btn-ghost';
    return '<a href="' . fw_url($url) . '" class="' . $cls . '">' . esc_html($text) . '</a>';
}
function fw_rule( string $label ): string {
    return '<div class="fw-rule" style="margin-bottom:10px"><span class="fw-rule-t">' . esc_html($label) . '</span><div class="fw-rule-l"></div></div>';
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: HERO
   ════════════════════════════════════════════════════════════════════ */
function fw_render_hero( array $d ): void {
    $kicker   = $d['kicker']    ?? '';
    $headline = $d['headline']  ?? '';
    $subtext  = $d['subtext']   ?? '';
    $b1t      = $d['btn1_text'] ?? '';
    $b1u      = $d['btn1_url']  ?? '';
    $b1s      = $d['btn1_style']?? 'gold';
    $b2t      = $d['btn2_text'] ?? '';
    $b2u      = $d['btn2_url']  ?? '';
    $b2s      = $d['btn2_style']?? 'ghost';
    ?>
    <section class="fw-pb-hero fw-section-border">
        <div class="fw-pb-hero-bg"><div class="fw-pb-hero-grid"></div><div class="fw-pb-hero-glow"></div></div>
        <div class="fw-pb-hero-inner">
            <?php if ($kicker) : ?>
            <div class="fw-kicker"><?php echo esc_html($kicker); ?></div>
            <?php endif; ?>
            <?php if ($headline) : ?>
            <h1 class="fw-pb-h1"><?php echo esc_html($headline); ?></h1>
            <?php endif; ?>
            <?php if ($subtext) : ?>
            <p class="fw-pb-lead"><?php echo esc_html($subtext); ?></p>
            <?php endif; ?>
            <?php if ($b1t || $b2t) : ?>
            <div class="fw-pb-hero-btns">
                <?php echo fw_btn($b1t, $b1u, $b1s); ?>
                <?php echo fw_btn($b2t, $b2u, $b2s); ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: STATS ROW
   ════════════════════════════════════════════════════════════════════ */
function fw_render_stats_row( array $d ): void {
    $stats = [
        [$d['stat1_num'] ?? '', $d['stat1_lbl'] ?? ''],
        [$d['stat2_num'] ?? '', $d['stat2_lbl'] ?? ''],
        [$d['stat3_num'] ?? '', $d['stat3_lbl'] ?? ''],
        [$d['stat4_num'] ?? '', $d['stat4_lbl'] ?? ''],
    ];
    $stats = array_filter($stats, fn($s) => $s[0] || $s[1]);
    if (!$stats) return;
    ?>
    <section class="fw-pb-stats-row fw-section-border fw-bg-2">
        <div class="fw-pb-stats-inner">
            <?php foreach ($stats as [$n, $l]) : ?>
            <div class="fw-pb-stat">
                <span class="fw-stat-n"><?php echo esc_html($n); ?></span>
                <span class="fw-stat-l"><?php echo esc_html($l); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: TEXT BLOCK
   ════════════════════════════════════════════════════════════════════ */
function fw_render_text_block( array $d ): void {
    $heading = $d['heading'] ?? '';
    $body    = $d['body']    ?? '';
    if (!$heading && !$body) return;
    ?>
    <section class="fw-pb-section fw-section-border" id="guidelines">
        <div class="fw-pb-wrap">
            <?php if ($heading) : ?>
            <h2 class="fw-sh" style="margin-bottom:20px"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($body) : ?>
            <div class="fw-content fw-pb-text-body">
                <?php echo wp_kses_post(nl2br($body)); ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: TWO COLUMNS
   ════════════════════════════════════════════════════════════════════ */
function fw_render_two_col( array $d ): void {
    $kicker      = $d['kicker']      ?? '';
    $heading     = $d['heading']     ?? '';
    $left_body   = $d['left_body']   ?? '';
    $btn_text    = $d['btn_text']    ?? '';
    $btn_url     = $d['btn_url']     ?? '';
    $right_title = $d['right_title'] ?? '';
    $right_items = $d['right_items'] ?? '';
    ?>
    <section class="fw-pb-section fw-section-border">
        <div class="fw-pb-wrap">
            <div class="fw-pb-two-col">
                <div class="fw-pb-two-left" data-reveal>
                    <?php if ($kicker) echo fw_rule($kicker); ?>
                    <?php if ($heading) : ?><h2 class="fw-sh"><?php echo esc_html($heading); ?></h2><?php endif; ?>
                    <?php if ($left_body) : ?>
                    <p style="font:400 .92rem/1.82 var(--ff-b);color:var(--text);margin:14px 0 20px"><?php echo esc_html($left_body); ?></p>
                    <?php endif; ?>
                    <?php echo fw_btn($btn_text, $btn_url, 'gold'); ?>
                </div>
                <div class="fw-pb-two-right" data-reveal>
                    <?php if ($right_title || $right_items) : ?>
                    <div class="fw-pb-panel">
                        <?php if ($right_title) : ?>
                        <div class="fw-pb-panel-head"><?php echo esc_html($right_title); ?></div>
                        <?php endif; ?>
                        <?php if ($right_items) : ?>
                        <div class="fw-pb-panel-body">
                            <?php foreach ( array_filter(explode("\n", $right_items)) as $item ) : ?>
                            <div class="fw-pb-panel-item"><?php echo esc_html(trim($item)); ?></div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: 3-COLUMN CARDS
   ════════════════════════════════════════════════════════════════════ */
function fw_render_cards_3( array $d ): void {
    $cards = [
        [$d['c1_icon']??'', $d['c1_title']??'', $d['c1_desc']??''],
        [$d['c2_icon']??'', $d['c2_title']??'', $d['c2_desc']??''],
        [$d['c3_icon']??'', $d['c3_title']??'', $d['c3_desc']??''],
    ];
    fw_render_cards_grid($d, $cards, 3);
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: 4-COLUMN CARDS
   ════════════════════════════════════════════════════════════════════ */
function fw_render_cards_4( array $d ): void {
    $cards = [
        [$d['c1_icon']??'', $d['c1_title']??'', $d['c1_desc']??''],
        [$d['c2_icon']??'', $d['c2_title']??'', $d['c2_desc']??''],
        [$d['c3_icon']??'', $d['c3_title']??'', $d['c3_desc']??''],
        [$d['c4_icon']??'', $d['c4_title']??'', $d['c4_desc']??''],
    ];
    fw_render_cards_grid($d, $cards, 4);
}

function fw_render_cards_grid( array $d, array $cards, int $cols ): void {
    $cards = array_filter($cards, fn($c) => $c[1] || $c[2]);
    if (!$cards) return;
    ?>
    <section class="fw-pb-section fw-section-border fw-bg-2">
        <div class="fw-pb-wrap">
            <?php if (!empty($d['kicker'])) echo fw_rule($d['kicker']); ?>
            <?php if (!empty($d['heading'])) : ?><h2 class="fw-sh" style="margin-bottom:6px"><?php echo esc_html($d['heading']); ?></h2><?php endif; ?>
            <?php if (!empty($d['subtext'])) : ?><p class="fw-pb-lead-sm"><?php echo esc_html($d['subtext']); ?></p><?php endif; ?>
            <div class="fw-pb-cards-<?php echo $cols; ?>" data-reveal>
                <?php foreach ($cards as [$ic, $title, $desc]) : ?>
                <div class="fw-pb-card">
                    <?php if ($ic) : ?><div class="fw-pb-card-icon"><?php echo esc_html($ic); ?></div><?php endif; ?>
                    <?php if ($title) : ?><div class="fw-pb-card-title"><?php echo esc_html($title); ?></div><?php endif; ?>
                    <?php if ($desc) : ?><div class="fw-pb-card-desc"><?php echo esc_html($desc); ?></div><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: CONTACT FORM
   ════════════════════════════════════════════════════════════════════ */
function fw_render_contact_form( array $d ): void {
    $kicker   = $d['kicker']       ?? '';
    $heading  = $d['heading']      ?? '';
    $subtext  = $d['subtext']      ?? '';
    $emails   = array_filter([
        '✉️ General'     => $d['email_gen']  ?? '',
        '📰 Editorial'   => $d['email_edit'] ?? '',
        '📢 Press / PR'  => $d['email_pr']   ?? '',
        '📣 Advertising' => $d['email_ads']  ?? '',
    ]);
    $resp     = $d['response_time'] ?? '';
    ?>
    <section class="fw-pb-section fw-section-border" id="pitch-form">
        <div class="fw-pb-wrap">
            <div class="fw-pb-contact-grid">

                <!-- Left: contact details -->
                <div data-reveal>
                    <?php if ($kicker) echo fw_rule($kicker); ?>
                    <?php if ($heading) : ?><h2 class="fw-sh"><?php echo esc_html($heading); ?></h2><?php endif; ?>
                    <?php if ($subtext) : ?><p class="fw-pb-lead-sm"><?php echo esc_html($subtext); ?></p><?php endif; ?>

                    <?php if ($emails) : ?>
                    <div class="fw-pb-email-list">
                        <?php foreach ($emails as $label => $email) : ?>
                        <div class="fw-pb-email-item">
                            <span class="fw-pb-email-label"><?php echo esc_html($label); ?></span>
                            <a href="mailto:<?php echo esc_attr($email); ?>" class="fw-pb-email-val"><?php echo esc_html($email); ?></a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($resp) : ?>
                    <p class="fw-pb-resp-note">⏱ <?php echo esc_html($resp); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Right: form -->
                <div data-reveal>
                    <form class="fw-pb-form" id="fw-contact-form" novalidate>
                        <?php wp_nonce_field('fw_contact', 'fw_contact_nonce'); ?>
                        <input type="text" name="fw_hp_website" class="fw-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <div class="fw-pb-form-row">
                            <input type="text"  name="your_name"  placeholder="Your Name *"  required>
                            <input type="email" name="your_email" placeholder="Your Email *" required>
                        </div>
                        <div class="fw-pb-form-row">
                            <input type="text" name="your_org"     placeholder="Organisation / Company">
                            <select name="inquiry_type">
                                <option value="">Inquiry Type</option>
                                <option>Story Tip</option>
                                <option>Press / PR</option>
                                <option>Advertising</option>
                                <option>Write For Us</option>
                                <option>Correction</option>
                                <option>General Question</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="fw-pb-form-row fw-pb-form-full">
                            <input type="text" name="your_subject" placeholder="Subject *" required>
                        </div>
                        <div class="fw-pb-form-row fw-pb-form-full">
                            <textarea name="your_message" rows="5" placeholder="Your message… *" required></textarea>
                        </div>
                        <div class="fw-pb-form-row fw-pb-form-full" style="justify-content:flex-start">
                            <button type="submit" class="fw-pb-btn-gold">Send Message →</button>
                        </div>
                        <div id="fw-contact-result" style="display:none;margin-top:12px;padding:10px 14px;border-radius:4px;font-size:.85rem"></div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <?php
    fw_contact_form_js();
}

function fw_contact_form_js(): void { ?>
    <script>
    (function(){
        var form = document.getElementById('fw-contact-form');
        if (!form) return;
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var result = document.getElementById('fw-contact-result');
            var btn    = form.querySelector('button[type=submit]');
            btn.disabled = true; btn.textContent = 'Sending…';
            var data = new FormData(form);
            data.append('action', 'fw_contact_submit');
            fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', { method:'POST', body:data })
                .then(function(r){ return r.json(); })
                .then(function(r){
                    result.style.display = '';
                    result.style.background = r.success ? 'rgba(40,199,138,.12)' : 'rgba(224,78,78,.12)';
                    result.style.border     = r.success ? '1px solid rgba(40,199,138,.25)' : '1px solid rgba(224,78,78,.25)';
                    result.style.color      = r.success ? '#28c78a' : '#e04e4e';
                    result.textContent      = r.data;
                    if (r.success) form.reset();
                })
                .catch(function(){ result.style.display=''; result.textContent='Error sending. Please try again later.'; })
                .finally(function(){ btn.disabled=false; btn.textContent='Send Message →'; });
        });
    })();
    </script>
    <?php
}

// AJAX handler for contact form
function fw_handle_contact_ajax(): void {
    if ( ! fintechpro_check_public_nonce('fw_contact', 'fw_contact_nonce') ) {
        wp_send_json_error('Your session expired. Please refresh the page and try again.');
    }
    // Honeypot: bots fill every field; pretend success and send nothing.
    if ( ! empty($_POST['fw_hp_website']) ) {
        wp_send_json_success('Message sent! We\'ll get back to you as soon as we can.');
    }
    if ( fintechpro_rate_limited('contact', 5, HOUR_IN_SECONDS) ) {
        wp_send_json_error('Too many messages from your connection. Please try again later.');
    }
    $name    = sanitize_text_field(wp_unslash($_POST['your_name']    ?? ''));
    $email   = sanitize_email(wp_unslash($_POST['your_email']        ?? ''));
    $org     = sanitize_text_field(wp_unslash($_POST['your_org']     ?? ''));
    $type    = sanitize_text_field(wp_unslash($_POST['inquiry_type'] ?? ''));
    $subject = sanitize_text_field(wp_unslash($_POST['your_subject'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['your_message'] ?? ''));

    if ( ! $name || ! $email || ! $subject || ! $message ) {
        wp_send_json_error('Please fill in all required fields.');
    }
    if ( ! is_email($email) ) {
        wp_send_json_error('Please enter a valid email address.');
    }

    $to      = get_option('admin_email');
    $subject = '[Fintech Wizard Contact] ' . ($type ? "[$type] " : '') . $subject;
    $body    = "Name: $name\nEmail: $email\nOrganisation: $org\nType: $type\n\nMessage:\n$message";
    $headers = [ 'Content-Type: text/plain; charset=UTF-8', "Reply-To: $name <$email>" ];

    $sent = wp_mail( $to, $subject, $body, $headers );
    if ( $sent ) {
        wp_send_json_success('Message sent! We\'ll get back to you as soon as we can.');
    } else {
        wp_send_json_error('Message could not be sent. Please try again later.');
    }
}
add_action( 'wp_ajax_fw_contact_submit',        'fw_handle_contact_ajax' );
add_action( 'wp_ajax_nopriv_fw_contact_submit', 'fw_handle_contact_ajax' );

/* ════════════════════════════════════════════════════════════════════
   SECTION: FAQ
   ════════════════════════════════════════════════════════════════════ */
function fw_render_faq( array $d ): void {
    $heading = $d['heading'] ?? '';
    $pairs   = [];
    for ($i = 1; $i <= 6; $i++) {
        $q = $d["q$i"] ?? ''; $a = $d["a$i"] ?? '';
        if ($q && $a) $pairs[] = [$q, $a];
    }
    if (!$pairs) return;
    ?>
    <section class="fw-pb-section fw-section-border fw-bg-2">
        <div class="fw-pb-wrap">
            <?php if ($heading) echo fw_rule($heading); ?>
            <div class="fw-faq-grid">
                <?php foreach ($pairs as [$q, $a]) : ?>
                <div class="fw-faq-item">
                    <div class="fw-faq-q"><span class="fw-faq-qtxt"><?php echo esc_html($q); ?></span><span class="fw-faq-icon">+</span></div>
                    <div class="fw-faq-a"><?php echo esc_html($a); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: CTA BANNER
   ════════════════════════════════════════════════════════════════════ */
function fw_render_cta_banner( array $d ): void {
    $badge   = $d['badge']     ?? '';
    $heading = $d['heading']   ?? '';
    $subtext = $d['subtext']   ?? '';
    $b1t     = $d['btn1_text'] ?? '';  $b1u = $d['btn1_url'] ?? '';
    $b2t     = $d['btn2_text'] ?? '';  $b2u = $d['btn2_url'] ?? '';
    $b3t     = $d['btn3_text'] ?? '';  $b3u = $d['btn3_url'] ?? '';
    ?>
    <section class="fw-nl-section">
        <div class="fw-nl-wrap" style="text-align:center">
            <?php if ($badge) : ?><span class="fw-nl-badge"><?php echo esc_html($badge); ?></span><?php endif; ?>
            <?php if ($heading) :
                $tag = empty($GLOBALS['fw_pb_need_h1']) ? 'h2' : 'h1';
                $GLOBALS['fw_pb_need_h1'] = false; ?>
                <<?php echo $tag; ?> class="fw-nl-hl"><?php echo esc_html($heading); ?></<?php echo $tag; ?>>
            <?php endif; ?>
            <?php if ($subtext) : ?><p class="fw-nl-sub"><?php echo esc_html($subtext); ?></p><?php endif; ?>
            <?php if ($b1t || $b2t || $b3t) : ?>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:24px">
                <?php echo fw_btn($b1t, $b1u, 'gold'); ?>
                <?php echo fw_btn($b2t, $b2u, 'ghost'); ?>
                <?php echo fw_btn($b3t, $b3u, 'ghost'); ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: PACKAGES (pricing tiers)
   ════════════════════════════════════════════════════════════════════ */
function fw_render_packages( array $d ): void {
    $kicker  = $d['kicker']      ?? '';
    $heading = $d['heading']     ?? '';
    $subtext = $d['subtext']     ?? '';
    $pkgs    = [
        ['name'=>$d['p1_name']??'','price'=>$d['p1_price']??'','tag'=>$d['p1_tag']??'','desc'=>$d['p1_desc']??'','cta'=>$d['p1_cta']??'Get Started →'],
        ['name'=>$d['p2_name']??'','price'=>$d['p2_price']??'','tag'=>$d['p2_tag']??'','desc'=>$d['p2_desc']??'','cta'=>$d['p2_cta']??'Get Started →'],
        ['name'=>$d['p3_name']??'','price'=>$d['p3_price']??'','tag'=>$d['p3_tag']??'','desc'=>$d['p3_desc']??'','cta'=>$d['p3_cta']??'Get Started →'],
    ];
    $contact_url = $d['contact_url'] ?? '/contact';
    ?>
    <section class="fw-pb-section fw-section-border fw-bg-2">
        <div class="fw-pb-wrap">
            <?php if ($kicker) echo fw_rule($kicker); ?>
            <?php if ($heading) : ?><h2 class="fw-sh" style="margin-bottom:6px"><?php echo esc_html($heading); ?></h2><?php endif; ?>
            <?php if ($subtext) : ?><p class="fw-pb-lead-sm"><?php echo esc_html($subtext); ?></p><?php endif; ?>
            <div class="fw-pb-pkgs" data-reveal>
                <?php foreach ($pkgs as $p) :
                    if (!$p['name'] && !$p['price']) continue;
                    $featured = !empty($p['tag']);
                ?>
                <div class="fw-pb-pkg<?php echo $featured ? ' fw-pb-pkg--featured' : ''; ?>">
                    <?php if ($p['tag']) : ?><div class="fw-pb-pkg-tag"><?php echo esc_html($p['tag']); ?></div><?php endif; ?>
                    <div class="fw-pb-pkg-name"><?php echo esc_html($p['name']); ?></div>
                    <div class="fw-pb-pkg-price"><?php echo esc_html($p['price']); ?></div>
                    <?php if ($p['desc']) : ?>
                    <ul class="fw-pb-pkg-list">
                        <?php foreach (array_filter(explode("\n", $p['desc'])) as $bullet) : ?>
                        <li><?php echo esc_html(trim($bullet)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                    <a href="<?php echo fw_url($contact_url); ?>" class="<?php echo $featured ? 'fw-pb-btn-gold' : 'fw-pb-btn-ghost'; ?>" style="width:100%;justify-content:center;margin-top:auto">
                        <?php echo esc_html($p['cta']); ?>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: TEAM GRID (up to 6 members with tags)
   ════════════════════════════════════════════════════════════════════ */
function fw_render_team_grid( array $d ): void {
    $kicker  = $d['kicker']  ?? '';
    $heading = $d['heading'] ?? '';
    $subtext = $d['subtext'] ?? '';
    $members = [];
    for ( $i = 1; $i <= 6; $i++ ) {
        $n = $d["m{$i}_name"] ?? '';
        if ( ! $n ) continue;
        $members[] = [
            'init'  => $d["m{$i}_init"]  ?? '',
            'color' => $d["m{$i}_color"] ?? 'linear-gradient(135deg,#c9a84c,#8a6020)',
            'name'  => $n,
            'role'  => $d["m{$i}_role"]  ?? '',
            'cred'  => $d["m{$i}_cred"]  ?? '',
            'bio'   => $d["m{$i}_bio"]   ?? '',
            'tags'  => array_filter( array_map( 'trim', explode( ',', $d["m{$i}_tags"] ?? '' ) ) ),
        ];
    }
    if ( ! $members ) return;
    ?>
    <section class="fw-pb-section fw-section-border" id="team">
        <div class="fw-pb-wrap">
            <?php if ($kicker) echo fw_rule($kicker); ?>
            <?php if ($heading) : ?><h2 class="fw-sh" style="margin-bottom:6px"><?php echo esc_html($heading); ?></h2><?php endif; ?>
            <?php if ($subtext) : ?><p class="fw-pb-lead-sm"><?php echo esc_html($subtext); ?></p><?php endif; ?>
            <div class="fw-pb-team-6">
                <?php foreach ( $members as $m ) : ?>
                <div class="fw-pb-tc" data-reveal>
                    <div class="fw-pb-tc-top">
                        <div class="fw-pb-tc-av" style="background:<?php echo esc_attr($m['color']); ?>"><?php echo esc_html($m['init']); ?></div>
                        <div class="fw-pb-tc-info">
                            <div class="fw-pb-tc-name"><?php echo esc_html($m['name']); ?></div>
                            <div class="fw-pb-tc-role"><?php echo esc_html($m['role']); ?></div>
                            <div class="fw-pb-tc-cred"><?php echo esc_html($m['cred']); ?></div>
                        </div>
                    </div>
                    <?php if ( $m['bio'] || $m['tags'] ) : ?>
                    <div class="fw-pb-tc-body">
                        <?php if ($m['bio']) : ?>
                        <p class="fw-pb-tc-bio"><?php echo esc_html($m['bio']); ?></p>
                        <?php endif; ?>
                        <?php if ( $m['tags'] ) : ?>
                        <div class="fw-pb-tc-tags">
                            <?php foreach ( $m['tags'] as $tag ) : ?>
                            <span class="fw-pb-tc-tag"><?php echo esc_html($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: TIMELINE
   ════════════════════════════════════════════════════════════════════ */
function fw_render_timeline( array $d ): void {
    $kicker  = $d['kicker']  ?? '';
    $heading = $d['heading'] ?? '';
    $subtext = $d['subtext'] ?? '';
    $events  = [];
    for ( $i = 1; $i <= 6; $i++ ) {
        $y = $d["y$i"] ?? ''; $t = $d["t$i"] ?? ''; $desc = $d["d$i"] ?? '';
        if ( $y || $t ) $events[] = [ $y, $t, $desc ];
    }
    if ( ! $events ) return;
    ?>
    <section class="fw-pb-section fw-section-border fw-bg-2">
        <div class="fw-pb-wrap">
            <div class="fw-pb-tl-grid">
                <!-- Left: heading -->
                <div class="fw-pb-tl-left" data-reveal>
                    <?php if ($kicker) echo fw_rule($kicker); ?>
                    <?php if ($heading) : ?><h2 class="fw-sh"><?php echo esc_html($heading); ?></h2><?php endif; ?>
                    <?php if ($subtext) : ?><p class="fw-pb-lead-sm"><?php echo esc_html($subtext); ?></p><?php endif; ?>
                </div>
                <!-- Right: timeline -->
                <div class="fw-pb-tl-right" data-reveal>
                    <?php foreach ( $events as [ $year, $title, $desc ] ) : ?>
                    <div class="fw-pb-tl-item">
                        <div class="fw-pb-tl-dot"></div>
                        <div class="fw-pb-tl-content">
                            <span class="fw-pb-tl-year"><?php echo esc_html($year); ?></span>
                            <div class="fw-pb-tl-title"><?php echo esc_html($title); ?></div>
                            <?php if ($desc) : ?><div class="fw-pb-tl-desc"><?php echo esc_html($desc); ?></div><?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: STANDARDS GRID
   ════════════════════════════════════════════════════════════════════ */
function fw_render_standards_grid( array $d ): void {
    $kicker  = $d['kicker']  ?? '';
    $heading = $d['heading'] ?? '';
    $subtext = $d['subtext'] ?? '';
    $items = [];
    for ( $i = 1; $i <= 6; $i++ ) {
        $ic = $d["s{$i}_icon"] ?? ''; $t = $d["s{$i}_title"] ?? ''; $desc = $d["s{$i}_desc"] ?? '';
        if ( $t ) $items[] = [ sprintf('%02d', $i), $ic, $t, $desc ];
    }
    if ( ! $items ) return;
    ?>
    <section class="fw-pb-section fw-section-border fw-bg-2" id="standards">
        <div class="fw-pb-wrap">
            <div style="text-align:center;margin-bottom:32px">
                <?php if ($kicker) : ?>
                <div class="fw-rule" style="justify-content:center;margin-bottom:12px">
                    <div class="fw-rule-l"></div>
                    <span class="fw-rule-t"><?php echo esc_html($kicker); ?></span>
                    <div class="fw-rule-l"></div>
                </div>
                <?php endif; ?>
                <?php if ($heading) : ?><h2 class="fw-sh"><?php echo esc_html($heading); ?></h2><?php endif; ?>
                <?php if ($subtext) : ?><p class="fw-pb-lead-sm" style="text-align:center;margin:8px auto 0"><?php echo esc_html($subtext); ?></p><?php endif; ?>
            </div>
            <div class="fw-pb-std-grid" data-reveal>
                <?php foreach ( $items as [ $num, $ic, $title, $desc ] ) : ?>
                <div class="fw-pb-std">
                    <div class="fw-pb-std-num"><?php echo esc_html($num); ?></div>
                    <?php if ($ic) : ?><div class="fw-pb-std-icon"><?php echo esc_html($ic); ?></div><?php endif; ?>
                    <div class="fw-pb-std-title"><?php echo esc_html($title); ?></div>
                    <?php if ($desc) : ?><div class="fw-pb-std-desc"><?php echo esc_html($desc); ?></div><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/* ════════════════════════════════════════════════════════════════════
   SECTION: VALUES GRID
   ════════════════════════════════════════════════════════════════════ */
function fw_render_values_grid( array $d ): void {
    $kicker  = $d['kicker']  ?? '';
    $heading = $d['heading'] ?? '';
    $values  = [];
    for ( $i = 1; $i <= 4; $i++ ) {
        $t = $d["v{$i}_title"] ?? ''; $desc = $d["v{$i}_desc"] ?? ''; $ic = $d["v{$i}_icon"] ?? '';
        if ($t) $values[] = [ $ic, $t, $desc ];
    }
    if ( ! $values ) return;
    ?>
    <section class="fw-pb-section fw-section-border">
        <div class="fw-pb-wrap">
            <?php if ($kicker) echo fw_rule($kicker); ?>
            <?php if ($heading) : ?><h2 class="fw-sh" style="margin-bottom:24px"><?php echo esc_html($heading); ?></h2><?php endif; ?>
            <div class="fw-pb-vals" data-reveal>
                <?php foreach ( $values as [ $ic, $title, $desc ] ) : ?>
                <div class="fw-pb-val">
                    <?php if ($ic) : ?><div class="fw-pb-val-icon"><?php echo esc_html($ic); ?></div><?php endif; ?>
                    <div class="fw-pb-val-title"><?php echo esc_html($title); ?></div>
                    <?php if ($desc) : ?><div class="fw-pb-val-desc"><?php echo esc_html($desc); ?></div><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}


/* ════════════════════════════════════════════════════════════════════
   SECTION: NEWSLETTER
   ════════════════════════════════════════════════════════════════════ */
function fw_render_newsletter_section( array $d ): void {
    $badge   = $d['badge']   ?? '📬 Fintech Wizard Newsletter';
    $heading = $d['heading'] ?? 'Stay Ahead of Every Fintech Development';
    $subtext = $d['subtext'] ?? '';
    ?>
    <section class="fw-nl-section">
        <div class="fw-nl-wrap">
            <?php if ($badge) : ?><span class="fw-nl-badge"><?php echo esc_html($badge); ?></span><?php endif; ?>
            <?php if ($heading) :
                $tag = empty($GLOBALS['fw_pb_need_h1']) ? 'h2' : 'h1';
                $GLOBALS['fw_pb_need_h1'] = false; ?>
                <<?php echo $tag; ?> class="fw-nl-hl"><?php echo esc_html($heading); ?></<?php echo $tag; ?>>
            <?php endif; ?>
            <?php if ($subtext) : ?><p class="fw-nl-sub"><?php echo esc_html($subtext); ?></p><?php endif; ?>
            <?php fintechpro_newsletter_form_lg(); ?>
            <?php fintechpro_newsletter_proof(); ?>
        </div>
    </section>
    <?php
}
