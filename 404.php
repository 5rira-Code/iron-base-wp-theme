<?php get_header(); ?>
<main id="main" class="main layout-main  layout-main--lower03">
      <!-- 404-fv start -->
      <section class="error-fv layout-error-fv">
        <div class="error-fv__inner inner">
          <div class="error-fv__img-wrap">
            <div class="error-fv__img-inner">
              <picture class="error-fv__pic">
                <source srcset="<?php echo esc_url(get_template_directory_uri()); ?>/assets/image/404/404_fv_pc.webp" media="(min-width: 768px)"
                  type="image/webp">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/image/404/404_fv_sp.webp" alt="" width="1270" height="514"
                  loading="lazy" decoding="async">
              </picture>
              <div class="error-fv__title-wrap">

                <h1 class="error-fv__title">404 Not Found</h1>

              </div>
            </div>


          </div>
          <div class="error-fv__content-wrap">
            <p class="error-fv__lead">お探しのページはURLが誤っているか、削除された可能性があります。
            </p>
            <p class="error-fv__lead">3秒後にTOPページに遷移します</p>
            <div class="error-fv__btn-wrap">
              <a href="<?php echo esc_url(home_url('/')); ?>" class="error-fv__btn error-fv__btn--left">
                <i class="fa-solid fa-chevron-left"></i>
                TOPへ戻る
              </a>
            </div>
          </div>
        </div>




      </section>
      <!-- 404-fv end-->
    </main>
<?php get_footer(); ?>