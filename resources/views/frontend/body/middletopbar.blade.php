<!-- Middle Topbar Start -->
<div class="middle-topbar">
    <div class="container middle-topbar-container">
      <!-- Hamburger for mobile -->
      <button class="mobile-hamburger d-lg-none me-3" id="mobileHamburgerBtn" aria-label="Open menu">
        <span class="hamburger-bar"></span>
        <span class="hamburger-bar"></span>
        <span class="hamburger-bar"></span>
      </button>
      <div class="logo">
        <img src="{{ asset('') }}frontend/images/logo.png" alt="dot valley Logo">
      </div>
      <form class="search-bar">
        <input type="text" id="searchInput" placeholder="Search for items...">
        <button type="submit"><i class="fa fa-search"></i></button>
        <div id="searchSuggestions" class="search-suggestions"></div>
      </form>
      <div class="topbar-actions">
        <!-- <a href="#" class="action-btn menu-bar-btn" id="menuBarBtn" style="margin-right:10px;">
          <i class="fa fa-bars"></i>
          <i class="fa fa-times"></i>
        </a> -->
          <a href="#" class="action-btn">
              <i class="fa fa-heart"></i>
              <span class="badge">0</span>
          </a>
          <div class="user-dropdown-wrapper">
              <a href="#" class="action-btn user-btn">
                  <i class="fa fa-user"></i>
              </a>
              <div class="user-dropdown">
                  <a href="page_login.html"><i class="fa fa-sign-in-alt"></i> <span class="ms-2">Sign in</span></a>
                  <a href="#" class="border-top"><i class="fa fa-user"></i> <span class="ms-2">Sign up</span></a>
              </div>
          </div>
          <a href="#" class="action-btn cart-btn p-0 rounded-circle">
              <i class="fa fa-shopping-cart"></i>
              <span class="badge">0</span>
          </a>
          <a href="#" class="cart-btn">
              <span class="cart-label">My cart</span>
              <br>
              <span class="cart-total">$0.00 </span><i class="fas fa-caret-down ms-1"></i>
          </a>
      </div>
      <!-- Cart Dropdown -->
      <div class="cart-dropdown">
          <div class="cart-dropdown-header">
              <i class="fa fa-shopping-cart"></i> Shopping Cart
          </div>
          <div class="cart-dropdown-list">
              <div class="cart-item-empty d-flex align-items-center justify-content-center py-5">
                  <i class="fa fa-shopping-cart"></i>
                  <span class="ms-2">Your cart is empty</span>
              </div>
              <!--  product row, dynamically repeat this block for each product -->
              <div class="cart-item">
                  <img src="{{ asset('') }}frontend/images/products/1.webp" alt="Product" class="cart-item-img">
                  <div class="cart-item-info">
                      <div class="cart-item-title">Beauty Jelly Lipstick</div>
                      <div class="cart-item-qty-price">
                          <span class="item-qty-label">x<span class="item-qty">1</span></span>
                          <span class="item-unit-price" data-unit="32.00">$32.00</span>
                      </div>
                  </div>
                  <div class="cart-item-qty">
                      <button class="cart-item-remove" style="display: none;"><i class="fa fa-trash"></i></button>
                      <button class="qty-minus" style="display:none;">-</button>
                      <span>1</span>
                      <button class="qty-plus">+</button>
                  </div>
              </div>
              <div class="cart-item">
                  <img src="{{ asset('') }}frontend/images/products/2.webp" alt="Product" class="cart-item-img">
                  <div class="cart-item-info">
                      <div class="cart-item-title">Beauty Jelly Lipstick</div>
                      <div class="cart-item-qty-price">
                          <span class="item-qty-label">x<span class="item-qty">1</span></span>
                          <span class="item-unit-price" data-unit="32.00">$32.00</span>
                      </div>
                  </div>
                  <div class="cart-item-qty">
                      <button class="cart-item-remove" style="display: none;"><i class="fa fa-trash"></i></button>
                      <button class="qty-minus" style="display:none;">-</button>
                      <span>1</span>
                      <button class="qty-plus">+</button>
                  </div>
              </div>
              <div class="cart-item">
                  <img src="{{ asset('') }}frontend/images/products/3.webp" alt="Product" class="cart-item-img">
                  <div class="cart-item-info">
                      <div class="cart-item-title">Beauty Jelly Lipstick</div>
                      <div class="cart-item-qty-price">
                          <span class="item-qty-label">x<span class="item-qty">1</span></span>
                          <span class="item-unit-price" data-unit="32.00">$32.00</span>
                      </div>
                  </div>
                  <div class="cart-item-qty">
                      <button class="cart-item-remove" style="display: none;"><i class="fa fa-trash"></i></button>
                      <button class="qty-minus" style="display:none;">-</button>
                      <span>1</span>
                      <button class="qty-plus">+</button>
                  </div>
              </div>
              <div class="cart-item">
                  <img src="{{ asset('') }}frontend/images/products/3.webp" alt="Product" class="cart-item-img">
                  <div class="cart-item-info">
                      <div class="cart-item-title">Beauty Jelly Lipstick</div>
                      <div class="cart-item-qty-price">
                          <span class="item-qty-label">x<span class="item-qty">1</span></span>
                          <span class="item-unit-price" data-unit="32.00">$32.00</span>
                      </div>
                  </div>
                  <div class="cart-item-qty">
                      <button class="cart-item-remove" style="display: none;"><i class="fa fa-trash"></i></button>
                      <button class="qty-minus" style="display:none;">-</button>
                      <span>1</span>
                      <button class="qty-plus">+</button>
                  </div>
              </div>
          </div>
          <div class="cart-dropdown-footer">
              <div class="cart-subtotal">
                   <span>Subtotal: $32.00</span> <a href="#">Expand Cart</a>
              </div>
              <button class="cart-checkout-btn">Proceed To Checkout</button>
          </div>
      </div>
    </div>
  </div>