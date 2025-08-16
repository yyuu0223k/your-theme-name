<?php
/*
Template Name: Service Page
*/
get_header(); ?>

<main class="service-page">

  <!-- トップ画像 -->
  <div class="hero">
    <img src="<?php echo get_template_directory_uri(); ?>/images/service.jpg" alt="ヒーロー画像">
    <h1 class="page-title">Service</h1>
</div>


  <!-- 見出し（クリックでジャンプ） -->
  <section class="headline-area">
    <div class="headline-wrapper">
      <a href="#service-section" class="headline-link">サービス内容</a>
      <span class="headline-center-line"></span>
      <a href="#flow-section" class="headline-link">新設•移転までの流れ</a>
    </div>
  </section>

  <!-- サービス内容 -->
  <section id="service-section" class="content-wrapper">
    <div class="section-title">
      <h2>サービス内容</h2>
    </div>

    <div class="service-list">
        <div class="section-title-small">
        <div class="orange-bar-small"></div>
        <h3>什器解体組立工事🔧</h3>
        </div>

        <div class="service-detail-content">
        <div class="text-content">
            <p>
            レイアウト変更や移転の際、オフィスに必要不可欠な収納庫やラック等は解体・組立を要するものがほとんどです。<br>
            また昨今多発している地震等の自然災害の際には収納庫が転倒し、避難通路の遮断、最悪の場合には人災にも発展しかねません。<br>
            安全で確実な什器施工を行います。
            </p>
            <ul>
            <li>オフィス什器の解体・組立作業</li>
            <li>オフィス什器の転倒防止対策</li>
            </ul>
        </div>
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="什器施工のイメージ">
        </div>
        </div>
    </div>
    <div class="service-list">
        <div class="section-title-small">
        <div class="orange-bar-small"></div>
        <h3>内装仕上げ工事🏗️</h3>
        </div>

        <div class="service-detail-content">
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/naisou.jpg" alt="什器施工のイメージ">
        </div>
        <div class="text-content">
            <p>
            床、壁、天井などの装飾を変更することによりオフィスのイメージは一変します。社名サインはもとより、エントランス、リフレッシュエリア、執務室など各エリアの内装仕上げを行います。
            </p>
            <ul>
            <li>デザイン造作家具工事</li>
            <li>床工事：タイルカーペット仕上げ他</li>
            <li>壁面クロス仕上げ他</li>
            <li>天井等塗装仕上げ他</li>
            <li>サイン工事</li>
            </ul>
        </div>
        </div>
    </div>
    <div class="service-list">
        <div class="section-title-small">
        <div class="orange-bar-small"></div>
        <h3>パーティション工事🏢</h3>
        </div>

        <div class="service-detail-content">
        <div class="text-content">
            <p>
            軽鉄間仕切・スチールパーティションからローパーティションまで、お客様の用途に応じてゾーニングを行い、最適な空間のご提案と実際の施工までトータルサポートをさせていただきます。
            </p>
            <ul>
            <li>軽鉄間仕切</li>
            <li>スチールパーティション</li>
            <li>アルミパーティション</li>
            <li>可動間仕切</li>
            <li>ローパーティション</li>
            </ul>
        </div>
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/pa-tesyon.jpg" alt="什器施工のイメージ">
        </div>
        </div>
    </div>
    <div class="service-list">
        <div class="section-title-small">
        <div class="orange-bar-small"></div>
        <h3>弱電設備工事🔋</h3>
        </div>

        <div class="service-detail-content">
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/haisen.jpg" alt="什器施工のイメージ">
        </div>
        <div class="text-content">
            <p>
            オフィス内でのOA機器や電話等の配線はとても重要な問題となります。新しいオフィス環境、ネットワーク環境をより快適にするためのお手伝いをさせていただきます。
            </p>
            <ul>
            <li>LANケーブル敷設</li>
            <li>電源回路の増設・変更</li>
            <li>分電盤の増設</li>
            <li>電気照明スイッチの増設・移設</li>
            <li>床下・天井内配線</li>
            </ul>
        </div>
        
        </div>
    </div>
    <div class="service-list">
        <div class="section-title-small">
        <div class="orange-bar-small"></div>
        <h3>セキュリティ設備工事🪪</h3>
        </div>

        <div class="service-detail-content">
        <div class="text-content">
            <p>
            情報の資産価値が増大し続ける昨今、機密情報の漏洩は企業の死活問題になりかねません。入退室管理からネットワーク監視システム等、お客様のご要望に応じた、セキュリティ設備のご提案をさせていただきます。
            </p>
            <ul>
            <li>入室管理・非接触カード方式他</li>
            <li>収納セキュリティ</li>
            <li>デジタル監視カメラシステム</li>
            </ul>
        </div>
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/sekyuritexi.jpg" alt="什器施工のイメージ">
        </div>
        </div>
    </div>
  </section>

  <!-- 新設•移転までの流れ -->
  <section id="flow-section" class="content-wrapper">
    <div class="section-title">
      <h2>新設•移転までの流れ</h2>
    </div>

    <div class="service-list">

        <div class="service-detail-content">
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/hearing.jpg" alt="什器施工のイメージ">
        </div>
        <div class="text-content">
            <h3>ヒアリング</h3>
            <p>
            当社スタッフが働き方やコンセプト等をヒアリングさせていただきながら基本設計を行います。ご不明な点、疑問点がありましたら、どんなことでもお気軽にご相談ください。
            </p>
        </div>
        </div>
        <div class="service-detail-content">
        <div class="text-content">
            <h3>什器選定</h3>
            <p>
            オフィス家具や内装仕様などを選定いたします。オフィス家具選定の際には、移転先で現状で使用されているものが転用可能かの判断も行います。同時に必要な各種工事も決定いたします。
            </p>
        </div>
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/sentei.jpg" alt="什器施工のイメージ">
        </div>
        </div>
        <div class="service-detail-content">
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/teiann.jpg" alt="什器施工のイメージ">
        </div>
        <div class="text-content">
            <h3>ご提案</h3>
            <p>
            基本設計を基に効率的で快適な環境を実現するオフィスプランをご提案させていただき、ご移転までのスケジュールもご提案させて頂きます
            </p>
        </div>
        </div>
        <div class="service-detail-content">
        <div class="text-content">
            <h3>各種工事・オフィスオープン</h3>
            <p>
            スピーディーかつ丁寧な各種工事・施工を経て納品完了となります。もちろん、納品後のあらゆるアフターサービスも万全です。
            </p>
        </div>
        <div class="image-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/open.jpg" alt="什器施工のイメージ">
        </div>
        </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
