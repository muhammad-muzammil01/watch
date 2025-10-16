<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MUZAMMIL TIME PIECES - Watch Store</title>
  <?php
  $current_page = basename($_SERVER['PHP_SELF']);
  if ($current_page == 'contact.php') {
    echo '<link rel="stylesheet" href="contact.css" />';
  } else {
    echo '<link rel="stylesheet" href="home.css" />';
  }
  ?>
  <link rel="icon" href="main logo-modified.png" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-papb+X+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q6+6Q=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />
</head>
<body>
  <header>
    <div class="top-bar">
      <div class="logo">
        <img src="main logo-modified.png" alt="MUZAMMIL TIME PIECES" />
        <span>MUZAMMIL TIME PIECES</span>
      </div>
      <div class="search-bar">
        <input type="text" placeholder="Search products..." />
        <button>Search</button>
      </div>
      <div class="contact-info">
        <a href="https://wa.me/03302686638" target="_blank" class="whatsapp">
          <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" style="height: 20px; margin-right: 5px;" />
          03302686638
        </a>
        
         <div class="icon-container">
        <a href="contact.php" class="icon user-icon" title="User">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user" viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M4 21v-2a4 4 0 0 1 3-3.87"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
        </a>
        <a href="favorites.html" class="icon heart-icon" title="Favorites">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart" viewBox="0 0 24 24">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"></path>
            </svg>
            <span class="badge">0</span>
        </a>
        <a href="cart.html" class="icon basket-icon" title="Cart">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart" viewBox="0 0 24 24">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <span class="badge">0</span>
        </a>
    </div>
      </div>
    </div>
    <nav>
      <div class="nav-left">
        <a href="home.php" class="menu-toggle"><i class="fa fa-bars"></i>HOME</a>
      </div>
      <ul class="nav-menu">
        <li><a href="#">EXCLUSIVE ONLINE BUMPER DEALS</a></li>

        <div class="dropdown">
        <button class="dropbtn">WATCHES<i class="fas fa-caret-down"></i></button>
        <div class="dropdown-content">
          <a href="watches.html">AUTOAMTIC WATCHES</a>
          <a href="quatzwatch.html">QUARTZ WATCHES</a>
          <a href="sportswatch.html">SMART & SPORTS WATCHES</a>
        </div>
      </div>
            <!-- Dropdown 2 -->
      <div class="dropdown">
        <button class="dropbtn">MORE <i class="fas fa-caret-down"></i></button>
        <div class="dropdown-content">
          <a href="straps.html">STRAPS</a>
          <a href="cleaningproduct.html">CLEANING PRODEUCT</a>
          <!-- <a href="#"></a> -->
        </div>
      </div>
      </ul>
      <div class="social-icons">
        <a href="#" aria-label="Facebook"><img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook" /></a>
        <a href="#" aria-label="Instagram"><img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Instagram" /></a>
        <a href="#" aria-label="YouTube"><img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube" /></a>
        <a href="#" aria-label="TikTok"><img src="https://cdn-icons-png.flaticon.com/512/3046/3046123.png" alt="TikTok" /></a>
        <a href="#" aria-label="LinkedIn"><img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" alt="LinkedIn" /></a>
      </div>
    </nav>
  </header>
