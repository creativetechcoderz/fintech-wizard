<?php get_header(); ?>

<?php fintechpro_breaking_bar(); ?>
<?php fintechpro_topics_strip(); ?>

<?php while (have_posts()) : the_post();
    $post_id  = get_the_ID();
    $cats     = get_the_category($post_id);
    $cat      = $cats ? $cats[0] : null;
    $icon     = fintechpro_post_icon($post_id);
    $init     = get_post_meta($post_id, '_fw_author_init', true) ?: fintechpro_author_initials((int) get_the_author_meta('ID'));
    $role     = get_post_meta($post_id, '_fw_author_role', true);
    $rt       = fintechpro_read_time($post_id);
    $author_id = (int) get_the_author_meta('ID');
    $bio       = trim((string) get_the_author_meta('description'));
    // Show "Updated" only for meaningful revisions (more than a day after publishing).
    $updated   = (get_post_modified_time('U', true) - get_post_time('U', true)) > DAY_IN_SECONDS;
?>
<article class="fw-single">

    <!-- Header -->
    <header class="fw-single-header">
        <div class="fw-single-cat-bar">
            <?php if ($cat) : ?>
                <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>">
                    <?php echo esc_html($icon . ' ' . $cat->name); ?>
                </a>
                <span class="fw-sep">·</span>
            <?php endif; ?>
            <time class="fw-date" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('F j, Y')); ?></time>
            <?php if ($updated) : ?>
                <span class="fw-sep">·</span>
                <span class="fw-date">Updated <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date('F j, Y')); ?></time></span>
            <?php endif; ?>
            <span class="fw-sep">·</span>
            <span class="fw-date"><?php echo (int) $rt; ?> min read</span>
        </div>

        <h1 class="fw-single-title"><?php the_title(); ?></h1>

        <?php if (has_excerpt()) : ?>
            <div class="fw-single-lead"><?php the_excerpt(); ?></div>
        <?php endif; ?>

        <div class="fw-single-author-bar">
            <div class="fw-av"><?php echo esc_html($init); ?></div>
            <div>
                <a class="fw-single-author-name" href="<?php echo esc_url(get_author_posts_url($author_id)); ?>" rel="author"><?php echo esc_html(get_the_author()); ?></a>
                <?php if ($role) : ?><div class="fw-single-author-role"><?php echo esc_html($role); ?></div><?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    <?php if (has_post_thumbnail()) : ?>
        <div style="border-radius:var(--r-lg);overflow:hidden;margin-bottom:36px">
            <?php the_post_thumbnail('fw-hero', ['style' => 'width:100%;height:auto']); ?>
        </div>
    <?php endif; ?>

    <!-- Content -->
    <div class="fw-content">
        <?php the_content(); ?>
    </div>

    <!-- Author box -->
    <?php if ($bio) : ?>
    <aside class="fw-author-box" aria-label="About the author">
        <div class="fw-av"><?php echo esc_html($init); ?></div>
        <div>
            <div class="fw-author-box-kicker">About the author</div>
            <a class="fw-author-box-name" href="<?php echo esc_url(get_author_posts_url($author_id)); ?>" rel="author"><?php echo esc_html(get_the_author()); ?></a>
            <?php if ($role) : ?><div class="fw-single-author-role"><?php echo esc_html($role); ?></div><?php endif; ?>
            <p class="fw-author-box-bio"><?php echo esc_html($bio); ?></p>
        </div>
    </aside>
    <?php endif; ?>

    <!-- Tags -->
    <?php $tags = get_the_tags(); if ($tags) : ?>
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:36px;padding-top:24px;border-top:1px solid var(--border)">
        <?php foreach ($tags as $tag) : ?>
        <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
           style="font:500 .68rem/1 var(--ff-m);padding:5px 11px;border:1px solid var(--border-2);border-radius:var(--r);color:var(--text-dim);transition:all .15s"
           onmouseover="this.style.color='var(--gold)';this.style.borderColor='var(--gold-bdr)'"
           onmouseout="this.style.color='var(--text-dim)';this.style.borderColor='var(--border-2)'">
            #<?php echo esc_html($tag->name); ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Related Posts -->
    <?php if ($cat) :
        $related = new WP_Query([
            'posts_per_page'      => 3,
            'category__in'        => [$cat->term_id],
            'post__not_in'        => [$post_id],
            'orderby'             => 'rand',
            'ignore_sticky_posts' => true,
        ]);
        if ($related->have_posts()) :
    ?>
    <div style="margin-top:48px;padding-top:32px;border-top:1px solid var(--border)">
        <div class="fw-rule"><span class="fw-rule-t">Related Articles</span><div class="fw-rule-l"></div></div>
        <div class="fw-intel-grid">
            <?php while ($related->have_posts()) : $related->the_post();
                $rpid  = get_the_ID();
                $rcats = get_the_category($rpid);
                $rcat  = $rcats ? $rcats[0] : null;
                $ricon = fintechpro_post_icon($rpid);
                $rrt   = fintechpro_read_time($rpid);
            ?>
            <a href="<?php the_permalink(); ?>" class="fw-intel-card">
                <div class="fw-ic-top">
                    <?php if (has_post_thumbnail()) : the_post_thumbnail('fw-thumb', ['style' => 'position:absolute;inset:0;width:100%;height:100%;object-fit:cover']); ?>
                    <?php else : ?>
                        <div class="fw-ic-glow"><?php echo esc_html($ricon); ?></div>
                    <?php endif; ?>
                    <span class="fw-ic-tag" style="color:var(--teal)"><?php echo $rcat ? esc_html($rcat->name) : 'Fintech'; ?></span>
                </div>
                <div class="fw-ic-body">
                    <div class="fw-ic-title"><?php the_title(); ?></div>
                    <div class="fw-ic-foot">
                        <span><?php echo esc_html(get_the_author()); ?> · <?php echo $rrt; ?> min</span>
                        <span class="fw-ic-arrow">→</span>
                    </div>
                </div>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
    <?php endif; endif; ?>

</article>

<?php endwhile; ?>

<?php fintechpro_newsletter_section(); ?>
<?php get_footer(); ?>
