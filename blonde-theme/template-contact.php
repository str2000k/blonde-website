<?php
/**
 * Template Name: お問い合わせ
 */
get_header();
$sent = isset($_GET['sent']) ? $_GET['sent'] : null;
?>

  <section class="page-hero">
    <div class="floating-shape floating-shape--1"></div>
    <div class="floating-shape floating-shape--2"></div>
    <div class="container" style="position:relative;z-index:2;">
      <span class="section__label fade-in">Contact</span>
      <h1 class="page-hero__title fade-in">お問い合わせ</h1>
      <p class="page-hero__subtitle fade-in">EC運営に関するご相談・お見積りはお気軽にどうぞ。</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <?php if ($sent === '1'): ?>
        <div class="callout fade-in" style="max-width:800px; margin:0 auto 48px; border-left-color: #22c55e;">
          <h3 class="callout__title" style="color:#22c55e;">送信完了</h3>
          <p class="callout__text">お問い合わせありがとうございます。通常2営業日以内にご返信いたします。</p>
        </div>
      <?php elseif ($sent === '0'): ?>
        <div class="callout fade-in" style="max-width:800px; margin:0 auto 48px; border-left-color: #ef4444;">
          <h3 class="callout__title" style="color:#ef4444;">送信エラー</h3>
          <p class="callout__text">送信に失敗しました。お手数ですが、メールにて直接お問い合わせください。</p>
        </div>
      <?php endif; ?>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:64px; max-width:1000px; margin:0 auto;">
        <div>
          <form class="fade-in" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="blonde_contact">
            <?php wp_nonce_field('blonde_contact', 'blonde_contact_nonce'); ?>

            <div class="form-group">
              <label class="form-label" for="company">会社名 <span class="required">*必須</span></label>
              <input type="text" id="company" name="company" class="form-input" placeholder="例：株式会社サンプル" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="name">担当者名 <span class="required">*必須</span></label>
              <input type="text" id="name" name="name" class="form-input" placeholder="例：山田 太郎" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="email">メールアドレス <span class="required">*必須</span></label>
              <input type="email" id="email" name="email" class="form-input" placeholder="例：info@example.com" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="tel">電話番号</label>
              <input type="tel" id="tel" name="tel" class="form-input" placeholder="例：03-1234-5678">
            </div>
            <div class="form-group">
              <label class="form-label" for="message">お問い合わせ内容 <span class="required">*必須</span></label>
              <textarea id="message" name="message" class="form-textarea" placeholder="ご相談内容、ご要望などをご記入ください。" required></textarea>
            </div>
            <div style="margin-top:36px;">
              <div class="magnetic-wrap" style="display:block;text-align:center;">
                <button type="submit" class="btn btn--primary btn--lg" style="width:100%;">送信する</button>
              </div>
            </div>
          </form>
        </div>

        <div class="fade-in-right">
          <div style="background:var(--color-bg-card); border:1px solid var(--color-border); border-radius:var(--radius-md); padding:36px; margin-bottom:24px; backdrop-filter:blur(8px);">
            <h3 style="font-size:1.125rem; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
              <i data-lucide="mail" style="width:20px;height:20px;color:var(--color-primary-light);"></i>
              メールでのお問い合わせ
            </h3>
            <p style="color:var(--color-text-secondary); font-size:0.9375rem; line-height:1.9;">
              フォームをご利用いただけない場合は、直接メールでご連絡ください。
            </p>
            <a href="mailto:info@blonde-biz.co.jp" style="display:inline-flex; align-items:center; gap:6px; margin-top:12px; color:var(--color-primary-light); font-weight:600;">info@blonde-biz.co.jp</a>
          </div>

          <div style="background:var(--color-bg-card); border:1px solid var(--color-border); border-radius:var(--radius-md); padding:36px; margin-bottom:24px; backdrop-filter:blur(8px);">
            <h3 style="font-size:1.125rem; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
              <i data-lucide="phone" style="width:20px;height:20px;color:var(--color-primary-light);"></i>
              お電話
            </h3>
            <p style="color:var(--color-text-secondary); font-size:0.9375rem; line-height:1.9;">
              お急ぎの場合はお電話でもご対応いたします。
            </p>
            <a href="tel:08058167687" style="display:inline-flex; align-items:center; gap:6px; margin-top:12px; color:var(--color-primary-light); font-weight:600;">080-5816-7687</a>
          </div>

          <div style="background:var(--color-bg-card); border:1px solid var(--color-border); border-radius:var(--radius-md); padding:36px; backdrop-filter:blur(8px);">
            <h3 style="font-size:1.125rem; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
              <i data-lucide="clock" style="width:20px;height:20px;color:var(--color-primary-light);"></i>
              対応時間
            </h3>
            <p style="color:var(--color-text-secondary); font-size:0.9375rem; line-height:1.9;">
              平日を基本としておりますが、必要に応じて調整いたします。通常2営業日以内にご返信いたします。
            </p>
          </div>

          <p style="margin-top:24px; font-size:0.8125rem; color:var(--color-text-muted); line-height:1.8;">
            ※ お問い合わせいただいた内容は、<a href="<?php echo esc_url(home_url('/privacy/')); ?>" style="color:var(--color-text-secondary);">プライバシーポリシー</a>に基づき適切に管理いたします。
          </p>
        </div>
      </div>
    </div>
  </section>

<style>
@media (max-width: 768px) {
  [style*="grid-template-columns:1fr 1fr"] { grid-template-columns: 1fr !important; }
}
</style>

<?php get_footer(); ?>
