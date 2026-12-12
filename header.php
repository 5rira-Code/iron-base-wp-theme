<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <?php if (is_404()) : ?>
    <meta http-equiv="refresh" content=" 3; url=<?php echo esc_url(home_url("")); ?>">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <a class="skip-link" href="#main">本文へスキップ</a>
  <div id="top-sentinel" aria-hidden="true"></div>

  <!-- header start -->
  <header class="site-header" id="site-header">
    <div class="site-header__inner">
      <?php if (is_front_page()) : ?>
        <h1 class="site-header__logo">
          <a href="<?php echo esc_url(home_url('/')); ?>"><?php portfolio_logo_svg(); ?></a>
        </h1>
      <?php else : ?>
        <div class="site-header__logo">
          <a href="<?php echo esc_url(home_url('/')); ?>"><?php portfolio_logo_svg(); ?></a>
        </div>
      <?php endif; ?>

      <nav class="site-nav" aria-label="メインメニュー">
        <ul class="site-nav__list">
          <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
          <li><a href="<?php echo esc_url(home_url('/service/')); ?>">Service</a></li>
          <li><a href="<?php echo esc_url(home_url('/voice/')); ?>">Voice</a></li>
          <li><a href="<?php echo esc_url(home_url('/news/')); ?>">News</a></li>
        </ul>
      </nav>

      <a class="btn btn--ember site-header__cta" href="<?php echo esc_url(home_url('/contact/')); ?>">無料体験を予約する</a>

      <button class="burger" type="button" aria-label="メニューを開く" aria-expanded="false" aria-controls="drawer">
        <span></span><span></span>
      </button>
    </div>
  </header>

  <div class="drawer" id="drawer" hidden>
    <nav class="drawer__nav" aria-label="モバイルメニュー">
      <ul>
        <li><a href="<?php echo esc_url(home_url('/about/')); ?>"><em>About</em><span>ジムについて</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/service/')); ?>"><em>Service</em><span>サービス</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/voice/')); ?>"><em>Voice</em><span>会員の声</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/news/')); ?>"><em>News</em><span>お知らせ</span></a></li>
      </ul>
    </nav>
    <a class="btn btn--ember drawer__cta" href="<?php echo esc_url(home_url('/contact/')); ?>">無料体験を予約する</a>
  </div>
  <!-- header end -->
