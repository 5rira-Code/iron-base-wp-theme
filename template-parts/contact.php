<!-- contact start -->
<div class="contact">
  <div class="contact__box">
    <div class="contact__inner inner">
      <div class="contact__body">
        <!-- 左：画像 -->
        <div class="contact__media">
          <picture class="contact__pic">
            <source srcset="<?php echo esc_url(get_theme_file_uri('assets/image/contact/contact-pc.webp')); ?>" type="image/webp"
              media="(min-width:900px)">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/image/contact/contact-sp.webp')); ?>"
              alt="暗いジムでバーベルを構えるトレーニング中の様子" width="1060" height="446" loading="lazy">
          </picture>
        </div>
        <!-- 右：パネル -->
        <div class="contact__panel">
          <div class="contact__panelInner">
            <p class="contact__lead">
              本気で変わるなら、今。
              <br>
              無料体験受付中
            </p>
            <div class="contact__actions">
              <a class="contact__btn slide-btn" href="<?php echo esc_url(home_url("/contact")) ?>">
                <span class="contact__btnText">無料体験を予約する</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <p class="contact__note">
              受付時間 : 火曜日を除く 10：00〜18：00
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- contact end -->