<?

add_action('wp_footer', 'eform_render_popups', 5);
function eform_render_popups() {
    if ( is_admin() ) {
        return;
    }
    
    $args = [
        'post_type'      => 'ef-popups',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => [
            'relation' => 'OR',
            [
                'key'     => 'popup_show_everywhere',
                'value'   => '1',
                'compare' => '=',
            ]
        ],
    ];
    
    global $post;
    if ($post) {
        $page_id = $post->ID;
        $args['meta_query'][] = [
            'key'     => 'popup_pages',
            'value'   => '"' . $page_id . '"',
            'compare' => 'LIKE',
        ];
    }
    elseif ( is_home() && get_option('page_for_posts') ) {
        $page_id = (int) get_option('page_for_posts');
        $args['meta_query'][] = [
            'key'     => 'popup_pages',
            'value'   => '"' . $page_id . '"',
            'compare' => 'LIKE',
        ];
    }

    $query = new WP_Query( $args );
    if ( ! $query->have_posts() ) {
        return;
    }

    while ( $query->have_posts() ) {
        $query->the_post();
        $popup_id = get_the_ID();

        $custom_tpl = get_page_template_slug( $popup_id );
        $template_file = '';

        if ( $custom_tpl ) {
            $located = locate_template( $custom_tpl );
            if ( $located ) {
                $template_file = $located;
            }
        }

        if ( ! $template_file ) {
            $template_file = POPUPS_DEV_PATH . 'views/default-template.php';
        }

        include $template_file;
    }

    wp_reset_postdata();
}