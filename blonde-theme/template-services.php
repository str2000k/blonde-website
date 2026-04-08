<?php
/**
 * Template Name: 事業内容
 */
get_header();
$uri = get_template_directory_uri();
?>

  <section class="page-hero">
    <div class="floating-shape floating-shape--1"></div>
    <div class="floating-shape floating-shape--2"></div>
    <div class="container" style="position:relative;z-index:2;">
      <span class="section__label fade-in">Services</span>
      <h1 class="page-hero__title fade-in">事業内容</h1>
      <p class="page-hero__subtitle fade-in">法人向けEC運営代行サービスの詳細をご紹介します。</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:center; margin-bottom:64px;">
        <div class="fade-in-left">
          <span class="section__label">Core Services</span>
          <h2 class="section__title">主な業務内容</h2>
          <p style="color:var(--color-text-secondary); font-size:1.0625rem; line-height:1.9;">EC運営のあらゆるフェーズに対応し、事業者の負担を軽減します。フル委託から部分委託まで柔軟に対応可能です。</p>
        </div>
        <div class="fade-in-right" style="text-align:center;">
          <img src="<?php echo esc_url($uri . '/assets/services-illustration.jpg'); ?>" alt="EC運営サービス" style="max-width:100%; border-radius:var(--radius-lg); border:1px solid var(--color-border); box-shadow:var(--shadow-card);">
        </div>
      </div>

      <div class="card-grid stagger-children">
        <div class="card card-tilt">
          <span class="card__number">01</span>
          <div class="card__icon"><i data-lucide="layout-dashboard"></i></div>
          <h3 class="card__title">初期設計・構築</h3>
          <p class="card__text">ストア開設に伴う初期設定、カテゴリ構成の設計、基本情報の登録など、運営の基盤を構築します。新規出店・既存ストアの見直しいずれにも対応可能です。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">02</span>
          <div class="card__icon"><i data-lucide="package-plus"></i></div>
          <h3 class="card__title">商品登録・更新</h3>
          <p class="card__text">商品情報の新規登録、価格・在庫の更新、画像設定、商品説明文の作成など、商品データに関わる運用を一括して代行します。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">03</span>
          <div class="card__icon"><i data-lucide="clipboard-list"></i></div>
          <h3 class="card__title">受注・顧客管理</h3>
          <p class="card__text">注文データの確認・処理、出荷ステータスの管理、顧客からの問い合わせ対応など、受注から完了までのオペレーションを支援します。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">04</span>
          <div class="card__icon"><i data-lucide="truck"></i></div>
          <h3 class="card__title">物流連携管理</h3>
          <p class="card__text">外部物流事業者との連携設計、出荷指示の管理、在庫データの同期など、物流オペレーション全体の運用管理を行います。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">05</span>
          <div class="card__icon"><i data-lucide="line-chart"></i></div>
          <h3 class="card__title">運用改善・分析</h3>
          <p class="card__text">アクセスデータや売上推移の分析、業務フローの見直し、改善施策の提案など、継続的な運用改善をサポートします。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">06</span>
          <div class="card__icon"><i data-lucide="puzzle"></i></div>
          <h3 class="card__title">部分委託対応</h3>
          <p class="card__text">全業務のフル委託だけでなく、「商品登録のみ」「受注処理のみ」など、特定領域のみの部分委託にも柔軟に対応いたします。</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--alt">
    <div class="container">
      <div class="text-center">
        <span class="section__label fade-in">Tools & Systems</span>
        <h2 class="section__title fade-in">システム・ツール対応</h2>
        <p class="section__subtitle section__subtitle--center fade-in">主要なEC管理ツール・システムとの連携に対応しています。</p>
      </div>
      <div class="card-grid stagger-children">
        <div class="card card-tilt">
          <div class="card__icon"><i data-lucide="database"></i></div>
          <h3 class="card__title">在庫・受注管理ツール</h3>
          <p class="card__text">ロジクラ、ネクストエンジン等の在庫管理・受注一元管理ツールとの連携に対応しています。</p>
        </div>
        <div class="card card-tilt">
          <div class="card__icon"><i data-lucide="arrow-left-right"></i></div>
          <h3 class="card__title">モール管理システム</h3>
          <p class="card__text">各モールが提供する管理画面・APIを活用し、効率的なマルチチャネル運用を実現します。</p>
        </div>
        <div class="card card-tilt">
          <div class="card__icon"><i data-lucide="settings"></i></div>
          <h3 class="card__title">業務自動化</h3>
          <p class="card__text">業務効率化のためのツール選定・導入支援から、運用フローの最適化までサポートします。</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="text-center">
        <span class="section__label fade-in">Platforms</span>
        <h2 class="section__title fade-in">対応プラットフォーム一覧</h2>
        <p class="section__subtitle section__subtitle--center fade-in">以下の主要ECプラットフォームに対応しています。</p>
      </div>
      <div class="platform-grid stagger-children">
        <div class="platform-item"><i data-lucide="shopping-bag" style="width:20px;height:20px;"></i> Amazon</div>
        <div class="platform-item"><i data-lucide="store" style="width:20px;height:20px;"></i> 楽天市場</div>
        <div class="platform-item"><i data-lucide="shopping-cart" style="width:20px;height:20px;"></i> Yahoo!ショッピング</div>
        <div class="platform-item"><i data-lucide="globe" style="width:20px;height:20px;"></i> Shopify</div>
        <div class="platform-item"><i data-lucide="code" style="width:20px;height:20px;"></i> WooCommerce</div>
        <div class="platform-item"><i data-lucide="box" style="width:20px;height:20px;"></i> BASE / STORES 等</div>
      </div>
    </div>
  </section>

  <section class="section section--alt">
    <div class="container">
      <div class="callout fade-in">
        <h3 class="callout__title">
          <i data-lucide="info" style="width:20px;height:20px;color:var(--color-primary-light);"></i>
          フルフィルメント・物流支援について
        </h3>
        <p class="callout__text">当社は物流オペレーションの<strong style="color:var(--color-text-primary)">運用設計・連携管理</strong>を担当しています。梱包・発送などの実作業は、外部の物流事業者が担当します。当社はお客様と物流事業者の間に立ち、在庫管理システムとの連携、出荷指示の管理、配送状況のモニタリングなど、物流業務が円滑に進むための運用管理を行います。</p>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="text-center">
        <span class="section__label fade-in">Notice</span>
        <h2 class="section__title fade-in">非対応範囲について</h2>
        <p class="section__subtitle section__subtitle--center fade-in">以下の業務は当社のサービス範囲に含まれません。あらかじめご了承ください。</p>
      </div>
      <div class="callout fade-in" style="border-left-color: var(--color-text-muted); max-width: 800px; margin: 0 auto;">
        <ul style="color: var(--color-text-secondary); font-size: 0.9375rem; line-height: 2.4; padding-left: 20px; list-style: disc;">
          <li>商品の仕入れ・在庫の保有</li>
          <li>製造・加工業務</li>
          <li>梱包・発送の実作業（外部物流事業者が担当）</li>
          <li>法務・税務に関する専門的な助言</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta-section fade-in-scale">
        <h2 class="cta-section__title">サービスについて詳しく知りたい方へ</h2>
        <p class="cta-section__text">業務範囲や料金はご要件に応じて個別にお見積りいたします。<br>まずはお気軽にご相談ください。</p>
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
