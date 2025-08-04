<?

add_action('init', function () {
    
    $icon = "
        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"72\" height=\"72\" fill=\"white\" viewBox=\"0 0 72 72\">
            <path d=\"M48 0c11.314 0 16.97 0 20.485 3.515C72 7.029 72 12.686 72 24v24c0 11.314 0 16.97-3.515 20.485C64.971 72 59.314 72 48 72H24c-11.314 0-16.97 0-20.485-3.515C0 64.971 0 59.314 0 48V24C0 12.686 0 7.03 3.515 3.515 7.029 0 12.686 0 24 0h24ZM14 53.5a4.5 4.5 0 1 0 0 9h28.5a4.5 4.5 0 1 0 0-9H14Zm0-16a4.5 4.5 0 1 0 0 9h41a4.5 4.5 0 1 0 0-9H14ZM63.06 8.94a1.5 1.5 0 0 0-2.12 0L58 11.878l-2.94-2.94a1.5 1.5 0 1 0-2.12 2.121L55.879 14l-2.94 2.94a1.5 1.5 0 1 0 2.121 2.12L58 16.122l2.94 2.94a1.5 1.5 0 1 0 2.12-2.122L60.121 14l2.94-2.94a1.5 1.5 0 0 0 0-2.12Z\" clip-rule=\"evenodd\"/>
        </svg>
    ";

    $icon_base64 = base64_encode($icon);

    register_post_type('ef-popups', [
        'labels' => [
            'name' => 'Popups',
            'singular_name' => 'Popup',
            'add_new' => 'Добавить попап',
            'edit_item' => 'Редактировать попап',
            'new_item' => 'Новый попап',
            'view_item' => 'Посмотреть попап',
            'search_items' => 'Искать попапы',
            'not_found' => 'Не найдено',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 30,
        'menu_icon' => 'data:image/svg+xml;base64,' . $icon_base64,
        'supports' => ['title', 'editor'],
        'capability_type' => 'post',
        'hierarchical' => false,
        'has_archive' => false,
        'rewrite' => true,
        'publicly_queryable' => true,
        'show_in_rest' => true,
    ]);
});

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key' => 'group_popup_settings',
        'title' => 'Настройки попапа',
        'fields' => [
            [
                'key' => 'field_popup_slug',
                'label' => 'Slug (якорь)',
                'name' => 'popup_slug',
                'type' => 'text',
                'instructions' => 'Используется как #anchor в ссылках. Только латиница, цифры, тире и подчёркивания. Например: feedback-form будет доступно по якорю #popup:feedback-form',
                'required' => 1,
                'default_value' => '',
                'pattern' => '^[a-zA-Z0-9-_]+$',
                'placeholder' => 'example-popup',
            ],
            [
                'key'           => 'field_popup_show_everywhere',
                'label'         => 'Показывать везде',
                'name'          => 'popup_show_everywhere',
                'type'          => 'true_false',
                'instructions'  => 'Если включено, попап будет на всех страницах.',
                'default_value' => 0,
                'ui'            => 1,
            ],
            [
                'key'               => 'field_popup_pages',
                'label'             => 'Где показывать попап',
                'name'              => 'popup_pages',
                'type'              => 'post_object',
                'instructions'      => 'Выберите страницы, на которых должен отображаться этот попап. Не менее одной.',
                'required'          => 1,
                'post_type'         => ['page'],
                'taxonomy'          => [],
                'multiple'          => 1,
                'return_format'     => 'id',
                'ui'                => 1,
                'conditional_logic' => [
                    [
                        [
                            'field'    => 'field_popup_show_everywhere',
                            'operator' => '==',
                            'value'    => '0',
                        ],
                    ],
                ],
            ],
        ],
        'location' => [[[
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'ef-popups',
        ]]],
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
    ]);
});

add_filter('allowed_block_types_all', 'eform_restrict_blocks_for_popups', 10, 2);
function eform_restrict_blocks_for_popups($allowed_blocks, $editor_context) {
    if (!empty($editor_context->post) && $editor_context->post->post_type === 'ef-popups') {
        return [
            'core/paragraph',
            'core/heading',
            'core/image',
            'core/list',
            'core/buttons',
            'core/shortcode',
            'core/spacer'
        ];
    }
    return $allowed_blocks;
}

add_action( 'template_redirect', function() {
    if ( ! is_admin() && is_singular( 'ef-popups' ) ) {
        global $wp_query;
        $wp_query->set_404();
        status_header( 404 );
        exit; 
    }
});