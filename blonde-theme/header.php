<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <div class="loading-screen"><div class="loading-spinner"></div></div>
  <div class="scroll-progress"></div>
  <div class="cursor-glow"></div>

  <header class="header">
    <div class="header__inner">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo">
        <img src="https://blonde-biz.co.jp/wp-content/uploads/2026/02/blonde_logo_transparent_nohalo_white_less_stroke_clean-1024x683.png" alt="<?php bloginfo('name'); ?>" class="header__logo-img">
      </a>
      <nav class="header__nav">
        <ul class="header__nav-list">
          <li><a href="<?php echo esc_url(home_url('/services/')); ?>" class="header__nav-link<?php echo blonde_nav_active('services'); ?>">事業内容</a></li>
          <li><a href="<?php echo esc_url(home_url('/flow/')); ?>" class="header__nav-link<?php echo blonde_nav_active('flow'); ?>">取引の流れ</a></li>
          <li><a href="<?php echo esc_url(home_url('/company/')); ?>" class="header__nav-link<?php echo blonde_nav_active('company'); ?>">会社概要</a></li>
          <li><a href="<?php echo esc_url(home_url('/faq/')); ?>" class="header__nav-link<?php echo blonde_nav_active('faq'); ?>">FAQ</a></li>
          <li><a href="<?php echo esc_url(home_url('/recruit/')); ?>" class="header__nav-link<?php echo blonde_nav_active('recruit'); ?>">採用情報</a></li>
        </ul>
        <div class="magnetic-wrap">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary btn--sm header__cta">お問い合わせ</a>
        </div>
      </nav>
      <button class="header__burger" aria-label="メニュー"><span></span><span></span><span></span></button>
    </div>
  </header>

  <div class="mobile-menu">
    <nav class="mobile-menu__list">
      <a href="<?php echo esc_url(home_url('/services/')); ?>" class="mobile-menu__link">事業内容</a>
      <a href="<?php echo esc_url(home_url('/flow/')); ?>" class="mobile-menu__link">取引の流れ</a>
      <a href="<?php echo esc_url(home_url('/company/')); ?>" class="mobile-menu__link">会社概要</a>
      <a href="<?php echo esc_url(home_url('/faq/')); ?>" class="mobile-menu__link">FAQ</a>
      <a href="<?php echo esc_url(home_url('/recruit/')); ?>" class="mobile-menu__link">採用情報</a>
    </nav>
    <div class="mobile-menu__cta">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">お問い合わせ</a>
    </div>
  </div>
