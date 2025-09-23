<header class="dashboard-header">
            <div class="header-search-section">
              <div class="search-container">
                <input type="text" class="search-product" placeholder="Search product">
                <button class="search-btn">
                  <i class="fa fa-search"></i>
                </button>
              </div>
            </div>
            <div class="header-actions">
              <button class="action-btn" title="Language">
                <i class="fa fa-globe"></i>
              </button>
              <button class="action-btn" title="Country">
                <img src="{{ asset('') }}backend/images/flags/us.png" alt="EN" class="flag-icon">
              </button>
              <button class="action-btn" title="Messages">
                <i class="fa fa-comments"></i>
                <span class="notification-badge">3</span>
              </button>
              <button class="action-btn" title="Orders">
                <i class="fa fa-shopping-bag"></i>
                <span class="notification-badge">1</span>
              </button>
              <div class="user-dropdown">
                <button class="action-btn user-btn" title="User Profile">
                  <i class="fa fa-user"></i>
                </button>
                <div class="dropdown-menu">
                  <div class="dropdown-header">
                    <img src="{{ asset('') }}backend/images/admin.png" alt="Admin" class="user-avatar">
                    <div class="user-info">
                      <h6>Admin User</h6>
                      <span>admin@dotvalley.com</span>
                    </div>
                  </div>
                  <div class="dropdown-divider"></div>
                  <a href="https://facebook.com" class="dropdown-item">
                    <i class="fa fa-user-circle"></i>
                    <span>Update Profile</span>
                  </a>
                  <a href="https://youtube.com" class="dropdown-item">
                    <i class="fa fa-cog"></i>
                    <span>Settings</span>
                  </a>
                  <a href="#help" class="dropdown-item">
                    <i class="fa fa-question-circle"></i>
                    <span>Help & Support</span>
                  </a>
                  <div class="dropdown-divider"></div>
                  <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <a href="{{ route('admin.logout') }}" class="dropdown-item logout-item" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                      <i class="fa fa-sign-out-alt"></i>
                      <span>Logout</span>
                    </a>
                  </form>
                </div>
              </div>
            </div>
          </header>