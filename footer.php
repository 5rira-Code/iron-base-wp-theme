  <!-- footer start -->
  <footer class="site-footer">
    <div class="wrap site-footer__grid">
      <div class="site-footer__brand">
        <a class="site-footer__logo" href="<?php echo esc_url(home_url('/')); ?>"><?php portfolio_logo_svg(); ?></a>
        <p class="site-footer__addr">
          火曜定休 / 10:00 〜 22:00<br>
          無料体験受付 : 10:00 〜 18:00
        </p>
      </div>

      <nav class="site-footer__nav" aria-label="フッターメニュー">
        <ul>
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Top</a></li>
          <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
          <li><a href="<?php echo esc_url(home_url('/service/')); ?>">Service</a></li>
          <li><a href="<?php echo esc_url(home_url('/voice/')); ?>">Voice</a></li>
          <li><a href="<?php echo esc_url(home_url('/news/')); ?>">News</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
        </ul>
      </nav>

      <div class="site-footer__sns">
        <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
        </a>
        <a href="#" target="_blank" rel="noopener noreferrer" aria-label="X">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M17.5 3h3.2l-7 8 8.2 10h-6.4l-5-6.1L4.7 21H1.5l7.5-8.6L1.2 3h6.6l4.5 5.6L17.5 3zm-1.1 16h1.8L7.7 4.9H5.8L16.4 19z"/></svg>
        </a>
        <a href="#" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9.5l5 2.5-5 2.5z" fill="currentColor" stroke="none"/></svg>
        </a>
      </div>
    </div>

    <p class="site-footer__copy">&copy; <?php echo wp_date('Y'); ?> IRON BASE</p>
  </footer>
  <!-- footer end -->

  <?php wp_footer(); ?>
</body>

</html>
