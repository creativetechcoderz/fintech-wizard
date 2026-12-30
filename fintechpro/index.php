<?php get_header(); ?>
<?php fintechpro_breaking_bar(); ?>
<?php fintechpro_topics_strip(); ?>

<div class="fw-wrap">
    <div class="fw-archive-header">
        <?php if (is_category()) : ?>
            <div class="fw-rule" style="margin-bottom:12px">
                <span class="fw-rule-t">
                    <?php echo esc_html(fintechpro_cat_icon(get_queried_object()->slug)); ?>
                    <?php single_cat_title(); ?>
                </span>
                <div class="fw-rule-l"></div>
            </div>
            <h1 class="fw-archive-title"><?php single_cat_title(); ?></h1>
            <?php if (category_description()) : ?>
                <div class="fw-archive-desc"><?php echo category_description(); ?></div>
            <?php endif; ?>
        <?php elseif (is_author()) :
            $au = get_queried_object();
            $au_id = $au instanceof WP_User ? (int) $au->ID : 0; ?>
            <div class="fw-rule" style="margin-bottom:12px">
                <span class="fw-rule-t">Author</span><div class="fw-rule-l"></div>
            </div>
            <div class="fw-author-box" style="margin:0">
                <div class="fw-author-box-av" aria-hidden="true"><?php echo esc_html(fintechpro_author_initials($au_id)); ?></div>
                <div>
                    <h1 class="fw-archive-title" style="margin:0 0 6px"><?php echo esc_html($au_id ? get_the_author_meta('display_name', $au_id) : ''); ?></h1>
                    <?php $bio = $au_id ? get_the_author_meta('description', $au_id) : ''; if ($bio) : ?>
                        <p class="fw-archive-desc" style="margin:0"><?php echo esc_html($bio); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <h2 class="fw-rule-t" style="margin:28px 0 0;font-size:.7rem">Articles by <?php echo esc_html($au_id ? get_the_author_meta('display_name', $au_id) : ''); ?></h2>
        <?php elseif (is_search()) : ?>
            <h1 class="fw-archive-title">Search: "<?php the_search_query(); ?>"</h1>
            <p class="fw-archive-desc"><?php printf('%d results found.', $wp_query->found_posts); ?></p>
        <?php else : ?>
            <div class="fw-rule" style="margin-bottom:12px">
                <span class="fw-rule-t">All Intelligence</span><div class="fw-rule-l"></div>
            </div>
            <h1 class="fw-archive-title">Latest Fintech Intelligence</h1>
            <p class="fw-archive-desc">Plain-English analysis of cryptocurrency, digital payments, AI in finance, banking and regulation.</p>
        <?php endif; ?>
    </div>

    <?php if (have_posts()) : ?>
    <div class="fw-posts-grid">
        <?php while (have_posts()) : the_post();
            $pid   = get_the_ID();
            $cats  = get_the_category($pid);
            $cat   = $cats ? $cats[0] : null;
            $icon  = fintechpro_post_icon($pid);
            $rt    = fintechpro_read_time($pid);
        ?>
        <a href="<?php the_permalink(); ?>" class="fw-post-card" data-reveal>
            <div class="fw-pc-img">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('fw-card'); ?>
                <?php else : ?>
                    <span class="fw-pc-img-placeholder"><?php echo esc_html($icon); ?></span>
                <?php endif; ?>
            </div>
            <div class="fw-pc-body">
                <div class="fw-pc-cat"><?php echo esc_html($icon); ?> <?php echo $cat ? esc_html($cat->name) : 'Fintech'; ?></div>
                <div class="fw-pc-title"><?php the_title(); ?></div>
                <div class="fw-pc-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 28, '…'); ?></div>
                <div class="fw-pc-meta">
                    <span><?php echo esc_html(get_the_author()); ?></span>
                    <span style="opacity:.28">·</span>
                    <span><?php echo get_the_date('M j, Y'); ?></span>
                    <span style="opacity:.28">·</span>
                    <span><?php echo $rt; ?> min read</span>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <div class="fw-pagination">
        <?php
        echo paginate_links([
            'prev_text' => '‹',
            'next_text' => '›',
            'type'      => 'list',
        ]);
        ?>
    </div>

    <?php else : ?>
    <div style="padding:80px 0;text-align:center">
        <div style="font-size:3rem;margin-bottom:16px">📰</div>
        <h2 style="font:700 1.3rem/1 var(--ff-d);color:var(--cream);margin-bottom:8px">No articles yet</h2>
        <p style="font-size:.875rem;color:var(--text-dim)">Check back soon — expert coverage is coming.</p>
    </div>
    <?php endif; ?>
</div>

<?php fintechpro_newsletter_section(); ?>
<?php get_footer(); ?>
