<?php get_header(); ?>
<main id="main" class="main layout-main layout-main--lower01">
  <!-- Contact_03-fv -->
  <section class="contact-03-fv layout-contact-03-fv ">
    <?php get_template_part('template-parts/fv'); ?>
  </section>
  <!-- Contact-03-fv end-->

  <!-- contact-03 start -->
  <section class="contact-03 layout-contact-03">
    <div class="contact-03__inner inner inner-xs">
      <h2 class="contact-03__title">THANK YOU FOR CONTACTING US.</h2>
      <div class="contact-03__content">
        <p class="contact-03__lead">お問い合わせありがとうございます。</p>
        <p class="contact-03__text contact-03__text--first">近日中に折り返しご連絡いたします。</p>
        <p class="contact-03__text">今しばらくお待ちくださいますよう、よろしくお願い申し上げます。</p>
        <p class="contact-03__text">
          万が一、ご回答メールが届かない場合は、送信トラブル等の可能性もありますので、大変お手数ではございますが、もう一度フォームよりお問い合わせいただくか、お電話にてお問い合わせをお願いいたします。</p>
        <p class="contact-03__text">今後ともご愛顧賜りますようよろしくお願い申し上げます。</p>
      </div>
      <div class="contact-03__btn-wrap">
        <a href="<?php echo esc_url(home_url()); ?>" class="big-btn">
          <i class="fa-solid fa-chevron-left"></i>
          TOPへ戻る
        </a>
      </div>
    </div>
  </section>
  <!-- contact-03 end -->
</main>
<?php get_footer(); ?>