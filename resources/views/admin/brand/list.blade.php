@extends('master')
@section('adminSection')
<section class="add_category all-orders">
    <div class="container">
        <!-- Header -->
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div class="header-title">
                <img src="{{ asset('') }}backend/images/brand/brand.png" alt="Brand">
                <h1><span class="text-primary">Brand</span> List<sup>{{ $brands->count() }}</sup></h1>
            </div>
        </header>
         <!-- Category List Card -->
        <div class="card-custom all-orders">
            <div class="row align-items-center mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="input-group search-input-group">
                        <input type="text" class="form-control" data-translate-key="search_by_category_placeholder" placeholder="Search by Brand Name" id="orderIdSearch">
                        <button class="btn" type="button"><i class="fa fa-search"></i></button>
                    </div>
                </div>
                <div class="col-md-6 d-flex justify-content-md-end">
                    <button class="btn btn-export me-3">
                        <img src="{{ asset('') }}backend/images/export.png" alt="Export Icon"> Export
                    </button>
                    <button class="btn btn-primary" data-translate-key="see_all_button" id="seeAllBtn">See all <i class="fa fa-chevron-down"></i></button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th data-translate-key="th_id">SL</th>
                            <th data-translate-key="th_category_image">Brand Logo</th>
                            <th data-translate-key="th_name">Name</th>
                            <th data-translate-key="th_priority">Total Product</th>
                            <th data-translate-key="th_home_category_status">Total Order</th>
                            <th data-translate-key="th_home_status">Status</th>
                            <th data-translate-key="th_action">Action</th>
                        </tr>
                    </thead>
                    <tbody id="orderTableBody">
                       <!-- Data Rows Start Here -->
                       @if($brands->count()>0)
                       @foreach ($brands as $key=>$value)
                         @php $key +=1;@endphp
                         @if($key < 6)
                         <tr style="display: table-row;">
                             <td>{{$key}}</td>
                             <td><img src="{{ asset('/'.$value->logo) }}" alt="Gifts &amp; Crafts" class="category-img"></td>
                             <td class="customer-name">{{$value->name }}</td>
                             <td>0</td>
                             <td>0</td>
                             <td>
                               <div class="form-check form-switch">
                                 <input class="form-check-input brand-status" type="checkbox" role="switch" 
                                 {{ $value->status == 1 ? 'checked' : '' }} data="{{ $value->uid }}">
                                </div>
                             </td>
                               <td>
                                <a class="btn action-btn download-action-btn me-2 bg-white" href="{{route('admin.brand.edit',$value->uid)}}"><i class="fas fa-pen-to-square"></i></a>
                                   <a class="btn action-btn btn-delete"  href="{{ route('admin.brand.delete',$value->uid) }}" id="delete"><i class="fas fa-trash-can"></i></a>
                               </td>
                         </tr>
                         @else
                         <!-- These rows will be hidden by default -->
                         <tr class="hidden-row" style="display: none;">
                             <td>{{$key}}</td>
                             <td><img src="{{ asset('/'.$value->logo) }}" alt="Gifts &amp; Crafts" class="category-img"></td>
                             <td class="customer-name">total</td>
                             <td>0</td>
                             <td>0</td>
                             <td>
                                <div class="form-check form-switch">
                                  <input class="form-check-input brand-status" type="checkbox" role="switch" 
                                  {{ $value->status == 1 ? 'checked' : '' }} data="{{ $value->uid }}">
                                 </div>
                              </td>
                              <td>
                                <a class="btn action-btn download-action-btn me-2 bg-white" href="{{route('admin.brand.edit',$value->uid)}}"><i class="fas fa-pen-to-square"></i></a>
                                 <a class="btn action-btn btn-delete"  href="{{ route('admin.brand.delete',$value->uid) }}" id="delete"><i class="fas fa-trash-can"></i></a>
                             </td>
                         </tr>
                         @endif
                       @endforeach
                     @else 
                     <tr class="">
                       <td colspan="6" class="text-center">
                           <img src="{{ asset('') }}backend/images/no-data.png" width="150" alt="No Data"> 
                           <br>
                           <span>No brand found</span>
                       </td>
                    </tr>
                     @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
   </section>
   <script>
    $(document).ready(function() {
    $('.brand-status').change(function() {
        let checkbox = $(this);
        let brandId = checkbox.attr('data');
        let status = checkbox.is(':checked') ? 1 : 2;
        console.log(brandId)
        $.ajax({
            url: '/brand/status/' + brandId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                status: status
            },
            success: function(response) {
                if(response.success) {
                    toastr.success(response.message);
                } else {
                  checkbox.prop('checked', !checkbox.is(':checked'));
                    toastr.error('Failed to update status!');
                }
            },
            error: function() {
              checkbox.prop('checked', !checkbox.is(':checked'));
                toastr.error('Something went wrong!');
            }
        });
    });
});
    document.addEventListener('DOMContentLoaded', function () {

        // ---------------------------Search functionality Start---------------------------
        // See all button + hidden row search + page cache
        const STORAGE_KEY = 'seeAllExpandedState';
        const SEE_ALL_TEXT = 'See all <i class="fa fa-chevron-down"></i>';
        const SEE_LESS_TEXT = 'Show less <i class="fa fa-chevron-up"></i>';

        // Only these columns will be searched
        const SEARCH_SELECTORS = [
          '.order-id',           // order ID cell
          '.customer-name', 
          // '.order-code',
          // 'td:nth-child(2)',   // example: second column
        ];
        const FALLBACK_TO_ALL_TDS = false; // set true to fall back to all cells if none of the selectors exist

        const seeAllBtn = document.getElementById('seeAllBtn');
        const ordersearchInput = document.getElementById('orderIdSearch');
        const tableBody = document.getElementById('orderTableBody');
        const searchBtn = document.querySelector('.search-input-group .btn');

        const isExpanded = () => sessionStorage.getItem(STORAGE_KEY) === 'true';
        const setExpanded = (val) => val
          ? sessionStorage.setItem(STORAGE_KEY, 'true')
          : sessionStorage.removeItem(STORAGE_KEY);

        function updateSeeAllButton() {
          if (!seeAllBtn) return;
          seeAllBtn.innerHTML = isExpanded() ? SEE_LESS_TEXT : SEE_ALL_TEXT;
        }

        function getRowText(row) {
          // Collect text only from specified selectors
          let nodes = [];
          SEARCH_SELECTORS.forEach(sel => {
            nodes = nodes.concat(Array.from(row.querySelectorAll(sel)));
          });

          if (nodes.length === 0 && FALLBACK_TO_ALL_TDS) {
            nodes = Array.from(row.querySelectorAll('td'));
          }

          return nodes
            .map(n => (n.textContent || n.innerText || '').trim().toLowerCase())
            .join(' ');
        }

        function applyRowVisibility() {
          if (!tableBody) return;
          const query = (ordersearchInput?.value || '').toLowerCase().trim();
          const expanded = isExpanded();
          const rows = tableBody.querySelectorAll('tr');

          rows.forEach(row => {
            const isHiddenRow = row.classList.contains('hidden-row');
            const matches = query ? getRowText(row).includes(query) : true;

            let show;
            if (query) {
              // During search, show only matches (even if it was a hidden-row)
              show = matches;
            } else {
              // No search → respect See All state
              show = !isHiddenRow || expanded;
            }

            row.style.display = show ? 'table-row' : 'none'; // force-visible when needed
          });
        }

        // See All button
        if (seeAllBtn) {
          updateSeeAllButton();
          seeAllBtn.addEventListener('click', (e) => {
            e.preventDefault();
            setExpanded(!isExpanded());
            updateSeeAllButton();
            applyRowVisibility();
          });
        }

        // Search handlers
        if (ordersearchInput) {
          ordersearchInput.addEventListener('input', applyRowVisibility);
          // Optional: ESC clears input
          ordersearchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
              ordersearchInput.value = '';
              applyRowVisibility();
            }
          });
        }
        if (searchBtn) {
          searchBtn.addEventListener('click', (e) => {
            e.preventDefault();
            applyRowVisibility();
          });
        }

        // Initial render
        applyRowVisibility();
        // ---------------------------Search functionality ENd---------------------------
});
</script>


@endsection