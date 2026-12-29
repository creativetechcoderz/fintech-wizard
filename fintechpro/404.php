<?php get_header(); ?>
<div class="fw-404">
    <div class="fw-404-num">404</div>
    <h1 class="fw-404-title">Page Not Found</h1>
    <p class="fw-404-text">The page you're looking for doesn't exist or has been moved. Try browsing our latest fintech intelligence below.</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="fw-btn-gold" style="display:inline-flex;align-items:center;gap:8px">
        Back to Homepage
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </a>
</div>
<?php fintechpro_newsletter_section(); ?>
<?php get_footer(); ?>
