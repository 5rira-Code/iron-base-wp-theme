<?php get_header(); ?>
<main id="main" class="main layout-main layout-main--lower01">
  <section class="page-confirm-fv layout-page-confirm-fv">
    <?php get_template_part('template-parts/fv'); ?>
  </section>

  <div class="page-confirm layout-page-confirm">
    <div class="inner inner-xs">
      <div class="page-confirm__body">
        <?php echo do_shortcode('[contact-form-7 id="7918077" title="問い合わせ確認"]'); ?>
      </div>
    </div>
  </div>
</main>
<?php get_footer(); ?>