<?php
    // Add Stylesheet Link
    function for_style_sheet(){
        wp_enqueue_style('style', get_stylesheet_uri());
    }
    add_action('wp_enqueue_scripts', 'for_style_sheet');

    // for remove p tag
    // remove_filter( 'the_content', 'wpautop' );
    
    // custom logo
    add_theme_support( 'custom-logo' );
    function themename_custom_logo_setup() {
        $defaults = array(
            // 'height'      => 200,
            // 'width'       => 400,
            'flex-height' => true,
            'flex-width'  => true,
            'header-text' => array( 'site-title', 'site-description' ),
        );
       add_theme_support( 'custom-logo', $defaults );
    }
    add_action( 'after_setup_theme', 'themename_custom_logo_setup' );
    // logo end

    function add_slug_body_class( $classes ) {
        global $post;
        if ( isset( $post ) ) {
            $classes[] = $post->post_type . '-' . $post->post_name;
        }
        return $classes;
    }
    add_filter( 'body_class', 'add_slug_body_class' );

    // Register Widgets
    register_sidebar(array(
        'name' => 'Footer Widget',
        'id'   => 'footer',
        'description'   => 'This is the widgetized sidebar.',
        'before_widget' => '<div class="box sidebar-box">',
        'after_widget' => '</div>',
        'before_title' => '<h5 class="title">',
        'after_title' => '</h5><div class="inner-content ">',
    ));

    // Register Menus
    register_nav_menus(array(
        'primary' => __('Primary Menu'),
        'footer' => __('Footer Menu'),
        'footer-col-1' => __('Footer Col 1'),
        // 'search-2' => __('Search 2'),
    ));


    // For Main Slider
    // register_post_type( 'main-slider',
    //     array(
    //     'labels' => array(
    //     'name'                  => __( 'Main Slider' ),
    //     'singular_name'         => __( 'Main Slider' ),
    //     'add_new'               => __( 'Add new Slider' ),
    //     'add_new_item'          => __( 'Add new Slider' ),
    //     'new_item'              => __( 'New Slider' ),
    //     'view_item'             => __( 'View Slider' ),
    //     'search_items'          => __( 'Search Slider Items' ),
    //     'not_found_in_trash'    => __( 'No Slider Items Found in Trash' ),
    //     'menu_icon'             => 'dashicons-slides',
    //     'has_archive'           => true,
    //     ),
    //     'public' => true,
    //     'supports' => array('title', 'editor', 'thumbnail'),
    //     )
    // );

    // services
    register_post_type( 'service',
        array(
        'labels' => array(
        'name'                  => __( 'Services' ),
        'singular_name'         => __( 'Service' ),
        'add_new'               => __( 'Add new Service' ),
        'add_new_item'          => __( 'Add new Service' ),
        'new_item'              => __( 'New Service' ),
        'view_item'             => __( 'View Service' ),
        'search_items'          => __( 'Search Service Items' ),
        'not_found_in_trash'    => __( 'No Service Items Found in Trash' ),
        'menu_icon'             => 'dashicons-slides',
        'has_archive'           => true,
        ),
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        )
    );

    add_theme_support('post-thumbnails');

    // Replace the Default Posts name to new name
    
    // function default_post_type_name_replace() {
    //     global $portfolio;
    //     global $subportfolio;
    //     $Products[5][0] = 'Portfolio';
    //     $PubPortfolio['edit.php'][5][0] = 'Portfolio';
    //     $PubPortfolio['edit.php'][10][0] = 'Add New ';
    //     $PubPortfolio['edit.php'][16][0] = 'Portfolio';
    // }
    // function default_post_type_change_post_object() {
    //     global $wp_post_types;
    //     $labels = &$wp_post_types['post']->labels;
    //     $labels->name = 'Portfolio';
    //     $labels->singular_name = 'Portfolio';
    //     $labels->add_new = 'Add Portfolio';
    //     $labels->add_new_item = 'Add Portfolio';
    //     $labels->edit_item = 'Edit Portfolio';
    //     $labels->new_item = 'Portfolio';
    //     $labels->view_item = 'View Portfolio';
    //     $labels->search_items = 'Search Portfolio';
    //     $labels->not_found = 'No Portfolio found';
    //     $labels->not_found_in_trash = 'No Portfolio found in Trash';
    //     $labels->all_items = 'All Portfolio';
    //     $labels->menu_name = 'Portfolio';
    //     $labels->name_admin_bar = 'Portfolio';
    // }
     
    // add_action( 'admin_menu', 'default_post_type_name_replace' );
    // add_action( 'init', 'default_post_type_change_post_object' );


    // ACF Theme Option Support
    if( function_exists('acf_add_options_page') ) {
        acf_add_options_page(array(
            'page_title'    => 'Theme General Settings',
            'menu_title'    => 'Theme Settings',
            'menu_slug'     => 'theme-general-settings',
            'capability'    => 'edit_posts',
            'redirect'      => false
        ));
        acf_add_options_sub_page(array(
            'page_title'    => 'Theme Header Settings',
            'menu_title'    => 'Header',
            'parent_slug'   => 'theme-general-settings',
        ));
        acf_add_options_sub_page(array(
            'page_title'    => 'Theme Footer Settings',
            'menu_title'    => 'Footer',
            'parent_slug'   => 'theme-general-settings',
        ));
    }
?>