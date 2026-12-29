<?php
/**
 * Template Name: About Page
 *
 * Renders using the Universal Page Builder.
 * Edit sections in Pages → About Us → Page Builder panel.
 * Load the "About Us Page" template to restore all default content.
 */
get_header();

while ( have_posts() ) :
    the_post();
    $sections = fw_get_page_sections( get_the_ID() );
    if ( empty( $sections ) ) :
        // Prompt to load template if no sections set yet
        if ( current_user_can('edit_pages') ) :
            echo '<div style="max-width:600px;margin:80px auto;padding:32px;background:#0d1c2e;border:1px solid rgba(201,168,76,.3);border-radius:10px;text-align:center;font-family:sans-serif">';
            echo '<div style="font-size:2rem;margin-bottom:16px">👥</div>';
            echo '<h2 style="color:#f0ead8;font-size:1.2rem;margin-bottom:10px">About page has no sections yet</h2>';
            echo '<p style="color:#687888;font-size:.88rem;margin-bottom:20px">Open this page in the WordPress editor, scroll to the <strong style="color:#c9a84c">🔧 Page Builder</strong> panel, select <strong style="color:#c9a84c">👥 About Us Page</strong> from the template dropdown, and click <strong style="color:#c9a84c">Load Template</strong>.</p>';
            echo '<a href="' . esc_url(get_edit_post_link()) . '" style="display:inline-block;padding:10px 22px;background:#c9a84c;color:#07111e;border-radius:4px;font-weight:600;font-size:.85rem;text-decoration:none">Edit This Page →</a>';
            echo '</div>';
        endif;
    else :
        fw_render_sections( get_the_ID() );
    endif;
endwhile;

get_footer();
