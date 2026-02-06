<?php
if(!class_exists('MV_Slider_Post_Type')){
    class MV_Slider_Post_Type{
        public function __construct()
        {
            add_action('init',[$this, 'createPostType']);
        }

        public function createPostType(){
            register_post_type('mv-slider', [
                'label' => 'Slider',
                'description' => 'CPT for MV Slider Plugin',
                'labels' => [
                    'name' => 'Sliders',
                    'singular_name' => 'Slider'
                ],
                'public' => true,
                'supports' => ['title', 'editor', 'thumbnail'],
                'hierarchical' => false,
                'show_ui' => true,
                'show_in_menu' => true,
                'menu_position' => 5,
                'show_in_admin_bar' => true,
                'show_in_nav_menus' => true,
                'can_export' => true,
                'has_archive' => false,
                'exclude_from_search' => false,
                'publicly_queryable' => true,
                'show_in_rest' => true,
                'menu_icon' => 'dashicons-images-alt2',
            ]);
        }
    }
}