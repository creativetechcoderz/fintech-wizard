<?php
/**
 * FintechPro Homepage (front-page.php)
 * All editable text is pulled from Appearance → Homepage Settings.
 * Articles, categories and sidebar are populated automatically from WordPress.
 */
get_header();

/*
 * ── Editable content ──────────────────────────────────────────────────
 * All text below is editable from Pages → Homepage → "Homepage Content"
 * panel. The second argument is the fallback shown until you save values.
 * ──────────────────────────────────────────────────────────────────────
 */
$hero_kicker   = fw_hpg('kicker',    'Expert Fintech Intelligence · Since 2019');
$hero_h1_line1 = fw_hpg('h1_line1', 'The Fintech Industry');
$hero_h1_line2 = fw_hpg('h1_line2', 'Decoded for Professionals');
$hero_accent   = fw_hpg('h1_accent','Fintech');
$hero_lead     = fw_hpg('lead',     'Independent analysis on cryptocurrency, digital payments, AI in finance, neobanks, and RegTech — written by former bankers, analysts, and regulators. Not a content farm.');
$cta1_text     = fw_hpg('cta1_text','Read Latest Intelligence');
$cta1_url      = fw_hpg('cta1_url') ?: get_permalink(get_option('page_for_posts'));
$cta2_text     = fw_hpg('cta2_text','📬 Free Weekly Digest');
$raw_cta2      = fw_hpg('cta2_url', '/newsletter');
$cta2_url      = ($raw_cta2 && str_starts_with($raw_cta2, '/')) ? home_url($raw_cta2) : $raw_cta2;

$stats = [
    [fw_hpg('stat1_num','500+'), fw_hpg('stat1_lbl','Expert Articles')],
    [fw_hpg('stat2_num','50K+'), fw_hpg('stat2_lbl','Monthly Readers')],
    [fw_hpg('stat3_num','140+'), fw_hpg('stat3_lbl','Countries Reached')],
    [fw_hpg('stat4_num','7'),    fw_hpg('stat4_lbl','Topic Areas')],
];

$trust = [
    [fw_hpg('trust1_icon','🎓'), fw_hpg('trust1_title','Expert-Written Only'),    fw_hpg('trust1_desc','Every article written by CFA charterholders, former bankers, or licensed compliance officers.')],
    [fw_hpg('trust2_icon','🔍'), fw_hpg('trust2_title','Fact-Checked & Sourced'), fw_hpg('trust2_desc','Every claim verified against primary sources — regulatory filings, peer-reviewed research, and expert interviews.')],
    [fw_hpg('trust3_icon','🚫'), fw_hpg('trust3_title','Zero Sponsored Editorial'),fw_hpg('trust3_desc','No payment accepted for editorial coverage or rankings. Sponsored content is clearly labelled and kept separate.')],
    [fw_hpg('trust4_icon','🔄'), fw_hpg('trust4_title','Regularly Updated'),       fw_hpg('trust4_desc','Published analysis reviewed quarterly — so you\'re always reading accurate information, not outdated coverage.')],
];

$nl_badge    = fw_hpg('nl_badge',    '📬 FintechWizard Weekly');
$nl_headline = fw_hpg('nl_headline', 'Stay Ahead of Every Fintech Development');
$nl_subtext  = fw_hpg('nl_subtext',  'Join 25,000+ fintech professionals who receive our curated Monday digest — top news, regulatory updates, expert analysis, and the tools reshaping finance.');

/* ── WordPress queries ── */
$featured_query = new WP_Query([
    'posts_per_page' => 1,
    'meta_query'     => [['key' => '_fw_featured', 'value' => '1', 'compare' => '=']],
]);
if (!$featured_query->have_posts()) {
    $featured_query = new WP_Query(['posts_per_page' => 1, 'orderby' => 'date', 'order' => 'DESC']);
}
$latest_query = new WP_Query(['posts_per_page' => 3, 'orderby' => 'date', 'order' => 'DESC']);

$all_cats  = get_categories(['hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC']);
$cat_order = ['cryptocurrency-blockchain','digital-payments','banking-neobanks','investment-wealthtech','insurtech','regtech-compliance','ai-in-finance'];
$cat_map   = [];
foreach ($all_cats as $c) $cat_map[$c->slug] = $c;

/* ── Headline builder: wraps accent word in gold span ── */
function fwp_build_h1(string $line1, string $line2, string $accent): string {
    $h1 = esc_html($line1);
    if ($accent) {
        $h1 = str_replace(esc_html($accent), '<span class="accent">' . esc_html($accent) . '</span>', $h1);
    }
    return $h1 . '<br><em>' . esc_html($line2) . '</em>';
}
?>

<!-- ══ HERO ══ -->
<section class="fw-hero fw-section-border">
    <div class="fw-hero-bg">
        <div class="fw-hero-radial"></div>
        <div class="fw-hero-grid"></div>
    </div>
    <div class="fw-hero-inner">

        <!-- Left copy -->
        <div>
            <div class="fw-kicker fw-a1"><?php echo esc_html($hero_kicker); ?></div>

            <h1 class="fw-hero-h1 fw-a2">
                <?php echo fwp_build_h1($hero_h1_line1, $hero_h1_line2, $hero_accent); ?>
            </h1>

            <p class="fw-hero-lead fw-a3"><?php echo esc_html($hero_lead); ?></p>

            <div class="fw-hero-ctas fw-a4">
                <a href="<?php echo esc_url($cta1_url); ?>" class="fw-btn-gold">
                    <?php echo esc_html($cta1_text); ?>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <?php if ($cta2_text) : ?>
                <a href="<?php echo esc_url($cta2_url); ?>" class="fw-btn-ghost">
                    <?php echo esc_html($cta2_text); ?>
                </a>
                <?php endif; ?>
            </div>

            <div class="fw-hero-stats fw-a4">
                <?php foreach ($stats as [$num, $lbl]) : ?>
                <div>
                    <span class="fw-stat-n"><?php echo esc_html($num); ?></span>
                    <span class="fw-stat-l"><?php echo esc_html($lbl); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Right: auto featured post card -->
        <?php if ($featured_query->have_posts()) : $featured_query->the_post();
            $pid         = get_the_ID();
            $cats        = get_the_category($pid);
            $cat         = $cats ? $cats[0] : null;
            $icon        = fintechpro_post_icon($pid);
            $read_time   = fintechpro_read_time($pid);
            $initials    = get_post_meta($pid, '_fw_author_init', true) ?: fintechpro_author_initials(get_the_author_meta('ID'));
            $author_role = get_post_meta($pid, '_fw_author_role', true) ?: get_the_author_meta('description') ?: 'Fintech Writer';
        ?>
        <a href="<?php the_permalink(); ?>" class="fw-hero-card">
            <div class="fw-hc-img">
                <?php if (has_post_thumbnail()) : the_post_thumbnail('fw-card', ['style' => 'width:100%;height:100%;object-fit:cover;position:absolute;inset:0']); ?>
                    <div class="fw-hc-glow" style="font-size:0"></div>
                <?php else : ?>
                    <div class="fw-hc-glow"><?php echo esc_html($icon); ?></div>
                <?php endif; ?>
                <span class="fw-hc-badge">Editor's Pick</span>
            </div>
            <div class="fw-hc-body">
                <div class="fw-hc-meta">
                    <span class="fw-hc-meta-cat"><?php echo $cat ? esc_html($cat->name) : 'Fintech'; ?></span>
                    <span class="fw-hc-sep">·</span>
                    <span><?php echo get_the_date('M j, Y'); ?></span>
                    <span class="fw-hc-sep">·</span>
                    <span><?php echo $read_time; ?> min read</span>
                </div>
                <div class="fw-hc-title"><?php the_title(); ?></div>
                <div class="fw-hc-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 30, '…'); ?></div>
            </div>
            <div class="fw-hc-foot">
                <div class="fw-author-mini">
                    <div class="fw-av-sm"><?php echo esc_html($initials); ?></div>
                    <span class="fw-author-nm"><?php echo esc_html(get_the_author()); ?> · <?php echo esc_html($author_role); ?></span>
                </div>
                <span class="fw-read-link">Read →</span>
            </div>
        </a>
        <?php wp_reset_postdata(); endif; ?>
    </div>
</section>

<?php fintechpro_breaking_bar(); ?>
<?php fintechpro_topics_strip(); ?>

<!-- ══ ARTICLES + SIDEBAR ══ -->
<section class="fw-section fw-section-border">
    <div class="fw-wrap">
        <div class="fw-main-grid">

            <div>
                <div class="fw-rule">
                    <span class="fw-rule-t"><?php echo esc_html(fw_hpg('articles_heading','Fresh Intelligence')); ?></span>
                    <div class="fw-rule-l"></div>
                    <span class="fw-rule-c"><?php echo $latest_query->found_posts; ?> articles</span>
                </div>

                <?php if ($latest_query->have_posts()) :
                    $latest_query->the_post();
                    $pid  = get_the_ID();
                    $cats = get_the_category($pid);
                    $cat  = $cats ? $cats[0] : null;
                    $icon = fintechpro_post_icon($pid);
                    $init = get_post_meta($pid, '_fw_author_init', true) ?: fintechpro_author_initials(get_the_author_meta('ID'));
                    $role = get_post_meta($pid, '_fw_author_role', true) ?: get_the_author_meta('description') ?: 'Fintech Writer';
                    $rt   = fintechpro_read_time($pid);
                ?>
                <a href="<?php the_permalink(); ?>" class="fw-feat" data-reveal>
                    <div class="fw-feat-img">
                        <?php if (has_post_thumbnail()) : the_post_thumbnail('fw-hero', ['style' => 'position:absolute;inset:0;width:100%;height:100%;object-fit:cover']); ?>
                            <div class="fw-feat-img-inner" style="font-size:0"></div>
                        <?php else : ?>
                            <div class="fw-feat-img-inner"><?php echo esc_html($icon); ?></div>
                        <?php endif; ?>
                        <span class="fw-feat-badge">⭐ Featured Analysis</span>
                    </div>
                    <div class="fw-feat-body">
                        <div class="fw-feat-cat"><?php echo esc_html($icon . ' ' . ($cat ? $cat->name : 'Fintech')); ?></div>
                        <div class="fw-feat-title"><?php the_title(); ?></div>
                        <div class="fw-feat-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 50, '…'); ?></div>
                        <div class="fw-feat-foot">
                            <div class="fw-author-block">
                                <div class="fw-av"><?php echo esc_html($init); ?></div>
                                <div>
                                    <div class="fw-author-name"><?php echo esc_html(get_the_author()); ?></div>
                                    <div class="fw-author-role"><?php echo esc_html($role); ?> · <?php echo get_the_date('M j, Y'); ?> · <?php echo $rt; ?> min</div>
                                </div>
                            </div>
                            <span class="fw-btn-read">Read Analysis →</span>
                        </div>
                    </div>
                </a>

                <?php $n = 1;
                while ($latest_query->have_posts()) : $latest_query->the_post();
                    $pid  = get_the_ID();
                    $cats = get_the_category($pid);
                    $cat  = $cats ? $cats[0] : null;
                    $cls  = fintechpro_cat_class($pid);
                    $ic   = fintechpro_post_icon($pid);
                    $rt   = fintechpro_read_time($pid);
                ?>
                <a href="<?php the_permalink(); ?>" style="display:block;text-decoration:none" data-reveal>
                    <div class="fw-article-row">
                        <span class="fw-ar-num">0<?php echo $n; ?></span>
                        <div>
                            <div class="fw-ar-cat <?php echo esc_attr($cls); ?>"><?php echo esc_html($ic); ?> <?php echo $cat ? esc_html($cat->name) : 'Fintech'; ?></div>
                            <div class="fw-ar-title"><?php the_title(); ?></div>
                            <div class="fw-ar-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 25, '…'); ?></div>
                            <div class="fw-ar-meta">
                                <span><?php echo esc_html(get_the_author()); ?></span><span class="fw-ar-sep">·</span>
                                <span><?php echo get_the_date('M j, Y'); ?></span><span class="fw-ar-sep">·</span>
                                <span><?php echo $rt; ?> min read</span>
                            </div>
                        </div>
                    </div>
                </a>
                <?php $n++; endwhile; wp_reset_postdata(); ?>

                <div class="fw-view-all">
                    <span class="fw-view-all-lbl">Showing 3 of <?php echo wp_count_posts()->publish; ?>+ articles</span>
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="fw-btn-border">View All Articles →</a>
                </div>
                <?php endif; ?>
            </div>

            <aside class="fw-sidebar">
                <?php fintechpro_market_widget(); ?>
                <?php fintechpro_trending_widget(); ?>
                <?php fintechpro_newsletter_widget(); ?>
            </aside>
        </div>
    </div>
</section>

<!-- ══ CATEGORIES ══ -->
<section class="fw-section fw-section-border fw-bg-2">
    <div class="fw-wrap">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:14px">
            <div>
                <div class="fw-rule" style="margin-bottom:8px"><span class="fw-rule-t">Explore by Topic</span><div class="fw-rule-l" style="max-width:80px"></div></div>
                <h2 class="fw-sh">7 Specialist Fintech Topics</h2>
                <p style="font-size:.82rem;color:var(--text-dim)">Every article written by a domain expert — not a generalist.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/categories')); ?>" class="fw-btn-border" style="margin-bottom:6px">All Topics →</a>
        </div>
        <div class="fw-cats-grid" data-reveal>
            <?php foreach ($cat_order as $slug) :
                if (!isset($cat_map[$slug])) continue;
                $c   = $cat_map[$slug];
                $cnt = $c->count;
            ?>
            <a href="<?php echo esc_url(get_category_link($c->term_id)); ?>" class="fw-cat-card">
                <div class="fw-cat-icon"><?php echo esc_html(fintechpro_cat_icon($slug)); ?></div>
                <div class="fw-cat-name"><?php echo esc_html($c->name); ?></div>
                <div class="fw-cat-count"><?php echo $cnt > 0 ? esc_html($cnt . ' article' . ($cnt !== 1 ? 's' : '')) : 'Coming soon'; ?></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ INTEL CARDS ══ -->
<section class="fw-section fw-section-border">
    <div class="fw-wrap">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:0">
            <div>
                <div class="fw-rule" style="margin-bottom:8px"><span class="fw-rule-t">Deep Dives</span><div class="fw-rule-l" style="max-width:80px"></div></div>
                <h2 class="fw-sh" style="margin-bottom:0">Expert Analysis &amp; Guides</h2>
            </div>
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="fw-btn-border">All Articles →</a>
        </div>
        <?php
        $intel      = new WP_Query(['posts_per_page' => 3, 'orderby' => 'date', 'order' => 'DESC']);
        $cat_colors = ['crypto'=>'#f7931a','payments'=>'var(--teal)','banking'=>'#5b9ef7','wealth'=>'var(--green)','insurtech'=>'#b07fff','regtech'=>'var(--red)','ai'=>'var(--gold)','general'=>'var(--text-dim)'];
        ?>
        <div class="fw-intel-grid">
            <?php while ($intel->have_posts()) : $intel->the_post();
                $pid  = get_the_ID();
                $cats = get_the_category($pid);
                $cat  = $cats ? $cats[0] : null;
                $icon = fintechpro_post_icon($pid);
                $cls  = fintechpro_cat_class($pid);
                $rt   = fintechpro_read_time($pid);
                $col  = $cat_colors[$cls] ?? 'var(--text-dim)';
            ?>
            <a href="<?php the_permalink(); ?>" class="fw-intel-card" data-reveal>
                <div class="fw-ic-top">
                    <?php if (has_post_thumbnail()) : the_post_thumbnail('fw-card', ['style' => 'position:absolute;inset:0;width:100%;height:100%;object-fit:cover']); ?>
                        <div class="fw-ic-glow" style="font-size:0"></div>
                    <?php else : ?>
                        <div class="fw-ic-glow" style="background:radial-gradient(circle at 50% 50%,rgba(201,168,76,.1),transparent 60%)"><?php echo esc_html($icon); ?></div>
                    <?php endif; ?>
                    <span class="fw-ic-tag" style="color:<?php echo esc_attr($col); ?>"><?php echo $cat ? esc_html($cat->name) : 'Fintech'; ?></span>
                </div>
                <div class="fw-ic-body">
                    <div class="fw-ic-title"><?php the_title(); ?></div>
                    <div class="fw-ic-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 22, '…'); ?></div>
                    <div class="fw-ic-foot">
                        <span><?php echo esc_html(get_the_author()); ?> · <?php echo $rt; ?> min</span>
                        <span class="fw-ic-arrow">→</span>
                    </div>
                </div>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<!-- ══ TRUST BAR ══ -->
<section class="fw-section fw-section-border fw-bg-2">
    <div class="fw-wrap">
        <div class="fw-rule"><span class="fw-rule-t">Why Professionals Trust FintechWizard</span><div class="fw-rule-l"></div></div>
        <div class="fw-trust-grid" data-reveal>
            <?php foreach ($trust as [$ic, $title, $desc]) : ?>
            <div class="fw-trust-item">
                <div class="fw-trust-icon"><?php echo esc_html($ic); ?></div>
                <div class="fw-trust-title"><?php echo esc_html($title); ?></div>
                <div class="fw-trust-desc"><?php echo esc_html($desc); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ FAQ ══ -->
<section class="fw-section fw-section-border">
    <div class="fw-wrap">
        <div class="fw-rule"><span class="fw-rule-t">Quick Answers</span><div class="fw-rule-l"></div></div>
        <h2 class="fw-sh" style="margin-bottom:5px">Fintech Questions, Answered</h2>
        <p style="font-size:.84rem;color:var(--text-dim);margin-bottom:0">Expert answers to the most-searched fintech questions.</p>
        <div class="fw-faq-grid">
            <?php $faqs = [
                ['What is fintech and why does it matter in 2026?','Fintech (financial technology) refers to technology-driven innovation in financial services — mobile banking, digital payments, cryptocurrency, robo-advisors, and AI-powered lending. In 2026 it matters because AI is now running core banking infrastructure, embedded finance is making every app a potential bank, and real-time payment rails are replacing legacy systems globally.'],
                ['How does decentralised finance (DeFi) work?','DeFi uses blockchain smart contracts to replicate traditional financial services — lending, borrowing, trading — without bank intermediaries. Users interact with protocols via crypto wallets, earning yields or accessing credit using digital assets as collateral. Major platforms include Aave, Uniswap, and MakerDAO.'],
                ['What are neobanks and how do they differ from traditional banks?','Neobanks are digital-only financial institutions with no physical branches. They offer banking services via mobile apps with lower fees, faster onboarding, and superior UX. Most partner with licensed banks to hold deposits. Leading examples include Revolut, Chime, Monzo, and N26.'],
                ['What is open banking and who benefits from it?','Open banking lets consumers securely share financial data with third-party providers via regulated APIs. Mandated by PSD2 in the EU/UK, it enables personalised products, instant income verification, pay-by-bank checkouts, and account aggregation apps.'],
                ['How is AI changing financial services in 2026?','AI now powers fraud detection, credit scoring, algorithmic trading, LLM-powered customer service, and regulatory compliance automation. JPMorgan, Stripe, and Klarna have all announced AI-first architecture strategies for 2026.'],
                ['What is embedded finance and why is it growing?','Embedded finance integrates financial services directly into non-financial platforms via Banking-as-a-Service APIs. A rideshare app offering driver loans or an e-commerce platform providing checkout financing are both embedded finance examples — projected to hit $7 trillion in transaction value by 2026.'],
            ];
            foreach ($faqs as [$q, $a]) : ?>
            <div class="fw-faq-item">
                <div class="fw-faq-q">
                    <span class="fw-faq-qtxt"><?php echo esc_html($q); ?></span>
                    <span class="fw-faq-icon">+</span>
                </div>
                <div class="fw-faq-a"><?php echo esc_html($a); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ NEWSLETTER ══ -->
<section class="fw-nl-section">
    <div class="fw-nl-wrap">
        <span class="fw-nl-badge"><?php echo esc_html($nl_badge); ?></span>
        <h2 class="fw-nl-hl"><?php echo nl2br(esc_html($nl_headline)); ?></h2>
        <p class="fw-nl-sub"><?php echo esc_html($nl_subtext); ?></p>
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

<?php get_footer(); ?>
