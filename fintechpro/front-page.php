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
$hero_kicker   = fw_hpg('kicker',    'Independent Fintech Analysis');
$hero_h1_line1 = fw_hpg('h1_line1', 'The Fintech Industry');
$hero_h1_line2 = fw_hpg('h1_line2', 'Decoded for Professionals');
$hero_accent   = fw_hpg('h1_accent','Fintech');
$hero_lead     = fw_hpg('lead',     'Clear, sourced explainers on cryptocurrency, digital payments, AI in finance, neobanks and RegTech — what is changing, why it matters and what to watch next.');
$cta1_text     = fw_hpg('cta1_text','Read Latest Intelligence');
$cta1_url      = fw_hpg('cta1_url') ?: fintechpro_blog_url();
$cta2_text     = fw_hpg('cta2_text','📬 Free Newsletter');
$raw_cta2      = fw_hpg('cta2_url', '/newsletter');
$cta2_url      = $raw_cta2 ? fintechpro_url($raw_cta2) : '';

/*
 * Hero stats. The first two are counted live from WordPress, so they are
 * always true. Stats 3 and 4 only appear if you fill them in on the
 * Homepage Content panel — only enter figures you can back up (for
 * example from Google Analytics or your email service).
 */
$topic_cats   = fintechpro_topic_cats();
$post_count   = (int) wp_count_posts()->publish;
$stats = array_filter([
    [fw_hpg('stat1_num', (string) $post_count),         fw_hpg('stat1_lbl', $post_count === 1 ? 'Article Published' : 'Articles Published')],
    [fw_hpg('stat2_num', (string) count($topic_cats)),  fw_hpg('stat2_lbl', count($topic_cats) === 1 ? 'Topic Covered' : 'Topics Covered')],
    [fw_hpg('stat3_num', ''),                           fw_hpg('stat3_lbl', '')],
    [fw_hpg('stat4_num', ''),                           fw_hpg('stat4_lbl', '')],
], fn($st) => $st[0] !== '' && $st[0] !== '0' && $st[1] !== '');

$trust = [
    [fw_hpg('trust1_icon','🔍'), fw_hpg('trust1_title','Sourced & Linked'),        fw_hpg('trust1_desc','We link to primary sources — regulators, central banks, company filings and research — so you can check every claim yourself.')],
    [fw_hpg('trust2_icon','🗓️'), fw_hpg('trust2_title','Dated & Updated'),         fw_hpg('trust2_desc','Every article shows when it was published and when it was last updated, and we revise pieces when rules or data change.')],
    [fw_hpg('trust3_icon','🚫'), fw_hpg('trust3_title','No Paid Editorial'),        fw_hpg('trust3_desc','Coverage is not for sale. Any sponsored content is clearly labelled and kept separate from our own articles.')],
    [fw_hpg('trust4_icon','⚠️'), fw_hpg('trust4_title','Education, Not Advice'),    fw_hpg('trust4_desc','We explain how fintech works. Nothing here is a recommendation to buy, sell or invest — always do your own research.')],
];

$nl_badge    = fw_hpg('nl_badge',    '📬 Fintech Wizard Newsletter');
$nl_headline = fw_hpg('nl_headline', 'Stay Ahead of Every Fintech Development');
$nl_subtext  = fw_hpg('nl_subtext',  'Get our latest analysis on payments, crypto, AI in finance and regulation — clear, sourced and free.');

/* ── WordPress queries ── */
$featured_query = new WP_Query([
    'posts_per_page' => 1,
    'meta_query'     => [['key' => '_fw_featured', 'value' => '1', 'compare' => '=']],
]);
if (!$featured_query->have_posts()) {
    $featured_query = new WP_Query(['posts_per_page' => 1, 'orderby' => 'date', 'order' => 'DESC']);
}
$latest_query = new WP_Query(['posts_per_page' => 3, 'orderby' => 'date', 'order' => 'DESC']);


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

            <?php if ($stats) : ?>
            <div class="fw-hero-stats fw-a4">
                <?php foreach ($stats as [$num, $lbl]) : ?>
                <div>
                    <span class="fw-stat-n"><?php echo esc_html($num); ?></span>
                    <span class="fw-stat-l"><?php echo esc_html($lbl); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right: auto featured post card -->
        <?php if ($featured_query->have_posts()) : $featured_query->the_post();
            $pid         = get_the_ID();
            $cats        = get_the_category($pid);
            $cat         = $cats ? $cats[0] : null;
            $icon        = fintechpro_post_icon($pid);
            $read_time   = fintechpro_read_time($pid);
            $initials    = get_post_meta($pid, '_fw_author_init', true) ?: fintechpro_author_initials((int) get_the_author_meta('ID'));
            $author_role = get_post_meta($pid, '_fw_author_role', true);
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
                    <span class="fw-author-nm"><?php echo esc_html(get_the_author() . ($author_role ? ' · ' . $author_role : '')); ?></span>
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
                    <span class="fw-rule-c"><?php echo (int) $post_count; ?> article<?php echo $post_count === 1 ? '' : 's'; ?></span>
                </div>

                <?php if ($latest_query->have_posts()) :
                    $latest_query->the_post();
                    $pid  = get_the_ID();
                    $cats = get_the_category($pid);
                    $cat  = $cats ? $cats[0] : null;
                    $icon = fintechpro_post_icon($pid);
                    $init = get_post_meta($pid, '_fw_author_init', true) ?: fintechpro_author_initials((int) get_the_author_meta('ID'));
                    $role = get_post_meta($pid, '_fw_author_role', true);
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
                                    <div class="fw-author-role"><?php echo esc_html(($role ? $role . ' · ' : '') . get_the_date('M j, Y') . ' · ' . $rt . ' min'); ?></div>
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
                        <span class="fw-ar-num"><?php echo esc_html(sprintf('%02d', $n)); ?></span>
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
                    <?php if ($post_count > $latest_query->post_count) : ?>
                    <span class="fw-view-all-lbl">Showing <?php echo (int) $latest_query->post_count; ?> of <?php echo (int) $post_count; ?> articles</span>
                    <?php endif; ?>
                    <a href="<?php echo esc_url(fintechpro_blog_url()); ?>" class="fw-btn-border">View All Articles →</a>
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
<?php if ($topic_cats) : ?>
<section class="fw-section fw-section-border fw-bg-2">
    <div class="fw-wrap">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:14px">
            <div>
                <div class="fw-rule" style="margin-bottom:8px"><span class="fw-rule-t">Explore by Topic</span><div class="fw-rule-l" style="max-width:80px"></div></div>
                <h2 class="fw-sh">Fintech Topics We Cover</h2>
                <p style="font-size:.82rem;color:var(--text-dim)">Browse our analysis by area.</p>
            </div>
            <a href="<?php echo esc_url(fintechpro_url('/categories')); ?>" class="fw-btn-border" style="margin-bottom:6px">All Topics →</a>
        </div>
        <div class="fw-cats-grid" data-reveal>
            <?php foreach ($topic_cats as $slug => $c) :
                $cnt = (int) $c->count;
            ?>
            <a href="<?php echo esc_url(get_category_link($c->term_id)); ?>" class="fw-cat-card">
                <div class="fw-cat-icon"><?php echo esc_html(fintechpro_cat_icon($slug)); ?></div>
                <div class="fw-cat-name"><?php echo esc_html($c->name); ?></div>
                <div class="fw-cat-count"><?php echo esc_html($cnt . ' article' . ($cnt !== 1 ? 's' : '')); ?></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ══ INTEL CARDS ══ -->
<section class="fw-section fw-section-border">
    <div class="fw-wrap">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:0">
            <div>
                <div class="fw-rule" style="margin-bottom:8px"><span class="fw-rule-t">Deep Dives</span><div class="fw-rule-l" style="max-width:80px"></div></div>
                <h2 class="fw-sh" style="margin-bottom:0">In-Depth Analysis &amp; Guides</h2>
            </div>
            <a href="<?php echo esc_url(fintechpro_blog_url()); ?>" class="fw-btn-border">All Articles →</a>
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
        <div class="fw-rule"><span class="fw-rule-t">Our Editorial Approach</span><div class="fw-rule-l"></div></div>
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
        <p style="font-size:.84rem;color:var(--text-dim);margin-bottom:0">Short answers to common fintech questions.</p>
        <div class="fw-faq-grid">
            <?php $faqs = [
                ['What is fintech and why does it matter in 2026?','Fintech (financial technology) refers to technology-driven innovation in financial services — mobile banking, digital payments, cryptocurrency, robo-advisors, and AI-powered lending. It matters because it changes how people pay, borrow, save and invest — and because AI, embedded finance and real-time payment systems are reshaping how banks and fintechs build their products.'],
                ['How does decentralised finance (DeFi) work?','DeFi uses blockchain smart contracts to replicate traditional financial services — lending, borrowing, trading — without bank intermediaries. Users interact with protocols via crypto wallets, earning yields or accessing credit using digital assets as collateral. Well-known protocols include Aave, Uniswap and Sky (formerly MakerDAO). DeFi carries real risks, including smart-contract bugs, volatile collateral and limited consumer protection.'],
                ['What are neobanks and how do they differ from traditional banks?','Neobanks are digital-only financial institutions with no physical branches. They offer banking services through mobile apps, often with lower fees and faster onboarding. Some hold their own banking licence; others partner with a licensed bank that holds customer deposits, so it is worth checking how your money is protected. Leading examples include Revolut, Chime, Monzo, and N26.'],
                ['What is open banking and who benefits from it?','Open banking lets consumers securely share financial data with third-party providers via regulated APIs. In the EU (under PSD2) and the UK, regulation requires banks to offer this access with the customer\'s consent. It enables account aggregation apps, faster income verification for loans and pay-by-bank checkouts.'],
                ['How is AI changing financial services in 2026?','AI is widely used for fraud detection, credit decisions, customer service, compliance checks and back-office automation. Newer "agentic" AI systems can carry out multi-step tasks, which is why regulators are focusing on consent, oversight and accountability.'],
                ['What is embedded finance and why is it growing?','Embedded finance integrates financial services directly into non-financial platforms via Banking-as-a-Service APIs. A rideshare app offering driver loans or an online store offering pay-later financing at checkout are both examples. It is growing because platforms can offer financial products at the moment customers need them.'],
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
        <?php fintechpro_newsletter_form_lg(); ?>
        <?php fintechpro_newsletter_proof(); ?>
    </div>
</section>

<?php get_footer(); ?>
