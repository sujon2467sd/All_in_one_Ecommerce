<aside class="sidebar">
          <div class="sidebar-header">
            <div class="logo-container">
              <div class="logo-icon">
                <i class="fa fa-shopping-cart"></i>
              </div>
              <span class="logo-text">Dotvalley</span>
            </div>
            <button class="sidebar-toggle"><i class="fa fa-bars"></i></button>
          </div>
          <div class="sidebar-search">
            <div class="search-container">
              <i class="fa fa-search search-icon"></i>
              <input type="text" placeholder="Search menu">
            </div>
          </div>
          <nav class="sidebar-menu">
            <ul>
              <li class="menu-item active">
                <a href="dashboard.html">
                  <i class="fa fa-home"></i>
                  <span>Dashboard</span>
                </a>
              </li>
              <li class="menu-item">
                <a href="blank.html">
                  <i class="fa-solid fa-cart-shopping"></i>
                  <span>POS</span>
                </a>
              </li>
              
              <li class="menu-section">Order Management</li>
              
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa fa-gift"></i>
                  <span>Orders</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item active">
                    <a href="all_order.html">
                      <span>All</span>
                      <span class="count">195</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="#orders-pending">
                      <span>Pending</span>
                      <span class="count">59</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="#orders-confirmed">
                      <span>Confirmed</span>
                      <span class="count">21</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="#orders-packaging">
                      <span>Packaging</span>
                      <span class="count">9</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="#orders-delivery">
                      <span>Out for delivery</span>
                      <span class="count">7</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="#orders-delivered">
                      <span>Delivered</span>
                      <span class="count delivered">80</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="#orders-returned">
                      <span>Returned</span>
                      <span class="count returned">4</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="#orders-failed">
                      <span>Failed to Deliver</span>
                      <span class="count failed">6</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="#orders-canceled">
                      <span>Canceled</span>
                      <span class="count canceled">6</span>
                    </a>
                  </li>
                </ul>
              </li>
              
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa-solid fa-money-bill-transfer"></i>
                  <span>Refund Requests</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="refund_request_pending.html">
                      <span>Pending</span>
                      <span class="count returned">12</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="refund_request_approved.html">
                      <span>Approved</span>
                      <span class="count delivered">5</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="refund_request_refunded.html">
                      <span>Refunded</span>
                      <span class="count returned">4</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="refund_request_rejected.html">
                      <span>Rejected</span>
                      <span class="count returned">3</span>
                    </a>
                  </li>
                </ul>
              </li>
              
              <li class="menu-section">Product Management</li>
              
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa fa-th-large"></i>
                  <span>Category Setup</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="add_category.html">
                      <span>Categories</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="add_subcategory.html">
                      <span>Sub Categories</span>
                    </a>
                  </li>
                </ul>
              </li>
              
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa fa-tags"></i>
                  <span>Brands</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="{{ route('admin.brand.create') }}">
                      <span>Add New</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="{{ route('admin.brand.list') }}">
                      <span>List</span>
                    </a>
                  </li>
                </ul>
              </li>

              <li class="menu-item">
                <a href="attribute_setup.html">
                  <i class="fa-solid fa-sliders"></i>
                  <span>Product Attribute Setup</span>
                </a>
              </li>
              
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa fa-store"></i>
                  <span>In House Products</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="inhouse_product_list.html">
                      <span>Product List</span>
                      <span class="count delivered">8</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="inhouse_add_new_product.html">
                      <span>Add New Product</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="inhouse_bulk_import.html">
                      <span>Bulk Import</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="inhouse_request_restock_list.html">
                      <span>Request Restock List</span>
                    </a>
                  </li>
                </ul>
              </li>
              
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa fa-user-tag"></i>
                  <span>Vendor Products</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="vendor_new_product_list.html">
                      <span>New Products List</span>
                      <span class="count returned">8</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="vendor_update_product_request.html">
                      <span>Product Update Request</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="vendor_approve_product.html">
                      <span>Approved Products</span>
                      <span class="count delivered">8</span>
                    </a>
                  </li>
                </ul>
              </li>

              <li class="menu-item">
                <a href="product_gallery.html">
                  <i class="fa-solid fa-images"></i>
                  <span>Product Gallery</span>
                </a>
              </li>
              <li class="menu-section">Promotion Management</li>
              <li class="menu-item">
                <a href="banner_setup.html">
                  <i class="fa-solid fa-play"></i>
                  <span>Banner Setup</span>
                </a>
              </li>
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa-regular fa-folder-open"></i>
                  <span>Offers & Deals</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="coupon.html">
                      <span>Coupon</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="flash_deal.html">
                      <span>Flash Deals</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="deal_of_the_day.html">
                      <span>Deal of The Day</span>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa-solid fa-bell"></i>
                  <span>Notification</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="notification_send.html">
                      <span>Send Notification</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="vendor_update_product_request.html">
                      <span>Push Notification Setup</span>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="menu-item">
                <a href="announcement.html">
                  <i class="fa-solid fa-bullhorn"></i>
                  <span>Announcement</span>
                </a>
              </li>
              <li class="menu-section">User Management</li>
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa-solid fa-users"></i>
                  <span>Customers</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="customer_list.html">
                      <span>Customer List</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="customer_review.html">
                      <span>Customer Reviews</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="customer_wallet.html">
                      <span>Wallet</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="customer_wallet_bonus_setup.html">
                      <span>Wallet Bonus Setup</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="customer_loyality_point_report.html">
                      <span>Loyality Points</span>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa-solid fa-user"></i>
                  <span>Vendors</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="vendor_add_new.html">
                      <span>Add New Vendor</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="vendor_list.html">
                      <span>Vendor List</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="vendor_withdraw.html">
                      <span>Withdraws</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="vendor_withdraw_method_list.html">
                      <span>Withdrawal Methods</span>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa-solid fa-truck-fast"></i>
                  <span>Delivery Man</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="delivery_add_new_man.html">
                      <span>Add New</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="delivery_man_list.html">
                      <span>List</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="delivery_man_withdraws.html">
                      <span>Withdraws</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="delivery_man_emergency_contact.html">
                      <span>Emergency Contact</span>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="menu-item has-submenu">
                <div class="menu-link">
                  <i class="fa-solid fa-user-group"></i>
                  <span>Employees</span>
                  <i class="fa fa-chevron-down submenu-toggle"></i>
                </div>
                <ul class="submenu">
                  <li class="submenu-item">
                    <a href="employee_role_setup.html">
                      <span>Employees Role Setup</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="">
                      <span>Employees</span>
                    </a>
                  </li>
                  <li class="submenu-item">
                    <a href="">
                      <span>Add New</span>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="menu-item logout-active my-3">
                  <div class="menu-link">
                    <i class="fa fa-right-from-bracket"></i>
                    <span>Logout</span>
                  </div>
                </li>
            </ul>
          </nav>
        </aside>