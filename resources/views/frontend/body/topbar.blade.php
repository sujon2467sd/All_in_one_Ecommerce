<!-- Topbar Start -->
<div class="topbar">
    <div class="container topbar-container">
        <div class="topbar-left">
            <!-- Call Icon and Number -->
            <div class="topbar-call">
                <a href="tel:+1234567890"><i class="fa fa-phone"></i> +1 234 567 890</a>
            </div>
        </div>
        <div class="topbar-right">
            <!-- Currency Dropdown -->
            <div class="dropdown topbar-dropdown">
                <button class="dropdown-toggle" id="currencyDropdown" data-toggle="dropdown">
                    USD $
                </button>
                <ul class="dropdown-menu" aria-labelledby="currencyDropdown">
                    <li><a href="#">USD</a></li>
                    <li><a href="#">BDT</a></li>
                    <li><a href="#">Indian Rupee</a></li>
                    <li><a href="#">Euro</a></li>
                    <li><a href="#">YEN</a></li>
                    <li><a href="#">Ringgit</a></li>
                    <li><a href="#">Rand</a></li>
                    <li><a href="#">Qatar</a></li>
                </ul>
            </div>
                <!-- Language Dropdown -->
            <div class="dropdown topbar-dropdown">
                <button class="dropdown-toggle" id="langDropdown" data-toggle="dropdown">
                    <img src="{{ asset('') }}frontend/images/topbar/en.png" alt="English" class="flag-icon">
                    English
                </button>
                <ul class="dropdown-menu dropdown-menu2" aria-labelledby="langDropdown">
                    <li><a href="#"><img src="{{ asset('') }}frontend/images/topbar/en.png" alt="English" class="flag-icon"> English</a></li>
                    <li><a href="#"><img src="{{ asset('') }}frontend/images/topbar/sa.png" alt="Arabic" class="flag-icon"> Arabic</a></li>
                    <li><a href="#"><img src="{{ asset('') }}frontend/images/topbar/bd.png" alt="Bangla" class="flag-icon"> Bangla</a></li>
                    <li><a href="#"><img src="{{ asset('') }}frontend/images/topbar/in.png" alt="Hindi" class="flag-icon"> Hindi</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->