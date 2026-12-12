<?php
if (is_page('about')) {
  $image_pc = 'assets/image/page_about/page_about_fv_pc.webp';
  $image_sp = 'assets/image/page_about/page_about_fv_pc.webp';   // _sp が存在しないため PC 用を共用
  $page_title = 'About';
  $sub_title = '私たちについて';
} elseif (is_page('service')) {
  $image_pc = 'assets/image/page_service/page_service_fv_pc.webp';
  $image_sp = 'assets/image/page_service/page_service_fv_sp.webp';
  $page_title = 'Service';
  $sub_title = 'サービス紹介';
} elseif (is_home() || is_category() || is_date()) {
  $image_pc = 'assets/image/page_news-fv/news-fv-pc.jpg';
  $image_sp = 'assets/image/page_news-fv/news-fv-sp.jpg';
  $page_title = 'News';
  $sub_title = 'お知らせ';
} elseif (is_archive('voice')) {
  $image_pc = 'assets/image/archive_works/archive_works_fv_pc.webp';
  $image_sp = 'assets/image/archive_works/archive_works_fv_sp.webp';
  $page_title = 'Voice';
  $sub_title = 'お客様の声';
} elseif (is_page(array('contact', 'confirm', 'complete'))) {
  $image_pc = 'assets/image/page_contact/page_contact_pc.webp';
  $image_sp = 'assets/image/page_contact/page_contact_sp.webp';
  $page_title = 'Contact';
  $sub_title = 'お問い合わせ';
} else {
  $image_pc    = 'assets/image/main_fv/main_fv_pc_02.webp';
  $image_sp    = 'assets/image/main_fv/main_fv_sp_02.webp';
  $page_title  = '';
  $sub_title   = '背景画像とタイトルが設定されていません';
}

$image_pc_url = get_theme_file_uri($image_pc);
$image_sp_url = get_theme_file_uri($image_sp);
?>

<div class="page-fv">
  <div class="page-fv__inner">
    <div class="page-fv__media">
      <picture class="page-fv__pic">
        <source srcset="<?php echo esc_url($image_pc_url); ?>" media="(min-width: 768px)"
          type="image/jpeg">
        <img src="<?php echo esc_url($image_sp_url); ?>" alt="<?php echo esc_attr($page_title); ?>"
          width="1270" height="514" loading="lazy" decoding="async">
      </picture>

      <div class="page-fv__pickup">
        <h1 class="page-fv__title"><?php echo esc_html($page_title); ?></h1>
        <p class="page-fv__subtitle"><?php echo esc_html($sub_title); ?></p>
      </div>
    </div>
    <!-- breadcrumb start -->
    <div class="page-fv__breadcrumb">
      <?php if (is_date() && is_month()) : ?>
        <div class="breadcrumb" vocab="http://schema.org/" typeof="BreadcrumbList">
          <a class="home" href="<?php echo esc_url(home_url()); ?>"><?php echo esc_html(get_the_title(get_option('page_on_front')) ?: get_bloginfo('name')); ?></a>
          <span class="breadcrumb__between" aria-hidden="true"></span>
          <a class="post" href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"><?php echo esc_html(get_the_title(get_option('page_for_posts'))); ?></a>
          <span class="breadcrumb__between" aria-hidden="true"></span>
          <span class="post current-item"><?php echo esc_html(get_the_date('Y年n月')); ?></span>
        </div>
      <?php else : ?>
        <?php if (function_exists('bcn_display')) : ?>
          <div class="breadcrumb" vocab="http://schema.org/" typeof="BreadcrumbList">
            <?php bcn_display(); ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <!-- breadcrumb end -->
  </div>
</div>