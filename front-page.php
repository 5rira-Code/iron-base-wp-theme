<?php
/**
 * フロントページ
 *
 * 情報設計（セクションのID・並び・リンク先）は旧テーマから変更していない。
 * 変えたのは見せ方だけ。#top-about / #service / #top-works / #top-news / #contact は
 * 既存のアンカーリンクと計測をそのまま生かすため据え置き。
 */
get_header();

$img = function ($file) {
  return esc_url(get_theme_file_uri('/assets/image/iron/' . $file));
};
?>

<main id="main" class="main">

  <!-- hero start -->
  <section class="hero">
    <div class="hero__stage" aria-hidden="true">
      <img class="hero__slide" src="<?php echo $img('hero-01.webp'); ?>" width="1920" height="1200" alt="" fetchpriority="high" decoding="async">
      <img class="hero__slide" src="<?php echo $img('hero-02.webp'); ?>" width="1920" height="1200" alt="" loading="lazy" decoding="async">
      <img class="hero__slide" src="<?php echo $img('hero-03.webp'); ?>" width="1920" height="1200" alt="" loading="lazy" decoding="async">
    </div>
    <div class="hero__scrim" aria-hidden="true"></div>

    <div class="hero__inner">
      <div class="hero__type">
        <h2 class="hero__title">
          <span class="hero__line"><i>その一歩が、</i></span>
          <span class="hero__line"><i>未来を変える。</i></span>
        </h2>
        <div class="hero__bar" aria-hidden="true"></div>
      </div>
      <p class="hero__lead">設備もレッスンも、月額2,980円（税込3,278円）ですべて使えます。</p>
      <div class="hero__actions">
        <a class="btn btn--ember" href="<?php echo esc_url(home_url('/contact/')); ?>">無料体験を予約する</a>
        <a class="btn btn--ghost" href="#top-about">施設を見る</a>
      </div>
    </div>
  </section>
  <!-- hero end -->

  <!-- top-about start -->
  <section id="top-about" class="about" aria-labelledby="about-title">
    <figure class="about__media reveal">
      <img src="<?php echo $img('about.webp'); ?>" width="1100" height="1500" loading="lazy" decoding="async"
        alt="マシンが奥まで並ぶ、間接照明のトレーニングフロア">
    </figure>

    <div class="about__body">
      <div class="sec-head reveal">
        <p class="sec-head__en">About</p>
        <span class="sec-head__bar" aria-hidden="true"></span>
      </div>

      <h2 id="about-title" class="about__title reveal">
        無駄な装飾は、置いていない。<br>
        あるのは、結果を出すための設備。
      </h2>

      <p class="about__text reveal">
        有酸素マシンからフリーウェイトまで、本格志向のトレーニング環境を整えました。
        初心者も、経験者も。それぞれの “START” を、私たちは支えます。
      </p>

      <div class="price reveal">
        <p class="price__label">月額</p>
        <p class="price__row">
          <span class="price__num">2,980</span>
          <span class="price__yen">円</span>
          <span class="price__tax">税込 3,278円</span>
        </p>
      </div>

      <a class="link-more reveal" href="<?php echo esc_url(home_url('/about/')); ?>">
        <span>IRON BASE について</span>
        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M4 12h15M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
      </a>
    </div>
  </section>
  <!-- top-about end -->

  <!-- service start -->
  <section id="service" class="service" aria-labelledby="service-title">
    <div class="wrap">
      <div class="sec-head reveal">
        <p id="service-title" class="sec-head__en">Service</p>
        <span class="sec-head__bar" aria-hidden="true"></span>
      </div>

      <div class="bento">
        <article class="tile reveal">
          <img src="<?php echo $img('svc-01.webp'); ?>" width="1200" height="700" loading="lazy" decoding="async"
            alt="トレーナーが会員のフォームを確認している様子">
          <a class="tile__link" href="<?php echo esc_url(home_url('/service/#service-purchase')); ?>">
            <div class="tile__body">
              <h3 class="tile__title">初心者でも安心</h3>
              <p class="tile__text">無料のマシン使用オリエンテーションを実施。基本の使い方からフォームまで、最初の一回を丁寧にサポートします。</p>
              <span class="tile__more">詳しく見る</span>
            </div>
          </a>
        </article>

        <article class="tile reveal">
          <img src="<?php echo $img('svc-02.webp'); ?>" width="1200" height="700" loading="lazy" decoding="async"
            alt="ダンベルを使ったグループレッスンの様子">
          <a class="tile__link" href="<?php echo esc_url(home_url('/service/#service-repair')); ?>">
            <div class="tile__body">
              <h3 class="tile__title">グループレッスン</h3>
              <p class="tile__text">運動が苦手でも続く、習慣化しやすいプログラムを定期開催しています。</p>
              <span class="tile__more">詳しく見る</span>
            </div>
          </a>
        </article>

        <article class="tile tile--tall reveal">
          <img src="<?php echo $img('svc-03.webp'); ?>" width="1100" height="1500" loading="lazy" decoding="async"
            alt="フロアに立つトレーナー">
          <a class="tile__link" href="<?php echo esc_url(home_url('/service/#service-inspection')); ?>">
            <div class="tile__body">
              <h3 class="tile__title">一流トレーナー在籍</h3>
              <p class="tile__text">現役格闘家やファンクショナルトレーナーが、目的に合わせてマンツーマンで指導します。</p>
              <span class="tile__more">詳しく見る</span>
            </div>
          </a>
        </article>
      </div>
    </div>
  </section>
  <!-- service end -->

  <!-- voice start -->
  <section id="top-works" class="voice" aria-labelledby="voice-title">
    <div class="wrap">
      <div class="voice__head">
        <div class="sec-head reveal">
          <p id="voice-title" class="sec-head__en">Voice</p>
          <span class="sec-head__bar" aria-hidden="true"></span>
        </div>
        <a class="link-more reveal" href="<?php echo esc_url(home_url('/voice/')); ?>">
          <span>すべての声を読む</span>
          <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M4 12h15M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
        </a>
      </div>
    </div>

    <?php
    $voice_query = new WP_Query([
      'post_type'      => 'voice',
      'posts_per_page' => 3,
    ]);
    ?>
    <?php if ($voice_query->have_posts()) : ?>
      <ul class="rail" tabindex="0" aria-label="会員の声（横スクロール）">
        <?php while ($voice_query->have_posts()) : $voice_query->the_post(); ?>
          <li class="rail__item reveal">
            <article class="quote">
              <a class="quote__link" href="<?php the_permalink(); ?>">
                <div class="quote__media">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large', ['loading' => 'lazy', 'decoding' => 'async', 'alt' => '']); ?>
                  <?php else : ?>
                    <img src="<?php echo $img('voice-01.webp'); ?>" width="900" height="1100" loading="lazy" decoding="async" alt="">
                  <?php endif; ?>
                </div>

                <div class="quote__body">
                  <?php
                  $terms = get_the_terms(get_the_ID(), 'genre');
                  if (!empty($terms) && !is_wp_error($terms)) :
                  ?>
                    <p class="quote__meta">
                      <?php foreach (array_slice($terms, 0, 3) as $term) : ?>
                        <span><?php echo esc_html($term->name); ?></span>
                      <?php endforeach; ?>
                    </p>
                  <?php endif; ?>

                  <blockquote class="quote__text"><?php the_title(); ?></blockquote>

                  <?php $sub = wp_strip_all_tags(get_the_excerpt()); ?>
                  <?php if ($sub) : ?>
                    <p class="quote__sub"><?php echo esc_html(wp_trim_words($sub, 44, '…')); ?></p>
                  <?php endif; ?>

                  <p class="quote__date">
                    <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                  </p>
                </div>
              </a>
            </article>
          </li>
        <?php endwhile; ?>
      </ul>
      <?php wp_reset_postdata(); ?>
    <?php else : ?>
      <div class="wrap">
        <p class="is-empty">会員の声はまだ公開されていません。</p>
      </div>
    <?php endif; ?>
  </section>
  <!-- voice end -->

  <!-- news start -->
  <section id="top-news" class="news" aria-labelledby="news-title">
    <div class="wrap">
      <div class="sec-head reveal">
        <p id="news-title" class="sec-head__en">News</p>
        <span class="sec-head__bar" aria-hidden="true"></span>
      </div>

      <div class="news__grid">
        <div class="news__side">
          <nav class="news__cats reveal" aria-label="お知らせカテゴリー">
            <ul>
              <li>
                <a class="is-current" href="<?php echo esc_url(home_url('/news/')); ?>" aria-current="true">すべてのお知らせ</a>
              </li>
              <?php
              $categories = get_categories([
                'orderby' => 'name',
                'order'   => 'ASC',
                'number'  => 3,
              ]);
              foreach ($categories as $category) : ?>
                <li>
                  <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"><?php echo esc_html($category->name); ?></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>
        </div>

        <div class="news__main">
          <?php
          $news_query = new WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => 5,
          ]);
          ?>
          <?php if ($news_query->have_posts()) : ?>
            <ul class="news__list">
              <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
                <li class="reveal">
                  <a href="<?php the_permalink(); ?>">
                    <p class="news__meta">
                      <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                      <?php foreach (array_slice(get_the_category(), 0, 3) as $category) : ?>
                        <span class="tag"><?php echo esc_html($category->name); ?></span>
                      <?php endforeach; ?>
                    </p>
                    <h3 class="news__headline"><?php the_title(); ?></h3>
                  </a>
                </li>
              <?php endwhile; ?>
            </ul>
            <?php wp_reset_postdata(); ?>
          <?php else : ?>
            <p class="is-empty">お知らせはまだ公開されていません。</p>
          <?php endif; ?>

          <a class="link-more reveal" href="<?php echo esc_url(home_url('/news/')); ?>">
            <span>お知らせ一覧へ</span>
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M4 12h15M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- news end -->

  <!-- contact start -->
  <section id="contact" class="cta" aria-labelledby="cta-title">
    <img class="cta__bg" src="<?php echo $img('cta.webp'); ?>" width="1920" height="1000" loading="lazy" decoding="async" alt="">
    <div class="cta__scrim" aria-hidden="true"></div>
    <div class="wrap cta__inner">
      <p class="cta__kicker reveal">無料体験受付中</p>
      <h2 id="cta-title" class="cta__title reveal">本気で変わるなら、今。</h2>
      <span class="sec-head__bar cta__bar" aria-hidden="true"></span>
      <a class="btn btn--ember btn--lg reveal" href="<?php echo esc_url(home_url('/contact/')); ?>">無料体験を予約する</a>
      <p class="cta__note reveal">受付時間 : 火曜日を除く 10:00 〜 18:00</p>
    </div>
  </section>
  <!-- contact end -->

</main>

<?php get_footer(); ?>
