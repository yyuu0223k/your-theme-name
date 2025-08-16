<footer class="site-footer">
  <div class="footer-container">
    <!-- Logo Section -->
    <div class="footer-logo-section">
      <a href="<?php echo home_url(); ?>" class="footer-logo-link">
        <div class="footer-logo-text">
          <img src="<?php echo get_template_directory_uri(); ?>/images/logo 3.png" alt="ロゴ">
        </div>
      </a>
    </div>

    <!-- Company Info Section -->
    <div class="footer-company-info">
      <h3 class="company-name">株式会社アートワーク</h3>
      <p class="company-address">〒224-0033 神奈川県横浜市都筑区茅ケ崎東4-6-16</p>
    </div>

    <!-- Navigation Section -->
    <nav class="footer-nav">
      <ul class="footer-nav-list">
        <li><a href="<?php echo home_url('/About'); ?>">About</a></li>
        <li><a href="<?php echo home_url('/Gallery'); ?>">Gallery</a></li>
        <li><a href="<?php echo home_url('/Information'); ?>">Information</a></li>
      </ul>
    </nav>

    <!-- Social Media Section -->
    <div class="footer-social-section">
      <a href="https://www.instagram.com/artwork_k_company/?hl=ja" target="_blank" rel="noopener noreferrer" class="footer-instagram-link">
        <svg class="footer-instagram-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke="currentColor" stroke-width="2" fill="none"/>
          <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" fill="none"/>
          <circle cx="16.5" cy="7.5" r="1" fill="currentColor"/>
        </svg>
      </a>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const hamburger = document.getElementById("hamburger");
  const mobileMenu = document.getElementById("mobileMenu");
  const closeBtn = document.getElementById("closeBtn");

  hamburger.addEventListener("click", function () {
    mobileMenu.classList.toggle("open");
  });

  closeBtn.addEventListener("click", function () {
    mobileMenu.classList.remove("open");
  });

  // メニュー内のリンククリック時にも閉じる
  document.querySelectorAll('.mobile-menu a').forEach(link => {
    link.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
    });
  });
});
</script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const track = document.querySelector('.carousel-track');
    const slides = Array.from(track.children);
    const prevBtn = document.querySelector('.carousel-btn.prev');
    const nextBtn = document.querySelector('.carousel-btn.next');
    const dotsNav = document.querySelector('.carousel-indicators');
    const dots = Array.from(dotsNav.children);

    let slideWidth = slides[0].getBoundingClientRect().width;

    const firstClone = slides[0].cloneNode(true);
    const lastClone = slides[slides.length -1].cloneNode(true);

    track.appendChild(firstClone);
    track.insertBefore(lastClone, slides[0]);

    const allSlides = Array.from(track.children);
    let currentIndex = 1;

    function updateCarouselDimensions() {
      slideWidth = slides[0].getBoundingClientRect().width;
      track.style.width = `${slideWidth * allSlides.length}px`;
      track.style.transform = `translateX(${-slideWidth * currentIndex}px)`;
    }

    updateCarouselDimensions(); // 初期設定

    window.addEventListener('resize', updateCarouselDimensions); // 画面サイズ変更にも対応

    function moveToSlide(index) {
      track.style.transition = 'transform 0.5s ease';
      track.style.transform = `translateX(${-slideWidth * index}px)`;
      currentIndex = index;
      updateDots();
    }

    function updateDots() {
      dots.forEach(dot => dot.classList.remove('active'));
      let dotIndex = currentIndex - 1;
      if (dotIndex < 0) dotIndex = slides.length - 1;
      if (dotIndex >= slides.length) dotIndex = 0;
      dots[dotIndex].classList.add('active');
    }

    nextBtn.addEventListener('click', () => {
      if (currentIndex >= allSlides.length - 1) return;
      moveToSlide(currentIndex + 1);
    });

    prevBtn.addEventListener('click', () => {
      if (currentIndex <= 0) return;
      moveToSlide(currentIndex - 1);
    });

    track.addEventListener('transitionend', () => {
      if (allSlides[currentIndex] === firstClone) {
        track.style.transition = 'none';
        currentIndex = 1;
        track.style.transform = `translateX(${-slideWidth * currentIndex}px)`;
        updateDots();
      }
      if (allSlides[currentIndex] === lastClone) {
        track.style.transition = 'none';
        currentIndex = slides.length;
        track.style.transform = `translateX(${-slideWidth * currentIndex}px)`;
        updateDots();
      }
    });

    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        moveToSlide(index + 1);
      });
    });
  });
</script>


</body>
</html>
