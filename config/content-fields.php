<?php

// Default UI Arts content fields, independent of the host application.
return [
        [
            'name'      => 'type',
            'type'      => 'select2_from_array',
            'label'     => 'Type',
            // Kept in alphabetical order by label — the dropdown is long enough
            // that anything else is guesswork. Add new types in place.
            'options'   => [
//                'slider'            => 'Slider',
//                'homepage_hero'     => 'Homepage Hero Block',
//                'left_column'       => 'Left Column',
//                'right_column'      => 'Right Column',
//                'services_hero_left'    => 'Services Hero Left Block',
//                'services_hero_right'   => 'Services Hero Right Block',
                'about_us_block'    => 'About Us Block',
                'carousel'          => 'Carousel',
                'client_success_stories' => 'Client Success Stories',
                'cta_panel'         => 'CTA Panel',
                'description_block' => 'Description Block',
                'facts'             => 'Facts',
                'faq'               => 'FAQ',
                '3_column_grid'     => 'Grid: 3 Column',
                '4_column_grid'     => 'Grid: 4 Column',
                'hero'              => 'Hero Block',
                'hero_text_2_column'    => 'Hero Text: 2 Column',
                'logo_grid_with_title'  => 'Logo Grid with Title',
                'mission_block'     => 'Mission Block',
                'photo_grid_block'  => 'Photo Grid Block',
                'recent_works'      => 'Recent Works',
                'section_title'     => 'Section Title',
                'services_block'    => 'Services Block',
                'single_image_block'=> 'Single Image Block',
                'stacked_cards'     => 'Stacked Cards',
                'technology_we_use' => 'Technology We Use',
                'text_1_column'     => 'Text: 1 Column',
                'text_2_column'     => 'Text: 2 Column',
                'text_with_image'   => 'Text With Image',
                'video'             => 'Video Block',
                'what_we_do'        => 'What We Do',
                'why_join_elements' => 'Why Join Elements',
            ],
            'allows_null'   => false,
            // 'slider' is commented out of the options above, so it was selecting
            // a type that no longer exists on every new row.
            'default'       => 'text_1_column',
            'attributes'    => ['data-repeatable-input-name' => 'type'],
            'wrapper'       => ['class' => 'form-group col-md-12'],
        ],
        [
            'name'      => 'title',
            'type'      => 'text',
            'label'     => 'Title',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-title'],
        ],
        [
            'name'      => 'subtitle',
            'type'      => 'text',
            'label'     => 'Subtitle',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-subtitle'],
        ],
        [
            'name'      => 'button_text',
            'type'      => 'text',
            'label'     => 'Button Text',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-button_text'],
        ],
        [
            'name'      => 'button_link',
            'type'      => 'text',
            'label'     => 'Button Link',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-button_link'],
        ],
        [
            'name'      => 'image_pc',
            'type'      => 'browse',
            'label'     => 'Image PC',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-image_pc'],
        ],
        [
            'name'      => 'image_tablet',
            'type'      => 'browse',
            'label'     => 'Image Tablet',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-image_tablet'],
        ],
        [
            'name'      => 'image_mobile',
            'type'      => 'browse',
            'label'     => 'Image Mobile',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-image_mobile'],
        ],
        [
            'name'      => 'description',
            'type'      => 'tinymce',
            'label'     => 'Description',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-description'],
        ],
        [
            'name'      => 'text',
            'type'      => 'tinymce',
            'label'     => 'Text',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-text'],
        ],
        [
            'name'      => 'bigText',
            'type'      => 'checkbox',
            'label'     => 'Big Text',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-bigText'],
        ],
        [
            'name'      => 'isReverse',
            'type'      => 'checkbox',
            'label'     => 'Is Reverse',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-isReverse'],
        ],
        [
            'name'      => 'image_carousel',
            'type'      => 'browse_multiple',
            'label'     => 'Image Carousel',
            'multiple'  => true,
            'sortable'  => true,
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-image_carousel'],
        ],
        [
            'name'      => 'items',
            'type'      => 'table',
            'label'     => 'Items',
            'columns'         => [
                'title'         => 'Title',
                'description'   => 'Description'
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-items'],
        ],
        [
            'name'      => 'faq',
            'type'      => 'table',
            'label'     => 'FAQ / Accordion rows',
            'columns'         => [
                'question'  => 'Question',
                'answer'    => 'Answer',
                'link_text' => 'Link text (optional)',
                'link_url'  => 'Link URL (optional)',
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-faq'],
            'hint'      => 'Link text + URL turn a row into a call to action, e.g. "Apply" with a mailto: link.',
        ],
        [
            'name'      => 'theme',
            'type'      => 'select2_from_array',
            'label'     => 'Theme',
            'options'   => [
                'dark'  => 'Dark (blue background)',
                'light' => 'Light (white background)',
            ],
            'allows_null'   => false,
            'default'       => 'dark',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-theme'],
        ],
        [
            'name'      => 'variant',
            'type'      => 'select2_from_array',
            'label'     => 'Layout variant',
            'options'   => [
                'default'  => 'Default cards',
                'team'     => 'Team portraits',
                'contacts' => 'Contact options',
                'cases'    => 'Case studies (alternating rows)',
                'points'   => 'Points (title beside a list)',
                'routes'   => 'Route cards (with button)',
                'services' => 'Stacked Cards: services (points, In practice, button)',
            ],
            'allows_null'   => false,
            'default'       => 'default',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-variant'],
        ],
        [
            'name'      => 'facts',
            'type'      => 'table',
            'label'     => 'Facts block',
            'columns'         => [
                'title' => 'Title',
                'value' => 'Value'
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-facts'],
        ],
        [
            'name'      => 'text_1_column',
            'type'      => 'tinymce',
            'label'     => 'Content',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-text_1_column'],
        ],
        [
            'name'      => 'text_2_column_left',
            'type'      => 'tinymce',
            'label'     => 'Content Left',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-text_2_column_left'],
        ],
        [
            'name'      => 'text_2_column_right',
            'type'      => 'tinymce',
            'label'     => 'Content Right',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-text_2_column_right'],
        ],

        [
            'name'      => 'featured_image',
            'type'      => 'browse',
            'label'     => 'Featured image',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-featured_image'],
        ],
        [
            'name'      => 'preview_image',
            'type'      => 'browse',
            'label'     => 'Preview image',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-preview_image'],
        ],
        [
            'name'      => 'gallery',
            'type'      => 'browse_multiple',
            'label'     => 'Gallery',
            'multiple'  => true,
            'sortable'  => true,
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-gallery'],
        ],
        [
            'name'      => 'primary_button_text',
            'type'      => 'text',
            'label'     => 'Primary button text',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-primary_button_text'],
        ],
        [
            'name'      => 'primary_button_url',
            'type'      => 'text',
            'label'     => 'Primary button URL',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-primary_button_url'],
        ],
        [
            'name'      => 'image_with_link',
            'type'      => 'repeatable',
            'label'     => 'Image with link',
            'fields'    => [
                [
                    'name'      => 'image',
                    'type'      => 'browse',
                    'label'     => 'Image',
                ],
                [
                    'name'      => 'link',
                    'type'      => 'text',
                    'label'     => 'Link url',
                ],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-image_with_link'],
        ],
        [
            'name'      => 'hero_text_2_column',
            'type'      => 'repeatable',
            'label'     => 'Hero text 2 column',
            'fields'    => [
                [
                    'name'      => 'hero_text_column',
                    'type'      => 'select2_from_array',
                    'label'     => 'Hero text column',
                    'options'   => [
                        'left'  => 'Left',
                        'right' => 'Right',
                    ],
                ],
                [
                    'name'      => 'hero_text',
                    'type'      => 'tinymce',
                    'label'     => 'Hero text',
                ],
                [
                    'name'      => 'small_text',
                    'type'      => 'tinymce',
                    'label'     => 'Small text',
                ],
                [
                    'name'      => 'link_url',
                    'type'      => 'text',
                    'label'     => 'Link url',
                ],
                [
                    'name'      => 'link_text',
                    'type'      => 'text',
                    'label'     => 'Link text',
                ],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-hero_text_2_column'],
        ],
        [
            'name'      => '3_column_grid',
            'type'      => 'repeatable',
            'label'     => '3 Column Grid',
            'fields'    => [
                [
                    'name'      => 'title',
                    'type'      => 'text',
                    'label'     => 'Title',
                ],
                [
                    'name'      => 'image',
                    'type'      => 'browse',
                    'label'     => 'Image',
                ],
                [
                    'name'      => 'description',
                    'type'      => 'tinymce',
                    'label'     => 'Description',
                ],
                [
                    'name'      => 'link',
                    'type'      => 'text',
                    'label'     => 'Link',
                ],
                [
                    'name'      => 'link_text',
                    'type'      => 'text',
                    'label'     => 'Link text (Route cards button)',
                ],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-3_column_grid'],
        ],
        [
            'name'      => '4_column_grid',
            'type'      => 'repeatable',
            'label'     => '4 Column Grid',
            'fields'    => [
                [
                    'name'      => 'title',
                    'type'      => 'text',
                    'label'     => 'Title',
                ],
                [
                    'name'      => 'image',
                    'type'      => 'browse',
                    'label'     => 'Image',
                ],
                [
                    'name'      => 'description',
                    'type'      => 'tinymce',
                    'label'     => 'Description',
                ],
                [
                    'name'      => 'link',
                    'type'      => 'text',
                    'label'     => 'Link',
                ],
                [
                    'name'      => 'link_text',
                    'type'      => 'text',
                    'label'     => 'Link text (Route cards button)',
                ],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-4_column_grid'],
        ],
        [
            'name'      => 'why_join_elements',
            'type'      => 'repeatable',
            'label'     => 'Why join elements',
            'fields'    => [
                [
                    'name'      => 'image',
                    'type'      => 'browse',
                    'label'     => 'Image',
                ],
                [
                    'name'      => 'description',
                    'type'      => 'tinymce',
                    'label'     => 'Description',
                ],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-why_join_elements'],
        ],
        [
            'name'      => 'video',
            'type'      => 'tinymce',
            'label'     => 'Video',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-video'],
        ],

        // --- Blocks ported from the page-level "Home ..." blocks so they can be
        // --- placed on any page, in any order, as many times as needed.
        // The chip lists are one-per-line textareas rather than nested tables:
        // a table inside a repeatable is not rendered by the content editor.

        // What We Do
        [
            'name'      => 'we_do_title',
            'type'      => 'text',
            'label'     => 'Section title',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-we_do_title'],
        ],
        [
            'name'      => 'we_do_subtitle',
            'type'      => 'text',
            'label'     => 'Section subtitle',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-we_do_subtitle'],
        ],
        [
            'name'      => 'we_do_items',
            'type'      => 'repeatable',
            'label'     => 'Cards',
            'fields'    => [
                ['name' => 'image',       'type' => 'browse',   'label' => 'Image'],
                ['name' => 'title',       'type' => 'text',     'label' => 'Title'],
                ['name' => 'services',    'type' => 'textarea', 'label' => 'Services — one per line'],
                ['name' => 'button_text', 'type' => 'text',     'label' => 'Button text'],
                ['name' => 'button_url',  'type' => 'text',     'label' => 'Button url'],
                ['name' => 'secondary_button_text', 'type' => 'text', 'label' => 'Second link text (optional)'],
                ['name' => 'secondary_button_url',  'type' => 'text', 'label' => 'Second link url (optional)'],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-we_do_items'],
        ],

        // Technology We Use
        [
            'name'      => 'tech_title',
            'type'      => 'text',
            'label'     => 'Section title',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-tech_title'],
        ],
        [
            'name'      => 'tech_subtitle',
            'type'      => 'text',
            'label'     => 'Section subtitle',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-tech_subtitle'],
        ],
        [
            'name'      => 'tech_items',
            'type'      => 'repeatable',
            'label'     => 'Stacks',
            'fields'    => [
                ['name' => 'icon',         'type' => 'browse',   'label' => 'Icon'],
                ['name' => 'title',        'type' => 'text',     'label' => 'Title'],
                ['name' => 'technologies', 'type' => 'textarea', 'label' => 'Technologies — one per line'],
                ['name' => 'button_text',  'type' => 'text',     'label' => 'Button text'],
                ['name' => 'button_url',   'type' => 'text',     'label' => 'Button url'],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-tech_items'],
        ],

        // About Us
        [
            'name'      => 'about_col_title',
            'type'      => 'text',
            'label'     => 'Left column title',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-about_col_title'],
        ],
        [
            'name'      => 'about_col_text',
            'type'      => 'textarea',
            'label'     => 'Left column text',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-about_col_text'],
        ],
        [
            'name'      => 'right_column_title',
            'type'      => 'text',
            'label'     => 'Right column title',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-right_column_title'],
        ],
        [
            'name'      => 'about_pills',
            'type'      => 'repeatable',
            'label'     => 'Pills',
            'fields'    => [
                ['name' => 'icon', 'type' => 'browse',   'label' => 'Icon'],
                ['name' => 'text', 'type' => 'textarea', 'label' => 'Text'],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-about_pills'],
        ],

        // Client Success Stories
        [
            'name'      => 'stories',
            'type'      => 'repeatable',
            'label'     => 'Stories',
            'fields'    => [
                ['name' => 'text',            'type' => 'textarea', 'label' => 'Quote'],
                ['name' => 'client_name',     'type' => 'text',     'label' => 'Client name'],
                ['name' => 'client_position', 'type' => 'text',     'label' => 'Client position'],
                ['name' => 'client_company',  'type' => 'text',     'label' => 'Client company'],
                ['name' => 'photo',           'type' => 'browse',   'label' => 'Photo'],
                ['name' => 'logo',            'type' => 'browse',   'label' => 'Logo'],
                ['name' => 'url',             'type' => 'text',     'label' => 'URL'],
            ],
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-stories'],
        ],

        // Stacked Cards: case studies as full-width cards that stack on scroll.
        // Field names are unique because content field definitions are global.
        [
            'name'      => 'stack_title',
            'type'      => 'text',
            'label'     => 'Section title',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-stack_title'],
        ],
        [
            'name'      => 'stack_button_text',
            'type'      => 'text',
            'label'     => 'Button text (secondary, beside the title)',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-stack_button_text'],
        ],
        [
            'name'      => 'stack_button_url',
            'type'      => 'text',
            'label'     => 'Button url',
            'wrapper'   => ['class' => 'form-group col-md-6 fields field-stack_button_url'],
        ],
        [
            'name'      => 'stack_items',
            'type'      => 'repeatable',
            'label'     => 'Cards',
            'fields'    => [
                ['name' => 'image',     'type' => 'browse',   'label' => 'Cover image (JPG or PNG, about 1500 x 1050)'],
                ['name' => 'industry',  'type' => 'text',     'label' => 'Industry, e.g. Fashion retail'],
                ['name' => 'name',      'type' => 'text',     'label' => 'Client name'],
                ['name' => 'lead',      'type' => 'text',     'label' => 'Lead line'],
                ['name' => 'text',      'type' => 'textarea', 'label' => 'Story, two or three sentences'],
                ['name' => 'link',      'type' => 'text',     'label' => 'Case link (optional, makes the whole card clickable)'],
                ['name' => 'link_text', 'type' => 'text',     'label' => 'Link text (default: Read the case)'],
                // Used by the "services" layout variant only.
                ['name' => 'points',    'type' => 'textarea', 'label' => 'Services variant: bullet list, one item per line'],
                ['name' => 'case_name', 'type' => 'text',     'label' => 'Services variant: In practice, client name'],
                ['name' => 'case_text', 'type' => 'textarea', 'label' => 'Services variant: In practice, one sentence that follows the client name'],
                ['name' => 'case_link', 'type' => 'text',     'label' => 'Services variant: In practice, case link (optional)'],
                ['name' => 'anchor',    'type' => 'text',     'label' => 'Services variant: anchor id (optional), e.g. ecommerce'],
            ],
            'hint'      => 'Layout variant "Stacked Cards: services" turns a card into a service: Client name is the service title, Story is the intro, Case link and Link text become the button.',
            'wrapper'   => ['class' => 'form-group col-md-12 fields field-stack_items'],
        ],
    ];
