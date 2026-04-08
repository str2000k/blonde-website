  <footer class="footer">
    <div class="footer__inner">
      <div class="footer__brand">
        <img src="https://blonde-biz.co.jp/wp-content/uploads/2026/02/blonde_logo_transparent_nohalo_white_less_stroke_clean-1024x683.png" alt="Blonde LLC" class="footer__logo">
        <p class="footer__tagline">法人向けEC運営代行</p>
      </div>
      <nav class="footer__nav">
        <a href="<?php echo esc_url(home_url('/services/')); ?>">事業内容</a>
        <a href="<?php echo esc_url(home_url('/flow/')); ?>">取引の流れ</a>
        <a href="<?php echo esc_url(home_url('/company/')); ?>">会社概要</a>
        <a href="<?php echo esc_url(home_url('/faq/')); ?>">FAQ</a>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>">お問い合わせ</a>
      </nav>
      <div class="footer__contact">
        <a href="mailto:info@blonde-biz.co.jp">info@blonde-biz.co.jp</a>
      </div>
      <div class="footer__legal">
        <a href="<?php echo esc_url(home_url('/privacy/')); ?>">プライバシーポリシー</a>
        <a href="<?php echo esc_url(home_url('/disclaimer/')); ?>">免責事項</a>
        <a href="<?php echo esc_url(home_url('/antisocial/')); ?>">反社会的勢力の排除</a>
      </div>
    </div>
    <div class="footer__bottom">
      <p class="footer__copyright">&copy; 2022 Blonde LLC</p>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>
</html>
