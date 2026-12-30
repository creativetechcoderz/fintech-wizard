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
                ['key' => 'stat1_num', 'label' => 'Stat 1 — Number', 'type' => 'text', 'ph' => 'e.g. 120'],
                ['key' => 'stat1_lbl', 'label' => 'Stat 1 — Label',  'type' => 'text', 'ph' => 'e.g. Articles Published'],
                ['key' => 'stat2_num', 'label' => 'Stat 2 — Number', 'type' => 'text', 'ph' => 'e.g. 45'],
                ['key' => 'stat2_lbl', 'label' => 'Stat 2 — Label',  'type' => 'text', 'ph' => 'Articles'],
                ['key' => 'stat3_num', 'label' => 'Stat 3 — Number', 'type' => 'text', 'ph' => 'Only real, verifiable numbers'],
                ['key' => 'stat3_lbl', 'label' => 'Stat 3 — Label',  'type' => 'text', 'ph' => 'Countries'],
                ['key' => 'stat4_num', 'label' => 'Stat 4 — Number', 'type' => 'text', 'ph' => 'e.g. 2026'],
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
                ['key' => 'heading',      'label' => 'Heading',              'type' => 'text',     'ph' => 'Contact Fintech Wizard'],
                ['key' => 'subtext',      'label' => 'Subtext',              'type' => 'textarea', 'ph' => 'Describe who to contact…'],
                ['key' => 'email_gen',    'label' => 'General email',        'type' => 'text',     'ph' => 'Only an address that exists'],
                ['key' => 'email_edit',   'label' => 'Editorial email',      'type' => 'text',     'ph' => 'Only an address that exists'],
                ['key' => 'email_pr',     'label' => 'PR / Press email',     'type' => 'text',     'ph' => 'Only an address that exists'],
                ['key' => 'email_ads',    'label' => 'Advertising email',    'type' => 'text',     'ph' => 'Only an address that exists'],
                ['key' => 'response_time','label' => 'Response time note',   'type' => 'text',     'ph' => 'Optional, e.g. We reply within a few days.'],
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
                ['key' => 'heading',    'label' => 'Section Heading',   'type' => 'text', 'ph' => 'The People Behind Fintech Wizard'],
                ['key' => 'subtext',    'label' => 'Subtext',           'type' => 'text', 'ph' => 'Short intro to your team'],
                // Member 1
                ['key' => 'm1_init',  'label' => 'Member 1 Initials', 'type' => 'text',     'ph' => 'Initials'],
                ['key' => 'm1_color', 'label' => 'Member 1 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#c9a84c,#8a6020)'],
                ['key' => 'm1_name',  'label' => 'Member 1 Name',     'type' => 'text',     'ph' => 'Full name'],
                ['key' => 'm1_role',  'label' => 'Member 1 Role',     'type' => 'text',     'ph' => 'e.g. Editor'],
                ['key' => 'm1_cred',  'label' => 'Member 1 Creds',    'type' => 'text',     'ph' => 'Real credentials only, e.g. 8 years in payments product roles'],
                ['key' => 'm1_bio',   'label' => 'Member 1 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm1_tags',  'label' => 'Member 1 Tags',     'type' => 'text',     'ph' => 'e.g. Payments, Open Banking'],
                // Member 2
                ['key' => 'm2_init',  'label' => 'Member 2 Initials', 'type' => 'text',     'ph' => 'Initials'],
                ['key' => 'm2_color', 'label' => 'Member 2 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#f7931a,#a85a00)'],
                ['key' => 'm2_name',  'label' => 'Member 2 Name',     'type' => 'text',     'ph' => 'Full name'],
                ['key' => 'm2_role',  'label' => 'Member 2 Role',     'type' => 'text',     'ph' => 'e.g. Editor'],
                ['key' => 'm2_cred',  'label' => 'Member 2 Creds',    'type' => 'text',     'ph' => 'Real credentials only, e.g. 8 years in payments product roles'],
                ['key' => 'm2_bio',   'label' => 'Member 2 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm2_tags',  'label' => 'Member 2 Tags',     'type' => 'text',     'ph' => 'e.g. Payments, Open Banking'],
                // Member 3
                ['key' => 'm3_init',  'label' => 'Member 3 Initials', 'type' => 'text',     'ph' => 'Initials'],
                ['key' => 'm3_color', 'label' => 'Member 3 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#17b9ab,#0d6e68)'],
                ['key' => 'm3_name',  'label' => 'Member 3 Name',     'type' => 'text',     'ph' => 'Full name'],
                ['key' => 'm3_role',  'label' => 'Member 3 Role',     'type' => 'text',     'ph' => 'e.g. Editor'],
                ['key' => 'm3_cred',  'label' => 'Member 3 Creds',    'type' => 'text',     'ph' => 'Real credentials only, e.g. 8 years in payments product roles'],
                ['key' => 'm3_bio',   'label' => 'Member 3 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm3_tags',  'label' => 'Member 3 Tags',     'type' => 'text',     'ph' => 'e.g. Payments, Open Banking'],
                // Member 4
                ['key' => 'm4_init',  'label' => 'Member 4 Initials', 'type' => 'text',     'ph' => 'Initials'],
                ['key' => 'm4_color', 'label' => 'Member 4 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#e04e4e,#8a1c1c)'],
                ['key' => 'm4_name',  'label' => 'Member 4 Name',     'type' => 'text',     'ph' => 'Full name'],
                ['key' => 'm4_role',  'label' => 'Member 4 Role',     'type' => 'text',     'ph' => 'e.g. Editor'],
                ['key' => 'm4_cred',  'label' => 'Member 4 Creds',    'type' => 'text',     'ph' => 'Real credentials only, e.g. 8 years in payments product roles'],
                ['key' => 'm4_bio',   'label' => 'Member 4 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm4_tags',  'label' => 'Member 4 Tags',     'type' => 'text',     'ph' => 'e.g. Payments, Open Banking'],
                // Member 5
                ['key' => 'm5_init',  'label' => 'Member 5 Initials', 'type' => 'text',     'ph' => 'Initials'],
                ['key' => 'm5_color', 'label' => 'Member 5 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#28c78a,#0f7a52)'],
                ['key' => 'm5_name',  'label' => 'Member 5 Name',     'type' => 'text',     'ph' => 'Full name'],
                ['key' => 'm5_role',  'label' => 'Member 5 Role',     'type' => 'text',     'ph' => 'e.g. Editor'],
                ['key' => 'm5_cred',  'label' => 'Member 5 Creds',    'type' => 'text',     'ph' => 'Real credentials only, e.g. 8 years in payments product roles'],
                ['key' => 'm5_bio',   'label' => 'Member 5 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm5_tags',  'label' => 'Member 5 Tags',     'type' => 'text',     'ph' => 'e.g. Payments, Open Banking'],
                // Member 6
                ['key' => 'm6_init',  'label' => 'Member 6 Initials', 'type' => 'text',     'ph' => 'Initials'],
                ['key' => 'm6_color', 'label' => 'Member 6 Colour',   'type' => 'text',     'ph' => 'linear-gradient(135deg,#5b9ef7,#1a4a9e)'],
                ['key' => 'm6_name',  'label' => 'Member 6 Name',     'type' => 'text',     'ph' => 'Full name'],
                ['key' => 'm6_role',  'label' => 'Member 6 Role',     'type' => 'text',     'ph' => 'e.g. Editor'],
                ['key' => 'm6_cred',  'label' => 'Member 6 Creds',    'type' => 'text',     'ph' => 'Real credentials only, e.g. 8 years in payments product roles'],
                ['key' => 'm6_bio',   'label' => 'Member 6 Bio',      'type' => 'textarea', 'ph' => 'Short bio…'],
                ['key' => 'm6_tags',  'label' => 'Member 6 Tags',     'type' => 'text',     'ph' => 'e.g. Payments, Open Banking'],
            ],
        ],

        'timeline' => [
            'label'  => '📅 Timeline',
            'hint'   => 'Vertical milestone timeline with up to 6 events',
            'fields' => [
                ['key' => 'kicker',  'label' => 'Eyebrow',        'type' => 'text', 'ph' => 'Our History'],
                ['key' => 'heading', 'label' => 'Left Heading',   'type' => 'text', 'ph' => 'Our story so far'],
                ['key' => 'subtext', 'label' => 'Left Subtext',   'type' => 'textarea', 'ph' => 'The story of how we got here…'],
                ['key' => 'y1', 'label' => 'Year 1',   'type' => 'text',     'ph' => 'e.g. 2026'],
                ['key' => 't1', 'label' => 'Title 1',  'type' => 'text',     'ph' => 'Milestone'],
                ['key' => 'd1', 'label' => 'Detail 1', 'type' => 'textarea', 'ph' => 'What happened…'],
                ['key' => 'y2', 'label' => 'Year 2',   'type' => 'text',     'ph' => 'Year'],
                ['key' => 't2', 'label' => 'Title 2',  'type' => 'text',     'ph' => 'Milestone'],
                ['key' => 'd2', 'label' => 'Detail 2', 'type' => 'textarea', 'ph' => 'What happened…'],
                ['key' => 'y3', 'label' => 'Year 3',   'type' => 'text',     'ph' => 'Year'],
                ['key' => 't3', 'label' => 'Title 3',  'type' => 'text',     'ph' => 'Milestone'],
                ['key' => 'd3', 'label' => 'Detail 3', 'type' => 'textarea', 'ph' => 'What happened…'],
                ['key' => 'y4', 'label' => 'Year 4',   'type' => 'text',     'ph' => 'Year'],
                ['key' => 't4', 'label' => 'Title 4',  'type' => 'text',     'ph' => ''],
                ['key' => 'd4', 'label' => 'Detail 4', 'type' => 'textarea', 'ph' => ''],
                ['key' => 'y5', 'label' => 'Year 5',   'type' => 'text',     'ph' => 'Year'],
                ['key' => 't5', 'label' => 'Title 5',  'type' => 'text',     'ph' => ''],
                ['key' => 'd5', 'label' => 'Detail 5', 'type' => 'textarea', 'ph' => ''],
                ['key' => 'y6', 'label' => 'Year 6',   'type' => 'text',     'ph' => 'Year'],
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
                ['key' => 's6_title', 'label' => 'Standard 6 Title', 'type' => 'text', 'ph' => 'e.g. Updates'],
                ['key' => 's6_desc',  'label' => 'Standard 6 Desc',  'type' => 'textarea', 'ph' => 'Description…'],
            ],
        ],

        'newsletter_section' => [
            'label'  => '📬 Newsletter Section',
            'hint'   => 'Newsletter signup section with email form',
            'fields' => [
                ['key' => 'badge',   'label' => 'Badge label', 'type' => 'text',     'ph' => '📬 Fintech Wizard Weekly'],
                ['key' => 'heading', 'label' => 'Headline',    'type' => 'text',     'ph' => 'Stay Ahead of Every Fintech Development'],
                ['key' => 'subtext', 'label' => 'Subtext',     'type' => 'textarea', 'ph' => 'What subscribers get, e.g. new articles every week'],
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

/*
 * Starter content for each page template. Everything here is deliberately
 * generic and true for any new publication. Replace it with your own
 * real details — never publish statistics, credentials or history you
 * cannot back up. Sections left empty (for example a team grid with no
 * names) are not shown on the page.
 */
function fw_template_sections( string $tpl ): array {
    $templates = [

        'about' => [
            ['type' => 'hero', 'data' => [
                'kicker'    => 'About Fintech Wizard',
                'headline'  => 'Fintech, Explained Clearly',
                'subtext'   => 'Fintech Wizard publishes plain-English analysis of the technology changing finance — payments, crypto, banking, AI and regulation — so readers can understand what is happening and why it matters.',
                'btn1_text' => 'Contact Us',
                'btn1_url'  => '/contact',
                'btn1_style'=> 'gold',
                'btn2_text' => '✍️ Write For Us',
                'btn2_url'  => '/write-for-us',
                'btn2_style'=> 'ghost',
            ]],
            ['type' => 'two_col', 'data' => [
                'kicker'      => 'Who We Are',
                'heading'     => 'Why We Started Fintech Wizard',
                'left_body'   => 'Replace this with your real story: who runs Fintech Wizard, your background in finance or technology, when you started and why. Readers — and Google — trust finance sites more when they can see the real people behind them.',
                'btn_text'    => 'Read Our Editorial Standards →',
                'btn_url'     => '#standards',
                'right_title' => 'What We Cover',
                'right_items' => "₿ Crypto & blockchain\n💳 Digital payments\n🏦 Banking & neobanks\n📈 WealthTech\n🛡️ Insurtech\n⚖️ RegTech & compliance\n🤖 AI in finance",
            ]],
            ['type' => 'cards_4', 'data' => [
                'kicker'   => 'Our Approach',
                'heading'  => 'How We Work',
                'c1_icon'  => '🔍', 'c1_title' => 'Sourced & Linked',
                'c1_desc'  => 'We link to primary sources — regulators, central banks, company filings and research — so readers can check our claims.',
                'c2_icon'  => '🗓️', 'c2_title' => 'Dated & Updated',
                'c2_desc'  => 'Every article shows when it was published and last updated. We revise articles when rules or data change.',
                'c3_icon'  => '🚫', 'c3_title' => 'No Paid Editorial',
                'c3_desc'  => 'Coverage is not for sale. Any sponsored content is clearly labelled and kept separate.',
                'c4_icon'  => '⚠️', 'c4_title' => 'Education, Not Advice',
                'c4_desc'  => 'We explain how fintech works. Nothing we publish is a recommendation to buy, sell or invest.',
            ]],
            ['type' => 'team_grid', 'data' => [
                'kicker'   => 'Our Team',
                'heading'  => 'The People Behind Fintech Wizard',
                'subtext'  => 'Add each real writer or editor here with their actual background. This section stays hidden until at least one name is filled in.',
            ]],
            ['type' => 'standards_grid', 'data' => [
                'kicker'   => 'Our Standards',
                'heading'  => 'Editorial Policy',
                'subtext'  => 'The rules we follow for everything we publish.',
                's1_icon'  => '📝', 's1_title' => 'Editorial Independence',
                's1_desc'  => 'We do not accept payment for editorial coverage. Sponsored content, if any, is clearly labelled and kept separate from our own articles.',
                's2_icon'  => '✅', 's2_title' => 'Sources',
                's2_desc'  => 'Factual claims are checked against primary sources such as regulatory publications, official statistics, company filings and published research, and we link to them.',
                's3_icon'  => '🔄', 's3_title' => 'Corrections',
                's3_desc'  => 'If we get something wrong we fix it and, for significant errors, add a note to the article. Report an error through our contact page.',
                's4_icon'  => '🔒', 's4_title' => 'Conflicts of Interest',
                's4_desc'  => 'Writers disclose any financial interest in the companies or assets they write about.',
                's5_icon'  => '⚠️', 's5_title' => 'Not Financial Advice',
                's5_desc'  => 'Our content is for general information and education only. Always do your own research or speak to a regulated adviser before making financial decisions.',
            ]],
            ['type' => 'cta_banner', 'data' => [
                'badge'     => 'Get In Touch',
                'heading'   => 'Questions, Tips or Corrections?',
                'subtext'   => 'Whether you want to write for us, advertise, share a story tip or report an error — we would like to hear from you.',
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
                'headline'  => 'Contact Fintech Wizard',
                'subtext'   => 'Story tips, corrections, press enquiries, advertising or a question about an article — send us a message and we will reply as soon as we can.',
                'btn1_text' => '📬 Subscribe to Newsletter',
                'btn1_url'  => '/newsletter',
                'btn1_style'=> 'gold',
                'btn2_text' => '✍️ Write For Us',
                'btn2_url'  => '/write-for-us',
                'btn2_style'=> 'ghost',
            ]],
            ['type' => 'contact_form', 'data' => [
                'kicker'        => 'Contact Details',
                'heading'       => 'Send Us a Message',
                'subtext'       => 'Use the form and choose the inquiry type that fits best. Only list email addresses below that you have actually set up.',
                'email_gen'     => '',
                'email_edit'    => '',
                'email_pr'      => '',
                'email_ads'     => '',
                'response_time' => '',
            ]],
            ['type' => 'faq', 'data' => [
                'heading' => 'Common Questions',
                'q1' => 'How do I submit a story tip?',
                'a1' => 'Use the contact form and choose "Story Tip". Include a short summary, any sources and how we can reach you.',
                'q2' => 'How do I report an error?',
                'a2' => 'Use the contact form and choose "Correction". Include the article link and the specific claim you believe is wrong. We review every correction request.',
                'q3' => 'Can I pay for coverage?',
                'a3' => 'No. Editorial coverage is not for sale. Paid placements, if we offer them, are clearly labelled as sponsored.',
            ]],
        ],

        'advertise' => [
            ['type' => 'hero', 'data' => [
                'kicker'    => 'Advertising',
                'headline'  => 'Advertise on Fintech Wizard',
                'subtext'   => 'Reach readers interested in payments, crypto, banking, AI and regulation. Contact us for current audience figures and rates.',
                'btn1_text' => 'Contact Us About Advertising →',
                'btn1_url'  => '/contact',
                'btn1_style'=> 'gold',
                'btn2_text' => '',
                'btn2_url'  => '',
                'btn2_style'=> 'ghost',
            ]],
            ['type' => 'cards_3', 'data' => [
                'kicker'  => 'Our Rules',
                'heading' => 'Advertising That Respects Readers',
                'subtext' => 'Paid placements never influence our editorial coverage.',
                'c1_icon'  => '🔒', 'c1_title' => 'Editorial Independence',
                'c1_desc'  => 'Advertisers cannot buy, change or remove editorial coverage.',
                'c2_icon'  => '🏷️', 'c2_title' => 'Always Labelled',
                'c2_desc'  => 'Every paid placement is clearly marked "Sponsored" or "Advertisement".',
                'c3_icon'  => '🎯', 'c3_title' => 'Relevant Placements',
                'c3_desc'  => 'Placements can be matched to a topic such as crypto, payments or RegTech.',
            ]],
            ['type' => 'faq', 'data' => [
                'heading' => 'Advertising FAQs',
                'q1' => 'Can I pay for editorial coverage or rankings?',
                'a1' => 'No. Sponsored content is a separate, clearly labelled format and never presented as our own editorial.',
                'q2' => 'How do I get audience figures and rates?',
                'a2' => 'Contact us and we will share current traffic and audience data from our analytics, along with available formats and prices.',
            ]],
            ['type' => 'cta_banner', 'data' => [
                'badge'     => 'Get Started',
                'heading'   => 'Interested in Advertising?',
                'subtext'   => 'Tell us about your campaign and we will reply with current audience figures and options.',
                'btn1_text' => '✉️ Contact Us →',
                'btn1_url'  => '/contact',
            ]],
        ],

        'write_for_us' => [
            ['type' => 'hero', 'data' => [
                'kicker'    => 'Contribute',
                'headline'  => 'Write for Fintech Wizard',
                'subtext'   => 'We welcome pitches from people with real experience in fintech, banking, payments, crypto, compliance or financial technology research.',
                'btn1_text' => 'Submit a Pitch →',
                'btn1_url'  => '#pitch-form',
                'btn1_style'=> 'gold',
                'btn2_text' => 'Read Our Guidelines',
                'btn2_url'  => '#guidelines',
                'btn2_style'=> 'ghost',
            ]],
            ['type' => 'two_col', 'data' => [
                'kicker'      => 'Who We Publish',
                'heading'     => 'Real Experience Matters',
                'left_body'   => 'We prefer contributors who work, or have worked, in the area they write about. Tell us about your background when you pitch — it helps readers trust your article.',
                'btn_text'    => 'Submit Your Pitch →',
                'btn_url'     => '#pitch-form',
                'right_title' => 'Good Fits',
                'right_items' => "✓ Bank, fintech and payments professionals\n✓ Compliance and risk specialists\n✓ Analysts and researchers\n✓ Founders writing about their field\n✗ Generic or ghost-written content\n✗ Articles written to promote a product",
            ]],
            ['type' => 'text_block', 'data' => [
                'heading' => 'Submission Guidelines',
                'body'    => "<strong>Length:</strong> usually 1,000–2,500 words.\n\n<strong>Sources:</strong> link to primary sources for every factual claim — regulators, filings, research. No anonymous sources.\n\n<strong>Conflicts of interest:</strong> disclose any financial interest in the companies or assets you write about.\n\n<strong>Original work:</strong> articles must not be published elsewhere and must reflect your own expertise and analysis.\n\n<strong>Links:</strong> one relevant link to your company or profile is allowed in your author bio.",
            ]],
            ['type' => 'contact_form', 'data' => [
                'kicker'        => 'Submit a Pitch',
                'heading'       => 'Ready to Contribute?',
                'subtext'       => 'Send a 2–3 sentence summary of your article idea and a short note about your professional background. Choose "Write For Us" as the inquiry type.',
                'email_gen'     => '',
                'email_edit'    => '',
                'email_pr'      => '',
                'email_ads'     => '',
                'response_time' => '',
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

    $raw      = wp_unslash( $_POST['fw_pb_sections'] );
    $registry = fw_section_registry();
    $clean    = [];
    if ( ! is_array($raw) ) return;

    foreach ( $raw as $section ) {
        if ( ! is_array($section) ) continue;
        $type = sanitize_key( (string) ($section['type'] ?? '') );
        if ( ! isset($registry[$type]) ) continue;
        $data = [];
        $types = array_column( $registry[$type]['fields'], 'type', 'key' );
        foreach ( (is_array($section['data'] ?? null) ? $section['data'] : []) as $k => $v ) {
            $k = sanitize_key($k);
            if ( ! isset($types[$k]) || is_array($v) ) continue;
            // Rich text keeps safe HTML (bold, links); everything else is plain text.
            $data[$k] = $types[$k] === 'richtext' ? wp_kses_post( (string) $v ) : sanitize_textarea_field( (string) $v );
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
