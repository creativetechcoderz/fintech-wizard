<?php
/**
 * FintechPro Template Tags
 * Reusable HTML rendering functions used across all templates.
 */

defined('ABSPATH') || exit;

/* ── TICKER ── */
function fintechpro_ticker(): void {
    $items = [
        ['sym' => 'BTC',      'val' => '$97,240',  'chg' => '▲ 3.2%',   'dir' => 'up'],
        ['sym' => 'ETH',      'val' => '$3,418',   'chg' => '▲ 2.1%',   'dir' => 'up'],
        ['sym' => 'S&P 500',  'val' => '5,308',    'chg' => '▼ 0.2%',   'dir' => 'dn'],
        ['sym' => 'NASDAQ',   'val' => '18,942',   'chg' => '▲ 0.6%',   'dir' => 'up'],
        ['sym' => 'XRP',      'val' => '$0.628',   'chg' => '▲ 1.4%',   'dir' => 'up'],
        ['sym' => 'PYPL',     'val' => '$71.32',   'chg' => '▲ 1.9%',   'dir' => 'up'],
        ['sym' => 'SQ',       'val' => '$71.18',   'chg' => '▼ 0.5%',   'dir' => 'dn'],
        ['sym' => 'COIN',     'val' => '$218.40',  'chg' => '▲ 4.6%',   'dir' => 'up'],
        ['sym' => 'SOL',      'val' => '$192.80',  'chg' => '▲ 2.8%',   'dir' => 'up'],
        ['sym' => '10Y UST',  'val' => '4.31%',    'chg' => '▼ 0.04',   'dir' => 'dn'],
    ];
    ?>
    <div class="fw-ticker">
        <div class="fw-ticker-live">
            <div class="fw-ticker-dot"></div>
            <span class="fw-ticker-lbl">LIVE</span>
        </div>
        <div class="fw-ticker-track">
            <?php foreach ([$items, $items] as $set): // duplicate for infinite loop ?>
                <?php foreach ($set as $i): ?>
                    <div class="fw-ticker-item">
                        <span class="fw-t-sym"><?php echo esc_html($i['sym']); ?></span>
                        <span class="fw-t-val"><?php echo esc_html($i['val']); ?></span>
                        <span class="fw-<?php echo esc_attr($i['dir']); ?>"><?php echo esc_html($i['chg']); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

/* ── SITE HEADER ── */
function fintechpro_header(): void {
    $home = esc_url(home_url('/'));
    ?>
    <header class="fw-header" id="fw-header">
        <div class="fw-header-inner">
            <!-- Logo -->
            <a href="<?php echo $home; ?>" class="fw-logo">
                <div class="fw-logo-mark">FW</div>
                <span class="fw-logo-name">Fintech<em>Wizard</em></span>
            </a>

            <!-- Desktop Nav -->
            <nav class="fw-nav" role="navigation" aria-label="Primary">
                <a href="<?php echo $home; ?>" class="fw-nav-a">Home</a>

                <div class="fw-nav-item">
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="fw-nav-a">
                        Intelligence <span class="fw-caret">▾</span>
                    </a>
                    <div class="fw-dropdown">
                        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="fw-dd-a"><span class="fw-dd-icon">📰</span> All Articles</a>
                        <div class="fw-dd-sep"></div>
                        <?php
                        $cats = [
                            'cryptocurrency-blockchain' => '₿ Crypto &amp; Blockchain',
                            'digital-payments'          => '💳 Digital Payments',
                            'banking-neobanks'          => '🏦 Banking &amp; Neobanks',
                            'investment-wealthtech'     => '📈 WealthTech',
                            'insurtech'                 => '🛡️ Insurtech',
                            'regtech-compliance'        => '⚖️ RegTech &amp; Compliance',
                            'ai-in-finance'             => '🤖 AI in Finance',
                        ];
                        foreach ($cats as $slug => $label) {
                            $cat = get_category_by_slug($slug);
                            if ($cat) {
                                printf(
                                    '<a href="%s" class="fw-dd-a"><span class="fw-dd-icon">%s</span> %s</a>',
                                    esc_url(get_category_link($cat->term_id)),
                                    esc_html(fintechpro_cat_icon($slug)),
                                    wp_kses_post($label)
                                );
                            }
                        }
                        ?>
                    </div>
                </div>

                <a href="<?php echo esc_url(home_url('/categories')); ?>" class="fw-nav-a">Topics</a>

                <div class="fw-nav-item">
                    <a href="<?php echo esc_url(home_url('/about')); ?>" class="fw-nav-a">
                        Company <span class="fw-caret">▾</span>
                    </a>
                    <div class="fw-dropdown">
                        <a href="<?php echo esc_url(home_url('/about')); ?>"       class="fw-dd-a"><span class="fw-dd-icon">👥</span> About Us</a>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>"     class="fw-dd-a"><span class="fw-dd-icon">✉️</span> Contact</a>
                        <a href="<?php echo esc_url(home_url('/advertise')); ?>"   class="fw-dd-a"><span class="fw-dd-icon">📣</span> Advertise</a>
                        <a href="<?php echo esc_url(home_url('/write-for-us')); ?>" class="fw-dd-a"><span class="fw-dd-icon">✍️</span> Write For Us</a>
                    </div>
                </div>
            </nav>

            <!-- Actions -->
            <div class="fw-hdr-actions">
                <button class="fw-hdr-icon-btn" id="fw-search-btn" aria-label="Search">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                </button>
                <a href="<?php echo esc_url(home_url('/newsletter')); ?>" class="fw-hdr-sub">Subscribe Free</a>
                <button class="fw-mob-btn" id="fw-mob-btn" aria-label="Toggle menu" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <nav class="fw-mobile-menu" id="fw-mobile-menu" aria-label="Mobile navigation">
        <a href="<?php echo $home; ?>">🏠 Home</a>
        <span class="fw-mob-section-label">Intelligence</span>
        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">📰 All Articles</a>
        <?php
        foreach ($cats as $slug => $label) {
            $cat = get_category_by_slug($slug);
            if ($cat) printf(
                '<a href="%s">%s %s</a>',
                esc_url(get_category_link($cat->term_id)),
                esc_html(fintechpro_cat_icon($slug)),
                wp_kses_post($label)
            );
        }
        ?>
        <span class="fw-mob-section-label">Company</span>
        <a href="<?php echo esc_url(home_url('/about')); ?>">👥 About Us</a>
        <a href="<?php echo esc_url(home_url('/contact')); ?>">✉️ Contact</a>
        <a href="<?php echo esc_url(home_url('/advertise')); ?>">📣 Advertise</a>
        <a href="<?php echo esc_url(home_url('/newsletter')); ?>">📬 Newsletter</a>
    </nav>
    <?php
}

/* ── BREAKING BAR (pulls latest 3 posts) ── */
function fintechpro_breaking_bar(): void {
    $posts = get_posts(['posts_per_page' => 3, 'orderby' => 'date', 'order' => 'DESC']);
    if (empty($posts)) return;
    ?>
    <div class="fw-breaking">
        <div class="fw-breaking-inner">
            <div class="fw-breaking-tag"><span>Latest</span></div>
            <div class="fw-breaking-items">
                <?php foreach ($posts as $p) :
                    $cats = get_the_category($p->ID);
                    $cat_name = $cats ? strtoupper($cats[0]->name) : 'NEWS';
                ?>
                <a href="<?php echo esc_url(get_permalink($p->ID)); ?>" class="fw-bi">
                    <span class="fw-bi-cat"><?php echo esc_html($cat_name); ?></span>
                    <?php echo esc_html(get_the_title($p->ID)); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php
}

/* ── TOPICS STRIP ── */
function fintechpro_topics_strip(): void {
    $current_cat = is_category() ? get_queried_object() : null;
    $cats = [
        ''                           => '📰 All Topics',
        'cryptocurrency-blockchain'  => '₿ Crypto',
        'digital-payments'           => '💳 Payments',
        'banking-neobanks'           => '🏦 Banking',
        'investment-wealthtech'      => '📈 WealthTech',
        'insurtech'                  => '🛡️ Insurtech',
        'regtech-compliance'         => '⚖️ RegTech',
        'ai-in-finance'              => '🤖 AI in Finance',
    ];
    ?>
    <div class="fw-topics">
        <div class="fw-topics-inner">
            <?php foreach ($cats as $slug => $label) :
                if ($slug === '') {
                    $url    = get_permalink(get_option('page_for_posts'));
                    $active = (is_home() || is_front_page()) && !is_category();
                } else {
                    $cat    = get_category_by_slug($slug);
                    $url    = $cat ? get_category_link($cat->term_id) : '#';
                    $active = $current_cat && $current_cat->slug === $slug;
                }
            ?>
            <a href="<?php echo esc_url($url); ?>" class="fw-topic<?php echo $active ? ' active' : ''; ?>">
                <?php echo wp_kses_post($label); ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

/* ── MARKET PULSE SIDEBAR WIDGET ── */
function fintechpro_market_widget(): void {
    $data = [
        ['BTC',    'Bitcoin',   '$97,240', '▲ +3.2%', 'up'],
        ['ETH',    'Ethereum',  '$3,418',  '▲ +2.1%', 'up'],
        ['PYPL',   'PayPal',    '$71.32',  '▲ +1.9%', 'up'],
        ['COIN',   'Coinbase',  '$218.40', '▲ +4.6%', 'up'],
        ['SQ',     'Block Inc.',  '$71.18','▼ −0.5%', 'dn'],
    ];
    ?>
    <div class="fw-widget" data-reveal>
        <div class="fw-wh">
            <span class="fw-wh-title">Market Pulse</span>
            <span class="fw-wh-link">Live prices</span>
        </div>
        <?php foreach ($data as [$sym, $name, $price, $chg, $dir]) : ?>
        <div class="fw-mkt-row">
            <div>
                <div class="fw-mkt-sym"><?php echo esc_html($sym); ?></div>
                <div class="fw-mkt-name"><?php echo esc_html($name); ?></div>
            </div>
            <div>
                <div class="fw-mkt-price"><?php echo esc_html($price); ?></div>
                <div class="fw-mkt-chg <?php echo esc_attr($dir); ?>"><?php echo esc_html($chg); ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/* ── TRENDING SIDEBAR WIDGET ── */
function fintechpro_trending_widget(): void {
    $posts = get_posts(['posts_per_page' => 5, 'orderby' => 'comment_count', 'order' => 'DESC']);
    if (empty($posts)) return;
    ?>
    <div class="fw-widget" data-reveal>
        <div class="fw-wh">
            <span class="fw-wh-title">Trending Now</span>
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="fw-wh-link">All articles</a>
        </div>
        <?php foreach ($posts as $i => $p) : ?>
        <a href="<?php echo esc_url(get_permalink($p->ID)); ?>" style="display:block;text-decoration:none">
            <div class="fw-w-post">
                <span class="fw-w-num">0<?php echo $i + 1; ?></span>
                <div>
                    <div class="fw-w-post-title"><?php echo esc_html(get_the_title($p->ID)); ?></div>
                    <div class="fw-w-post-meta">
                        <?php echo get_the_date('M j', $p->ID); ?> · <?php echo fintechpro_read_time($p->ID); ?> min
                    </div>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php
}

/* ── NEWSLETTER SIDEBAR WIDGET ── */
function fintechpro_newsletter_widget(): void {
    ?>
    <div class="fw-nl-widget" data-reveal>
        <div class="fw-nl-kicker">📬 Weekly Digest</div>
        <div class="fw-nl-title">Stay Ahead of Fintech</div>
        <div class="fw-nl-desc">Join 25,000+ professionals. Expert fintech intelligence, free every Monday.</div>
        <form class="fw-nl-form" data-fw-newsletter>
            <?php wp_nonce_field('fw_newsletter', 'fw_nl_nonce'); ?>
            <input type="email" class="fw-nl-input" placeholder="your@email.com" required aria-label="Email address">
            <button type="submit" class="fw-nl-btn">Subscribe Free →</button>
        </form>
        <div class="fw-nl-note">🔒 No spam · Unsubscribe anytime</div>
    </div>
    <?php
}

/* ── FULL NEWSLETTER SECTION ── */
function fintechpro_newsletter_section(): void {
    ?>
    <section class="fw-nl-section">
        <div class="fw-nl-wrap">
            <span class="fw-nl-badge">📬 FintechWizard Weekly</span>
            <h2 class="fw-nl-hl">Stay Ahead of Every<br>Fintech Development</h2>
            <p class="fw-nl-sub">Join 25,000+ fintech professionals who receive our curated Monday digest — top news, regulatory updates, expert analysis, and the tools reshaping finance.</p>
            <form class="fw-nl-form-lg" data-fw-newsletter>
                <?php wp_nonce_field('fw_newsletter', 'fw_nl_nonce'); ?>
                <input type="email" placeholder="your@email.com" aria-label="Email address" required>
                <button type="submit">Subscribe Free →</button>
            </form>
            <div class="fw-nl-proof">
                <span>🔒 No spam, ever</span>
                <span>✓ Free forever</span>
                <span>↩ Unsubscribe anytime</span>
                <span>📊 25,000+ readers</span>
            </div>
        </div>
    </section>
    <?php
}

/* ── SITE FOOTER ── */
function fintechpro_footer(): void {
    $year = date('Y');
    ?>
    <footer class="fw-footer">
        <div class="fw-footer-top">
            <!-- Brand -->
            <div>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="fw-logo" style="margin-bottom:14px;display:flex;text-decoration:none">
                    <div class="fw-logo-mark">FW</div>
                    <span class="fw-logo-name" style="margin-left:10px">Fintech<em>Wizard</em></span>
                </a>
                <p class="fw-ft-desc">Your trusted source for independent fintech intelligence — cryptocurrency, payments, neobanks, AI, and everything reshaping global finance.</p>
                <p class="fw-ft-disclaimer">⚠️ Content is for informational purposes only and does not constitute financial advice. See our <a href="<?php echo esc_url(home_url('/disclaimer')); ?>" style="color:var(--gold-lt)">Disclaimer</a>.</p>
                <div class="fw-ft-social">
                    <a href="https://twitter.com/FintechWizard"           class="fw-soc-a" target="_blank" rel="noopener" aria-label="Twitter/X">𝕏</a>
                    <a href="https://linkedin.com/company/fintech-wizard"  class="fw-soc-a" target="_blank" rel="noopener" aria-label="LinkedIn">in</a>
                    <a href="<?php echo esc_url(get_feed_link()); ?>"      class="fw-soc-a" aria-label="RSS Feed">◎</a>
                </div>
            </div>

            <!-- Intelligence -->
            <div>
                <div class="fw-ft-col-title">Intelligence</div>
                <div class="fw-ft-links">
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="fw-ft-link">All Articles</a>
                    <?php
                    $fcats = [
                        'cryptocurrency-blockchain' => '₿ Crypto &amp; Blockchain',
                        'digital-payments'          => '💳 Digital Payments',
                        'banking-neobanks'          => '🏦 Banking &amp; Neobanks',
                        'investment-wealthtech'     => '📈 WealthTech',
                        'insurtech'                 => '🛡️ Insurtech',
                        'regtech-compliance'        => '⚖️ RegTech &amp; Compliance',
                        'ai-in-finance'             => '🤖 AI in Finance',
                    ];
                    foreach ($fcats as $slug => $label) {
                        $cat = get_category_by_slug($slug);
                        if ($cat) printf(
                            '<a href="%s" class="fw-ft-link">%s</a>',
                            esc_url(get_category_link($cat->term_id)),
                            wp_kses_post($label)
                        );
                    }
                    ?>
                </div>
            </div>

            <!-- Company -->
            <div>
                <div class="fw-ft-col-title">Company</div>
                <div class="fw-ft-links">
                    <a href="<?php echo esc_url(home_url('/about')); ?>"        class="fw-ft-link">About Us</a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>"      class="fw-ft-link">Contact</a>
                    <a href="<?php echo esc_url(home_url('/advertise')); ?>"    class="fw-ft-link">Advertise</a>
                    <a href="<?php echo esc_url(home_url('/write-for-us')); ?>" class="fw-ft-link">Write For Us</a>
                    <a href="<?php echo esc_url(home_url('/newsletter')); ?>"   class="fw-ft-link">Newsletter</a>
                    <a href="<?php echo esc_url(home_url('/sitemap.xml')); ?>"  class="fw-ft-link">Sitemap</a>
                </div>
            </div>

            <!-- Legal + Newsletter CTA -->
            <div>
                <div class="fw-ft-col-title">Legal</div>
                <div class="fw-ft-links" style="margin-bottom:22px">
                    <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>" class="fw-ft-link">Privacy Policy</a>
                    <a href="<?php echo esc_url(home_url('/disclaimer')); ?>"     class="fw-ft-link">Disclaimer</a>
                    <a href="<?php echo esc_url(home_url('/terms-of-use')); ?>"   class="fw-ft-link">Terms of Use</a>
                </div>
                <div class="fw-ft-col-title">Weekly Digest</div>
                <p style="font-size:.74rem;color:var(--text-dim);margin-bottom:10px;line-height:1.6">Expert fintech intelligence for 25,000+ professionals. Free, every Monday.</p>
                <a href="<?php echo esc_url(home_url('/newsletter')); ?>" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:var(--gold-dim);border:1px solid var(--gold-bdr);border-radius:var(--r);color:var(--gold);font:600 .73rem/1 var(--ff-m)">Subscribe Free →</a>
            </div>
        </div>

        <div class="fw-footer-bottom">
            <span class="fw-ft-copy">© <?php echo $year; ?> FintechWizard (fintech-wizard.com). All rights reserved. Not financial advice.</span>
            <div class="fw-ft-legal">
                <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy</a>
                <a href="<?php echo esc_url(home_url('/disclaimer')); ?>">Disclaimer</a>
                <a href="<?php echo esc_url(home_url('/terms-of-use')); ?>">Terms</a>
            </div>
        </div>
    </footer>
    <?php
}
