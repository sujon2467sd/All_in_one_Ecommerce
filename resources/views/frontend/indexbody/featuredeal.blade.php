<!-- Featured Deal Section Start -->
<section class="featured-deal-section">
    <div class="container">
      <div class="section-header mb-4">
        <div>
          <h2 class="mb-1">Featured Deal</h2>
          <p class="mb-0">Discover top deals handpicked for you!</p>
        </div>
        <a href="#" class="flash-deal-viewall">View All &rarr;</a>
      </div>
      <div class="row g-4">
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="deal-card">
            <span class="deal-badge bg-success text-white">Save $20</span>
            <div class="deal-img-wrapper product-img-wrapper">
              <img src="{{ asset('') }}frontend/images/products/1.webp" alt="Notebook Laptops" class="product-img">
              <div class="img-hover-overlay"></div>
              <button class="deal-eye eye-btn" data-modal-id="modal-1"><i class="fa fa-eye"></i></button>
            </div>
            <h5><a href="">Smart LED TV</a></h5>
            <div class="deal-desc">Crystal clear display, 4K UHD</div>
            <div class="deal-prices">
              <span class="deal-old-price">$499.00</span>
              <span class="deal-new-price">$479.00</span>
            </div>
            <a href="" class="btn btn-primary">Shop Now</a>
          </div>
        </div>
        <div id="modal-1" class="product-gallery-modal">
          <div class="product-gallery-overlay"></div>
          <div class="product-gallery-content product-details-modal-content">
            <button class="product-gallery-close" aria-label="Close">&times;</button>
            <div class="product-details-modal-row">
              <!-- Left: Gallery -->
              <div class="product-details-modal-gallery">
                <div class="product-gallery-main-img">
                  <img src="{{ asset('') }}frontend/images/products/1.webp" alt="Product Large" id="galleryLargeImg">
                </div>
                <div class="product-gallery-thumbnails">
                  <img src="{{ asset('') }}frontend/images/products/1.webp" alt="Thumb 1" class="gallery-thumb active" data-img="{{ asset('') }}frontend/images/products/1.webp">
                  <img src="{{ asset('') }}frontend/images/products/2.webp" alt="Thumb 2" class="gallery-thumb" data-img="{{ asset('') }}frontend/images/products/2.webp">
                  <img src="{{ asset('') }}frontend/images/products/3.webp" alt="Thumb 3" class="gallery-thumb" data-img="{{ asset('') }}frontend/images/products/3.webp">
                </div>
              </div>
              <!-- Right: Details -->
              <div class="product-details-modal-info">
                <h3 class="product-title mb-3">iPhone 14 Pro Max</h3>
                <div class="product-meta mb-3">
                  <span class="product-rating">
                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                    <span>(0)</span>
                  </span>
                  <span class="mx-2">|</span>
                  <span class="product-reviews">0 Reviews</span>
                  <span class="mx-2">|</span>
                  <span class="product-orders">36 Orders</span>
                  <span class="mx-2">|</span>
                  <span class="product-wishlist">0 Wish Listed</span>
                </div>
                <div class="product-price mb-3">$1,149.00</div>
                <div class="product-options mb-3">
                  <div class="mb-3 d-flex align-items-center">
                    <span class="fw-semibold">Color:</span>
                    <span class="color-swatch active ms-2"><i class="fa fa-check"></i></span>
                    <span class="color-swatch"></span>
                  </div>
                  <div class="mb-3 d-flex align-items-center">
                    <span class="fw-semibold me-2">Quantity :</span>
                    <div class="input-group quantity-group">
                      <button class="btn btn-outline-secondary btn-sm quantity-minus">-</button>
                      <input type="text" class="form-control form-control-sm text-center quantity-input" value="1">
                      <button class="btn btn-outline-secondary btn-sm quantity-plus">+</button>
                    </div>
                  </div>
                </div>
                <div class="product-total mb-3">
                  <span class="fw-semibold">Total Price :</span>
                  <span class="text-primary fw-bold">$1,206.45</span>
                  <span class="text-muted ms-2">(Tax : $57.45)</span>
                </div>
                <div class="product-actions d-flex gap-2 mb-3">
                  <button class="btn btn-warning fw-bold">Buy now</button>
                  <button class="btn btn-primary fw-bold">Add to cart</button>
                  <button class="btn btn-outline-secondary"><i class="fa fa-heart"></i> <span>0</span></button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="deal-card">
            <span class="deal-badge bg-warning text-dark">15% OFF</span>
            <div class="deal-img-wrapper product-img-wrapper">
              <img src="{{ asset('') }}frontend/images/products/2.webp" alt="Notebook Laptops" class="product-img">
              <div class="img-hover-overlay"></div>
              <button class="deal-eye eye-btn" data-modal-id="modal-2"><i class="fa fa-eye"></i></button>
            </div>
            <h5>Wireless Headphones</h5>
            <div class="deal-desc">Noise cancelling, 30h battery</div>
            <div class="deal-prices">
              <span class="deal-old-price">$120.00</span>
              <span class="deal-new-price">$102.00</span>
            </div>
            <button class="btn btn-primary">Shop Now</button>
          </div>
        </div>
        <div id="modal-2" class="product-gallery-modal">
          <div class="product-gallery-overlay"></div>
          <div class="product-gallery-content product-details-modal-content">
            <button class="product-gallery-close" aria-label="Close">&times;</button>
            <div class="product-details-modal-row">
              <!-- Left: Gallery -->
              <div class="product-details-modal-gallery">
                <div class="product-gallery-main-img">
                  <img src="{{ asset('') }}frontend/images/products/1.webp" alt="Product Large" id="galleryLargeImg">
                </div>
                <div class="product-gallery-thumbnails">
                  <img src="{{ asset('') }}frontend/images/products/1.webp" alt="Thumb 1" class="gallery-thumb active" data-img="{{ asset('') }}frontend/images/products/1.webp">
                  <img src="{{ asset('') }}frontend/images/products/2.webp" alt="Thumb 2" class="gallery-thumb" data-img="{{ asset('') }}frontend/images/products/2.webp">
                  <img src="{{ asset('') }}frontend/images/products/3.webp" alt="Thumb 3" class="gallery-thumb" data-img="{{ asset('') }}frontend/images/products/3.webp">
                </div>
              </div>
              <!-- Right: Details -->
              <div class="product-details-modal-info">
                <h3 class="product-title mb-3">iPhone 14 Pro Max</h3>
                <div class="product-meta mb-3">
                  <span class="product-rating">
                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                    <span>(0)</span>
                  </span>
                  <span class="mx-2">|</span>
                  <span class="product-reviews">0 Reviews</span>
                  <span class="mx-2">|</span>
                  <span class="product-orders">36 Orders</span>
                  <span class="mx-2">|</span>
                  <span class="product-wishlist">0 Wish Listed</span>
                </div>
                <div class="product-price mb-3">$1,149.00</div>
                <div class="product-options mb-3">
                  <div class="mb-3 d-flex align-items-center">
                    <span class="fw-semibold">Color:</span>
                    <span class="color-swatch active ms-2"><i class="fa fa-check"></i></span>
                    <span class="color-swatch"></span>
                  </div>
                  <div class="mb-3 d-flex align-items-center">
                    <span class="fw-semibold me-2">Quantity :</span>
                    <div class="input-group quantity-group">
                      <button class="btn btn-outline-secondary btn-sm quantity-minus">-</button>
                      <input type="text" class="form-control form-control-sm text-center quantity-input" value="1">
                      <button class="btn btn-outline-secondary btn-sm quantity-plus">+</button>
                    </div>
                  </div>
                </div>
                <div class="product-total mb-3">
                  <span class="fw-semibold">Total Price :</span>
                  <span class="text-primary fw-bold">$1,206.45</span>
                  <span class="text-muted ms-2">(Tax : $57.45)</span>
                </div>
                <div class="product-actions d-flex gap-2 mb-3">
                  <button class="btn btn-warning fw-bold">Buy now</button>
                  <button class="btn btn-primary fw-bold">Add to cart</button>
                  <button class="btn btn-outline-secondary"><i class="fa fa-heart"></i> <span>0</span></button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="deal-card">
            <span class="deal-badge bg-danger text-white">Save $10</span>
            <div class="deal-img-wrapper product-img-wrapper">
              <img src="{{ asset('') }}frontend/images/products/3.webp" alt="Notebook Laptops" class="product-img">
              <div class="img-hover-overlay"></div>
              <button class="deal-eye eye-btn" data-modal-id="modal-1"><i class="fa fa-eye"></i></button>
            </div>
            <h5>Fitness Tracker</h5>
            <div class="deal-desc">Heart rate, sleep monitor</div>
            <div class="deal-prices">
              <span class="deal-old-price">$59.00</span>
              <span class="deal-new-price">$49.00</span>
            </div>
            <button class="btn btn-primary">Shop Now</button>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="deal-card">
            <span class="deal-badge bg-info text-white">New Deal</span>
            <div class="deal-img-wrapper product-img-wrapper">
              <img src="{{ asset('') }}frontend/images/products/4.webp" alt="Notebook Laptops" class="product-img">
              <div class="img-hover-overlay"></div>
              <button class="deal-eye eye-btn" data-modal-id="modal-1"><i class="fa fa-eye"></i></button>
            </div>
            <h5>Air Purifier</h5>
            <div class="deal-desc">HEPA filter, quiet mode</div>
            <div class="deal-prices">
              <span class="deal-old-price">$199.00</span>
              <span class="deal-new-price">$179.00</span>
            </div>
            <button class="btn btn-primary">Shop Now</button>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Featured Deal Section End -->