<?php
/**
 * Chimutsugu Coaching Theme Functions
 */

// テーマのセットアップ
function chimutsugu_setup() {
    // タイトルタグのサポート
    add_theme_support('title-tag');
    
    // アイキャッチ画像のサポート
    add_theme_support('post-thumbnails');
    
    // HTML5サポート
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // カスタムロゴのサポート
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'chimutsugu_setup');

// スタイルとスクリプトの読み込み
function chimutsugu_scripts() {
    // メインスタイルシート
    wp_enqueue_style('chimutsugu-style', get_stylesheet_uri(), array(), '1.0.0');

    // Google Fonts
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // カレンダー予約スタイル（モーダル用）
    wp_enqueue_style(
        'calendar-booking-style',
        get_template_directory_uri() . '/css/calendar-booking.css',
        array(),
        '1.0.0'
    );

    // カレンダー設定JavaScript (先に読み込む)
    wp_enqueue_script(
        'calendar-config-js',
        get_template_directory_uri() . '/js/calender-config.js',
        array(),
        '1.0.1',
        true
    );

    // カレンダー予約JavaScript (calendar-config.jsの後に読み込む)
    wp_enqueue_script(
        'calendar-booking-js',
        get_template_directory_uri() . '/js/calendar-booking.js',
        array('calendar-config-js'),  // calendar-config-jsに依存
        '1.0.0',
        true
    );

    // AJAX用の設定を追加
    wp_localize_script('calendar-booking-js', 'WORDPRESS_CONFIG', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('booking_nonce'),
    ));

    // コーチ予約ページ専用アセット
    if (is_page_template('page-coach-booking.php')) {
        // コーチ予約ページ専用CSS
        wp_enqueue_style(
            'coach-booking-page-style',
            get_template_directory_uri() . '/css/coach-booking.css',
            array('chimutsugu-style'),
            '1.0.0'
        );

        // コーチ予約ページ専用JavaScript
        wp_enqueue_script(
            'coach-booking-page-js',
            get_template_directory_uri() . '/js/coach-booking-page.js',
            array('calendar-config-js'),
            '1.0.1',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'chimutsugu_scripts');

// カスタムメニューの登録
function chimutsugu_menus() {
    register_nav_menus(array(
        'footer-menu' => 'フッターメニュー',
    ));
}
add_action('init', 'chimutsugu_menus');

// ウィジェットエリアの登録（必要に応じて）
function chimutsugu_widgets_init() {
    register_sidebar(array(
        'name'          => 'フッターウィジェット',
        'id'            => 'footer-widget',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'chimutsugu_widgets_init');

// Contact Form 7のスタイルを無効化（必要に応じて）
add_filter('wpcf7_load_css', '__return_false');

// 不要なWordPressの機能を無効化（パフォーマンス向上）
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

// Google Calendar API設定を読み込み
require_once get_template_directory() . '/inc/google-calendar-config.php';

// 予約処理ハンドラーを読み込み
require_once get_template_directory() . '/inc/booking-handler.php';
?>
