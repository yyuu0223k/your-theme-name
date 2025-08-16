<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
  <script src="<?php echo get_template_directory_uri(); ?>/js/header.js" defer></script>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
  <div class="header-container">
    <!-- Logo Section -->
    <div class="logo-section">
      <a href="<?php echo home_url(); ?>" class="logo-link">
        <div class="logo-text">
          <img src="<?php echo get_template_directory_uri(); ?>/images/Picture.png" alt="ロゴ">
        </div>
      </a>
    </div>

    <!-- Navigation Section -->
    <nav class="site-nav">
      <ul class="nav-list">
        <li><a href="<?php echo home_url('/service'); ?>">Service</a></li>
        <li><a href="<?php echo home_url('/works'); ?>">Works</a></li>
        <li><a href="<?php echo home_url('/company'); ?>">Company</a></li>
        <li><a href="<?php echo home_url('/recruit'); ?>">Recruit</a></li>
      </ul>
    </nav>

    <!-- Social Media Section -->
    <div class="social-section">
      <a href="https://www.instagram.com/artwork_k_company/?hl=ja" target="_blank" rel="noopener noreferrer" class="instagram-link">
        <svg class="instagram-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke="currentColor" stroke-width="2" fill="none"/>
          <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" fill="none"/>
          <circle cx="16.5" cy="7.5" r="1" fill="currentColor"/>
        </svg>
      </a>
    </div>

    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu-toggle" id="mobileMenuToggle">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
      <div class="mobile-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/images/Picture.png" alt="ロゴ">
      </div>
      <button class="mobile-menu-close" id="mobileMenuClose">×</button>
    </div>
    <nav class="mobile-nav">
      <ul class="mobile-nav-list">
        <li><a href="<?php echo home_url('/service'); ?>">Service</a></li>
        <li><a href="<?php echo home_url('/works'); ?>">Works</a></li>
        <li><a href="<?php echo home_url('/company'); ?>">Company</a></li>
        <li><a href="<?php echo home_url('/recruit'); ?>">Recruit</a></li>
      </ul>
    </nav>
    <div class="mobile-social">
      <a href="https://www.instagram.com/artwork_k_company/?hl=ja" target="_blank" rel="noopener noreferrer">
        <svg class="instagram-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke="currentColor" stroke-width="2" fill="none"/>
          <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" fill="none"/>
          <circle cx="16.5" cy="7.5" r="1" fill="currentColor"/>
        </svg>
        Instagram
      </a>
    </div>
  </div>
</header>
