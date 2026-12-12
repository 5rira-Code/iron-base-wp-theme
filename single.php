<?php get_header(); ?>

<main id="main" class="main layout-main layout-main--lower04">
  <div class="news-detail ">
    <!-- breadcrumb start -->
    <div class="page-fv__breadcrumb">
      <?php if (function_exists('bcn_display')) { ?>
        <div class="breadcrumb" vocab="http://schema.org/" typeof="BreadcrumbList">
          <?php bcn_display(); ?>
        </div>
      <?php } ?>
    </div>
    <!-- breadcrumb end -->
    <div class="news-detail__inner  layout-two-column layout-single-news-detail">
      <section class="news-detail__content layout-detail__content">
        <div class="news-detail__header">
          <div class="news-detail__meta">
            <ul class="news-detail__labels" aria-label="カテゴリ">
              <?php
              $categories = get_the_category();
              if (!empty($categories)) {
                $limit = 5; // 表示するカテゴリーの数を指定
                $count = 0;
                foreach ($categories as $category) {
                  if ($count < $limit) {
                    echo '<li class="tag">' . esc_html($category->name) . '</li>';
                    $count++;
                  } else {
                    break;  // 制限に達したらループを抜ける
                  }
                }
              }
              ?>
            </ul>
          </div>
          <div class="news-detail__header-inner">


            <h1><?php the_title(); ?></h1>
            <div class="news-detail__date">
              <time class="c-date c-date--small02" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y年n月j日')); ?></time>
            </div>

            <div class="news-detail__media">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('full', ['class' => 'detail__thumbnail']); ?>
              <?php else : ?>
                <img class="detail__thumbnail" src="<?php echo esc_url(get_theme_file_uri('/assets/image/iron/about.webp')); ?>" alt="" width="1100" height="1500" loading="lazy" />
              <?php endif; ?>
            </div>

            <div class="news-detail__body">
              <?php the_content(); ?>
            </div>
          </div>
        </div>
        <div class="news-detail__btn-wrap">
          <?php
          // 前の記事へのリンク
          $prev_link = get_previous_post_link('%link', '<i class="fa-solid fa-chevron-left"></i>前の記事へ');
          echo str_replace('<a href=', '<a class="news-detail__btn news-detail__btn--left" href=', $prev_link);

          // 次の記事へのリンク
          $next_link = get_next_post_link('%link', '次の記事へ<i class="fa-solid fa-chevron-right"></i>');
          echo str_replace('<a href=', '<a class="news-detail__btn news-detail__btn--right" href=', $next_link);
          ?>
        </div>
      </section>
      <!-- サイドメニュー -->

      <aside class="news-detail__sidebar layout-detail__sidebar">
        <!-- 最新記事 -->
        <section class="sidebar-latest">
          <h2 class="sidebar-latest__title news-detail__sidebar-title" id="sidebar-latest-title">
            最新記事
          </h2>


          <?php
          $args = [
            "post_type" => "post",
            "posts_per_page" => 3,
            "orderby" => "date",
            "order" => "DESC",
          ];
          $the_query = new WP_Query($args);
          ?>
          <?php if ($the_query->have_posts()) : ?>
            <div class="sidebar-latest__list sidebar__inner-narrow">
              <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
                <!-- item -->
                <article class="sidebar-latest__item">
                  <a href="<?php the_permalink(); ?>" class="sidebar-latest__link">
                    <div class="sidebar-latest__thumb">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('full', ['class' => 'detail__img']); ?>
                      <?php else : ?>
                        <img class="detail__thumbnail" src="<?php echo esc_url(get_theme_file_uri('/assets/image/iron/voice-02.webp')); ?>" alt="" width="900" height="1100" loading="lazy" />
                      <?php endif; ?>
                    </div>

                    <div class="sidebar-latest__body">
                      <p class="sidebar-latest__headline">
                        <?php the_title(); ?>
                      </p>
                      <div class="sidebar-latest__date">
                        <time class="c-date c-date--small03" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                          <?php echo esc_html(get_the_date('Y年n月j日')); ?>
                        </time>
                      </div>
                    </div>
                  </a>
                </article>
              <?php endwhile; ?>
              <?php wp_reset_postdata(); ?>
            <?php else : ?>
              <p>記事が投稿されていません</p>
            <?php endif; ?>


            </div>
        </section>

        <!-- アーカイブ -->
        <section class="sidebar-archive layout-sidebar-archive" aria-labelledby="sidebar-archive-title">
          <h2 class="sidebar-archive__title news-detail__sidebar-title" id="sidebar-archive-title">アーカイブ</h2>

          <ul class="sidebar-archive__list sidebar__inner-narrow">
            <?php wp_get_archives('type=monthly&limit=12'); ?>
          </ul>
        </section>

        <!-- カテゴリー -->
        <section class="sidebar-category layout-sidebar-category" aria-labelledby="sidebar-category-title">
          <h2 class="sidebar-category__title news-detail__sidebar-title" id="sidebar-category-title">カテゴリー</h2>

          <ul class="sidebar-category__list sidebar__inner-narrow">
            <?php
            $categories = get_categories();
            foreach ($categories as $category) {
              echo '<li class="sidebar-category__item"><a class="sidebar-category__link news-detail__sidebar-text" href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a></li>';
            }
            ?>
          </ul>
        </section>
      </aside>

    </div>
  </div>

  <!-- contact start -->
  <div class="contact-news-syousai layout-contact-news-syousai" role="region" aria-labelledby="contact">
    <?php get_template_part('template-parts/contact'); ?>
  </div>
  <!-- contact end -->
</main>

<?php get_footer(); ?>