<?php
/**
 * Template Name: 会社概要
 */
get_header();
$uri = get_template_directory_uri();
?>

  <section class="page-hero">
    <div class="floating-shape floating-shape--1"></div>
    <div class="floating-shape floating-shape--2"></div>
    <div class="container" style="position:relative;z-index:2;">
      <span class="section__label fade-in">Company</span>
      <h1 class="page-hero__title fade-in">会社概要</h1>
      <p class="page-hero__subtitle fade-in">合同会社ブロンドの基本情報をご紹介します。</p>
    </div>
  </section>

  <section class="section">
    <div class="container text-center">
      <img src="https://blonde-biz.co.jp/wp-content/uploads/2026/02/blonde_logo_transparent_nohalo_white_less_stroke_clean-1024x683.png" alt="Blonde LLC" class="fade-in" style="max-width:300px; margin:0 auto 56px; filter:drop-shadow(0 0 40px rgba(6,164,231,0.15));">

      <table class="info-table fade-in">
        <tr><th>会社名</th><td>合同会社ブロンド（Blonde LLC）</td></tr>
        <tr><th>設立</th><td>2022年10月11日</td></tr>
        <tr><th>資本金</th><td>5,000,000円</td></tr>
        <tr><th>代表者</th><td>小林 智</td></tr>
        <tr><th>所在地</th><td>〒169-0073 東京都新宿区百人町2丁目20番地12号 1-A</td></tr>
        <tr><th>電話番号</th><td><a href="tel:08058167687">080-5816-7687</a></td></tr>
        <tr><th>メール</th><td><a href="mailto:info@blonde-biz.co.jp">info@blonde-biz.co.jp</a></td></tr>
        <tr><th>事業内容</th><td>法人向けEC運営代行</td></tr>
        <tr><th>対応プラットフォーム</th><td>Amazon、楽天市場、Yahoo!ショッピング、Shopify、WooCommerce、BASE、STORES 等</td></tr>
      </table>
    </div>
  </section>

  <section class="section section--alt">
    <div class="floating-shape floating-shape--3"></div>
    <div class="container" style="position:relative;z-index:2;">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:center;">
        <div class="fade-in-left" style="text-align:center;">
          <img src="<?php echo esc_url($uri . '/assets/about-illustration.jpg'); ?>" alt="企業理念" style="max-width:100%; border-radius:var(--radius-lg); border:1px solid var(--color-border); box-shadow:var(--shadow-card);">
        </div>
        <div class="fade-in-right">
          <span class="section__label">Philosophy</span>
          <h2 class="section__title">企業理念</h2>
          <p style="font-size:clamp(1.25rem, 2.5vw, 1.625rem); font-weight:700; color:var(--color-white); line-height:1.8; margin:24px 0;">
            事業者が本来注力すべき<br><span class="gradient-text">時間を取り戻す。</span>
          </p>
          <p style="color:var(--color-text-secondary); line-height:2;">
            EC運営に伴う事務処理や管理業務にかかる時間とコストを削減し、販促やブランディングなど、事業者が本来注力すべき価値の高い業務に集中できる環境を整えること。それが、合同会社ブロンドの提供する価値です。
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta-section fade-in-scale">
        <h2 class="cta-section__title">お気軽にお問い合わせください</h2>
        <p class="cta-section__text">EC運営に関するご相談・お見積りは無料です。<br>まずはお話をお聞かせください。</p>
        <div class="magnetic-wrap"><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary btn--lg">お問い合わせはこちら</a></div>
      </div>
    </div>
  </section>

<style>
@media (max-width: 768px) {
  [style*="grid-template-columns:1fr 1fr"] { grid-template-columns: 1fr !important; }
}
</style>

<?php get_footer(); ?>
