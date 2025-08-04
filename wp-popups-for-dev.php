<?
/*
Plugin Name: Popups for developers
Description: Плагин для регистрации и работы с popup'ами внутри панели управления WordPress
Version:     1.0
Author:      efimov-it
Text Domain: easy-popups-for-dev
*/

defined('ABSPATH') || exit;

function ef_popups_dev_check_acf_installed() {
    return function_exists('acf_add_local_field_group') || class_exists('ACF');
}

if (!ef_popups_dev_check_acf_installed()) {
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error">' .
                '<p><strong>Popups for developers:</strong> для работы плагина требуется установленный и активный <a href="/wp-admin/plugin-install.php?tab=plugin-information&plugin=advanced-custom-fields" target="_blank">Advanced Custom Fields</a>.</p>' .
             '</div>';
    });

    return;
}

define('POPUPS_DEV_PATH', plugin_dir_path(__FILE__));
define('POPUPS_DEV_URL',  plugin_dir_url(__FILE__));

require_once POPUPS_DEV_PATH . 'includes/class-cpt.php';
require_once POPUPS_DEV_PATH . 'includes/class-hooks.php';

add_action( 'wp_enqueue_scripts', function() {
    $css = 'assets/css/main.css';
    $js  = 'assets/js/main.js';

    $css_url = plugins_url( $css, __FILE__ );
    $js_url  = plugins_url( $js,  __FILE__ );

    wp_register_style(  'ef-popups-frontend-style', $css_url, [], filemtime(POPUPS_DEV_PATH . $css) );
    wp_register_script( 'ef-popups-frontend-script', $js_url, [], filemtime(POPUPS_DEV_PATH . $js), true );

    wp_enqueue_style(  'ef-popups-frontend-style' );
    wp_enqueue_script( 'ef-popups-frontend-script' );
});