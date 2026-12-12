<?php get_header(); ?>
<main id="main" class="main layout-main layout-main--lower01">
  <!-- about-page-fv -->
  <section class="about-fv layout-about-fv">
    <?php get_template_part('template-parts/fv'); ?>
  </section>
  <!-- about-page-fv end-->

  <!-- about-page-subpage-hero start-->
  <section class="about-subpage-hero layout-about-subpage-hero">
    <div class="subpage-hero">
      <div class="subpage-hero__inner inner-sm">
        <!-- local navigation -->
        <nav class="subpage-hero__nav" aria-label="ページ内ナビゲーション">
          <ul class="subpage-hero__nav-list">
            <li class="subpage-hero__nav-item">
              <a href="#about-philosophy" class="u-hover-opacity">
                <span class="subpage-hero__nav-text">経営理念</span>
                <span class="subpage-hero__nav-icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="8.745" height="5" viewBox="0 0 8.745 5">
                    <path fill="currentColor"
                      d="M10.562,14.739l3.307-3.309a.622.622,0,0,1,.883,0,.63.63,0,0,1,0,.885L11,16.064a.624.624,0,0,1-.862.018L6.37,12.318a.625.625,0,1,1,.883-.885Z"
                      transform="translate(-6.188 -11.246)" />
                  </svg>
                </span>
              </a>
            </li>

            <li class="subpage-hero__nav-item">
              <a href="#about-company-profile" class="u-hover-opacity">
                <span class="subpage-hero__nav-text">会社概要</span>
                <span class="subpage-hero__nav-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg"
                    width="8.745" height="5" viewBox="0 0 8.745 5">
                    <path fill="currentColor"
                      d="M10.562,14.739l3.307-3.309a.622.622,0,0,1,.883,0,.63.63,0,0,1,0,.885L11,16.064a.624.624,0,0,1-.862.018L6.37,12.318a.625.625,0,1,1,.883-.885Z"
                      transform="translate(-6.188 -11.246)" />
                  </svg>
                </span>
              </a>
            </li>
          </ul>
        </nav>

        <!-- heading -->
        <header class="subpage-hero__header">
          <h2 class="subpage-hero__title">
            <span class="subpage-hero__title-line">
              本気で鍛える。価格は軽く。
            </span>
            <span class="subpage-hero__title-line">
              「安いだけじゃない」ジム体験を。
            </span>
          </h2>

          <p class="subpage-hero__lead">
            私たちは、本格トレーニング環境を
            もっと通いやすくするために生まれました。
            マシンの質も、空間も、妥協しない。
            それでいて、月額 ¥2,980円。
            あなたの理想の身体づくりを、
            日常の一部に。
          </p>
        </header>

      </div>
    </div>
  </section>
  <!-- about-page-subpage-hero end-->

  <!-- about-philosophy start -->
  <section id="about-philosophy" class="about-philosophy layout-about-philosophy" aria-labelledby="about-philosophy">
    <div class="about-philosophy__bg">
      <div class="about-philosophy__inner inner">
        <div class="about-philosophy__contents">
          <!-- 左：テキスト -->
          <div class="about-philosophy__content">
            <div class="section-heading">
              <p class="section-heading__ja">経営理念</p>
              <h2 class="section-heading__en" id="about-philosophy-title">
                Philosophy
              </h2>
            </div>

            <div class="about-philosophy__text">
              <p>
                「安いから選ばれるジム」にはなりません。
                私たちが目指すのは、
                本気で身体を変えたい人が、継続できる環境をつくること。
                高額なパーソナルでなくても、
                妥協した簡易ジムでなくても、
                本格マシンで、正しく鍛えられる場所はつくれる。
                価格は軽く。
                トレーニングは本気で。

                挑戦を続ける人を、私たちは全力で支えます。
            </div>

            <p class="about-philosophy__sign">
              <span class="about-philosophy__sign-role">CEO </span>
              <span class="about-philosophy__sign-name">Michael Anderson</span>
            </p>
          </div>

          <!-- 右：画像 -->
          <picture class="about-philosophy__media">
            <source srcset="<?php echo esc_url(get_theme_file_uri('assets/image/page_about/page_about_subpage_pc.webp')); ?>"
              media="(min-width: 900px)" type="image/webp">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/image/page_about/page_about_subpage_pc.webp')); ?>" alt="CEO"
              width="360" height="560" loading="lazy" decoding="async">
          </picture>
        </div>
      </div>
    </div>
  </section>
  <!-- about-philosophy end -->

  <!-- about-company-profile start -->
  <section id="about-company-profile" class="about-company-profile layout-about-company-profile"
    aria-labelledby="about-company-profile">
    <div class="about-company-profile__inner inner">
      <div class="section-heading">
        <p class="section-heading__ja">会社概要</p>
        <h2 class="section-heading__en">Company Profile</h2>
      </div>

      <div class="about-company-profile__tableWrap">
        <table class="about-company-profile__table">
          <tbody class="about-company-profile__tbody">
            <tr class="about-company-profile__row">
              <th class="about-company-profile__head">会社名</th>
              <td class="about-company-profile__data">
                IRON BASE GYM株式会社
              </td>
            </tr>

            <tr class="about-company-profile__row">
              <th class="about-company-profile__head">設立</th>
              <td class="about-company-profile__data">
                <time datetime="2015-12-10">
                  2015年12月10日
                </time>
              </td>
            </tr>

            <tr class="about-company-profile__row">
              <th class="about-company-profile__head">
                代表取締役
              </th>
              <td class="about-company-profile__data">
                Michael Anderson
              </td>
            </tr>

            <tr class="about-company-profile__row">
              <th class="about-company-profile__head">
                事業内容
              </th>
              <td class="about-company-profile__data">
                <ul class="about-company-profile__list">
                  <li class="about-company-profile__item">
                    フィットネスクラブの運営
                  </li>
                  <li class="about-company-profile__item">
                    <span>24時間営業トレーニングジムの企画・運営</span>
                  </li>
                  <li class="about-company-profile__item">
                    トレーニング機器の販売およびメンテナンス
                  </li>
                  <li class="about-company-profile__item">
                    スポーツウェア・サプリメントの販売
                  </li>
                </ul>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
  <!-- about-company-profile end -->

  <!-- about-swiper start -->
  <div class="about-swiper layout-about-swiper">
    <div class="about-swiper__swiper-container">
      <div class="swiper about-swiper__swiper" dir="rtl">
        <div class="swiper-wrapper about-swiper__swiper-wrapper">
          <!-- 1個目 -->
          <div class="swiper-slide about-swiper__swiper-slide">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/image/page_about/page_about_swiper01.webp')); ?>"
              alt="自動車のエンジンルームを点検・整備している作業の様子">
          </div>
          <!-- 2個目 -->
          <div class="swiper-slide about-swiper__swiper-slide">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/image/page_about/page_about_swiper02.webp')); ?>" alt="手のひらに載せられた車のキー">
          </div>
          <!-- 3個目 -->
          <div class="swiper-slide about-swiper__swiper-slide">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/image/page_about/page_about_swiper03.webp')); ?>"
              alt="自動車販売店の店内でスタッフから説明を受ける女性客">
          </div>
          <!-- 4個目 -->
          <div class="swiper-slide about-swiper__swiper-slide">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/image/page_about/page_about_swiper04.webp')); ?>" alt="自動車の外装を点検している整備作業の様子">
          </div>
          <!-- 5個目 -->
          <div class="swiper-slide about-swiper__swiper-slide">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/image/page_about/page_about_swiper05.webp')); ?>"
              alt="リフトアップされた車両の下で整備作業を行うスタッフ">
          </div>
          <!-- 6個目 -->
          <div class="swiper-slide about-swiper__swiper-slide">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/image/page_about/page_about_swiper06.webp')); ?>" alt="車体をポリッシャーで磨いている仕上げ作業の様子">
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- about-swiper end -->
  <!-- contact start -->
  <div id="contact" class="about-contact layout-about-contact" role="region">
    <?php get_template_part('template-parts/contact'); ?>
  </div>
  <!-- contact end -->
</main>
<?php get_footer(); ?>