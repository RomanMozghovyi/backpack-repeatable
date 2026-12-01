<?php
return [
    'lazy_threshold' => 5,
    'assets' => [
        'tinymce' => 'https://cdn.jsdelivr.net/npm/tinymce@5.10.9/tinymce.min.js',
        'colorbox_js' => 'https://cdn.jsdelivr.net/npm/jquery-colorbox@1.6.4/jquery.colorbox-min.js',
        'colorbox_css' => 'https://cdn.jsdelivr.net/npm/jquery-colorbox@1.6.4/example2/colorbox.css',
        'jquery_ui' => 'https://cdn.jsdelivr.net/npm/jquery-ui-dist@1.13.3/jquery-ui.min.js',
    ],
    'default_content_type' => 'text_1_column',
            'content_types'   => [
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
    'fields' => require __DIR__.'/content-fields.php',
    'fields_by_type' => [
            'slider'    => [
                'title',
                'subtitle',
                'button_text',
                'button_link',
                'image_pc',
                'image_tablet',
                'image_mobile',
            ],
            'hero'  => [
                'title',
                'description',
                'image_pc',
                'image_tablet',
                'image_mobile',
            ],
            'shop_hero'  => [
                'title',
                'description',
                'image_pc',
                'image_tablet',
                'image_mobile',
            ],
            'shop_categories'  => [
                'shop_categories'
            ],
            'text_with_image'   => [
                'title',
                'button_text',
                'button_link',
                'text',
                'image_pc',
                'image_tablet',
                'image_mobile',
                'bigText',
                'isReverse',
            ],
            'carousel'  => [
                'image_carousel',
            ],
            'photo_grid_block'  => [
                'image_carousel',
            ],
            'single_image_block' => [
                'featured_image',
            ],
            'mission_block' => [
                'title',
                'description',
                'items',
            ],
            'faq'   => [
                'title',
                'description',
                'faq',
                'theme',
            ],
            'facts'   => [
                'facts',
            ],
            'text_1_column' => [
                'text_1_column',
            ],
            'text_2_column' => [
                'text_2_column_left',
                'text_2_column_right',
            ],
            // Standalone heading for a run of blocks that have no title of their
            // own, e.g. a series of Text With Image rows.
            'section_title' => [
                'title',
                'description',
            ],
            'cta_panel' => [
                'title',
                'text',
                'button_text',
                'button_link',
            ],
            // Ported from the page-level "Home ..." blocks. The field names are
            // unique because content field definitions are global; the API
            // reshapes them into what the existing components already expect.
            'what_we_do' => [
                'we_do_title',
                'we_do_subtitle',
                'we_do_items',
            ],
            'technology_we_use' => [
                'tech_title',
                'tech_subtitle',
                'tech_items',
            ],
            'about_us_block' => [
                'title',
                'about_col_title',
                'about_col_text',
                'right_column_title',
                'about_pills',
            ],
            'client_success_stories' => [
                'title',
                'stories',
            ],
            'stacked_cards' => [
                'stack_title',
                'stack_button_text',
                'stack_button_url',
                'stack_items',
                'variant',
            ],
            'services_hero_right' => [
                'featured_image',
                'preview_image',
                'gallery'
            ],
            'services_hero_left' => [
                'title',
                'subtitle',
                'primary_button_text',
                'primary_button_url',
            ],
            'hero_text_2_column' => [
                'hero_text_2_column',
            ],
            'logo_grid_with_title' => [
                'title',
                'description',
                'image_with_link',
            ],
            '3_column_grid' => [
                'title',
                'description',
                '3_column_grid',
                'variant',
            ],
            '4_column_grid' => [
                'title',
                'description',
                '4_column_grid',
                'variant',
            ],
            'why_join_elements' => [
                'why_join_elements',
            ],
            'services_block' => [
                'title',
                'text',
            ],
            'recent_works' => [
                'title',
                'text',
            ],
            'video' => [
                'video',
            ],
            'description_block' => [
                'description',
            ],
    ],
    'tinymce_options' => [
            'plugins' => 'directionality visualblocks visualchars image link media table charmap nonbreaking anchor advlist lists wordcount imagetools textpattern code paste',
            'toolbar' => 'formatselect | bold italic strikethrough forecolor backcolor | link image media | alignleft aligncenter alignright alignjustify | numlist bullist outdent indent | removeformat | code ',
            'extended_valid_elements' => 'img[class|src|border=0|alt|title|hspace|vspace|width|height|align|onmouseover|onmouseout|name|loading=lazy]',
            'invalid_elements' => 'xml,style,script',
            'paste_enable_default_filters' => false,
            'paste_word_valid_elements' => 'b,strong,i,em,h1,h2,h3,h4,h5,h6,blockquote,code',
            'link_list' => '/json/links',
            'height' => 400,
            'relative_urls' => false,
            'remove_script_host' => false,
            'convert_urls' => true
    ],
    'allowed_fields' => ['text', 'textarea', 'number', 'email', 'url', 'hidden', 'select_from_array', 'select2_from_array', 'browse', 'browse_multiple', 'tinymce', 'checkbox', 'date', 'datetime', 'color', 'table'],
];
