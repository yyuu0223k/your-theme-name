<?php
/*
Template Name: Works Page
*/
get_header(); ?>

<main class="works-page">

  <!-- トップ画像 -->
  <div class="hero">
  <img src="<?php echo get_template_directory_uri(); ?>/images/works.jpg" alt="ヒーロー画像">
  <h1 class="page-title">Works</h1>
</div>


  <section class="works-slider" style="margin-top: 60px;">
    <h2 style="text-align: center;">施工の様子</h2>

    <div class="carousel">
      <div class="carousel-wrapper">
        <div class="carousel-track">
          <img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="image1">
          <img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="image2">
          <img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="image3">
          <img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="image4">
          <img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="image5">
        </div>
      </div>

      <button class="carousel-btn prev" aria-label="前へ">＜</button>
      <button class="carousel-btn next" aria-label="次へ">＞</button>

      <div class="carousel-indicators">
        <button class="dot active" aria-label="スライド1"></button>
        <button class="dot" aria-label="スライド2"></button>
        <button class="dot" aria-label="スライド3"></button>
        <button class="dot" aria-label="スライド4"></button>
        <button class="dot" aria-label="スライド5"></button>
      </div>
    </div>
  </section>


  <!-- 数字で見るアートワーク -->
  <section class="numbers-section">
    <h2 class="section-heading">数字で見るアートワーク</h2>
    <div class="numbers-grid">
      <div><img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="統計1"></div>
      <div><img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="統計2"></div>
      <div><img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="統計3"></div>
      <div><img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="統計4"></div>
      <div><img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="統計5"></div>
      <div><img src="<?php echo get_template_directory_uri(); ?>/images/kouji.jpg" alt="統計6"></div>
    </div>
  </section>

</main>

<!-- Swiper JS 読み込み -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<?php get_footer(); ?>
