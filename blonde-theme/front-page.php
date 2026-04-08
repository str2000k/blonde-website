<?php
/**
 * Template Name: フロントページ
 * Front Page Template
 */
get_header();
$uri = get_template_directory_uri();
?>

  <!-- ==================== HERO ==================== -->
  <section class="hero" id="hero">
    <div class="hero__bg-image" style="background-image: url('<?php echo esc_url($uri . '/assets/hero-bg.jpg'); ?>');"></div>
    <div class="hero__mesh"></div>
    <div class="hero__grid"></div>
    <div class="hero__particles" id="particles"></div>

    <div class="hero__shapes">
      <div class="hero__shape hero__shape--1"></div>
      <div class="hero__shape hero__shape--2"></div>
      <div class="hero__shape hero__shape--3"></div>
      <div class="hero__shape hero__shape--4"></div>
      <div class="hero__shape hero__shape--ring"></div>
    </div>

    <div class="hero__content container">
      <div class="hero__logo-wrap">
        <img src="https://blonde-biz.co.jp/wp-content/uploads/2026/02/blonde_logo_transparent_nohalo_white_less_stroke_clean-1024x683.png" alt="Blonde LLC" class="hero__logo hero__logo--animated">
      </div>
      <p class="hero__service-label">法人向けEC運営代行</p>
      <h1 class="hero__title fade-in">
        事業者が本来注力すべき<br><span class="gradient-text">時間を取り戻す。</span>
      </h1>
      <p class="hero__subtitle fade-in">EC運営に伴う事務処理や管理業務を一括して代行し、<br class="sp-hide">販促やブランディングなど価値の高い業務に集中できる環境を整えます。</p>
      <div class="hero__actions fade-in">
        <div class="magnetic-wrap">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary btn--lg">お問い合わせ</a>
        </div>
        <a href="<?php echo esc_url(home_url('/services/')); ?>" class="btn btn--outline btn--lg">事業内容を見る</a>
      </div>
      <div class="hero__scroll-indicator fade-in">
        <span>Scroll</span>
        <div class="hero__scroll-line"></div>
      </div>
    </div>
  </section>

  <!-- ==================== 対応領域 ==================== -->
  <section class="section" id="services-overview">
    <div class="wave-divider wave-divider--top">
      <svg viewBox="0 0 1200 60" preserveAspectRatio="none" fill="var(--color-bg-deep)">
        <path d="M0,60 L0,20 Q300,60 600,20 Q900,-20 1200,20 L1200,60 Z"/>
      </svg>
    </div>

    <div class="container">
      <div class="section__header" style="display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:center; margin-bottom:64px;">
        <div class="fade-in-left">
          <span class="section__label">Services</span>
          <h2 class="section__title">対応領域</h2>
          <p style="color:var(--color-text-secondary); font-size:1.0625rem; line-height:1.9;">EC運営に関わる幅広い業務領域をカバーし、事業者の負担を軽減します。初期設計から運用改善まで、一貫したサポートを提供。</p>
        </div>
        <div class="fade-in-right" style="text-align:center;">
          <img src="<?php echo esc_url($uri . '/assets/services-illustration.jpg'); ?>" alt="EC運営サービス" style="max-width:100%; border-radius:var(--radius-lg); border:1px solid var(--color-border); box-shadow: var(--shadow-card);">
        </div>
      </div>

      <div class="card-grid stagger-children">
        <div class="card card-tilt">
          <span class="card__number">01</span>
          <div class="card__icon"><i data-lucide="layout-dashboard"></i></div>
          <h3 class="card__title">初期設計・構築</h3>
          <p class="card__text">ECサイトの立ち上げから、ストア設計・カテゴリ設計・基本設定まで、運営の土台を構築します。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">02</span>
          <div class="card__icon"><i data-lucide="package-plus"></i></div>
          <h3 class="card__title">商品登録・更新</h3>
          <p class="card__text">商品情報の登録・編集、画像設定、価格管理など、日常的な商品データの運用を代行します。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">03</span>
          <div class="card__icon"><i data-lucide="clipboard-list"></i></div>
          <h3 class="card__title">受注・顧客管理</h3>
          <p class="card__text">受注処理、顧客対応、ステータス管理など、注文から出荷指示までのオペレーションを支援します。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">04</span>
          <div class="card__icon"><i data-lucide="truck"></i></div>
          <h3 class="card__title">物流連携</h3>
          <p class="card__text">外部物流事業者との連携管理、出荷指示、在庫データの同期など、物流オペレーションを設計・管理します。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">05</span>
          <div class="card__icon"><i data-lucide="line-chart"></i></div>
          <h3 class="card__title">運用改善</h3>
          <p class="card__text">売上データの分析、業務フローの見直し、ツール導入支援など、継続的な運用改善を提案します。</p>
        </div>
        <div class="card card-tilt">
          <span class="card__number">06</span>
          <div class="card__icon"><i data-lucide="puzzle"></i></div>
          <h3 class="card__title">部分委託</h3>
          <p class="card__text">全業務でなく特定領域のみの委託にも対応。必要な部分だけを柔軟にサポートします。</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== 対応プラットフォーム ==================== -->
  <section class="section section--alt section--platforms" id="platforms">
    <div class="floating-shape floating-shape--1"></div>
    <div class="floating-shape floating-shape--2"></div>
    <div class="container" style="position:relative; z-index:2;">
      <div class="text-center">
        <span class="section__label fade-in">Platforms</span>
        <h2 class="section__title fade-in">対応プラットフォーム</h2>
        <p class="section__subtitle section__subtitle--center fade-in">主要なECプラットフォームに幅広く対応しています。</p>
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

  <!-- ==================== なぜブロンドか ==================== -->
  <section class="section" id="why">
    <div class="container">
      <div class="section__header" style="display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:center; margin-bottom:64px;">
        <div class="fade-in-left" style="text-align:center;">
          <img src="<?php echo esc_url($uri . '/assets/about-illustration.jpg'); ?>" alt="なぜブロンドか" style="max-width:100%; border-radius:var(--radius-lg); border:1px solid var(--color-border); box-shadow: var(--shadow-card);">
        </div>
        <div class="fade-in-right">
          <span class="section__label">Why Blonde</span>
          <h2 class="section__title">なぜブロンドか</h2>
          <p style="color:var(--color-text-secondary); font-size:1.0625rem; line-height:1.9;">事業者が本業に集中できる環境を、EC運営の専門知識で実現します。過度な演出より確実な実行を、そして信頼に応える堅実な体制を。</p>
        </div>
      </div>

      <div class="card-grid stagger-children">
        <div class="card card-tilt">
          <div class="card__icon"><i data-lucide="target"></i></div>
          <h3 class="card__title">EC運営に特化</h3>
          <p class="card__text">EC運営代行を専業とし、複数プラットフォームの運用ノウハウを蓄積。各モールの仕様変更にも迅速に対応します。</p>
        </div>
        <div class="card card-tilt">
          <div class="card__icon"><i data-lucide="sliders-horizontal"></i></div>
          <h3 class="card__title">柔軟な対応範囲</h3>
          <p class="card__text">フル委託から部分委託まで、事業者のニーズに合わせた柔軟なプランを設計。無駄のない支援体制を構築します。</p>
        </div>
        <div class="card card-tilt">
          <div class="card__icon"><i data-lucide="shield-check"></i></div>
          <h3 class="card__title">堅実な運用体制</h3>
          <p class="card__text">過度な演出より確実な実行を重視。事業者の信頼を第一に、透明性のある業務遂行を徹底します。</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== 取引の流れ（簡易版） ==================== -->
  <section class="section section--alt" id="flow-overview">
    <div class="floating-shape floating-shape--3"></div>
    <div class="container" style="position:relative; z-index:2;">
      <div class="section__header" style="display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:center; margin-bottom:64px;">
        <div class="fade-in-left">
          <span class="section__label">Flow</span>
          <h2 class="section__title">取引の流れ</h2>
          <p style="color:var(--color-text-secondary); font-size:1.0625rem; line-height:1.9;">お問い合わせから運用開始まで、スムーズにご案内いたします。まずはお気軽にご相談ください。</p>
        </div>
        <div class="fade-in-right" style="text-align:center;">
          <img src="<?php echo esc_url($uri . '/assets/flow-illustration.jpg'); ?>" alt="取引の流れ" style="max-width:100%; border-radius:var(--radius-lg); border:1px solid var(--color-border); box-shadow: var(--shadow-card);">
        </div>
      </div>

      <div class="steps">
        <div class="step fade-in">
          <div class="step__marker">1</div>
          <div class="step__content"><div class="step__card">
            <h3 class="step__title">お問い合わせ・ご相談</h3>
            <p class="step__text">フォームまたはメールにてお気軽にお問い合わせください。現状の課題やご要望をお伺いします。</p>
          </div></div>
        </div>
        <div class="step fade-in">
          <div class="step__marker">2</div>
          <div class="step__content"><div class="step__card">
            <h3 class="step__title">ヒアリング・要件整理</h3>
            <p class="step__text">対象プラットフォーム、業務範囲、現在の運用体制などを詳しくヒアリングし、要件を整理します。</p>
          </div></div>
        </div>
        <div class="step fade-in">
          <div class="step__marker">3</div>
          <div class="step__content"><div class="step__card">
            <h3 class="step__title">ご提案・お見積り</h3>
            <p class="step__text">ヒアリング内容をもとに、最適な運用プランとお見積りをご提案いたします。</p>
          </div></div>
        </div>
        <div class="step fade-in">
          <div class="step__marker">4</div>
          <div class="step__content"><div class="step__card">
            <h3 class="step__title">ご契約・準備</h3>
            <p class="step__text">契約締結後、アカウント共有・システム連携・初期設定など、運用開始に向けた準備を進めます。</p>
          </div></div>
        </div>
        <div class="step fade-in">
          <div class="step__marker">5</div>
          <div class="step__content"><div class="step__card">
            <h3 class="step__title">運用開始</h3>
            <p class="step__text">準備完了後、運用を開始。定期的なレポートやミーティングで状況を共有しながら改善を続けます。</p>
          </div></div>
        </div>
      </div>
      <div class="text-center fade-in" style="margin-top: 56px;">
        <a href="<?php echo esc_url(home_url('/flow/')); ?>" class="btn btn--outline">詳しく見る</a>
      </div>
    </div>
  </section>

  <!-- ==================== CTA ==================== -->
  <section class="section" id="cta">
    <div class="container">
      <div class="cta-section fade-in-scale">
        <h2 class="cta-section__title">EC運営にお困りではありませんか？</h2>
        <p class="cta-section__text">商品登録や受注処理に追われて、本来やるべき業務に手が回らない。<br>そんなお悩みがあれば、まずはお気軽にご相談ください。</p>
        <div class="magnetic-wrap">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary btn--lg">お問い合わせはこちら</a>
        </div>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
