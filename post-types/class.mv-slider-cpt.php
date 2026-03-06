<?php
if(!class_exists('MV_Slider_Post_Type')){
    class MV_Slider_Post_Type{
        public function __construct()
        {
            add_action('init',[$this, 'createPostType']);
            add_action('add_meta_boxes', [$this, 'addMetaBoxes']);
            add_action('save_post', [$this, 'save_slider_post'], 10, 2);
            add_filter('manage_mv-slider_posts_columns', [$this, 'mvSliderCptColumns']);
            add_action('manage_mv-slider_posts_custom_column', [$this, 'mvSliderCustomColumns'], 10, 2);
            add_filter('manage_edit-mv-slider_sortable_columns', [$this, 'mvSliderSortableColumns']);
        }

        public function createPostType(){
            $labels = array(
                'name'                  => _x( 'Sliders', 'Post type general name', 'mv-slider' ),
                'singular_name'         => _x( 'Slider', 'Post type singular name', 'mv-slider' ),
                'menu_name'             => _x( 'Sliders', 'Admin Menu text', 'mv-slider' ),
                'name_admin_bar'        => _x( 'Slider', 'Add New on Toolbar', 'mv-slider' ),
                'add_new'               => __( 'Add New', 'mv-slider' ),
                'add_new_item'          => __( 'Add New Slider', 'mv-slider' ),
                'new_item'              => __( 'New Slider', 'mv-slider' ),
                'edit_item'             => __( 'Edit Slider', 'mv-slider' ),
                'view_item'             => __( 'View Slider', 'mv-slider' ),
                'all_items'             => __( 'All Sliders', 'mv-slider' ),
                'search_items'          => __( 'Search Sliders', 'mv-slider' ),
                'parent_item_colon'     => __( 'Parent Sliders:', 'mv-slider' ),
                'not_found'             => __( 'No sliders found.', 'mv-slider' ),
                'not_found_in_trash'    => __( 'No sliders found in Trash.', 'mv-slider' ),
                'featured_image'        => _x( 'Slider Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'mv-slider' ),
                'archives'              => _x( 'Slider archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'mv-slider' ),
                'insert_into_item'      => _x( 'Insert into slider', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'mv-slider' ),
                'uploaded_to_this_item' => _x( 'Uploaded to this slider', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'mv-slider' ),
                'filter_items_list'     => _x( 'Filter sliders list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'mv-slider' ),
                'items_list_navigation' => _x( 'Sliders list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'mv-slider' ),
                'items_list'            => _x( 'Sliders list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'mv-slider' )
            );

            
            register_post_type('mv-slider', [
                'label' => 'Slider',
                'description' => 'CPT for MV Slider Plugin',
                'labels' => $labels,
                'public' => true,
                'supports' => ['title', 'editor', 'thumbnail'],
                'hierarchical' => false,
                'show_ui' => true,
                'show_in_menu' => false,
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

        public function mvSliderCptColumns($columns){
            $columns['mv_slider_link_text'] = esc_html__('Link Text', 'mv-slider');
            $columns['mv_slider_link_url'] = esc_html__('Link URL', 'mv-slider');
            return $columns;
        }

        public function mvSliderCustomColumns($column, $postId){
            switch ($column){
                case 'mv_slider_link_text':
                    echo esc_html(get_post_meta($postId, 'mv_slider_link_text', true));
                    break;
                case 'mv_slider_link_url':
                    echo esc_url(get_post_meta($postId, 'mv_slider_link_url', true));
                    break;
            }
        }

        public function mvSliderSortableColumns($columns){
            $columns['mv_slider_link_text'] = 'mv_slider_link_text';
            return $columns;
        }

        public function addMetaBoxes(){
            add_meta_box('mv_slider_meta_box', 'Link Options', [$this, 'addInnerMetaBoxes'], 'mv-slider', 'normal', 'high');
        }

        public function addInnerMetaBoxes($post){
            require_once(MV_SLIDER_PATH . 'views/mv-slider_metabox.php');
        }

        public function save_slider_post($postId){
            if (isset($_POST['mv_slider_nonce'])){
                if(!wp_verify_nonce($_POST['mv_slider_nonce'], 'mv_slider_nonce')){
                    return;
                }
            }

            if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE){
                return;
            }

            if (isset($_POST['post_type']) && $_POST['post_type'] === 'mv-slider'){
                if(!current_user_can('edit_page', $postId) || !current_user_can('edit_post', $postId)){
                    return;
                }
            }

            if(isset($_POST['action']) && $_POST['action'] == 'editpost'){
                $oldLinkText = get_post_meta($postId,'mv_slider_link_text', true);
                $newLinkText = sanitize_text_field($_POST['mv_slider_link_text']);
                $oldLinkUrl = get_post_meta($postId,'mv_slider_link_url', true);
                $newLinkUrl = sanitize_text_field($_POST['mv_slider_link_url']) ?? 'https://example.com';

                update_post_meta($postId, 'mv_slider_link_text', $newLinkText, $oldLinkText);
                update_post_meta($postId, 'mv_slider_link_url', $newLinkUrl, $oldLinkUrl);
            }
        }
    }
}