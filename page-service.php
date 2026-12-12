<?php
/**
 * Service ページ
 *
 * 旧版は 01/02/03 が「左テキスト＋右画像」の同型ブロック3連続で、
 * さらに lead と FEATURES がほぼ同文という重複があった。
 * ここでは3ブロックそれぞれに別のレイアウトを与え、本文の重複も解消している。
 * アンカー（#service-purchase / #service-repair / #service-inspection）は
 * トップページからのリンクが生きるよう据え置き。
 */
get_header();

$svc_img = function ($file) {
  return esc_url(get_theme_file_uri('/assets/image/page_service/' . $file));
};
?>

<main id="main" class="main layout-main layout-main--lower01">
  <section class="service-fv layout-service-fv">
    <?php get_template_part('template-parts/fv'); ?>
  </section>

  <!-- intro -->
  <section class="svc-intro">
    <div class="wrap">
      <h2 class="svc-intro__title reveal">
        一人ひとりの“変わりたい”を支える、<br>
        本格トレーニング環境を提供します。
      </h2>
      <span class="svc-intro__bar" aria-hidden="true"></span>
      <p class="svc-intro__lead reveal">
        本格フリーウエイトから最新マシンまで、目的やレベルに合わせたトレーニングが可能です。
        24時間いつでも利用でき、ライフスタイルに合わせて無理なく続けられます。
      </p>

      <nav class="svc-index reveal" aria-label="ページ内ナビゲーション">
        <ul>
          <li>
            <a href="#service-purchase">
              <span class="svc-index__num">01</span>
              <span class="svc-index__label">無料マシン使用オリエンテーション</span>
            </a>
          </li>
          <li>
            <a href="#service-repair">
              <span class="svc-index__num">02</span>
              <span class="svc-index__label">グループレッスン</span>
            </a>
          </li>
          <li>
            <a href="#service-inspection">
              <span class="svc-index__num">03</span>
              <span class="svc-index__label">一流トレーナー在籍</span>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </section>

  <div class="svc-list">

    <!-- 01: 左端まで抜ける画像 + 右テキスト -->
    <article id="service-purchase" class="svc svc--split">
      <figure class="svc__media reveal">
        <img src="<?php echo $svc_img('service_block01_pc.webp'); ?>" alt="トレーナーがマシンの使い方を説明している様子"
          loading="lazy" decoding="async">
      </figure>
      <div class="svc__body">
        <p class="svc__num reveal">01</p>
        <h2 class="svc__title reveal">無料マシン使用<br>オリエンテーション</h2>
        <p class="svc__lead reveal">初めての方でも安心して始められるよう、無料のマシン使用オリエンテーションを実施しています。</p>
        <p class="svc__text reveal">マシンの使い方や基本フォームを丁寧に案内します。安全に続けるための基礎知識を身につけ、自分のペースでトレーニングを進められます。</p>
      </div>
    </article>

    <!-- 02: 全幅の画像バンドに文字を重ね、本文は下に2カラム -->
    <article id="service-repair" class="svc svc--band">
      <div class="svc__band">
        <img class="svc__band-img" src="<?php echo $svc_img('service_block02_pc.webp'); ?>"
          alt="バーベルを使ったグループレッスンの様子" loading="lazy" decoding="async">
        <div class="svc__band-scrim" aria-hidden="true"></div>
        <div class="wrap svc__band-inner">
          <p class="svc__num">02</p>
          <h2 class="svc__title">グループレッスン</h2>
          <p class="svc__lead">一人では続けにくいトレーニングも、仲間と取り組むことで習慣になります。</p>
        </div>
      </div>
      <div class="wrap">
        <div class="svc__cols reveal">
          <p class="svc__text">目的別のプログラムを定期開催しています。運動が苦手な方でも入りやすい強度から始められます。</p>
          <p class="svc__text">楽しさと継続を両立できる環境を用意しました。仲間ができることで、通うこと自体が習慣に変わります。</p>
        </div>
      </div>
    </article>

    <!-- 03: タイポ主体 + 右に縦長画像 -->
    <article id="service-inspection" class="svc svc--type">
      <div class="wrap svc__type-grid">
        <div class="svc__body">
          <p class="svc__num reveal">03</p>
          <h2 class="svc__title svc__title--lg reveal">一流トレーナー在籍</h2>
          <p class="svc__lead reveal">専門知識を持つトレーナーが在籍し、安全で効率的なトレーニングをサポートします。</p>
          <p class="svc__text reveal">現役格闘家やファンクショナルトレーナーなど、経験豊富なスタッフが在籍。目的に合わせたアドバイスを、マンツーマンで受けられます。</p>
        </div>
        <figure class="svc__media svc__media--tall reveal">
          <img src="<?php echo $svc_img('service_block03_pc.webp'); ?>" alt="トレーナーが補助しながらベンチプレスを行う様子"
            loading="lazy" decoding="async">
        </figure>
      </div>
    </article>

  </div>

  <!-- contact start -->
  <div class="contact-service layout-contact-service" role="region" aria-labelledby="contact">
    <?php get_template_part('template-parts/contact'); ?>
  </div>
  <!-- contact end -->
</main>

<?php get_footer(); ?>
