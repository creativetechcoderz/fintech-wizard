<?php
/**
 * FintechPro Template Tags
 * Reusable HTML rendering functions used across all templates.
 */

defined('ABSPATH') || exit;

/* ── TICKER (real crypto prices, see inc/market-data.php) ── */
function fintechpro_ticker_items_html(array $items): string {
    $html = '';
    foreach ($items as $i) {
        [$chg, $dir] = fintechpro_format_change($i['change']);
        $html .= '<div class="fw-ticker-item">'
            . '<span class="fw-t-sym">' . esc_html($i['sym']) . '</span>'
            . '<span class="fw-t-val">' . esc_html(fintechpro_format_price((float) $i['price'])) . '</span>'
            . ($chg ? '<span class="fw-' . esc_attr($dir) . '">' . esc_html($chg) . '</span>' : '')
            . '</div>';
    }
    return $html;
}

function fintechpro_ticker(): void {
    if (fintechpro_setting('show_ticker') !== '1') return;
    $data  = fintechpro_get_prices(false);
    $items = $data['items'] ?? [];
    // With no saved prices yet, the bar stays hidden until main.js loads real ones.
    ?>
    <div class="fw-ticker" data-fw-ticker <?php echo $items ? '' : 'hidden'; ?>>
        <div class="fw-ticker-live">
            <span class="fw-ticker-lbl">Crypto · 24h</span>
        </div>
        <div class="fw-ticker-track" data-fw-ticker-track>
            <?php
            $one = fintechpro_ticker_items_html($items);
            echo $one . $one; // duplicated for a seamless loop
            ?>
        </div>
        <a class="fw-ticker-src" href="https://www.coingecko.com/" target="_blank" rel="noopener nofollow" data-fw-ticker-updated>
            <?php echo $items ? esc_html('CoinGecko · ' . gmdate('H:i', (int) $data['updated']) . ' UTC') : 'CoinGecko'; ?>
        </a>
    </div>
    <?php
}

/* ── NAV LINK HELPERS ── */
function fintechpro_blog_url(): string {
    $page = (int) get_option('page_for_posts');
    return $page ? (string) get_permalink($page) : home_url('/');
}

/** Topic links: icon + category name, for categories that have posts. */
function fintechpro_topic_links(string $class = '', bool $icon_span = false): void {
    foreach (fintechpro_topic_cats() as $slug => $cat) {
        $icon = esc_html(fintechpro_cat_icon($slug));
        printf(
            '<a href="%s"%s>%s %s</a>',
            esc_url(get_category_link($cat->term_id)),
            $class ? ' class="' . esc_attr($class) . '"' : '',
            $icon_span ? '<span class="fw-dd-icon">' . $icon . '</span>' : $icon,
            esc_html($cat->name)
        );
    }
}

/* ── SITE HEADER ── */
function fintechpro_header(): void {
    $home = esc_url(home_url('/'));
    $blog = esc_url(fintechpro_blog_url());
    ?>
    <header class="fw-header" id="fw-header">
        <div class="fw-header-inner">
            <!-- Logo -->
            <a href="<?php echo $home; ?>" class="fw-logo">
                <div class="fw-logo-mark">FW</div>
                <span class="fw-logo-name">Fintech<em>Wizard</em></span>
            </a>

            <!-- Desktop Nav -->
            <nav class="fw-nav" aria-label="Primary">
                <a href="<?php echo $home; ?>" class="fw-nav-a">Home</a>

                <div class="fw-nav-item">
                    <a href="<?php echo $blog; ?>" class="fw-nav-a">
                        Intelligence <span class="fw-caret">▾</span>
                    </a>
                    <div class="fw-dropdown">
                        <a href="<?php echo $blog; ?>" class="fw-dd-a"><span class="fw-dd-icon">📰</span> All Articles</a>
                        <div class="fw-dd-sep"></div>
                        <?php fintechpro_topic_links('fw-dd-a', true); ?>
                    </div>
                </div>

                <a href="<?php echo esc_url(fintechpro_url('/categories')); ?>" class="fw-nav-a">Topics</a>

                <div class="fw-nav-item">
                    <a href="<?php echo esc_url(fintechpro_url('/about')); ?>" class="fw-nav-a">
                        Company <span class="fw-caret">▾</span>
                    </a>
                    <div class="fw-dropdown">
                        <a href="<?php echo esc_url(fintechpro_url('/about')); ?>"        class="fw-dd-a"><span class="fw-dd-icon">👥</span> About Us</a>
                        <a href="<?php echo esc_url(fintechpro_url('/contact')); ?>"      class="fw-dd-a"><span class="fw-dd-icon">✉️</span> Contact</a>
                        <a href="<?php echo esc_url(fintechpro_url('/advertise')); ?>"    class="fw-dd-a"><span class="fw-dd-icon">📣</span> Advertise</a>
                        <a href="<?php echo esc_url(fintechpro_url('/write-for-us')); ?>" class="fw-dd-a"><span class="fw-dd-icon">✍️</span> Write For Us</a>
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
                <a href="<?php echo esc_url(fintechpro_url('/newsletter')); ?>" class="fw-hdr-sub">Subscribe Free</a>
                <button class="fw-mob-btn" id="fw-mob-btn" aria-label="Toggle menu" aria-expanded="false" aria-controls="fw-mobile-menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <nav class="fw-mobile-menu" id="fw-mobile-menu" aria-label="Mobile navigation">
        <a href="<?php echo $home; ?>">🏠 Home</a>
        <span class="fw-mob-section-label">Intelligence</span>
        <a href="<?php echo $blog; ?>">📰 All Articles</a>
        <?php fintechpro_topic_links(); ?>
        <span class="fw-mob-section-label">Company</span>
        <a href="<?php echo esc_url(fintechpro_url('/about')); ?>">👥 About Us</a>
        <a href="<?php echo esc_url(fintechpro_url('/contact')); ?>">✉️ Contact</a>
        <a href="<?php echo esc_url(fintechpro_url('/advertise')); ?>">📣 Advertise</a>
        <a href="<?php echo esc_url(fintechpro_url('/write-for-us')); ?>">✍️ Write For Us</a>
        <a href="<?php echo esc_url(fintechpro_url('/newsletter')); ?>">📬 Newsletter</a>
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
    $all_active  = (is_home() || is_front_page()) && !is_category();
    ?>
    <div class="fw-topics">
        <div class="fw-topics-inner">
            <a href="<?php echo esc_url(fintechpro_blog_url()); ?>" class="fw-topic<?php echo $all_active ? ' active' : ''; ?>">📰 All Topics</a>
            <?php foreach (fintechpro_topic_cats() as $slug => $cat) :
                $active = $current_cat && $current_cat->slug === $slug;
            ?>
            <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="fw-topic<?php echo $active ? ' active' : ''; ?>">
                <?php echo esc_html(fintechpro_cat_icon($slug) . ' ' . $cat->name); ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

/* ── CRYPTO PRICES SIDEBAR WIDGET (real data) ── */
function fintechpro_market_rows_html(array $items): string {
    $html = '';
    foreach (array_slice($items, 0, 5) as $i) {
        [$chg, $dir] = fintechpro_format_change($i['change']);
        $html .= '<div class="fw-mkt-row"><div>'
            . '<div class="fw-mkt-sym">' . esc_html($i['sym']) . '</div>'
            . '<div class="fw-mkt-name">' . esc_html($i['name']) . '</div>'
            . '</div><div>'
            . '<div class="fw-mkt-price">' . esc_html(fintechpro_format_price((float) $i['price'])) . '</div>'
            . '<div class="fw-mkt-chg ' . esc_attr($dir) . '">' . esc_html($chg) . '</div>'
            . '</div></div>';
    }
    return $html;
}

function fintechpro_market_widget(): void {
    if (fintechpro_setting('show_market_widget') !== '1') return;
    $data  = fintechpro_get_prices(false);
    $items = $data['items'] ?? [];
    ?>
    <div class="fw-widget" data-reveal data-fw-market <?php echo $items ? '' : 'hidden'; ?>>
        <div class="fw-wh">
            <span class="fw-wh-title">Crypto Prices</span>
            <span class="fw-wh-link">24h change</span>
        </div>
        <div data-fw-market-rows><?php echo fintechpro_market_rows_html($items); ?></div>
        <div class="fw-mkt-src">
            Data: <a href="https://www.coingecko.com/" target="_blank" rel="noopener nofollow">CoinGecko</a>
            · <span data-fw-market-updated><?php echo $items ? esc_html(gmdate('H:i', (int) $data['updated']) . ' UTC') : ''; ?></span>
            · Not financial advice
        </div>
    </div>
    <?php
}

/* ── POPULAR ARTICLES SIDEBAR WIDGET ── */
function fintechpro_trending_widget(): void {
    $posts = get_posts([
        'posts_per_page'      => 5,
        'orderby'             => ['comment_count' => 'DESC', 'date' => 'DESC'],
        'ignore_sticky_posts' => true,
    ]);
    if (empty($posts)) return;
    ?>
    <div class="fw-widget" data-reveal>
        <div class="fw-wh">
            <span class="fw-wh-title">Popular Articles</span>
            <a href="<?php echo esc_url(fintechpro_blog_url()); ?>" class="fw-wh-link">All articles</a>
        </div>
        <?php foreach ($posts as $i => $p) : ?>
        <a href="<?php echo esc_url(get_permalink($p->ID)); ?>" style="display:block;text-decoration:none">
            <div class="fw-w-post">
                <span class="fw-w-num"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
                <div>
                    <div class="fw-w-post-title"><?php echo esc_html(get_the_title($p->ID)); ?></div>
                    <div class="fw-w-post-meta">
                        <?php echo esc_html(get_the_date('M j', $p->ID)); ?> · <?php echo (int) fintechpro_read_time($p->ID); ?> min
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
        <div class="fw-nl-kicker">📬 Newsletter</div>
        <div class="fw-nl-title">Stay Ahead of Fintech</div>
        <div class="fw-nl-desc">New articles and plain-English fintech explainers, straight to your inbox. Free.</div>
        <form class="fw-nl-form" data-fw-newsletter>
            <?php fintechpro_newsletter_form_extras(); ?>
            <input type="email" class="fw-nl-input" placeholder="your@email.com" required aria-label="Email address">
            <button type="submit" class="fw-nl-btn">Subscribe Free →</button>
        </form>
        <div class="fw-nl-note">🔒 No spam · Unsubscribe anytime</div>
        <div class="fw-nl-privacy"><?php echo wp_kses_post(fintechpro_privacy_note()); ?></div>
    </div>
    <?php
}

/* ── FULL NEWSLETTER SECTION ── */
function fintechpro_newsletter_proof(): void {
    ?>
    <div class="fw-nl-proof">
        <span>🔒 No spam, ever</span>
        <span>✓ Free</span>
        <span>↩ Unsubscribe anytime</span>
    </div>
    <div class="fw-nl-privacy"><?php echo wp_kses_post(fintechpro_privacy_note()); ?></div>
    <?php
}

function fintechpro_newsletter_form_lg(): void {
    ?>
    <form class="fw-nl-form-lg" data-fw-newsletter>
        <?php fintechpro_newsletter_form_extras(); ?>
        <input type="email" placeholder="your@email.com" aria-label="Email address" required>
        <button type="submit">Subscribe Free →</button>
    </form>
    <?php
}

function fintechpro_newsletter_section(): void {
    ?>
    <section class="fw-nl-section">
        <div class="fw-nl-wrap">
            <span class="fw-nl-badge">📬 Fintech Wizard Newsletter</span>
            <h2 class="fw-nl-hl">Stay Ahead of Every<br>Fintech Development</h2>
            <p class="fw-nl-sub">Get our latest analysis on payments, crypto, AI in finance and regulation — clear, sourced and free.</p>
            <?php fintechpro_newsletter_form_lg(); ?>
            <?php fintechpro_newsletter_proof(); ?>
        </div>
    </section>
    <?php
}

/* ── SITE FOOTER ── */
function fintechpro_footer(): void {
    $year   = gmdate('Y');
    $x_url  = fintechpro_setting('x_url');
    $li_url = fintechpro_setting('linkedin_url');
    $email  = fintechpro_setting('contact_email');
    ?>
    <footer class="fw-footer">
        <div class="fw-footer-top">
            <!-- Brand -->
            <div>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="fw-logo" style="margin-bottom:14px;display:flex;text-decoration:none">
                    <div class="fw-logo-mark">FW</div>
                    <span class="fw-logo-name" style="margin-left:10px">Fintech<em>Wizard</em></span>
                </a>
                <p class="fw-ft-desc">Independent fintech analysis — cryptocurrency, payments, neobanks, AI and the regulation reshaping global finance.</p>
                <p class="fw-ft-disclaimer">⚠️ Content is for informational purposes only and does not constitute financial advice. See our <a href="<?php echo esc_url(fintechpro_url('/disclaimer')); ?>" style="color:var(--gold-lt)">Disclaimer</a>.</p>
                <?php if ($email && is_email($email)) : ?>
                <p class="fw-ft-email">✉️ <a href="<?php echo esc_attr('mailto:' . antispambot($email, 1)); ?>"><?php echo esc_html(antispambot($email)); ?></a></p>
                <?php endif; ?>
                <div class="fw-ft-social">
                    <?php if ($x_url) : ?>
                    <a href="<?php echo esc_url($x_url); ?>"  class="fw-soc-a" target="_blank" rel="noopener me" aria-label="X (Twitter)">𝕏</a>
                    <?php endif; ?>
                    <?php if ($li_url) : ?>
                    <a href="<?php echo esc_url($li_url); ?>" class="fw-soc-a" target="_blank" rel="noopener me" aria-label="LinkedIn">in</a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url(get_feed_link()); ?>" class="fw-soc-a" aria-label="RSS Feed">◎</a>
                </div>
            </div>

            <!-- Intelligence -->
            <div>
                <div class="fw-ft-col-title">Intelligence</div>
                <div class="fw-ft-links">
                    <a href="<?php echo esc_url(fintechpro_blog_url()); ?>" class="fw-ft-link">All Articles</a>
                    <?php fintechpro_topic_links('fw-ft-link'); ?>
                </div>
            </div>

            <!-- Company -->
            <div>
                <div class="fw-ft-col-title">Company</div>
                <div class="fw-ft-links">
                    <a href="<?php echo esc_url(fintechpro_url('/about')); ?>"        class="fw-ft-link">About Us</a>
                    <a href="<?php echo esc_url(fintechpro_url('/contact')); ?>"      class="fw-ft-link">Contact</a>
                    <a href="<?php echo esc_url(fintechpro_url('/advertise')); ?>"    class="fw-ft-link">Advertise</a>
                    <a href="<?php echo esc_url(fintechpro_url('/write-for-us')); ?>" class="fw-ft-link">Write For Us</a>
                    <a href="<?php echo esc_url(fintechpro_url('/newsletter')); ?>"   class="fw-ft-link">Newsletter</a>
                    <a href="<?php echo esc_url(fintechpro_sitemap_url()); ?>"        class="fw-ft-link">Sitemap</a>
                </div>
            </div>

            <!-- Legal + Newsletter CTA -->
            <div>
                <div class="fw-ft-col-title">Legal</div>
                <div class="fw-ft-links" style="margin-bottom:22px">
                    <a href="<?php echo esc_url(fintechpro_url('/privacy-policy')); ?>" class="fw-ft-link">Privacy Policy</a>
                    <a href="<?php echo esc_url(fintechpro_url('/disclaimer')); ?>"     class="fw-ft-link">Disclaimer</a>
                    <a href="<?php echo esc_url(fintechpro_url('/terms-of-use')); ?>"   class="fw-ft-link">Terms of Use</a>
                </div>
                <div class="fw-ft-col-title">Newsletter</div>
                <p style="font-size:.74rem;color:var(--text-dim);margin-bottom:10px;line-height:1.6">New fintech analysis in your inbox. Free, unsubscribe anytime.</p>
                <a href="<?php echo esc_url(fintechpro_url('/newsletter')); ?>" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:var(--gold-dim);border:1px solid var(--gold-bdr);border-radius:var(--r);color:var(--gold);font:600 .73rem/1 var(--ff-m)">Subscribe Free →</a>
            </div>
        </div>

        <div class="fw-footer-bottom">
            <span class="fw-ft-copy">© <?php echo esc_html($year); ?> Fintech Wizard (fintech-wizard.com). All rights reserved. Not financial advice.</span>
            <div class="fw-ft-legal">
                <a href="<?php echo esc_url(fintechpro_url('/privacy-policy')); ?>">Privacy</a>
                <a href="<?php echo esc_url(fintechpro_url('/disclaimer')); ?>">Disclaimer</a>
                <a href="<?php echo esc_url(fintechpro_url('/terms-of-use')); ?>">Terms</a>
            </div>
        </div>
    </footer>
    <?php
}
