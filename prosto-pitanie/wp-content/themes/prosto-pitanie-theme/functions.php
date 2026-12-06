
<?php
/**
 * Настройки темы «Просто о питании».
 */

function prosto_pitanie_setup() {
    // Заголовки страниц
    add_theme_support('title-tag');

    // Изображения для статей
    add_theme_support('post-thumbnails');

    // Поддержка HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ));

    // Основное меню
    register_nav_menus(array(
        'primary' => 'Основное меню'
    ));
}
add_action('after_setup_theme', 'prosto_pitanie_setup');

// Подключение стилей сайта
function prosto_pitanie_styles() {
    wp_enqueue_style(
        'prosto-pitanie-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'prosto_pitanie_styles');
// Метаописание для отдельных статей
function prosto_pitanie_meta_description() {
    if (!is_singular('post')) {
        return;
    }

    $description = get_post_field(
        'post_excerpt',
        get_queried_object_id()
    );

    if (empty(trim($description))) {
        return;
    }

    $description = wp_strip_all_tags($description);

    echo '<meta name="description" content="' .
        esc_attr($description) . '">' . "\n";
}

add_action('wp_head', 'prosto_pitanie_meta_description');