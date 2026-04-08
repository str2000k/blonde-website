<?php
/**
 * Template Name: 採用情報
 */
get_header();
?>

  <section class="page-hero">
    <div class="floating-shape floating-shape--1"></div>
    <div class="floating-shape floating-shape--2"></div>
    <div class="container" style="position:relative;z-index:2;">
      <span class="section__label fade-in">Recruit</span>
      <h1 class="page-hero__title fade-in">採用情報</h1>
      <p class="page-hero__subtitle fade-in">EC運営に携わるスタッフを募集しています。</p>
    </div>
  </section>

  <section class="section">
    <div class="container" style="max-width:800px;">

      <div class="recruit-card fade-in">
        <span class="recruit-card__badge">正社員</span>
        <h2 class="recruit-card__title">EC運営スタッフ（正社員）</h2>
        <dl class="recruit-card__list">
          <dt>業務内容</dt>
          <dd>ECサイトの運営代行業務全般（商品登録、受注管理、顧客対応、データ分析、物流連携管理など）</dd>
          <dt>求める人物像</dt>
          <dd>EC運営に興味のある方、細やかな作業が得意な方、自発的に業務改善に取り組める方</dd>
          <dt>勤務地</dt>
          <dd>東京都新宿区（リモートワーク相談可）</dd>
          <dt>待遇</dt>
          <dd>経験・スキルに応じて決定。詳細は面談時にお伝えいたします。</dd>
        </dl>
      </div>

      <div class="recruit-card fade-in">
        <span class="recruit-card__badge">アルバイト・パート</span>
        <h2 class="recruit-card__title">EC運営アシスタント（アルバイト・パート）</h2>
        <dl class="recruit-card__list">
          <dt>業務内容</dt>
          <dd>商品データの入力・更新、画像加工、受注処理サポートなど、EC運営に関するアシスタント業務</dd>
          <dt>求める人物像</dt>
          <dd>PCの基本操作ができる方、正確な作業ができる方</dd>
          <dt>勤務形態</dt>
          <dd>週3日〜、1日4時間〜相談可。リモートワーク可。</dd>
          <dt>待遇</dt>
          <dd>時給制。詳細はお問い合わせ時にお伝えいたします。</dd>
        </dl>
      </div>

      <div class="recruit-card fade-in">
        <span class="recruit-card__badge">業務委託</span>
        <h2 class="recruit-card__title">EC運営パートナー（業務委託）</h2>
        <dl class="recruit-card__list">
          <dt>業務内容</dt>
          <dd>特定領域のEC運営業務（商品登録、データ分析、カスタマーサポートなど）の業務委託</dd>
          <dt>求める人物像</dt>
          <dd>EC運営の実務経験がある方、フリーランスで活動中の方</dd>
          <dt>勤務形態</dt>
          <dd>フルリモート可。業務量・スケジュールは案件に応じて柔軟に対応。</dd>
          <dt>報酬</dt>
          <dd>業務内容・スキルに応じて個別に決定。</dd>
        </dl>
      </div>

      <div class="callout fade-in" style="margin-top:48px;">
        <h3 class="callout__title">
          <i data-lucide="send" style="width:20px;height:20px;color:var(--color-primary-light);"></i>
          応募方法
        </h3>
        <p class="callout__text">
          ご興味のある方は、お問い合わせフォームよりご連絡ください。「お問い合わせ内容」欄に、ご希望の職種・簡単な自己紹介をご記入いただけますとスムーズです。書類選考のうえ、面談のご案内をいたします。
        </p>
        <div style="margin-top:24px;">
          <div class="magnetic-wrap"><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">お問い合わせフォームへ</a></div>
        </div>
      </div>

    </div>
  </section>

<?php get_footer(); ?>
