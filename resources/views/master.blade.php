<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Multi-vendor E-commerce Platform">
    <title>dot valley Dashboard</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('') }}/images/favicon.png" type="image/x-icon">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('') }}backend/css/vendor/all.min.css">
    <link rel="stylesheet" href="{{ asset('') }}backend/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('') }}backend/css/vendor/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{ asset('') }}backend/css/vendor/sweetalert2.all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('') }}backend/css/style.css">
    <link rel="stylesheet" href="{{ asset('') }}backend/css/global.css">
    <link rel="stylesheet" href="{{ asset('') }}backend/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="{{ asset('') }}backend/js/vendor/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('') }}backend/js/delete.js"></script>
    <script src="{{ asset('') }}backend/js/notification.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


</head>
<body>
    <!-- Dashboard Area Start -->
    <div class="dashboard-container">
        {{-- sidebar  --}}
        @include('adminbody.sidebar')
        <!-- Main Section Start -->
        <main class="main-content">
          <!-- Dashboard Header Section Start -->
          @include('adminbody.header')
          <!-- Dashboard Header Section End -->
          @yield('adminSection')          
        </main>
        <!-- Main Section End -->
    </div>
     <!-- Dashboard Area End -->

     <script>
      // Dashboard Main Page -> Admin Wallet Order Chart Start
      document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('orderChart');
        if (!canvas) {
          console.error('orderChart canvas not found!');
          return;
        }
        if (canvas) {
          const ctx = canvas.getContext('2d');
          new Chart(ctx, {
            type: 'line',
            data: {
              labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
              datasets: [
                {
                  label: 'Inhouse',
                  data: [1, 2, 0.5, 2.3, 1.2, 2.4, 3.1, 1.3, 0.7, 2.6, 1.5, 2.9],
                  borderColor: '#3b82f6',
                  backgroundColor: 'transparent',
                  pointStyle: 'rectRounded',
                  radius: 4
                },
                {
                  label: 'Vendor',
                  data: [1.5, 1.9, 1.2, 0.8, 2.0, 2.8, 2.5, 2.2, 1.9, 2.3, 1.6, 2.1],
                  borderColor: '#10b981',
                  backgroundColor: 'transparent',
                  pointStyle: 'rectRounded',
                  radius: 4
                }
              ]
            },
            options: {
              responsive: true,
              plugins: {
                legend: {
                  labels: {
                    usePointStyle: true, 
                    pointStyle: 'rectRounded' 
                  }
                }
              },
              scales: {
                y: {
                  beginAtZero: true,
                  max: 5,
                  stepSize: 1,
                  ticks: {
                    callback: function (value) {
                      return '$' + value;
                    },
                    stepSize: 1,           
                    precision: 0
                  }
                }
              }
            }
          });
        }
    });
      // Dashboard Main Page -> Admin Wallet Order Chart End
     </script>
    <!-- JS Libraries -->
    <script src="{{ asset('') }}backend/js/app.js"></script> 
    <script src="{{ asset('') }}backend/js/vendor/all.min.js"></script>
    <script src="{{ asset('') }}backend/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('') }}backend/js/vendor/swiper-bundle.min.js"></script>
    <script src="{{ asset('') }}backend/js/vendor/chart-4.5.0.js"></script>
    <script src="{{ asset('') }}backend/js/vendor/popper.min.js"></script>
    <script src="{{ asset('') }}backend/js/vendor/sweetalert2.all.min.js"></script>
   <script>
    @if (Session::has('message'))
            var type = "{{ Session::get('alert-type', 'info') }}"
            switch (type) {
                case 'info':
                    toastr.info(" {{ Session::get('message') }} ");
                    break;

                case 'success':
                    toastr.success(" {{ Session::get('message') }} ");
                    break;

                case 'warning':
                    toastr.warning(" {{ Session::get('message') }} ");
                    break;

                case 'error':
                    toastr.error(" {{ Session::get('message') }} ");
                    break;
            }
        @endif
    </script>
</body>
</html>
