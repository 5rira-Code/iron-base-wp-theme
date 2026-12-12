<?php get_header(); ?>
<div class="p-wrap">
  <main id="main" class="main layout-main layout-main--lower01">
    <!-- news-fv start -->
    <section class="news-fv layout-news-fv">
      <?php get_template_part('template-parts/fv'); ?>
    </section>
    <!-- news-fv end -->


    <!-- news start -->
    <section id="news-archive" class="news-archive layout-news-archive" aria-labelledby="news-archive">
      <div class="news__inner inner">
        <div class="news__container">
          <!-- 左カラム：見出し＆カテゴリ -->
          <div class="news__side news__side--no-margin sticky-pane">
            <div class="news__side__inner">
              <nav class="news__nav" aria-label="ニュースカテゴリ">
                <ul class="news__navList">
                  <?php
                  $current_category_id = get_queried_object_id();
                  $categories = get_categories([
                    'orderby' => 'name',
                    'order'   => 'ASC',
                    // 表示するカテゴリーの数を指定
                    'number'  => 3
                  ]);

                  // 通常投稿一覧ページへのURL
                  $home_class = (is_home() || is_front_page()) ? 'is-active' : '';
                  $home_link = sprintf(
                    //通常投稿一覧ページへのaタグに付与するクラスを指定できる
                    '<li class="news__nav-title news__nav-title--news"><span class="news__navMarker"
                    aria-hidden="true"></span><a class="news__navLink %s" href="%s" alt="%s">全て</a></li>',
                    $home_class,
                    // 通常投稿一覧ページのスラッグを指定
                    esc_url(home_url('/news')),
                    esc_attr(__('View all posts', 'textdomain'))
                  );
                  echo $home_link;

                  // カテゴリーのリンク
                  if ($categories) {
                    foreach ($categories as $category) {
                      // カレントクラスに付与するクラスを指定できる
                      $category_class = ($current_category_id === $category->term_id) ? 'is-active' : '';
                      $category_link = sprintf(
                        // 各カテゴリーに付与するクラスを指定できる
                        '<li class="news__navItem   u-hover-opacity animated__fadeIn-down"><a class="news__navLink %s" href="%s" alt="%s">%s</a></li>',
                        $category_class,
                        esc_url(get_category_link($category->term_id)),
                        esc_attr(sprintf(__('View all posts in %s', 'textdomain'), $category->name)),
                        esc_html($category->name)
                      );
                      echo $category_link;
                    }
                  }
                  ?>

                </ul>
              </nav>
            </div>
          </div>

          <!-- 右カラム：一覧 -->
          <div class="news__main">
            <?php if (have_posts()) : ?>
              <ul class="news__list">
                <?php while (have_posts()) : the_post(); ?>
                  <li class="news__item animated__fadeIn-up">
                    <a class="news__link under-line-hover" href="<?php the_permalink(); ?>">
                      <div class="news__meta">
                        <div class="news__date">
                          <time class="c-date" datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y.m.d'); ?></time>
                        </div>

                        <ul class="news__labels" aria-label="カテゴリ">
                          <?php
                          $categories = get_the_category();
                          if (!empty($categories)) {
                            $limit = 5; // 表示するカテゴリーの数を指定
                            $count = 0;
                            foreach ($categories as $category) {
                              if ($count < $limit) {
                                echo '<li><span class="tag">' . esc_html($category->name) . '</span></li>';
                                $count++;
                              } else {
                                break;  // 制限に達したらループを抜ける
                              }
                            }
                          }
                          ?>
                        </ul>
                      </div>

                      <div class="news__headline">
                        <span class="under-line"><?php the_title(); ?></span>
                      </div>
                    </a>
                  </li>
                <?php endwhile; ?>
              </ul>
            <?php else : ?>
              <p>記事が投稿されていません</p>
            <?php endif; ?>
            <!-- ページネーション -->
            <?php get_template_part('template-parts/pagination'); ?>

          </div>
        </div>

      </div>
    </section>
    <!-- news end -->
    <!-- contact start -->
    <div id="contact" class="contact-news layout-contact" role="region" aria-labelledby="contact">
      <?php get_template_part('template-parts/contact'); ?>
    </div>
    <!-- contact end -->
  </main>
</div>
<?php get_footer(); ?>