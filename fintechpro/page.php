<?php
/**
 * Generic Page Template — renders Page Builder sections if any exist,
 * otherwise falls back to the block editor content.
 */
get_header();

while ( have_posts() ) :
    the_post();
    $sections = fw_get_page_sections( get_the_ID() );
    if ( empty($sections) ) :
        fintechpro_topics_strip();
        echo '<div class="fw-single">';
        echo '<header class="fw-single-header"><h1 class="fw-single-title">' . get_the_title() . '</h1></header>';
        echo '<div class="fw-content">';
        the_content();
        echo '</div></div>';
    else :
        fw_render_sections( get_the_ID() );
    endif;
endwhile;

get_footer();
