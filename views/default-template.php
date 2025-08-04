<?

if ( ! defined( 'ABSPATH' ) ) {
    http_response_code(404);
    die();
}
?>

<div class="ef-popups" ef-popups="<?= get_field('popup_slug'); ?>" data-state="hidden">
    <div class="ef-popups_background" ef-popups-background></div>

    <div class="ef-popups_frame" ef-popups-frame>
        <button class="ef-popups-close" aria-label="Закрыть" title="Закрыть" ef-popups-close>
            <svg class="ef-popups-close_icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="36" height="35" fill="none" viewBox="0 0 36 35">
                <path stroke="#3F3F3F" stroke-width="4" d="m2 1.5 32 32m0-32-32 32"/>
            </svg>
        </button>

        <div class="ef-popups-content">
            <? the_content( ); ?>
        </div>
    </div>
</div>