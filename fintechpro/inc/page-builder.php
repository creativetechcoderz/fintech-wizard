<?php
/**
 * FintechPro Universal Page Builder
 *
 * Adds a "Page Sections" panel to EVERY page in WordPress.
 * Choose which sections appear, edit their content, reorder them.
 * Includes pre-built templates for Contact, Advertise, Write For Us.
 *
 * Helper: fw_page_opt( $page_id, 'section_key' )
 */

defined('ABSPATH') || exit;

/* ════════════════════════════════════════════════════════════════════
   SECTION REGISTRY — defines every available section
   ════════════════════════════════════════════════════════════════════ */
function fw_section_registry(): array {
    return [

        'hero' => [
            'label'  => '🦸 Page Hero',
            'hint'   => 'Full-width hero with headline, subtitle, and optional buttons',
            'fields' => [
                ['key' => 'kicker',    'label' => 'Eyebrow / Kicker',    'type' => 'text',     'ph' => 'e.g. Get In Touch'],
                ['key' => 'headline',  'label' => 'Headline',             'type' => 'text',     'ph' => 'Main headline'],
                ['key' => 'subtext',   'label' => 'Subtext / Lead',       'type' => 'textarea', 'ph' => 'Description below headline'],
                ['key' => 'btn1_text', 'label' => 'Button 1 Text',        'type' => 'text',     'ph' => 'Get Started'],
                ['key' => 'btn1_url',  'label' => 'Button 1 URL',         'type' => 'text',     'ph' => '/contact'],
                ['key' => 'btn1_style','label' => 'Button 1 Style',       'type' => 'select',   'options' => ['gold' => 'Gold (Primary)', 'ghost' => 'Ghost (Outline)']],
                ['key' => 'btn2_text', 'label' => 'Button 2 Text',        'type' => 'text',     'ph' => 'Learn More'],
                ['key' => 'btn2_url',  'label' => 'Button 2 URL',         'type' => 'text',     'ph' => '/about'],
                ['key' => 'btn2_style','label' => 'Button 2 Style',       'type' => 'select',   'options' => ['ghost' => 'Ghost (Outline)', 'gold' => 'Gold (Primary)']],
            ],
        ],

        'stats_row' => [
            'label'  => '📊 Stats Row',
            'hint'   => '4 headline statistics in a row',
            'fields' => [
                ['key' => 'stat1_num', 'label' => 'Stat 1 — Number', 'type' => 'text', 'ph' => '50K+'],
                ['key' => 'stat1_lbl', 'label' => 'Stat 1 — Label',  'type' => 'text', 'ph' => 'Monthly Readers'],
                ['key' => 'stat2_num', 'label' => 'Stat 2 — Number', 'type' => 'text', 'ph' => '500+'],
                ['key' => 'stat2_lbl', 'label' => 'Stat 2 — Label',  'type' => 'text', 'ph' => 'Articles'],
                ['key' => 'stat3_num', 'label' => 'Stat 3 — Number', 'type' => 'text', 'ph' => '140+'],
                ['key' => 'stat3_lbl', 'label' => 'Stat 3 — Label',  'type' => 'text', 'ph' => 'Countries'],
                ['key' => 'stat4_num', 'label' => 'Stat 4 — Number', 'type' => 'text', 'ph' => '2019'],
                ['key' => 'stat4_lbl', 'label' => 'Stat 4 — Label',  'type' => 'text', 'ph' => 'Founded'],
            ],
        ],

        'text_block' => [
            'label'  => '📝 Text Block',
            'hint'   => 'Heading + rich paragraph text (supports basic HTML)',
            'fields' => [
                ['key' => 'heading', 'label' => 'Heading',   'type' => 'text',     'ph' => 'Section heading'],
                ['key' => 'body',    'label' => 'Body text', 'type' => 'richtext', 'ph' => 'Content…'],
            ],
        ],

        'two_col' => [
            'label'  => '◫ Two Columns',
            'hint'   => 'Split layout: heading + text on left, content/list on right',
            'fields' => [
                ['key' => 'kicker',      'label' => 'Eyebrow',               'type' => 'text',     'ph' => 'Section label'],
                ['key' => 'heading',     'label' => 'Left Heading',           'type' => 'text',     'ph' => 'Main heading'],
                ['key' => 'left_body',   'label' => 'Left Body',              'type' => 'textarea', 'ph' => 'Paragraph text…'],
                ['key' => 'btn_text',    'label' => 'Left Button Text',       'type' => 'text',     'ph' => 'Learn more'],
                ['key' => 'btn_url',     'label' => 'Left Button URL',        'type' => 'text',     'ph' => '/contact'],
                ['key' => 'right_title', 'label' => 'Right Panel Title',      'type' => 'text',     'ph' => 'What we offer'],
                ['key' => 'right_items', 'label' => 'Right Items (one per line)', 'type' => 'textarea', 'ph' => "✓ Item one\n✓ Item two\n✓ Item three"],
            ],
        ],

        'cards_3' => [
            'label'  => '🃏 3-Column Cards',
            'hint'   => 'Three cards with icon, title and description',
            'fields' => [
                ['key' => 'kicker',   'label' => 'Eyebrow',       'type' => 'text', 'ph' => 'Section label'],
                ['key' => 'heading',  'label' => 'Section Heading','type' => 'text', 'ph' => 'Main heading'],
                ['key' => 'subtext',  'label' => 'Subtext',        'type' => 'text', 'ph' => 'Optional description'],
                ['key' => 'c1_icon',  'label' => 'Card 1 Icon',    'type' => 'text', 'ph' => '🎯'],
                ['key' => 'c1_title', 'label' => 'Card 1 Title',   'type' => 'text', 'ph' => 'Title'],
                ['key' => 'c1_desc',  'label' => 'Card 1 Desc',    'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 'c2_icon',  'label' => 'Card 2 Icon',    'type' => 'text', 'ph' => '📊'],
                ['key' => 'c2_title', 'label' => 'Card 2 Title',   'type' => 'text', 'ph' => 'Title'],
                ['key' => 'c2_desc',  'label' => 'Card 2 Desc',    'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 'c3_icon',  'label' => 'Card 3 Icon',    'type' => 'text', 'ph' => '🚀'],
                ['key' => 'c3_title', 'label' => 'Card 3 Title',   'type' => 'text', 'ph' => 'Title'],
                ['key' => 'c3_desc',  'label' => 'Card 3 Desc',    'type' => 'textarea', 'ph' => 'Description…'],
            ],
        ],

        'cards_4' => [
            'label'  => '🃏 4-Column Cards',
            'hint'   => 'Four cards with icon, title, description',
            'fields' => [
                ['key' => 'kicker',   'label' => 'Eyebrow',       'type' => 'text', 'ph' => 'Section label'],
                ['key' => 'heading',  'label' => 'Section Heading','type' => 'text', 'ph' => 'Main heading'],
                ['key' => 'c1_icon',  'label' => 'Card 1 Icon',    'type' => 'text', 'ph' => '🎯'],
                ['key' => 'c1_title', 'label' => 'Card 1 Title',   'type' => 'text', 'ph' => 'Title'],
                ['key' => 'c1_desc',  'label' => 'Card 1 Desc',    'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 'c2_icon',  'label' => 'Card 2 Icon',    'type' => 'text', 'ph' => '📊'],
                ['key' => 'c2_title', 'label' => 'Card 2 Title',   'type' => 'text', 'ph' => 'Title'],
                ['key' => 'c2_desc',  'label' => 'Card 2 Desc',    'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 'c3_icon',  'label' => 'Card 3 Icon',    'type' => 'text', 'ph' => '🚀'],
                ['key' => 'c3_title', 'label' => 'Card 3 Title',   'type' => 'text', 'ph' => 'Title'],
                ['key' => 'c3_desc',  'label' => 'Card 3 Desc',    'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 'c4_icon',  'label' => 'Card 4 Icon',    'type' => 'text', 'ph' => '🔄'],
                ['key' => 'c4_title', 'label' => 'Card 4 Title',   'type' => 'text', 'ph' => 'Title'],
                ['key' => 'c4_desc',  'label' => 'Card 4 Desc',    'type' => 'textarea', 'ph' => 'Description…'],
            ],
        ],

        'contact_form' => [
            'label'  => '📨 Contact Form',
            'hint'   => 'Contact details + inquiry form (sends to admin email)',
            'fields' => [
                ['key' => 'kicker',       'label' => 'Eyebrow',              'type' => 'text',     'ph' => 'Get In Touch'],
                ['key' => 'heading',      'label' => 'Heading',              'type' => 'text',     'ph' => 'Contact FintechWizard'],
                ['key' => 'subtext',      'label' => 'Subtext',              'type' => 'textarea', 'ph' => 'Describe who to contact…'],
                ['key' => 'email_gen',    'label' => 'General email',        'type' => 'text',     'ph' => 'hello@fintech-wizard.com'],
                ['key' => 'email_edit',   'label' => 'Editorial email',      'type' => 'text',     'ph' => 'editorial@fintech-wizard.com'],
                ['key' => 'email_pr',     'label' => 'PR / Press email',     'type' => 'text',     'ph' => 'press@fintech-wizard.com'],
                ['key' => 'email_ads',    'label' => 'Advertising email',    'type' => 'text',     'ph' => 'advertise@fintech-wizard.com'],
                ['key' => 'response_time','label' => 'Response time note',   'type' => 'text',     'ph' => 'We aim to respond within 2 business days.'],
            ],
        ],

        'faq' => [
            'label'  => '❓ FAQ Accordion',
            'hint'   => 'Up to 6 collapsible Q&A items',
            'fields' => [
                ['key' => 'heading', 'label' => 'Section Heading', 'type' => 'text', 'ph' => 'Frequently Asked Questions'],
                ['key' => 'q1', 'label' => 'Q1', 'type' => 'text',     'ph' => 'Question…'],
                ['key' => 'a1', 'label' => 'A1', 'type' => 'textarea', 'ph' => 'Answer…'],
                ['key' => 'q2', 'label' => 'Q2', 'type' => 'text',     'ph' => 'Question…'],
                ['key' => 'a2', 'label' => 'A2', 'type' => 'textarea', 'ph' => 'Answer…'],
                ['key' => 'q3', 'label' => 'Q3', 'type' => 'text',     'ph' => 'Question…'],
                ['key' => 'a3', 'label' => 'A3', 'type' => 'textarea', 'ph' => 'Answer…'],
                ['key' => 'q4', 'label' => 'Q4', 'type' => 'text',     'ph' => 'Question…'],
                ['key' => 'a4', 'label' => 'A4', 'type' => 'textarea', 'ph' => 'Answer…'],
                ['key' => 'q5', 'label' => 'Q5', 'type' => 'text',     'ph' => 'Question…'],
                ['key' => 'a5', 'label' => 'A5', 'type' => 'textarea', 'ph' => 'Answer…'],
                ['key' => 'q6', 'label' => 'Q6', 'type' => 'text',     'ph' => 'Question…'],
                ['key' => 'a6', 'label' => 'A6', 'type' => 'textarea', 'ph' => 'Answer…'],
            ],
        ],

        'cta_banner' => [
            'label'  => '📣 CTA Banner',
            'hint'   => 'Full-width call-to-action with up to 3 buttons',
            'fields' => [
                ['key' => 'badge',     'label' => 'Badge label',     'type' => 'text',     'ph' => 'Work With Us'],
                ['key' => 'heading',   'label' => 'Heading',         'type' => 'text',     'ph' => 'Ready to get started?'],
                ['key' => 'subtext',   'label' => 'Subtext',         'type' => 'textarea', 'ph' => 'Short description…'],
                ['key' => 'btn1_text', 'label' => 'Button 1 Text',   'type' => 'text',     'ph' => 'Contact Us →'],
                ['key' => 'btn1_url',  'label' => 'Button 1 URL',    'type' => 'text',     'ph' => '/contact'],
                ['key' => 'btn2_text', 'label' => 'Button 2 Text',   'type' => 'text',     'ph' => 'Subscribe Free'],
                ['key' => 'btn2_url',  'label' => 'Button 2 URL',    'type' => 'text',     'ph' => '/newsletter'],
                ['key' => 'btn3_text', 'label' => 'Button 3 Text',   'type' => 'text',     'ph' => ''],
                ['key' => 'btn3_url',  'label' => 'Button 3 URL',    'type' => 'text',     'ph' => ''],
            ],
        ],

        'packages' => [
            'label'  => '💰 Pricing / Packages',
            'hint'   => '3 advertising or service tiers',
            'fields' => [
                ['key' => 'kicker',   'label' => 'Eyebrow',            'type' => 'text', 'ph' => 'Advertising Packages'],
                ['key' => 'heading',  'label' => 'Heading',            'type' => 'text', 'ph' => 'Choose Your Package'],
                ['key' => 'subtext',  'label' => 'Subtext',            'type' => 'text', 'ph' => 'All packages include…'],
                // Package 1
                ['key' => 'p1_name',  'label' => 'Package 1 Name',    'type' => 'text',     'ph' => 'Newsletter Sponsor'],
                ['key' => 'p1_price', 'label' => 'Package 1 Price',   'type' => 'text',     'ph' => '$1,200/month'],
                ['key' => 'p1_tag',   'label' => 'Package 1 Tag',     'type' => 'text',     'ph' => 'Most Popular'],
                ['key' => 'p1_desc',  'label' => 'Package 1 Desc',    'type' => 'textarea', 'ph' => 'One line per bullet…'],
                ['key' => 'p1_cta',   'label' => 'Package 1 CTA',     'type' => 'text',     'ph' => 'Get Started →'],
                // Package 2
                ['key' => 'p2_name',  'label' => 'Package 2 Name',    'type' => 'text',     'ph' => 'Display Advertising'],
                ['key' => 'p2_price', 'label' => 'Package 2 Price',   'type' => 'text',     'ph' => '$800/month'],
                ['key' => 'p2_tag',   'label' => 'Package 2 Tag',     'type' => 'text',     'ph' => ''],
                ['key' => 'p2_desc',  'label' => 'Package 2 Desc',    'type' => 'textarea', 'ph' => 'One line per bullet…'],
                ['key' => 'p2_cta',   'label' => 'Package 2 CTA',     'type' => 'text',     'ph' => 'Get Started →'],
                // Package 3
                ['key' => 'p3_name',  'label' => 'Package 3 Name',    'type' => 'text',     'ph' => 'Sponsored Content'],
                ['key' => 'p3_price', 'label' => 'Package 3 Price',   'type' => 'text',     'ph' => '$2,000/article'],
                ['key' => 'p3_tag',   'label' => 'Package 3 Tag',     'type' => 'text',     'ph' => ''],
                ['key' => 'p3_desc',  'label' => 'Package 3 Desc',    'type' => 'textarea', 'ph' => 'One line per bullet…'],
                ['key' => 'p3_cta',   'label' => 'Package 3 CTA',     'type' => 'text',     'ph' => 'Get Started →'],
                ['key' => 'contact_url', 'label' => 'Contact page URL', 'type' => 'text',   'ph' => '/contact'],
            ],
        ],

        'team_grid' => [
            'label'  => '👥 Team Grid',
            'hint'   => 'Up to 6 team member cards with bio and topic tags',
            'fields' => [
                ['key' => 'kicker',     'label' => 'Eyebrow',          'type' => 'text', 'ph' => 'Our Editorial Team'],
                ['key' => 'heading',    'label' => 'Section Heading',   'type' => 'text', 'ph' => 'The People Behind FintechWizard'],
                ['key' => 'subtext',    'label' => 'Subtext',           'type' => 'text', 'ph' => 'Industry experts, not generalist journalists.'],
                // Member 1
                ['key' => 'm1_init',  'label' => 'Member 1 Initials', 'type' => 'text',     'ph' => 'AK'],
                ['key' => 'm1_color', 'label' => 'Member 1 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#c9a84c,#8a6020)'],
                ['key' => 'm1_name',  'label' => 'Member 1 Name',     'type' => 'text',     'ph' => 'Alex Kumar'],
                ['key' => 'm1_role',  'label' => 'Member 1 Role',     'type' => 'text',     'ph' => 'Editor-in-Chief & Founder'],
                ['key' => 'm1_cred',  'label' => 'Member 1 Creds',    'type' => 'text',     'ph' => 'Former Goldman Sachs · Stripe · CFA'],
                ['key' => 'm1_bio',   'label' => 'Member 1 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm1_tags',  'label' => 'Member 1 Tags',     'type' => 'text',     'ph' => 'Payments, Open Banking, AI in Finance'],
                // Member 2
                ['key' => 'm2_init',  'label' => 'Member 2 Initials', 'type' => 'text',     'ph' => 'SC'],
                ['key' => 'm2_color', 'label' => 'Member 2 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#f7931a,#a85a00)'],
                ['key' => 'm2_name',  'label' => 'Member 2 Name',     'type' => 'text',     'ph' => 'Sarah Chen'],
                ['key' => 'm2_role',  'label' => 'Member 2 Role',     'type' => 'text',     'ph' => 'Crypto & Blockchain Editor'],
                ['key' => 'm2_cred',  'label' => 'Member 2 Creds',    'type' => 'text',     'ph' => 'Former Coinbase Research'],
                ['key' => 'm2_bio',   'label' => 'Member 2 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm2_tags',  'label' => 'Member 2 Tags',     'type' => 'text',     'ph' => 'DeFi, Crypto Markets, CBDCs'],
                // Member 3
                ['key' => 'm3_init',  'label' => 'Member 3 Initials', 'type' => 'text',     'ph' => 'JM'],
                ['key' => 'm3_color', 'label' => 'Member 3 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#17b9ab,#0d6e68)'],
                ['key' => 'm3_name',  'label' => 'Member 3 Name',     'type' => 'text',     'ph' => 'James Mitchell'],
                ['key' => 'm3_role',  'label' => 'Member 3 Role',     'type' => 'text',     'ph' => 'Payments & Banking Editor'],
                ['key' => 'm3_cred',  'label' => 'Member 3 Creds',    'type' => 'text',     'ph' => 'Former Visa · Adyen'],
                ['key' => 'm3_bio',   'label' => 'Member 3 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm3_tags',  'label' => 'Member 3 Tags',     'type' => 'text',     'ph' => 'Card Networks, Real-Time Payments'],
                // Member 4
                ['key' => 'm4_init',  'label' => 'Member 4 Initials', 'type' => 'text',     'ph' => 'PR'],
                ['key' => 'm4_color', 'label' => 'Member 4 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#e04e4e,#8a1c1c)'],
                ['key' => 'm4_name',  'label' => 'Member 4 Name',     'type' => 'text',     'ph' => 'Priya Rao'],
                ['key' => 'm4_role',  'label' => 'Member 4 Role',     'type' => 'text',     'ph' => 'RegTech & Compliance Analyst'],
                ['key' => 'm4_cred',  'label' => 'Member 4 Creds',    'type' => 'text',     'ph' => 'Former FCA · Barclays · LLB'],
                ['key' => 'm4_bio',   'label' => 'Member 4 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm4_tags',  'label' => 'Member 4 Tags',     'type' => 'text',     'ph' => 'AML/KYC, MiCA, Basel IV'],
                // Member 5
                ['key' => 'm5_init',  'label' => 'Member 5 Initials', 'type' => 'text',     'ph' => 'TN'],
                ['key' => 'm5_color', 'label' => 'Member 5 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#28c78a,#0f7a52)'],
                ['key' => 'm5_name',  'label' => 'Member 5 Name',     'type' => 'text',     'ph' => 'Tom Nielsen'],
                ['key' => 'm5_role',  'label' => 'Member 5 Role',     'type' => 'text',     'ph' => 'WealthTech Writer'],
                ['key' => 'm5_cred',  'label' => 'Member 5 Creds',    'type' => 'text',     'ph' => 'Former Vanguard · Robinhood'],
                ['key' => 'm5_bio',   'label' => 'Member 5 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm5_tags',  'label' => 'Member 5 Tags',     'type' => 'text',     'ph' => 'Robo-Advisors, ETFs, ESG'],
                // Member 6
                ['key' => 'm6_init',  'label' => 'Member 6 Initials', 'type' => 'text',     'ph' => 'LW'],
                ['key' => 'm6_color', 'label' => 'Member 6 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#5b9ef7,#1a4a9e)'],
                ['key' => 'm6_name',  'label' => 'Member 6 Name',     'type' => 'text',     'ph' => 'Lisa Wong'],
                ['key' => 'm6_role',  'label' => 'Member 6 Role',     'type' => 'text',     'ph' => 'Digital Payments Reporter'],
                ['key' => 'm6_cred',  'label' => 'Member 6 Creds',    'type' => 'text',     'ph' => 'Former PayPal · Block'],
                ['key' => 'm6_bio',   'label' => 'Member 6 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm6_tags',  'label' => 'Member 6 Tags',     'type' => 'text',     'ph' => 'BNPL, Cross-Border, SMB'],
            ],
        ],

        'timeline' => [
            'label'  => '📅 Timeline',
            'hint'   => 'Vertical milestone timeline with up to 6 events',
            'fields' => [
                ['key' => 'kicker',  'label' => 'Eyebrow',        'type' => 'text', 'ph' => 'Our History'],
                ['key' => 'heading', 'label' => 'Left Heading',   'type' => 'text', 'ph' => 'From Frustration to a Publication'],
                ['key' => 'subtext', 'label' => 'Left Subtext',   'type' => 'textarea', 'ph' => 'The story of how we got here…'],
                ['key' => 'y1', 'label' => 'Year 1',   'type' => 'text',     'ph' => '2019'],
                ['key' => 't1', 'label' => 'Title 1',  'type' => 'text',     'ph' => 'FintechWizard Launches'],
                ['key' => 'd1', 'label' => 'Detail 1', 'type' => 'textarea', 'ph' => 'What happened…'],
                ['key' => 'y2', 'label' => 'Year 2',   'type' => 'text',     'ph' => '2020'],
                ['key' => 't2', 'label' => 'Title 2',  'type' => 'text',     'ph' => 'First Full-Time Hires'],
                ['key' => 'd2', 'label' => 'Detail 2', 'type' => 'textarea', 'ph' => 'What happened…'],
                ['key' => 'y3', 'label' => 'Year 3',   'type' => 'text',     'ph' => '2021'],
                ['key' => 't3', 'label' => 'Title 3',  'type' => 'text',     'ph' => '10,000 Subscribers'],
                ['key' => 'd3', 'label' => 'Detail 3', 'type' => 'textarea', 'ph' => 'What happened…'],
                ['key' => 'y4', 'label' => 'Year 4',   'type' => 'text',     'ph' => '2022'],
                ['key' => 't4', 'label' => 'Title 4',  'type' => 'text',     'ph' => ''],
                ['key' => 'd4', 'label' => 'Detail 4', 'type' => 'textarea', 'ph' => ''],
                ['key' => 'y5', 'label' => 'Year 5',   'type' => 'text',     'ph' => '2023'],
                ['key' => 't5', 'label' => 'Title 5',  'type' => 'text',     'ph' => ''],
                ['key' => 'd5', 'label' => 'Detail 5', 'type' => 'textarea', 'ph' => ''],
                ['key' => 'y6', 'label' => 'Year 6',   'type' => 'text',     'ph' => '2026'],
                ['key' => 't6', 'label' => 'Title 6',  'type' => 'text',     'ph' => ''],
                ['key' => 'd6', 'label' => 'Detail 6', 'type' => 'textarea', 'ph' => ''],
            ],
        ],

        'values_grid' => [
            'label'  => '💎 Values Grid',
            'hint'   => '2×2 grid of company values with icon, title, description',
            'fields' => [
                ['key' => 'kicker',   'label' => 'Eyebrow',       'type' => 'text', 'ph' => 'Our Values'],
                ['key' => 'heading',  'label' => 'Heading',        'type' => 'text', 'ph' => 'What We Stand For'],
                ['key' => 'v1_icon',  'label' => 'Value 1 Icon',   'type' => 'text', 'ph' => '🎓'],
                ['key' => 'v1_title', 'label' => 'Value 1 Title',  'type' => 'text', 'ph' => 'Expertise First'],
                ['key' => 'v1_desc',  'label' => 'Value 1 Desc',   'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 'v2_icon',  'label' => 'Value 2 Icon',   'type' => 'text', 'ph' => '🔍'],
                ['key' => 'v2_title', 'label' => 'Value 2 Title',  'type' => 'text', 'ph' => 'Radical Transparency'],
                ['key' => 'v2_desc',  'label' => 'Value 2 Desc',   'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 'v3_icon',  'label' => 'Value 3 Icon',   'type' => 'text', 'ph' => '🚫'],
                ['key' => 'v3_title', 'label' => 'Value 3 Title',  'type' => 'text', 'ph' => 'Zero Pay-to-Play'],
                ['key' => 'v3_desc',  'label' => 'Value 3 Desc',   'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 'v4_icon',  'label' => 'Value 4 Icon',   'type' => 'text', 'ph' => '🔄'],
                ['key' => 'v4_title', 'label' => 'Value 4 Title',  'type' => 'text', 'ph' => 'Always Current'],
                ['key' => 'v4_desc',  'label' => 'Value 4 Desc',   'type' => 'textarea', 'ph' => 'Description…'],
            ],
        ],

        'standards_grid' => [
            'label'  => '✅ Editorial Standards Grid',
            'hint'   => 'Up to 6 numbered editorial standard panels',
            'fields' => [
                ['key' => 'kicker',   'label' => 'Eyebrow',       'type' => 'text', 'ph' => 'Our Standards'],
                ['key' => 'heading',  'label' => 'Heading',        'type' => 'text', 'ph' => 'Editorial Policy & Ethics'],
                ['key' => 'subtext',  'label' => 'Subtext',        'type' => 'text', 'ph' => 'Non-negotiable, publicly stated.'],
                ['key' => 's1_icon',  'label' => 'Standard 1 Icon',  'type' => 'text', 'ph' => '📝'],
                ['key' => 's1_title', 'label' => 'Standard 1 Title', 'type' => 'text', 'ph' => 'Editorial Independence'],
                ['key' => 's1_desc',  'label' => 'Standard 1 Desc',  'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 's2_icon',  'label' => 'Standard 2 Icon',  'type' => 'text', 'ph' => '✅'],
                ['key' => 's2_title', 'label' => 'Standard 2 Title', 'type' => 'text', 'ph' => 'Fact-Checking'],
                ['key' => 's2_desc',  'label' => 'Standard 2 Desc',  'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 's3_icon',  'label' => 'Standard 3 Icon',  'type' => 'text', 'ph' => '🔄'],
                ['key' => 's3_title', 'label' => 'Standard 3 Title', 'type' => 'text', 'ph' => 'Corrections Policy'],
                ['key' => 's3_desc',  'label' => 'Standard 3 Desc',  'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 's4_icon',  'label' => 'Standard 4 Icon',  'type' => 'text', 'ph' => '🎓'],
                ['key' => 's4_title', 'label' => 'Standard 4 Title', 'type' => 'text', 'ph' => 'Expert Authorship'],
                ['key' => 's4_desc',  'label' => 'Standard 4 Desc',  'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 's5_icon',  'label' => 'Standard 5 Icon',  'type' => 'text', 'ph' => '🔒'],
                ['key' => 's5_title', 'label' => 'Standard 5 Title', 'type' => 'text', 'ph' => 'Conflict of Interest'],
                ['key' => 's5_desc',  'label' => 'Standard 5 Desc',  'type' => 'textarea', 'ph' => 'Description…'],
                ['key' => 's6_icon',  'label' => 'Standard 6 Icon',  'type' => 'text', 'ph' => '📋'],
                ['key' => 's6_title', 'label' => 'Standard 6 Title', 'type' => 'text', 'ph' => 'Quarterly Audits'],
                ['key' => 's6_desc',  'label' => 'Standard 6 Desc',  'type' => 'textarea', 'ph' => 'Description…'],
            ],
        ],

        'newsletter_section' => [
            'label'  => '📬 Newsletter Section',
            'hint'   => 'Newsletter signup section with email form',
            'fields' => [
                ['key' => 'badge',   'label' => 'Badge label', 'type' => 'text',     'ph' => '📬 FintechWizard Weekly'],
                ['key' => 'heading', 'label' => 'Headline',    'type' => 'text',     'ph' => 'Stay Ahead of Every Fintech Development'],
                ['key' => 'subtext', 'label' => 'Subtext',     'type' => 'textarea', 'ph' => 'Join 25,000+ professionals…'],
            ],
        ],

    ];
}

/* ════════════════════════════════════════════════════════════════════
   PAGE TEMPLATES — pre-built section layouts for specific pages
   ════════════════════════════════════════════════════════════════════ */
function fw_page_templates(): array {
    return [
        ''             => '— Choose a template —',
        'about'        => '👥 About Us Page',
        'contact'      => '📨 Contact Page',
        'advertise'    => '📣 Advertise Page',
        'write_for_us' => '✍️ Write For Us Page',
        'blank'        => '⬜ Blank (no sections)',
    ];
}

function fw_template_sections( string $tpl ): array {
    $templates = [

        'about' => [
            ['type' => 'hero', 'data' => [
                'kicker'    => 'About FintechWizard',
                'headline'  => 'The Intelligence Platform Built for Fintech Professionals',
                'subtext'   => 'We are a dedicated team of fintech journalists, former bankers, and technology analysts committed to making sense of the world\'s fastest-moving industry — so you can stay ahead of it.',
                'btn1_text' => 'Contact Us',
                'btn1_url'  => '/contact',
                'btn1_style'=> 'gold',
                'btn2_text' => '✍️ Write For Us',
                'btn2_url'  => '/write-for-us',
                'btn2_style'=> 'ghost',
            ]],
            ['type' => 'stats_row', 'data' => [
                'stat1_num' => '500+',  'stat1_lbl' => 'Articles Published',
                'stat2_num' => '50K+',  'stat2_lbl' => 'Monthly Readers',
                'stat3_num' => '7',     'stat3_lbl' => 'Topic Verticals',
                'stat4_num' => '2019',  'stat4_lbl' => 'Year Founded',
            ]],
            ['type' => 'two_col', 'data' => [
                'kicker'      => 'Our Story',
                'heading'     => 'Built Out of Frustration With Bad Fintech Coverage',
                'left_body'   => 'Founded in 2019 by Alex Kumar — a former Financial Times and Bloomberg journalist — FintechWizard was created because the fintech media landscape was dominated by press release rewrites, undisclosed affiliate promotions, and "best of" rankings that were simply pay-to-play. We set out to build something different: a publication where every word is written by a genuine expert, every claim is verified, and no company can buy its way into — or out of — our coverage.',
                'btn_text'    => 'Read Our Editorial Standards →',
                'btn_url'     => '#standards',
                'right_title' => 'FintechWizard By Numbers',
                'right_items' => "📰 500+ expert-written articles\n👥 25K+ newsletter subscribers\n🌍 Readers in 140+ countries\n⭐ 4.8/5 average reader rating\n🏦 Professionals at 500+ companies\n📅 Publishing since 2019",
            ]],
            ['type' => 'cards_4', 'data' => [
                'kicker'   => 'Our Mission',
                'heading'  => 'What Drives Everything We Do',
                'c1_icon'  => '🎓', 'c1_title' => 'Expertise First',
                'c1_desc'  => 'Every article is written by someone with direct professional experience — not generalist freelancers or AI tools.',
                'c2_icon'  => '🔍', 'c2_title' => 'Radical Transparency',
                'c2_desc'  => 'We disclose conflicts of interest, label all sponsorships, and publish our corrections policy publicly.',
                'c3_icon'  => '🚫', 'c3_title' => 'Zero Pay-to-Play',
                'c3_desc'  => 'No company can buy editorial coverage, rankings, or product recommendations on FintechWizard. Ever.',
                'c4_icon'  => '🔄', 'c4_title' => 'Always Current',
                'c4_desc'  => 'All published analysis is reviewed quarterly. Outdated data is updated; stale analysis is retired with a visible editorial note.',
            ]],
            ['type' => 'timeline', 'data' => [
                'kicker'  => 'Our History',
                'heading' => 'From a One-Person Newsletter to a Trusted Platform',
                'subtext' => 'FintechWizard started as a weekly email written by one person on a laptop in a London flat. Here is how it grew.',
                'y1' => '2019', 't1' => 'FintechWizard Launches',
                'd1' => 'Alex Kumar publishes the first issue of FintechWizard Weekly from London — a 1,200-word analysis of the EU\'s PSD2 open banking directive. 47 subscribers, all personal contacts.',
                'y2' => '2020', 't2' => 'First Full-Time Hire',
                'd2' => 'Sarah Chen joins as Crypto & Blockchain Editor. Coverage expands to 5 topic areas. Newsletter crosses 2,500 subscribers despite zero paid marketing.',
                'y3' => '2021', 't3' => '10,000 Subscribers',
                'd3' => 'James Mitchell and Priya Rao join the editorial team. FintechWizard crosses 10,000 newsletter subscribers and launches the full website with a searchable article archive.',
                'y4' => '2022', 't4' => 'WealthTech & Insurtech Added',
                'd4' => 'Tom Nielsen and Lisa Wong join the team, adding dedicated WealthTech and payments beat reporting. Coverage now spans all 7 specialist topics.',
                'y5' => '2023', 't5' => '25K Subscribers · 50K Readers',
                'd5' => 'FintechWizard crosses 25K newsletter subscribers and 50K monthly readers. Reaches professionals in 140+ countries without a single paid acquisition campaign.',
                'y6' => '2026', 't6' => 'AI Coverage Expansion',
                'd6' => 'Launch of dedicated AI in Finance vertical as LLMs reshape core banking infrastructure. Still independent, still expert-first, still free to read.',
            ]],
            ['type' => 'team_grid', 'data' => [
                'kicker'   => 'Our Editorial Team',
                'heading'  => 'The People Behind FintechWizard',
                'subtext'  => 'Combining financial journalism, investment banking, compliance, and engineering backgrounds with real hands-on industry experience.',
                'm1_init'  => 'AK',  'm1_color' => 'linear-gradient(135deg,#c9a84c,#8a6020)',
                'm1_name'  => 'Alex Kumar',    'm1_role' => 'Editor-in-Chief & Founder',
                'm1_cred'  => 'Former Goldman Sachs · Stripe · CFA Charterholder',
                'm1_bio'   => 'Former financial journalist turned fintech operator with 12 years covering Wall Street, digital banking, and emerging payments technology. Previously at the Financial Times and Bloomberg. CFA charterholder. Founded FintechWizard in 2019 after a decade watching biased fintech coverage go unchallenged.',
                'm1_tags'  => 'Payments, Open Banking, AI in Finance, Strategy',
                'm2_init'  => 'SC',  'm2_color' => 'linear-gradient(135deg,#f7931a,#a85a00)',
                'm2_name'  => 'Sarah Chen',    'm2_role' => 'Crypto & Blockchain Editor',
                'm2_cred'  => 'Former Coinbase Research · DeFi Protocol Advisor',
                'm2_bio'   => 'Blockchain researcher and DeFi analyst with 5 years at Coinbase before advising two major DeFi protocols on tokenomics and governance. MSc in Financial Technology from Imperial College London. Her coverage of digital assets is grounded in actual protocol mechanics — not hype cycles.',
                'm2_tags'  => 'DeFi, Crypto Markets, Blockchain, CBDCs',
                'm3_init'  => 'JM',  'm3_color' => 'linear-gradient(135deg,#17b9ab,#0d6e68)',
                'm3_name'  => 'James Mitchell', 'm3_role' => 'Payments & Banking Editor',
                'm3_cred'  => 'Former Visa Product · Adyen · Mastercard Consulting',
                'm3_bio'   => '10 years building and selling payment products at Visa, Adyen, and Mastercard gives James a perspective on payments infrastructure that few journalists can match. He covers card networks, real-time payments, merchant acquiring, and the embedded finance stack.',
                'm3_tags'  => 'Card Networks, Real-Time Payments, BaaS, Merchant Acquiring',
                'm4_init'  => 'PR',  'm4_color' => 'linear-gradient(135deg,#e04e4e,#8a1c1c)',
                'm4_name'  => 'Priya Rao',     'm4_role' => 'RegTech & Compliance Analyst',
                'm4_cred'  => 'Former FCA · Barclays Compliance · LLB Financial Law',
                'm4_bio'   => 'Priya spent 6 years at the UK\'s Financial Conduct Authority before moving to Barclays\' compliance team. Her regulatory analysis is written by someone who actually drafted the frameworks she now critiques — making her coverage of AML, KYC, MiCA, and DORA uniquely authoritative.',
                'm4_tags'  => 'AML / KYC, MiCA, PSD2 / PSD3, Basel IV',
                'm5_init'  => 'TN',  'm5_color' => 'linear-gradient(135deg,#28c78a,#0f7a52)',
                'm5_name'  => 'Tom Nielsen',   'm5_role' => 'WealthTech Writer',
                'm5_cred'  => 'Former Vanguard · Robinhood · CFA Level III',
                'm5_bio'   => 'Tom covers the digitisation of wealth management — from robo-advisors and fractional investing to private market platforms and AI-powered portfolio construction. CFA Level III candidate. Previously built retail investment products at Vanguard Europe and Robinhood.',
                'm5_tags'  => 'Robo-Advisors, ETFs, Alternative Assets, ESG',
                'm6_init'  => 'LW',  'm6_color' => 'linear-gradient(135deg,#5b9ef7,#1a4a9e)',
                'm6_name'  => 'Lisa Wong',     'm6_role' => 'Digital Payments Reporter',
                'm6_cred'  => 'Former PayPal · Block (Square) · Fintech Startup Founder',
                'm6_bio'   => 'Lisa built payment features at PayPal and Block before co-founding a B2B payments startup (acquired 2022). She covers SMB fintech, BNPL, cross-border payments, and the tools reshaping how businesses move money internationally. Speaker at Money20/20 Europe.',
                'm6_tags'  => 'BNPL, Cross-Border, SMB Fintech, FX',
            ]],
            ['type' => 'standards_grid', 'data' => [
                'kicker'   => 'Our Standards',
                'heading'  => 'Editorial Policy & Ethics',
                'subtext'  => 'The rules we hold ourselves to — non-negotiable, publicly stated, and consistently enforced.',
                's1_icon'  => '📝', 's1_title' => 'Editorial Independence',
                's1_desc'  => 'FintechWizard accepts no payment for editorial coverage, rankings, or product recommendations. Sponsored content is always clearly labelled and kept entirely separate from editorial content.',
                's2_icon'  => '✅', 's2_title' => 'Fact-Checking Process',
                's2_desc'  => 'Every factual claim is verified against primary sources: regulatory filings, official government publications, peer-reviewed research, or direct quotes from named, verified subject matter experts.',
                's3_icon'  => '🔄', 's3_title' => 'Corrections Policy',
                's3_desc'  => 'We correct errors promptly and transparently. Spot an error? Email corrections@fintech-wizard.com. Significant corrections are noted at the top of the affected article — never silently edited.',
                's4_icon'  => '🎓', 's4_title' => 'Expert Authorship Only',
                's4_desc'  => 'Every article is written by someone with direct professional experience in the subject they are covering. A crypto article is written by someone who has worked in crypto. A compliance piece by a former regulator.',
                's5_icon'  => '🔒', 's5_title' => 'Conflict of Interest Rules',
                's5_desc'  => 'Writers disclose any financial interest or prior employment relationship relevant to the topic they cover. Undisclosed conflicts of interest are grounds for immediate removal from the editorial team.',
                's6_icon'  => '📋', 's6_title' => 'Quarterly Content Audits',
                's6_desc'  => 'All published analysis is reviewed quarterly against current data. Outdated statistics are updated, and analysis that is no longer accurate is revised or retired with a clear editorial note visible to readers.',
            ]],
            ['type' => 'cta_banner', 'data' => [
                'badge'     => 'Work With Us',
                'heading'   => 'Join the FintechWizard Community',
                'subtext'   => 'Whether you want to write for us, advertise, share a story tip, or just get expert fintech analysis in your inbox every Monday — we\'d love to hear from you.',
                'btn1_text' => '✉️ Contact Us →',
                'btn1_url'  => '/contact',
                'btn2_text' => '📬 Subscribe Free',
                'btn2_url'  => '/newsletter',
                'btn3_text' => '✍️ Write For Us',
                'btn3_url'  => '/write-for-us',
            ]],
        ],

        'contact' => [
            ['type' => 'hero', 'data' => [
                'kicker'    => 'Get In Touch',
                'headline'  => 'Contact FintechWizard',
                'subtext'   => 'Whether you have a story tip, a correction, a press inquiry, or just want to say hello — we\'d love to hear from you. We read every message.',
                'btn1_text' => '📬 Subscribe to Newsletter',
                'btn1_url'  => '/newsletter',
                'btn1_style'=> 'gold',
                'btn2_text' => '✍️ Write For Us',
                'btn2_url'  => '/write-for-us',
                'btn2_style'=> 'ghost',
            ]],
            ['type' => 'contact_form', 'data' => [
                'kicker'        => 'Contact Details',
                'heading'       => 'Reach the Right Person',
                'subtext'       => 'Use the email address that best matches your inquiry for the fastest response.',
                'email_gen'     => 'hello@fintech-wizard.com',
                'email_edit'    => 'editorial@fintech-wizard.com',
                'email_pr'      => 'press@fintech-wizard.com',
                'email_ads'     => 'advertise@fintech-wizard.com',
                'response_time' => 'We aim to respond within 2 business days.',
            ]],
            ['type' => 'faq', 'data' => [
                'heading' => 'Common Questions',
                'q1' => 'How do I submit a story tip?',
                'a1' => 'Email editorial@fintech-wizard.com with "Story Tip" in the subject line. Include a brief summary, any sources, and your contact details. We read every submission.',
                'q2' => 'Can I request a correction?',
                'a2' => 'Yes — email corrections@fintech-wizard.com. Please include the article URL and the specific claim you believe is incorrect. We investigate all correction requests and respond promptly.',
                'q3' => 'How do I get press coverage?',
                'a3' => 'Send your press release or pitch to press@fintech-wizard.com. We cover genuinely newsworthy fintech developments. Please do not send pitches requesting coverage in exchange for payment — we will decline.',
                'q4' => 'How can I advertise on FintechWizard?',
                'a4' => 'Email advertise@fintech-wizard.com or visit our Advertise page for full media kit and package information. We offer newsletter sponsorships, display advertising, and sponsored content placements.',
            ]],
            ['type' => 'cta_banner', 'data' => [
                'badge'     => 'Stay Informed',
                'heading'   => 'Get Fintech Intelligence in Your Inbox',
                'subtext'   => 'Join 25,000+ professionals who receive our free Monday digest — expert analysis, regulatory updates, and the fintech tools reshaping finance.',
                'btn1_text' => '📬 Subscribe Free →',
                'btn1_url'  => '/newsletter',
                'btn2_text' => '📰 Latest Articles',
                'btn2_url'  => '/blog',
            ]],
        ],

        'advertise' => [
            ['type' => 'hero', 'data' => [
                'kicker'    => 'Advertising',
                'headline'  => 'Reach 50,000 Fintech Professionals',
                'subtext'   => 'FintechWizard connects your brand with senior decision-makers at banks, fintechs, investment firms, and regulators. Our readers are experts — not casual browsers.',
                'btn1_text' => 'Download Media Kit →',
                'btn1_url'  => '/media-kit',
                'btn1_style'=> 'gold',
                'btn2_text' => 'Contact Advertising Team',
                'btn2_url'  => '/contact',
                'btn2_style'=> 'ghost',
            ]],
            ['type' => 'stats_row', 'data' => [
                'stat1_num' => '50K+',  'stat1_lbl' => 'Monthly Readers',
                'stat2_num' => '25K+',  'stat2_lbl' => 'Newsletter Subscribers',
                'stat3_num' => '140+',  'stat3_lbl' => 'Countries',
                'stat4_num' => '68%',   'stat4_lbl' => 'Senior / Director+',
            ]],
            ['type' => 'two_col', 'data' => [
                'kicker'      => 'Why Advertise With Us',
                'heading'     => 'A Premium B2B Fintech Audience',
                'left_body'   => 'Our readership is among the most targeted in fintech media. 68% hold Director, VP, or C-suite titles. 74% are involved in purchasing or procurement decisions. Our newsletter open rate consistently exceeds 42% — more than 3x the industry average for B2B publications.',
                'btn_text'    => 'Contact Us About Advertising →',
                'btn_url'     => '/contact',
                'right_title' => 'Our Audience Breakdown',
                'right_items' => "🏦 34% — Banks & Financial Institutions\n💳 28% — Fintech Startups & Scale-ups\n📈 18% — Investment & VC Firms\n⚖️ 12% — Regulators & Compliance Teams\n🤖 8% — Technology & AI Vendors",
            ]],
            ['type' => 'packages', 'data' => [
                'kicker'  => 'Advertising Packages',
                'heading' => 'Choose Your Format',
                'subtext' => 'All advertising is clearly disclosed. We do not accept payment for editorial coverage.',
                'p1_name'  => 'Newsletter Sponsorship',
                'p1_price' => '$1,200 / issue',
                'p1_tag'   => 'Most Popular',
                'p1_desc'  => "Solo sponsored message to 25K+ subscribers\nCustom subject line and preview text\nFull creative control over copy and imagery\nClickthrough and open-rate reporting\nMinimum 2-issue commitment",
                'p1_cta'   => 'Get Started →',
                'p2_name'  => 'Display Advertising',
                'p2_price' => '$800 / month',
                'p2_tag'   => '',
                'p2_desc'  => "Homepage banner — 728×90 or 300×250\nArticle page sidebar placements\n50,000+ monthly impressions\nCTR reporting dashboard\nMonthly commitment",
                'p2_cta'   => 'Get Started →',
                'p3_name'  => 'Sponsored Content',
                'p3_price' => '$2,000 / article',
                'p3_tag'   => 'Premium',
                'p3_desc'  => "Expert-quality long-form article (1,500+ words)\nClearly labelled Sponsored Content\nSEO-optimised with your target keywords\nDistributed to newsletter + social\nPermanently indexed on fintech-wizard.com",
                'p3_cta'   => 'Get Started →',
                'contact_url' => '/contact',
            ]],
            ['type' => 'cards_3', 'data' => [
                'kicker'  => 'Editorial Standards',
                'heading' => 'Advertising That Respects Your Audience',
                'subtext' => 'We enforce strict standards so your brand reaches readers who trust us.',
                'c1_icon'  => '🔒', 'c1_title' => 'Editorial Firewall',
                'c1_desc'  => 'Advertising has zero influence on editorial decisions. Our journalists do not know who our advertisers are.',
                'c2_icon'  => '🏷️', 'c2_title' => 'Always Disclosed',
                'c2_desc'  => 'Every paid placement is clearly labelled "Sponsored" or "Advertisement" — visible to readers before they click.',
                'c3_icon'  => '🎯', 'c3_title' => 'Contextual Targeting',
                'c3_desc'  => 'Placements can be targeted by topic category (Crypto, Payments, RegTech etc.) for maximum relevance.',
            ]],
            ['type' => 'faq', 'data' => [
                'heading' => 'Advertising FAQs',
                'q1' => 'Can I pay for editorial coverage or rankings?',
                'a1' => 'No. FintechWizard has a strict editorial firewall — no company can pay to appear in, or be excluded from, our editorial content. Sponsored Content is a separate, clearly labelled format.',
                'q2' => 'What is your newsletter open rate?',
                'a2' => 'Our most recent 90-day average open rate is 42.3% and click rate is 8.7% — well above the B2B media industry average of 12-15% open rates.',
                'q3' => 'Is there a minimum commitment?',
                'a3' => 'Newsletter sponsorships require a minimum 2-issue commitment. Display advertising is monthly. Sponsored Content is per-article with no minimum.',
                'q4' => 'How long does it take to go live?',
                'a4' => 'Newsletter sponsorships need creative submitted 5 business days before the send date. Display ads go live within 48 hours of creative approval. Sponsored Content is published within 5 business days of draft approval.',
            ]],
            ['type' => 'cta_banner', 'data' => [
                'badge'     => 'Get Started',
                'heading'   => 'Ready to Reach Fintech Decision-Makers?',
                'subtext'   => 'Email our advertising team or fill in the contact form to receive our full media kit and rate card.',
                'btn1_text' => '✉️ Contact Advertising Team →',
                'btn1_url'  => '/contact',
                'btn2_text' => '📬 Subscribe First',
                'btn2_url'  => '/newsletter',
            ]],
        ],

        'write_for_us' => [
            ['type' => 'hero', 'data' => [
                'kicker'    => 'Contribute',
                'headline'  => 'Write for FintechWizard',
                'subtext'   => 'We publish expert-written analysis from fintech practitioners, former regulators, and financial technology specialists. If you have genuine expertise and a story worth telling, we\'d love to hear from you.',
                'btn1_text' => 'Submit a Pitch →',
                'btn1_url'  => '#pitch-form',
                'btn1_style'=> 'gold',
                'btn2_text' => 'Read Our Guidelines',
                'btn2_url'  => '#guidelines',
                'btn2_style'=> 'ghost',
            ]],
            ['type' => 'two_col', 'data' => [
                'kicker'      => 'Who We Publish',
                'heading'     => 'Experts, Not Journalists',
                'left_body'   => 'FintechWizard only publishes articles written by people with direct professional experience in the topic they are covering. We do not publish pieces from freelance generalists or PR agencies writing under an expert\'s name. Every contributor must be able to demonstrate real-world expertise through their professional background.',
                'btn_text'    => 'Submit Your Pitch →',
                'btn_url'     => '#pitch-form',
                'right_title' => 'Who We Publish',
                'right_items' => "✓ Former or current bank / fintech professionals\n✓ Licensed compliance officers and regulators\n✓ CFA charterholders and credentialed analysts\n✓ Fintech startup founders with domain expertise\n✓ Academic researchers in financial technology\n✗ Freelance generalists without domain experience\n✗ PR agencies or ghostwritten submissions",
            ]],
            ['type' => 'cards_4', 'data' => [
                'kicker'  => 'What We Cover',
                'heading' => 'Our 7 Topic Areas',
                'c1_icon'  => '₿',   'c1_title' => 'Crypto & Blockchain',    'c1_desc' => 'DeFi, CBDCs, Layer 2, digital asset markets, tokenisation, Web3 infrastructure.',
                'c2_icon'  => '💳',  'c2_title' => 'Digital Payments',       'c2_desc' => 'Card networks, real-time rails, BNPL, cross-border payments, open banking.',
                'c3_icon'  => '🏦',  'c3_title' => 'Banking & Neobanks',     'c3_desc' => 'Challenger banks, BaaS, core banking modernisation, embedded finance.',
                'c4_icon'  => '🤖',  'c4_title' => 'AI in Finance',          'c4_desc' => 'LLMs in banking, algorithmic underwriting, fraud detection, AI regulation.',
            ]],
            ['type' => 'text_block', 'data' => [
                'heading' => 'Submission Guidelines',
                'body'    => "<strong>Article length:</strong> 1,000–2,500 words. Longer is acceptable for deep technical analysis.\n\n<strong>Tone:</strong> Expert but accessible. Assume a financially literate reader — not a general consumer. Avoid jargon without explanation.\n\n<strong>Sources:</strong> All factual claims must be verifiable. Include links or citations to primary sources — regulatory documents, academic papers, company filings. No anonymous sources.\n\n<strong>Conflicts of interest:</strong> Disclose any financial interest in the companies or assets you write about. Non-disclosed conflicts will result in immediate rejection.\n\n<strong>Exclusivity:</strong> Submissions must not be published elsewhere simultaneously. We accept previously published work only if you have full rights and it will be substantially updated.\n\n<strong>AI-generated content:</strong> We do not accept articles written primarily by AI tools. Human expertise and original analysis are required.\n\n<strong>Turnaround:</strong> We review all pitches within 5 business days. Article feedback within 10 business days of submission.",
            ]],
            ['type' => 'faq', 'data' => [
                'heading' => 'Contributor FAQs',
                'q1' => 'Do you pay contributors?',
                'a1' => 'Currently, contributions are unpaid. We offer significant SEO value, exposure to 50,000+ senior fintech professionals, and a permanent byline on a trusted domain. We are actively reviewing a paid contributor model for 2026.',
                'q2' => 'Can I include links to my company?',
                'a2' => 'One contextually relevant link to your company or publication is permitted in the author bio. Links within the article body are acceptable only if they genuinely serve the reader and link to non-commercial resources.',
                'q3' => 'How long does review take?',
                'a3' => 'We review pitches within 5 business days and provide article feedback within 10 business days. If your pitch aligns with a time-sensitive news hook, flag this in your email and we will prioritise.',
                'q4' => 'Will you edit my article?',
                'a4' => 'Yes. All submissions are copyedited for clarity, tone, and accuracy. We will share edits for your approval before publication. Substantial structural changes are made collaboratively.',
                'q5' => 'Can I republish the article elsewhere after it appears on FintechWizard?',
                'a5' => 'Yes, after 30 days, with a canonical link back to the original FintechWizard article. This protects both your SEO and ours.',
            ]],
            ['type' => 'contact_form', 'data' => [
                'kicker'        => 'Submit a Pitch',
                'heading'       => 'Ready to Contribute?',
                'subtext'       => 'Send your pitch to our editorial team. Include a 2–3 sentence summary of your proposed article, your professional background, and any relevant credentials.',
                'email_gen'     => '',
                'email_edit'    => 'editorial@fintech-wizard.com',
                'email_pr'      => '',
                'email_ads'     => '',
                'response_time' => 'We review all pitches within 5 business days.',
            ]],
            ['type' => 'cta_banner', 'data' => [
                'badge'     => 'Join Our Readership',
                'heading'   => 'Read Our Best Coverage First',
                'subtext'   => 'Get our Monday digest while your pitch is in review — it\'s the best way to understand our editorial tone and standards.',
                'btn1_text' => '📬 Subscribe Free →',
                'btn1_url'  => '/newsletter',
                'btn2_text' => '📰 Latest Articles',
                'btn2_url'  => '/blog',
            ]],
        ],

        'blank' => [],
    ];

    return $templates[ $tpl ] ?? [];
}

/* ════════════════════════════════════════════════════════════════════
   META BOX REGISTRATION
   ════════════════════════════════════════════════════════════════════ */
function fw_pb_register_metabox(): void {
    add_meta_box(
        'fw_page_builder',
        '🔧 Page Builder — Add & Edit Sections',
        'fw_pb_metabox_html',
        'page',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'fw_pb_register_metabox' );

function fw_pb_metabox_html( WP_Post $post ): void {
    // Skip homepage — it has its own metabox
    if ( (int) get_option('page_on_front') === $post->ID ) {
        echo '<p style="color:#888;font-style:italic;padding:8px 0">The front page uses the <strong>Homepage Content</strong> panel above.</p>';
        return;
    }

    wp_nonce_field( 'fw_pb_save', 'fw_pb_nonce' );

    $sections  = get_post_meta( $post->ID, '_fw_pb_sections', true ) ?: [];
    $registry  = fw_section_registry();
    $templates = fw_page_templates();

    fw_pb_admin_styles();
    fw_pb_admin_scripts();

    // ── Template loader
    echo '<div class="fwpb-template-bar">';
    echo '<strong>Quick Start:</strong> Load a pre-built template — ';
    echo '<select id="fwpb-tpl-select">';
    foreach ( $templates as $val => $lbl ) {
        echo '<option value="' . esc_attr($val) . '">' . esc_html($lbl) . '</option>';
    }
    echo '</select> ';
    echo '<button type="button" id="fwpb-tpl-load" class="button">Load Template</button>';
    echo '<span style="color:#888;font-size:.78rem;margin-left:12px">⚠️ This will replace all current sections</span>';
    echo '</div>';

    // ── Add section picker
    echo '<div class="fwpb-add-bar">';
    echo '<strong>Add Section:</strong> ';
    echo '<select id="fwpb-section-type">';
    foreach ( $registry as $type => $def ) {
        echo '<option value="' . esc_attr($type) . '">' . esc_html($def['label']) . ' — ' . esc_html($def['hint']) . '</option>';
    }
    echo '</select> ';
    echo '<button type="button" id="fwpb-add-section" class="button button-primary">+ Add Section</button>';
    echo '</div>';

    // ── Section list
    echo '<div id="fwpb-sections-list">';
    foreach ( $sections as $i => $section ) {
        fw_pb_render_section_editor( $i, $section['type'], $section['data'] ?? [] );
    }
    echo '</div>';

    echo '<p id="fwpb-empty-msg" style="color:#aaa;font-style:italic;padding:12px 0;' . ( empty($sections) ? '' : 'display:none' ) . '">No sections yet. Add one above or load a template.</p>';

    // Hidden template data
    echo '<script id="fwpb-template-data" type="application/json">' . json_encode( array_map( fn($t) => fw_template_sections($t), array_keys($templates) ) ) . '</script>';
    echo '<script id="fwpb-template-keys" type="application/json">' . json_encode( array_keys($templates) ) . '</script>';
}

/* ── Render one section editor block ── */
function fw_pb_render_section_editor( int|string $idx, string $type, array $data, bool $echo = true ): string {
    $registry = fw_section_registry();
    if ( ! isset($registry[$type]) ) return '';

    $def = $registry[$type];
    ob_start(); ?>
    <div class="fwpb-section" data-type="<?php echo esc_attr($type); ?>">
        <div class="fwpb-section-head">
            <span class="fwpb-drag">⠿</span>
            <span class="fwpb-section-label"><?php echo esc_html($def['label']); ?></span>
            <div class="fwpb-section-actions">
                <button type="button" class="fwpb-toggle button-link">▾ Collapse</button>
                <button type="button" class="fwpb-remove button-link" style="color:#d63638">✕ Remove</button>
            </div>
        </div>
        <div class="fwpb-section-body">
            <input type="hidden" name="fw_pb_sections[<?php echo esc_attr($idx); ?>][type]" value="<?php echo esc_attr($type); ?>">
            <?php foreach ( $def['fields'] as $f ) :
                $key = $f['key'];
                $val = $data[$key] ?? '';
                $iid = 'fwpb_' . $idx . '_' . $key;
                $nm  = 'fw_pb_sections[' . esc_attr($idx) . '][data][' . esc_attr($key) . ']';
            ?>
            <div class="fwpb-field">
                <label for="<?php echo esc_attr($iid); ?>"><?php echo esc_html($f['label']); ?></label>
                <div class="fwpb-field-input">
                <?php if ( $f['type'] === 'textarea' || $f['type'] === 'richtext' ) : ?>
                    <textarea id="<?php echo esc_attr($iid); ?>" name="<?php echo $nm; ?>" rows="3" placeholder="<?php echo esc_attr($f['ph'] ?? ''); ?>"><?php echo esc_textarea($val); ?></textarea>
                <?php elseif ( $f['type'] === 'select' ) : ?>
                    <select id="<?php echo esc_attr($iid); ?>" name="<?php echo $nm; ?>">
                        <?php foreach ( $f['options'] as $ov => $ol ) : ?>
                        <option value="<?php echo esc_attr($ov); ?>" <?php selected($val, $ov); ?>><?php echo esc_html($ol); ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else : ?>
                    <input type="text" id="<?php echo esc_attr($iid); ?>" name="<?php echo $nm; ?>" value="<?php echo esc_attr($val); ?>" placeholder="<?php echo esc_attr($f['ph'] ?? ''); ?>">
                <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    $html = ob_get_clean();
    if ($echo) echo $html;
    return $html;
}

/* ════════════════════════════════════════════════════════════════════
   SAVE
   ════════════════════════════════════════════════════════════════════ */
function fw_pb_save( int $post_id ): void {
    if ( ! isset($_POST['fw_pb_nonce']) ) return;
    if ( ! wp_verify_nonce( sanitize_text_field(wp_unslash($_POST['fw_pb_nonce'])), 'fw_pb_save' ) ) return;
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
    if ( ! current_user_can('edit_post', $post_id) ) return;

    if ( empty($_POST['fw_pb_sections']) ) {
        delete_post_meta( $post_id, '_fw_pb_sections' );
        return;
    }

    $raw      = $_POST['fw_pb_sections'];
    $registry = fw_section_registry();
    $clean    = [];

    foreach ( $raw as $section ) {
        $type = sanitize_key($section['type'] ?? '');
        if ( ! isset($registry[$type]) ) continue;
        $data = [];
        foreach ( $section['data'] ?? [] as $k => $v ) {
            $data[sanitize_key($k)] = sanitize_textarea_field(wp_unslash($v));
        }
        $clean[] = ['type' => $type, 'data' => $data];
    }

    update_post_meta( $post_id, '_fw_pb_sections', $clean );
}
add_action( 'save_post_page', 'fw_pb_save' );

/* ════════════════════════════════════════════════════════════════════
   GET SECTIONS HELPER
   ════════════════════════════════════════════════════════════════════ */
function fw_get_page_sections( int $post_id = 0 ): array {
    if ( ! $post_id ) $post_id = get_the_ID();
    return get_post_meta( $post_id, '_fw_pb_sections', true ) ?: [];
}

/* ════════════════════════════════════════════════════════════════════
   ADMIN CSS + JS
   ════════════════════════════════════════════════════════════════════ */
function fw_pb_admin_styles(): void {
    echo '<style>
    .fwpb-template-bar{background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:12px 16px;margin-bottom:12px;display:flex;align-items:center;gap:10px;flex-wrap:wrap}
    .fwpb-add-bar{display:flex;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap;padding:12px 14px;background:#f0f6fc;border:1px solid #c3d9ed;border-radius:6px}
    .fwpb-add-bar select{min-width:340px}
    #fwpb-sections-list{display:flex;flex-direction:column;gap:10px}
    .fwpb-section{background:#fff;border:1px solid #ddd;border-radius:6px;overflow:hidden}
    .fwpb-section-head{background:#f6f7f7;border-bottom:1px solid #e5e5e5;padding:10px 14px;display:flex;align-items:center;gap:10px;cursor:move}
    .fwpb-drag{color:#aaa;font-size:1.1rem;cursor:grab;flex-shrink:0}
    .fwpb-section-label{flex:1;font-weight:700;font-size:.88rem;color:#1d2327}
    .fwpb-section-actions{display:flex;gap:12px;align-items:center}
    .fwpb-toggle,.fwpb-remove{font-size:.78rem;cursor:pointer;background:none;border:none;padding:2px 6px}
    .fwpb-section-body{padding:6px 14px 14px}
    .fwpb-field{display:grid;grid-template-columns:160px 1fr;gap:10px;align-items:start;padding:7px 0;border-bottom:1px solid #f5f5f5}
    .fwpb-field:last-child{border-bottom:none}
    .fwpb-field label{font-size:.8rem;font-weight:600;color:#1d2327;padding-top:7px;line-height:1.3}
    .fwpb-field-input input,.fwpb-field-input textarea,.fwpb-field-input select{width:100%;padding:6px 9px;border:1px solid #ddd;border-radius:4px;font-size:.85rem;font-family:inherit}
    .fwpb-field-input textarea{resize:vertical;min-height:56px}
    .fwpb-field-input input:focus,.fwpb-field-input textarea:focus,.fwpb-field-input select:focus{border-color:#2271b1;outline:none;box-shadow:0 0 0 1px #2271b1}
    .fwpb-collapsed .fwpb-section-body{display:none}
    .fwpb-collapsed .fwpb-section-head{border-bottom:none}
    </style>';
}

function fw_pb_admin_scripts(): void {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var list     = document.getElementById('fwpb-sections-list');
        var emptyMsg = document.getElementById('fwpb-empty-msg');
        var registry = <?php echo json_encode(array_map(fn($d) => ['label'=>$d['label'],'fields'=>$d['fields']], fw_section_registry())); ?>;
        var tplData  = JSON.parse(document.getElementById('fwpb-template-data').textContent);
        var tplKeys  = JSON.parse(document.getElementById('fwpb-template-keys').textContent);

        function reindex() {
            list.querySelectorAll('.fwpb-section').forEach(function(sec, i) {
                sec.querySelectorAll('[name]').forEach(function(el) {
                    el.name = el.name.replace(/fw_pb_sections\[\d+\]/, 'fw_pb_sections[' + i + ']');
                    if (el.id) el.id = el.id.replace(/fwpb_\d+_/, 'fwpb_' + i + '_');
                });
            });
            emptyMsg.style.display = list.children.length === 0 ? '' : 'none';
        }

        function addSection(type, data) {
            data = data || {};
            var idx = list.children.length;
            var def = registry[type];
            if (!def) return;

            var html = '<div class="fwpb-section" data-type="' + type + '">';
            html += '<div class="fwpb-section-head"><span class="fwpb-drag">⠿</span><span class="fwpb-section-label">' + def.label + '</span>';
            html += '<div class="fwpb-section-actions"><button type="button" class="fwpb-toggle button-link">▾ Collapse</button>';
            html += '<button type="button" class="fwpb-remove button-link" style="color:#d63638">✕ Remove</button></div></div>';
            html += '<div class="fwpb-section-body">';
            html += '<input type="hidden" name="fw_pb_sections[' + idx + '][type]" value="' + type + '">';

            def.fields.forEach(function(f) {
                var val = data[f.key] !== undefined ? data[f.key] : '';
                var iid = 'fwpb_' + idx + '_' + f.key;
                var nm  = 'fw_pb_sections[' + idx + '][data][' + f.key + ']';
                html += '<div class="fwpb-field"><label for="' + iid + '">' + f.label + '</label><div class="fwpb-field-input">';
                if (f.type === 'textarea' || f.type === 'richtext') {
                    html += '<textarea id="' + iid + '" name="' + nm + '" rows="3" placeholder="' + (f.ph||'') + '">' + val.replace(/</g,'&lt;') + '</textarea>';
                } else if (f.type === 'select') {
                    html += '<select id="' + iid + '" name="' + nm + '">';
                    Object.entries(f.options || {}).forEach(function([ov, ol]) {
                        html += '<option value="' + ov + '"' + (val === ov ? ' selected' : '') + '>' + ol + '</option>';
                    });
                    html += '</select>';
                } else {
                    html += '<input type="text" id="' + iid + '" name="' + nm + '" value="' + val.replace(/"/g,'&quot;') + '" placeholder="' + (f.ph||'') + '">';
                }
                html += '</div></div>';
            });
            html += '</div></div>';

            var wrap = document.createElement('div');
            wrap.innerHTML = html;
            var node = wrap.firstChild;
            bindSection(node);
            list.appendChild(node);
            reindex();
        }

        function bindSection(sec) {
            sec.querySelector('.fwpb-remove').addEventListener('click', function() {
                if (confirm('Remove this section?')) { sec.remove(); reindex(); }
            });
            sec.querySelector('.fwpb-toggle').addEventListener('click', function() {
                sec.classList.toggle('fwpb-collapsed');
                this.textContent = sec.classList.contains('fwpb-collapsed') ? '▸ Expand' : '▾ Collapse';
            });
        }

        // Bind existing
        list.querySelectorAll('.fwpb-section').forEach(bindSection);

        // Add section button
        document.getElementById('fwpb-add-section').addEventListener('click', function() {
            addSection(document.getElementById('fwpb-section-type').value);
        });

        // Load template
        document.getElementById('fwpb-tpl-load').addEventListener('click', function() {
            var tplVal = document.getElementById('fwpb-tpl-select').value;
            if (!tplVal) return;
            var tplIdx = tplKeys.indexOf(tplVal);
            if (tplIdx < 0) return;
            var sections = tplData[tplIdx];
            if (!sections || !sections.length) { alert('This template has no sections.'); return; }
            if (!confirm('Load "' + document.getElementById('fwpb-tpl-select').selectedOptions[0].text + '"?\nThis will replace all current sections.')) return;
            list.innerHTML = '';
            sections.forEach(function(s) { addSection(s.type, s.data || {}); });
            reindex();
        });

        // Drag-to-reorder
        var dragSrc = null;
        list.addEventListener('dragstart', function(e) {
            dragSrc = e.target.closest('.fwpb-section');
            if (dragSrc) { dragSrc.style.opacity = '.4'; e.dataTransfer.effectAllowed = 'move'; }
        });
        list.addEventListener('dragend', function() {
            if (dragSrc) { dragSrc.style.opacity = ''; dragSrc = null; }
            reindex();
        });
        list.addEventListener('dragover', function(e) {
            e.preventDefault(); e.dataTransfer.dropEffect = 'move';
            var target = e.target.closest('.fwpb-section');
            if (target && dragSrc && target !== dragSrc) {
                var rect = target.getBoundingClientRect();
                if (e.clientY < rect.top + rect.height / 2) list.insertBefore(dragSrc, target);
                else list.insertBefore(dragSrc, target.nextSibling);
            }
        });
        list.querySelectorAll('.fwpb-section').forEach(function(s) { s.draggable = true; });
        var ob = new MutationObserver(function(muts) {
            muts.forEach(function(m) { m.addedNodes.forEach(function(n) { if (n.classList && n.classList.contains('fwpb-section')) n.draggable = true; }); });
        });
        ob.observe(list, {childList: true});
    });
    </script>
    <?php
}
