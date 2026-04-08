<?php
/**
 * Blonde LLC Theme Functions
 */

// ========================================
// Theme Setup
// ========================================
function blonde_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);

    register_nav_menus([
        'primary' => 'ヘッダーナビゲーション',
        'mobile'  => 'モバイルメニュー',
    ]);
}
add_action('after_setup_theme', 'blonde_setup');

// ========================================
// Enqueue Styles & Scripts
// ========================================
function blonde_enqueue_assets() {
    $v = wp_get_theme()->get('Version');
    $uri = get_template_directory_uri();

    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;600;700;900&display=swap', [], null);

    // Theme CSS
    wp_enqueue_style('blonde-global', $uri . '/css/global.css', [], $v);
    wp_enqueue_style('blonde-header', $uri . '/css/header.css', ['blonde-global'], $v);
    wp_enqueue_style('blonde-footer', $uri . '/css/footer.css', ['blonde-global'], $v);

    // Hero CSS (front page only)
    if (is_front_page()) {
        wp_enqueue_style('blonde-hero', $uri . '/css/hero.css', ['blonde-global'], $v);
    }

    // Lucide Icons
    wp_enqueue_script('lucide', 'https://unpkg.com/lucide@latest', [], null, true);

    // Theme JS
    wp_enqueue_script('blonde-main', $uri . '/js/main.js', [], $v, true);

    // Hero particles (front page only)
    if (is_front_page()) {
        wp_enqueue_script('blonde-hero-particles', $uri . '/js/hero-particles.js', [], $v, true);
    }

    // Lucide init
    wp_add_inline_script('lucide', 'lucide.createIcons();');
}
add_action('wp_enqueue_scripts', 'blonde_enqueue_assets');

// ========================================
// Clean up <head>
// ========================================
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

// ========================================
// Nav Active State Helper
// ========================================
function blonde_nav_active($page_slug) {
    if (is_page($page_slug)) {
        return ' is-active';
    }
    return '';
}

// ========================================
// Theme URI Helper
// ========================================
function blonde_asset($path) {
    return get_template_directory_uri() . '/assets/' . $path;
}

// ========================================
// Contact Form (CF7 or custom handler)
// ========================================
function blonde_contact_form_handler() {
    if (!isset($_POST['blonde_contact_nonce']) || !wp_verify_nonce($_POST['blonde_contact_nonce'], 'blonde_contact')) {
        return;
    }

    $company = sanitize_text_field($_POST['company'] ?? '');
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $tel     = sanitize_text_field($_POST['tel'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    $to      = get_option('admin_email');
    $subject = "【お問い合わせ】{$company} {$name}様";
    $body    = "会社名: {$company}\n担当者名: {$name}\nメール: {$email}\n電話: {$tel}\n\n{$message}";
    $headers = ["From: {$name} <{$email}>", "Reply-To: {$email}"];

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_redirect(home_url('/contact/?sent=1'));
    } else {
        wp_redirect(home_url('/contact/?sent=0'));
    }
    exit;
}
add_action('admin_post_blonde_contact', 'blonde_contact_form_handler');
add_action('admin_post_nopriv_blonde_contact', 'blonde_contact_form_handler');

// ========================================
// Page Slug Constants (for setup guidance)
// ========================================
/*
 * テーマ設定後、以下のページを作成してください：
 *
 * 1. 固定ページを作成し、各テンプレートを割り当て：
 *    - 「事業内容」  スラッグ: services   テンプレート: 事業内容
 *    - 「取引の流れ」スラッグ: flow       テンプレート: 取引の流れ
 *    - 「会社概要」  スラッグ: company    テンプレート: 会社概要
 *    - 「FAQ」       スラッグ: faq        テンプレート: FAQ
 *    - 「お問い合わせ」スラッグ: contact  テンプレート: お問い合わせ
 *    - 「採用情報」  スラッグ: recruit    テンプレート: 採用情報
 *    - 「プライバシーポリシー」スラッグ: privacy    テンプレート: プライバシーポリシー
 *    - 「免責事項」  スラッグ: disclaimer テンプレート: 免責事項
 *    - 「反社会的勢力の排除」スラッグ: antisocial テンプレート: 反社会的勢力の排除
 *
 * 2. 設定 > 表示設定 > ホームページの表示 > 「固定ページ」を選択
 *    - ホームページ: 任意の固定ページ（front-page.phpが自動適用）
 *
 * 3. 設定 > パーマリンク > 「投稿名」を選択
 */
