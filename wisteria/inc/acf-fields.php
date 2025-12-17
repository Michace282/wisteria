<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group') || !function_exists('acf_add_options_page')) {
        return;
    }

    acf_add_options_page([
        'page_title'  => __('Front Page Settings', 'wisteria'),
        'menu_title'  => __('Front Page', 'wisteria'),
        'menu_slug'   => 'wisteria-front-page',
        'capability'  => 'manage_options',
        'redirect'    => false,
        'position'    => 58,
        'icon_url'    => 'dashicons-admin-home',
    ]);

    acf_add_local_field_group([
        'key'                   => 'group_wisteria_front_page',
        'title'                 => __('Front Page Content', 'wisteria'),
        'menu_order'            => 0,
        'fields'                => [
            [
                'key'   => 'tab_hero',
                'label' => __('Hero', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_hero_title',
                'label' => __('Hero title', 'wisteria'),
                'name'  => 'hero_title',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_hero_text',
                'label' => __('Hero text', 'wisteria'),
                'name'  => 'hero_text',
                'type'  => 'textarea',
                'rows'  => 3,
            ],
            [
                'key'   => 'field_hero_cta',
                'label' => __('Hero CTA', 'wisteria'),
                'name'  => 'hero_cta',
                'type'  => 'link',
                'return_format' => 'array',
            ],
            [
                'key'   => 'field_hero_slides',
                'label' => __('Hero slides', 'wisteria'),
                'name'  => 'hero_slides',
                'type'  => 'repeater',
                'button_label' => __('Add slide', 'wisteria'),
                'sub_fields' => [
                    [
                        'key'   => 'field_hero_slide_background',
                        'label' => __('Background image', 'wisteria'),
                        'name'  => 'background',
                        'type'  => 'image',
                        'return_format' => 'array',
                        'preview_size'  => 'medium',
                    ],
                ],
            ],
            [
                'key'   => 'field_hero_promo_title',
                'label' => __('Promo block title', 'wisteria'),
                'name'  => 'hero_promo_title',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_hero_promo_cta',
                'label' => __('Promo block CTA', 'wisteria'),
                'name'  => 'hero_promo_cta',
                'type'  => 'link',
                'return_format' => 'array',
            ],

            [
                'key'   => 'tab_bestsellers',
                'label' => __('Bestsellers', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_bestsellers_heading',
                'label' => __('Heading', 'wisteria'),
                'name'  => 'bestsellers_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_bestsellers_cta',
                'label' => __('CTA link', 'wisteria'),
                'name'  => 'bestsellers_cta',
                'type'  => 'link',
                'return_format' => 'array',
            ],
            [
                'key'   => 'field_bestsellers_count',
                'label' => __('Products to show', 'wisteria'),
                'name'  => 'bestsellers_count',
                'type'  => 'number',
                'default_value' => 8,
                'min'   => 1,
                'max'   => 24,
            ],
            [
                'key'   => 'field_bestsellers_override',
                'label' => __('Manual product override', 'wisteria'),
                'name'  => 'bestsellers_override_products',
                'type'  => 'relationship',
                'post_type' => ['product'],
                'return_format' => 'id',
                'filters' => ['search'],
                'instructions' => __('Select specific products to show instead of automatic bestsellers.', 'wisteria'),
            ],

            [
                'key'   => 'tab_new_arrivals',
                'label' => __('New arrivals', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_new_arrivals_heading',
                'label' => __('Heading', 'wisteria'),
                'name'  => 'new_arrivals_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_new_arrivals_cta',
                'label' => __('CTA link', 'wisteria'),
                'name'  => 'new_arrivals_cta',
                'type'  => 'link',
                'return_format' => 'array',
            ],
            [
                'key'   => 'field_new_arrivals_count',
                'label' => __('Products to show', 'wisteria'),
                'name'  => 'new_arrivals_count',
                'type'  => 'number',
                'default_value' => 8,
                'min'   => 1,
                'max'   => 24,
            ],

            [
                'key'   => 'tab_hair',
                'label' => __('Hair products block', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_hair_title',
                'label' => __('Title', 'wisteria'),
                'name'  => 'hair_block_title',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_hair_text',
                'label' => __('Text', 'wisteria'),
                'name'  => 'hair_block_text',
                'type'  => 'textarea',
                'rows'  => 3,
            ],
            [
                'key'   => 'field_hair_image',
                'label' => __('Image', 'wisteria'),
                'name'  => 'hair_block_image',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],
            [
                'key'   => 'field_hair_cta',
                'label' => __('CTA', 'wisteria'),
                'name'  => 'hair_block_cta',
                'type'  => 'link',
                'return_format' => 'array',
            ],
            [
                'key'   => 'field_hair_products',
                'label' => __('Selected products', 'wisteria'),
                'name'  => 'hair_block_products',
                'type'  => 'relationship',
                'post_type' => ['product'],
                'return_format' => 'id',
            ],

            [
                'key'   => 'tab_trio',
                'label' => __('Trio blocks', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_trio_blocks',
                'label' => __('Blocks', 'wisteria'),
                'name'  => 'trio_blocks',
                'type'  => 'repeater',
                'button_label' => __('Add block', 'wisteria'),
                'sub_fields' => [
                    [
                        'key'   => 'field_trio_title',
                        'label' => __('Title', 'wisteria'),
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_trio_text',
                        'label' => __('Text', 'wisteria'),
                        'name'  => 'text',
                        'type'  => 'textarea',
                        'rows'  => 3,
                    ],
                    [
                        'key'   => 'field_trio_link',
                        'label' => __('Link', 'wisteria'),
                        'name'  => 'link',
                        'type'  => 'link',
                        'return_format' => 'array',
                    ],
                    [
                        'key'   => 'field_trio_image',
                        'label' => __('Image', 'wisteria'),
                        'name'  => 'image',
                        'type'  => 'image',
                        'return_format' => 'array',
                        'preview_size'  => 'medium',
                    ],
                ],
            ],

            [
                'key'   => 'tab_faq',
                'label' => __('FAQ teaser', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_faq_teaser_items',
                'label' => __('Teaser items', 'wisteria'),
                'name'  => 'faq_teaser_items',
                'type'  => 'repeater',
                'button_label' => __('Add FAQ teaser', 'wisteria'),
                'sub_fields' => [
                    [
                        'key'   => 'field_faq_teaser_question',
                        'label' => __('Question', 'wisteria'),
                        'name'  => 'question',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_faq_teaser_answer',
                        'label' => __('Answer', 'wisteria'),
                        'name'  => 'answer',
                        'type'  => 'textarea',
                        'rows'  => 3,
                    ],
                    [
                        'key'   => 'field_faq_teaser_linked',
                        'label' => __('Related FAQ', 'wisteria'),
                        'name'  => 'faq_item',
                        'type'  => 'post_object',
                        'post_type' => ['faq'],
                        'return_format' => 'object',
                        'ui' => true,
                    ],
                ],
            ],
            [
                'key'   => 'field_faq_teaser_count',
                'label' => __('Fallback FAQ count', 'wisteria'),
                'name'  => 'faq_teaser_count',
                'type'  => 'number',
                'default_value' => 3,
                'min'   => 1,
                'max'   => 10,
            ],
            [
                'key'   => 'field_faq_view_all',
                'label' => __('FAQ "view all" link', 'wisteria'),
                'name'  => 'faq_view_all_link',
                'type'  => 'link',
                'return_format' => 'array',
            ],

            [
                'key'   => 'tab_consumables',
                'label' => __('Витратні матеріали', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_consumables_categories',
                'label' => __('Categories', 'wisteria'),
                'name'  => 'consumables_categories',
                'type'  => 'repeater',
                'button_label' => __('Add category card', 'wisteria'),
                'sub_fields' => [
                    [
                        'key'   => 'field_consumables_title',
                        'label' => __('Title override', 'wisteria'),
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_consumables_term',
                        'label' => __('Product category', 'wisteria'),
                        'name'  => 'product_category',
                        'type'  => 'taxonomy',
                        'taxonomy' => 'product_cat',
                        'field_type' => 'select',
                        'return_format' => 'object',
                    ],
                    [
                        'key'   => 'field_consumables_image',
                        'label' => __('Cover image', 'wisteria'),
                        'name'  => 'cover_image',
                        'type'  => 'image',
                        'return_format' => 'array',
                        'preview_size'  => 'medium',
                    ],
                    [
                        'key'   => 'field_consumables_link',
                        'label' => __('Link override', 'wisteria'),
                        'name'  => 'link',
                        'type'  => 'link',
                        'return_format' => 'array',
                    ],
                ],
            ],

            [
                'key'   => 'tab_world',
                'label' => __('У світі Wisteria', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_world_heading',
                'label' => __('Heading', 'wisteria'),
                'name'  => 'world_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_world_posts',
                'label' => __('Selected posts', 'wisteria'),
                'name'  => 'world_posts',
                'type'  => 'relationship',
                'post_type' => ['post'],
                'return_format' => 'id',
            ],
            [
                'key'   => 'field_world_posts_count',
                'label' => __('Fallback posts count', 'wisteria'),
                'name'  => 'world_posts_count',
                'type'  => 'number',
                'default_value' => 3,
                'min'   => 1,
                'max'   => 12,
            ],

            [
                'key'   => 'tab_testimonials',
                'label' => __('Testimonials', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_testimonials_title',
                'label' => __('Section title', 'wisteria'),
                'name'  => 'testimonials_title',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_testimonials_cover',
                'label' => __('Section cover image', 'wisteria'),
                'name'  => 'testimonials_cover_image',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],
            [
                'key'   => 'field_testimonials_items',
                'label' => __('Selected testimonials', 'wisteria'),
                'name'  => 'testimonials_items',
                'type'  => 'relationship',
                'post_type' => ['testimonial'],
                'return_format' => 'id',
            ],
            [
                'key'   => 'field_testimonials_count',
                'label' => __('Fallback testimonials count', 'wisteria'),
                'name'  => 'testimonials_count',
                'type'  => 'number',
                'default_value' => 3,
                'min'   => 1,
                'max'   => 12,
            ],

            [
                'key'   => 'tab_newsletter',
                'label' => __('Newsletter', 'wisteria'),
                'type'  => 'tab',
            ],
            [
                'key'   => 'field_newsletter_heading',
                'label' => __('Heading', 'wisteria'),
                'name'  => 'newsletter_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_newsletter_subheading',
                'label' => __('Subheading', 'wisteria'),
                'name'  => 'newsletter_subheading',
                'type'  => 'textarea',
                'rows'  => 3,
            ],
            [
                'key'   => 'field_newsletter_button',
                'label' => __('Submit button label', 'wisteria'),
                'name'  => 'newsletter_button_label',
                'type'  => 'text',
                'default_value' => __('Subscribe', 'wisteria'),
            ],
        ],
        'location'              => [
            [
                [
                    'param'    => 'options_page',
                    'operator' => '==',
                    'value'    => 'wisteria-front-page',
                ],
            ],
        ],
    ]);
});
