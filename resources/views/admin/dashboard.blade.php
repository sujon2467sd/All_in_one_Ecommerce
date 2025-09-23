@extends('master')
@section('adminSection')
<!-- Welcome Section Start -->
          <section class="welcome-section">
            <div class="d-flex align-items-center">
              <div>
                <img src="{{ asset('') }}backend/images/admin.png" alt="Admin Img" class="admin-img">
              </div>
              <div>
                <h2>Welcome <span class="admin-name">Admin</span></h2>
                <p>Stay in control of your business performance by monitoring detailed analytics and key statistics in real time.</p>
              </div>
            </div>
          </section>
          <!-- Welcome Section End -->

          <!-- Business Analytics Section Start -->
          <section class="business-analytics">
            <div class="container g-4">
              <div class="row">
                <div class="section-header">
                  <h3><img src="{{ asset('') }}backend/images/analytics/statistics.png" alt="statistics" class="statistics-img"> Business Analytics</h3>
                  <button class="stats-dropdown">Overall statistics <i class="fa fa-chevron-down"></i></button>
                </div>
                <div class="analytics-cards">
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/order.png" alt="Order">
                    <div class="analytics-title">Total Order: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/stores.png" alt="Stores">
                    <div class="analytics-title">Total Stores: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/customer.png" alt="Customer">
                    <div class="analytics-title">Total Customers: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/products.png" alt="Products">
                    <div class="analytics-title">Total Products: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/deliverd.png" alt="Delivered">
                    <div class="analytics-title">Delivered: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/pending.png" alt="Pending">
                    <div class="analytics-title">Pending: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/packaging.png" alt="Packaging">
                    <div class="analytics-title">Packaging: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/delivery.png" alt="Out for delivery">
                    <div class="analytics-title">Out for delivery: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/confirm.png" alt="Confirmed">
                    <div class="analytics-title">Confirmed: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/faileddelivery.png" alt="Failed to delivery">
                    <div class="analytics-title">Failed to delivery: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/cancel.png" alt="Canceled">
                    <div class="analytics-title">Canceled: <span class="analytics-value">190</span></div>
                  </div>
                  <div class="analytics-card">
                    <img src="{{ asset('') }}backend/images/analytics/return.png" alt="Returned">
                    <div class="analytics-title">Returned: <span class="analytics-value">190</span></div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- Business Analytics Section End -->

          <!-- Admin Wallet Section Start -->
           <Section>
            <div class="container my-5">
              <div class="row g-4">
                <!-- Admin Wallet Column -->
                <div class="col-lg-6 ps-0">
                  <div class="card-box">
                    <div class="d-flex align-items-center mb-4">
                      <img src="{{ asset('') }}backend/images/wallet/wallet.png" class="statistics-img" alt="wallet">
                      <h3 class="mb-0 ms-2">Admin wallet</h3>
                    </div>
                    <div class="earning-box">
                      <div>
                        <h4>$39,892.00</h4>
                        <p class="mb-0">In-house earning</p>
                      </div>
                      <img src="{{ asset('') }}backend/images/wallet/growth.png" width="60" alt="growth">
                    </div>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <div class="small-box">
                          <h5>$12,755.02</h5>
                          <p class="text-muted mb-0">Commission earned</p>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="small-box">
                          <h5>$1,360.00</h5>
                          <p class="text-muted mb-0">Delivery charge earned</p>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="small-box">
                          <h5>$2,343.00</h5>
                          <p class="text-muted mb-0">Total tax collected</p>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="small-box">
                          <h5>$8,153.00</h5>
                          <p class="text-muted mb-0">Pending amount</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            
                <!-- Order Statistics Chart Column -->
                <div class="col-lg-6">
                  <div class="card-box">
                    <div class="d-flex justify-content-center">
                      <img src="{{ asset('') }}backend/images/wallet/order.png" width="60" alt="Wallet">
                    </div>
                    <div class="mb-3 order-static">
                      <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Order statistics</h5>
                        <i class="fa-solid fa-angle-down"></i>
                      </div>
                    </div>
                    <canvas id="orderChart" height="137"></canvas>
                  </div>
                </div>
              </div>
            </div>
           </Section>
          <!-- Admin Wallet Section End -->

          <!-- Earning Statistics & User Overview Section Start -->
          <section class="earning-user-section">
            <div class="container my-5">
              <div class="row g-4">
                <!-- Earning Statistics Column -->
                <div class="col-lg-8 ps-0">
                  <div class="card-box">
                    <div class="d-flex justify-content-center">
                      <img src="{{ asset('') }}backend/images/earning.png" width="60" alt="Wallet">
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-4 order-static">
                      <h5 class="mb-0 ms-2">Earning statistics</h5>
                      <i class="fa-solid fa-angle-down"></i>
                    </div>
                    <canvas id="earningChart" height="140"></canvas>
                  </div>
                </div>

                <!-- User Overview Column -->
                <div class="col-lg-4">
                  <div class="card-box">
                    <div class="d-flex align-items-center justify-content-between mb-4 order-static">
                      <h5 class="mb-0 ms-2">User overview</h5>
                      <i class="fa-solid fa-angle-down"></i>
                    </div>
                    <div class="user-chart-container">
                      <canvas id="userChart" height="407"></canvas>
                      <div class="user-total">22 Total User</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- Earning Statistics & User Overview Section End -->

          <!-- Top Customer & Popular Products Section Start -->
          <section class="top-customer-products-section">
            <div class="container my-5">
              <div class="row g-4">
                <!-- Top Customer Column -->
                <div class="col-lg-6 ps-0">
                  <div class="card-box top-customer-box">
                    <div class="d-flex align-items-center mb-4">
                      <img src="{{ asset('') }}backend/images/top-customer/customer.png" class="statistics-img" alt="customers">
                      <h3 class="mb-0 ms-2">Top Customer</h3>
                    </div>
                    <div class="top-customers-grid">
                      <div class="customer-item">
                        <div class="customer-avatar">
                          <img src="{{ asset('') }}backend/images/top-customer/man.png" alt="Henry, Arthur">
                        </div>
                        <div class="customer-name">Henry, Arthur</div>
                      </div>
                      <div class="customer-item">
                        <div class="customer-avatar">
                          <img src="{{ asset('') }}backend/images/top-customer/woman.png" alt="Black, Marvin">
                        </div>
                        <div class="customer-name">Black, Marvin</div>
                      </div>
                      <div class="customer-item">
                        <div class="customer-avatar">
                          <img src="{{ asset('') }}backend/images/top-customer/man.png" alt="Cooper, Kristin">
                        </div>
                        <div class="customer-name">Cooper, Kristin</div>
                      </div>
                      <div class="customer-item">
                        <div class="customer-avatar">
                          <img src="{{ asset('') }}backend/images/top-customer/woman.png" alt="Flores, Juanita">
                        </div>
                        <div class="customer-name">Flores, Juanita</div>
                      </div>
                      <div class="customer-item">
                        <div class="customer-avatar">
                          <img src="{{ asset('') }}backend/images/top-customer/man.png" alt="Nguyen, Shane">
                        </div>
                        <div class="customer-name">Nguyen, Shane</div>
                      </div>
                      <div class="customer-item">
                        <div class="customer-avatar">
                          <img src="{{ asset('') }}backend/images/top-customer/woman.png" alt="Henry, Arthur">
                        </div>
                        <div class="customer-name">Henry, Arthur</div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Most Popular Products Column -->
                <div class="col-lg-6">
                  <div class="card-box">
                    <div class="d-flex align-items-center mb-4">
                      <img src="{{ asset('') }}backend/images/most-popular-product/most-popular-product.png" class="statistics-img" alt="products">
                      <h3 class="mb-0 ms-2">Most Popular Products</h3>
                    </div>
                    <div class="popular-products-grid">
                      <div class="product-item">
                        <div class="product-image">
                          <img src="{{ asset('') }}backend/images/most-popular-product/product1.jpg" alt="iPhone">
                        </div>
                        <div class="product-info">
                          <div class="product-name">iPhone</div>
                          <div class="product-rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                          </div>
                        </div>
                      </div>
                      <div class="product-item">
                        <div class="product-image">
                          <img src="{{ asset('') }}backend/images/most-popular-product/product2.jpg" alt="Bracelets">
                        </div>
                        <div class="product-info">
                          <div class="product-name">Bracelets</div>
                          <div class="product-rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                          </div>
                        </div>
                      </div>
                      <div class="product-item">
                        <div class="product-image">
                          <img src="{{ asset('') }}backend/images/most-popular-product/product3.jpg" alt="Makeup set">
                        </div>
                        <div class="product-info">
                          <div class="product-name">Makeup set</div>
                          <div class="product-rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                          </div>
                        </div>
                      </div>
                      <div class="product-item">
                        <div class="product-image">
                          <img src="{{ asset('') }}backend/images/most-popular-product/product1.jpg" alt="Pet dispenser">
                        </div>
                        <div class="product-info">
                          <div class="product-name">Pet dispenser</div>
                          <div class="product-rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                          </div>
                        </div>
                      </div>
                      <div class="product-item">
                        <div class="product-image">
                          <img src="{{ asset('') }}backend/images/most-popular-product/product2.jpg" alt="Pet Brush">
                        </div>
                        <div class="product-info">
                          <div class="product-name">Pet Brush</div>
                          <div class="product-rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                          </div>
                        </div>
                      </div>
                      <div class="product-item">
                        <div class="product-image">
                          <img src="{{ asset('') }}backend/images/most-popular-product/product3.jpg" alt="Pet Clipper">
                        </div>
                        <div class="product-info">
                          <div class="product-name">Pet Clipper</div>
                          <div class="product-rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- Top Customer & Popular Products Section End -->

          <!-- Store Information Section Start -->
          <section class="store-information-section card-box">
            <div class="container my-5">
              <div class="row g-4">
                <div class="col-12 text-center mb-4">
                  <a href="#" class="store-info-link">See more store information</a>
                </div>
                <div class="col-lg-6">
                  <a href="#">
                    <div class="info-card">
                      <div class="info-card-header">
                        <img src="{{ asset('') }}backend/images/analytics/products.png" class="statistics-img" alt="products">
                        <h4>Top selling products</h4>
                        <i class="fa fa-chevron-down"></i>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="col-lg-6">
                  <a href="#">
                    <div class="info-card">
                      <div class="info-card-header">
                        <img src="{{ asset('') }}backend/images/analytics/stores.png" class="statistics-img" alt="stores">
                        <h4>Top selling store</h4>
                        <i class="fa fa-chevron-down"></i>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="col-lg-6">
                  <a href="#">
                    <div class="info-card">
                      <div class="info-card-header">
                        <img src="{{ asset('') }}backend/images/analytics/stores.png" class="statistics-img" alt="stores">
                        <h4>Most Popular Stores</h4>
                        <i class="fa fa-chevron-down"></i>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="col-lg-6">
                  <a href="#">
                    <div class="info-card">
                      <div class="info-card-header">
                        <img src="{{ asset('') }}backend/images/analytics/delivery.png" class="statistics-img" alt="delivery">
                        <h4>Top Delivery Man</h4>
                        <i class="fa fa-chevron-down"></i>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
          </section>
          <!-- Store Information Section End -->
@endsection