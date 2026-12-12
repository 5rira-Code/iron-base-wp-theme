<?php get_header(); ?>
<main id="main" class="main layout-main layout-main--lower01">
  <section class="contact-fv layout-contact-fv">
    <?php get_template_part('template-parts/fv'); ?>
  </section>

  <div class="page-contact layout-page-contact">
    <div class="inner inner-xs">
      <div class="contact-form__head">
        <p>弊社へのお問い合わせは<br>
          下記フォームより受け付けております。<br>
          担当者が確認後、折り返しご連絡させていただきます。</p>
      </div>
      <div class="contact-form__body">
        <?php echo do_shortcode('[contact-form-7 id="90cd7f6" title="テスト問い合わせフォーム"]'); ?>
      </div>
    </div>
  </div>
</main>

<?php get_footer(); ?>
