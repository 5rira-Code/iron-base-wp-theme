<?php get_header(); ?>
<main id="main" class="main layout-main layout-main--lower01">
  <section class="works-fv layout-works-fv">
    <?php get_template_part('template-parts/fv'); ?>
  </section>
  <!-- works-archive start-->
  <div id="works-archive" class="works-archive layout-works-archive">
    <div class="works-archive__inner inner">

      <div class="works-archive__layout">
        <!-- 左カラム：見出し＆カテゴリ -->
        <div class="works-archive__side  sticky-pane sticky-pane--mobile-static">
          <div class="works-archive__side-inner">
            <nav class="works-archive__nav" aria-label="ニュースカテゴリ">
              <ul class="works-archive__navList">
                <?php
                $current_term_id = 0;
                if (is_tax('genre')) {
                  $current_term_id = get_queried_object()->term_id;
                }
                $terms = get_terms([
                  // 表示するタクソノミースラッグを記述
                  'taxonomy' => 'genre',
                  'orderby' => 'name',
                  'order'   => 'ASC',
                  // 表示するタームの数を指定
                  'number'  => 3
                ]);

                // カスタム投稿一覧ページへのURL
                $home_class = (is_post_type_archive()) ? 'is-active' : '';
                $home_link = sprintf(
                  //カスタム投稿一覧ページへのaタグに付与するクラスを指定できる
                  '<li class="works-archive__nav-title u-hover-opacity animated__fadeIn-down"><a class="works-archive__navLink %s" href="%s" title="%s"><span class="works-archive__navMarker" aria-hidden="true"></span>すべての実績</a></li>',
                  $home_class,
                  // カスタム投稿一覧ページのスラッグを指定
                  esc_url(home_url('/works')),
                  esc_attr(__('View all posts', 'textdomain'))
                );
                echo $home_link;

                // タームのリンク
                if ($terms) {
                  foreach ($terms as $term) {
                    // カレントクラスに付与するクラスを指定できる
                    $term_class = ($current_term_id === $term->term_id) ? 'is-active' : '';
                    $term_link = sprintf(
                      // 各タームに付与するクラスを指定できる
                      '<li
                  class="works-archive__navItem u-hover-opacity animated__fadeIn-down"><a class="works-archive__navLink %s" href="%s" alt="%s">%s</a></li>',
                      $term_class,
                      esc_url(get_term_link($term->term_id)),
                      esc_attr(sprintf(__('View all posts in %s', 'textdomain'), $term->name)),
                      esc_html($term->name)
                    );
                    echo $term_link;
                  }
                }
                ?>
              </ul>
            </nav>
          </div>
        </div>

        <!-- 右：-->
        <?php if (have_posts()) : ?>
          <div class="works-archive__main">
            <?php while (have_posts()) : the_post(); ?>
              <!-- 共通パーツ -->
              <article class="works-list__card animated__fadeIn-up">
                <a class="works-list__link under-line-hover" href="<?php the_permalink(); ?>">
                  <div class="works-list__link-inner">
                    <div class="works-list__media">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('full', ['class' => 'works-list__img']); ?>
                      <?php else : ?>
                        <img class="works-list__img" src="<?php echo esc_url(get_theme_file_uri("assets/image/common/no_image_placeholder.jpg")); ?>" alt="NoImage画像" />
                      <?php endif; ?>
                    </div>

                    <div class="works-list__body">
                      <div class="works-list__body-top">
                        <div class="works-list__tag">
                          <?php
                          $taxonomy_terms = get_the_terms($post->ID, 'genre');
                          if (!empty($taxonomy_terms)) {
                            $limit = 5;
                            $count = 0;
                            foreach ($taxonomy_terms as $taxonomy_term) {
                              if ($count < $limit) {
                                echo '<span class="tag">' . esc_html($taxonomy_term->name) . '</span>';
                                $count++;
                              } else {
                                break;
                              }
                            }
                          }
                          ?>
                        </div>

                        <h2 class="works-list__heading">
                          <span class="under-line"><?php the_title(); ?></span>
                        </h2>
                      </div>
                      <div class="works-list__date">
                        <time class="c-date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                      </div>
                    </div>
                  </div>
                </a>
              </article>
            <?php endwhile; ?>
          <?php else : ?>
            <p>記事が投稿されていません</p>
          <?php endif; ?>
          <!-- ページネーション -->
          <?php get_template_part('template-parts/pagination'); ?>
          </div>
      </div>

    </div>
  </div>
  <!-- works-archive end-->
  <!-- contact start -->
  <div class="contact-works layout-contact-works" role="region" aria-labelledby="contact">
    <?php get_template_part('template-parts/contact'); ?>
  </div>
  <!-- contact end -->
</main>

<?php get_footer(); ?>