<?php get_header(); ?>
<main id="main" class="main layout-main layout-main--lower04">
  <!-- breadcrumb start -->
  <div class="page-fv__breadcrumb">
    <?php if (function_exists('bcn_display')) { ?>
      <div class="breadcrumb" vocab="http://schema.org/" typeof="BreadcrumbList">
        <?php bcn_display(); ?>
      </div>
    <?php } ?>
  </div>
  <!-- breadcrumb end -->


  <div class="works-syosai layout-works-syosai">
    <div class="works-syosai__inner inner inner-sm ">
      <article class="works-syosai__content">
        <header class="works-syosai__header">
          <div class="works-syosai__tag">
            <?php
            $terms = get_the_terms(get_the_ID(), 'genre');
            if (! empty($terms) && ! is_wp_error($terms)) {
              foreach ($terms as $term) {
                echo '<span class="tag">' . esc_html($term->name) . '</span>';
              }
            }
            ?>
          </div>

          <h1 class="works-syosai__title"><?php the_title(); ?></h1>

          <div class="works-syosai__date">
            <time class="c-date c-date--small02" datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y年n月j日'); ?></time>
          </div>
        </header>

        <div class="works-syosai__media">
          <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('full', ['class' => 'works-detail__thumbnail']); ?>
          <?php else : ?>
            <img class="works-detail__thumbnail" src="<?php echo esc_url(get_theme_file_uri('/assets/image/iron/voice-02.webp')); ?>" alt="" width="900" height="1100" loading="lazy" />
          <?php endif; ?>
        </div>

        <div class="works-syosai__body">
          <div class="detail-content">
            <?php the_content(); ?>
          </div>
        </div>

        <div class="works-syosai__btn-wrap">
          <?php
          // 実績一覧ページへのリンク
          $works_archive_url = get_post_type_archive_link('voice');
          if (!$works_archive_url) {
            $works_archive_url = home_url('/voice/');
          }
          echo '<a class="back-btn" href="' . esc_url($works_archive_url) . '"><i class="fa-solid fa-chevron-left"></i>実績一覧へ戻る</a>';
          ?>
        </div>
      </article>
    </div>
  </div>

  <!-- contact start -->
  <div class="contact-works-syousai layout-contact-works-syousai" role="region" aria-labelledby="contact">
    <?php get_template_part('template-parts/contact'); ?>
  </div>
  <!-- contact end -->
</main>
<?php get_footer(); ?>
