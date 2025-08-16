<?php get_header(); ?>

<main class="front-page">

  <!-- トップ画像 -->
  <div class="hero">
    <img src="<?php echo get_template_directory_uri(); ?>/images/top.jpg" alt="ヒーロー画像">
    <h2 class="title">オフィスデザイン<br>快適な未来空間</h2>
    <!-- <button class="entry-button" id="entrybutton">ENTRY</button> -->
  </div>

  <!-- 横並び画像リンク -->
  <section class="three-columns">
  <a href="<?php echo home_url('/service'); ?>" data-label="Service">
      <img src="<?php echo get_template_directory_uri(); ?>/images/service.jpg" alt="Service">
    </a>
    <a href="<?php echo home_url('/works'); ?>" data-label="Works">
      <img src="<?php echo get_template_directory_uri(); ?>/images/works.jpg" alt="Works">
    </a>
    <a href="<?php echo home_url('/company'); ?>" data-label="Company">
      <img src="<?php echo get_template_directory_uri(); ?>/images/company.jpg" alt="Company">
    </a>
  </section>

   <!-- 最新ニュースセクション -->
   <?php
  $args = array(
    'posts_per_page' => 3,
    'post_status' => 'publish',
  );
  $latest_posts = new WP_Query($args);
  if ($latest_posts->have_posts()) : ?>
    <section class="news-section">
      <h2>社員ブログ</h2>
      <div class="news-list">
        <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
          <article class="news-item-blog">
            <a href="<?php the_permalink(); ?>">
              <?php if (has_post_thumbnail()) : ?>
                <div class="news-thumb">
                  <?php the_post_thumbnail('medium'); ?>
                </div>
              <?php endif; ?>
              <h3 class="news-title"><?php the_title(); ?></h3>
            </a>
          </article>
        <?php endwhile; ?>
      </div>
    </section>
  <?php
  endif;
  wp_reset_postdata();
  ?>

  <!-- Recruit中央 -->
  <section class="recruit-section">
    <a href="<?php echo home_url('/recruit'); ?>" data-label="Recruit">
      <img src="<?php echo get_template_directory_uri(); ?>/images/recruit.jpg" alt="Recruit">
    </a>
  </section>

  <!-- About Us Section -->
  <section class="about-section">
    <div class="about-container">
      <div class="about-content">
        <h2 class="about-title">About Us</h2>
        <div class="about-image">
          <img src="<?php echo get_template_directory_uri(); ?>/images/about.png" alt="About Us - Collaborative Work Environment">
        </div>
        <a href="<?php echo home_url('/about'); ?>" class="about-button">詳しく見る</a>
      </div>
    </div>
  </section>

  <!-- Gallery Section -->
  <section class="gallery-section">
    <div class="gallery-container">
      <h2 class="gallery-title">Gallery</h2>
      <div class="gallery-grid">
        <div class="gallery-item">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gallery-1.jpg" alt="Bonsai plant with figurine">
        </div>
        <div class="gallery-item">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gallery-2.jpg" alt="Potted plants on wooden shelf">
        </div>
        <div class="gallery-item">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gallery-3.jpg" alt="Round wooden table with green leaves">
        </div>
        <div class="gallery-item">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gallery-4.jpg" alt="Glass vase with green branches">
        </div>
        <div class="gallery-item">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gallery-5.jpg" alt="Vase with branches on wooden surface">
        </div>
        <div class="gallery-item">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gallery-6.jpg" alt="Vase casting shadows on white wall">
        </div>
        <div class="gallery-item">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gallery-7.jpg" alt="Clear vase with green foliage">
        </div>
        <div class="gallery-item">
          <img src="<?php echo get_template_directory_uri(); ?>/images/gallery-8.jpg" alt="Bouquet of green leaves and flowers">
        </div>
      </div>
      <a href="<?php echo home_url('/gallery'); ?>" class="gallery-link">もっと見る ></a>
    </div>
  </section>

  <!-- 職種セクション -->
  <section class="job-types-section">
    <h2 class="job-types-title">職種</h2>
    <div class="job-types-container">
      <div class="job-type-item">
        <div class="job-type-content">
          <h3 class="job-type-title">営業職</h3>
          <p class="job-type-description">
            オフィスの移転やレイアウト変更時工事に伴う什器解体組立工事や内装仕上げ工事、パーティション工事のほか、作業員への指示や現場の全体的な工程管理等、お客様へヒアリング・提案をして素敵なオフィス空間を作る仕事です。
          </p>
        </div>
        <div class="job-type-image">
          <img src="<?php echo get_template_directory_uri(); ?>/images/sales-job.jpg" alt="営業職">
        </div>
      </div>

      <div class="job-type-item reverse">
        <div class="job-type-image">
          <img src="<?php echo get_template_directory_uri(); ?>/images/field-work.jpg" alt="現場作業職">
        </div>
        <div class="job-type-content">
          <h3 class="job-type-title">現場作業職</h3>
          <p class="job-type-description">
            オフィスの移転やレイアウト変更時に伴う什器解体組立工事や内装仕上げ工事、パーティション工事のほか、作業員への指示や現場の全体的な管理など。オフィス空間をつくる仕事です。
          </p>
        </div>

      </div>

      <div class="job-type-item">
        <div class="job-type-content">
          <h3 class="job-type-title">事務職</h3>
          <p class="job-type-description">
            社内の業務がスムーズに進むよう、書類作成や電話対応、データ入力などを行います。営業や施工スタッフのサポート、備品管理やスケジュール調整など、オフィスの中で幅広く支える仕事です。
          </p>
        </div>
        <div class="job-type-image">
          <img src="<?php echo get_template_directory_uri(); ?>/images/admin-job.jpg" alt="事務職">
        </div>
      </div>
    </div>
  </section>

  <!-- 会社マップ -->
  <section class="company-map">
  <div>
  <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3246.3002754144854!2d139.5758378!3d35.5462856!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6018f62ffd633835%3A0xd8f4039ad7ea4c6d!2z5qCq5byP5Lya56S-44Ki44O844OI44Ov44O844Kv!5e0!3m2!1sja!2sjp!4v1753157481338!5m2!1sja!2sjp" 
    width="600" 
    height="450" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade">
</iframe>
  </div>
</section>

  <!-- 問い合わせ -->
  <section class="full-width-photo">
    <a href="<?php echo home_url('/contact'); ?>" class="contact-banner-link">
      <img src="<?php echo get_template_directory_uri(); ?>/images/問い合わせバナー.png" alt="問い合わせバナー" loading="lazy">
    </a>
  </section>

</main>

<?php get_footer(); ?>