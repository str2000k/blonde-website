<?php
/**
 * Template Name: 取引の流れ
 */
get_header();
$uri = get_template_directory_uri();
?>

  <section class="page-hero">
    <div class="floating-shape floating-shape--1"></div>
    <div class="floating-shape floating-shape--2"></div>
    <div class="container" style="position:relative;z-index:2;">
      <span class="section__label fade-in">Flow</span>
      <h1 class="page-hero__title fade-in">取引の流れ</h1>
      <p class="page-hero__subtitle fade-in">お問い合わせから運用開始まで、5つのステップでスムーズにご案内いたします。</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:start; margin-bottom:64px;">
        <div class="fade-in-left" style="text-align:center; position:sticky; top:100px;">
          <img src="<?php echo esc_url($uri . '/assets/flow-illustration.jpg'); ?>" alt="取引の流れ" style="max-width:100%; border-radius:var(--radius-lg); border:1px solid var(--color-border); box-shadow:var(--shadow-card);">
        </div>
        <div>
          <div class="steps">
            <div class="step fade-in">
              <div class="step__marker">1</div>
              <div class="step__content"><div class="step__card">
                <h3 class="step__title">お問い合わせ・ご相談</h3>
                <p class="step__text">まずはお問い合わせフォーム、またはメールにてお気軽にご連絡ください。現在のEC運営における課題やご要望、検討段階でも問題ありません。</p>
              </div></div>
            </div>
            <div class="step fade-in">
              <div class="step__marker">2</div>
              <div class="step__content"><div class="step__card">
                <h3 class="step__title">ヒアリング・要件整理</h3>
                <p class="step__text">オンラインミーティング等にて詳しい状況をお伺いします。対象プラットフォーム、現在の業務フロー、委託したい業務範囲を整理します。</p>
              </div></div>
            </div>
            <div class="step fade-in">
              <div class="step__marker">3</div>
              <div class="step__content"><div class="step__card">
                <h3 class="step__title">ご提案・お見積り</h3>
                <p class="step__text">ヒアリング内容をもとに、業務範囲・運用体制・スケジュールを含む具体的なご提案書とお見積りを作成いたします。</p>
              </div></div>
            </div>
            <div class="step fade-in">
              <div class="step__marker">4</div>
              <div class="step__content"><div class="step__card">
                <h3 class="step__title">ご契約・運用準備</h3>
                <p class="step__text">契約締結後、各プラットフォームのアカウント共有、管理ツールの連携設定、業務マニュアルの整備など準備を進めます。</p>
              </div></div>
            </div>
            <div class="step fade-in">
              <div class="step__marker">5</div>
              <div class="step__content"><div class="step__card">
                <h3 class="step__title">運用開始・継続改善</h3>
                <p class="step__text">準備完了後、運用を開始します。定期的なレポーティングやミーティングを通じて運営状況を共有し、継続的な改善を行います。</p>
              </div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta-section fade-in-scale">
        <h2 class="cta-section__title">まずはお気軽にご相談ください</h2>
        <p class="cta-section__text">「まだ具体的に決まっていない」「とりあえず話を聞きたい」<br>そんな段階でもお気軽にお問い合わせください。</p>
        <div class="magnetic-wrap"><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary btn--lg">お問い合わせはこちら</a></div>
      </div>
    </div>
  </section>

<style>
@media (max-width: 768px) {
  [style*="grid-template-columns:1fr 1fr"] { grid-template-columns: 1fr !important; }
  [style*="position:sticky"] { position: static !important; }
}
</style>

<?php get_footer(); ?>
