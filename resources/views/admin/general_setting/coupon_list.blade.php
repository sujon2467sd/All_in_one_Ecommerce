@extends('master')
@section('adminSection')

<!-- All Orders Section Start -->
<section class="all-orders add_category">
    <div class="container">
        <!-- Header -->
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div class="header-title">
                <img src="{{ asset('') }}backend/images/attribute.png" alt="Attribute">
                <h1 data-translate-key="attr_setup">Attribute Setup</h1>
            </div>
        </header>
        <!-- Language Selector -->
        <div class="row">
            <div class="col-lg-4">
                <div class="lang-selector d-flex align-items-center gap-4 mb-4">
                    <div class="dropdown">
                        <button
                            class="btn dropdown-toggle border-end border-top-0 border-bottom-0 border-start-0 rounded-0 fs-sm"
                            type="button" id="languageDropdownButton" data-bs-toggle="dropdown" aria-expanded="false"
                            data-translate-key="select_language">
                            Select language
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="languageDropdownButton">
                            <li><a class="dropdown-item" href="#" data-lang="en" data-lang-name="English (EN)">English
                                    (EN)</a></li>
                            <li><a class="dropdown-item" href="#" data-lang="bn" data-lang-name="বাংলা (BN)">বাংলা
                                    (BN)</a></li>
                            <li><a class="dropdown-item" href="#" data-lang="hi" data-lang-name="हिन्दी (HI)">हिन्दी
                                    (HI)</a></li>
                            <li><a class="dropdown-item" href="#" data-lang="ar" data-lang-name="العربية (AR)">العربية
                                    (AR)</a></li>
                        </ul>
                    </div>
                    <button class="btn border-0 text-primary fs-sm text-center" id="selectedLanguage">English
                        (EN)</button>
                </div>
            </div>
        </div>
        <!-- Filter Section -->

    </div>
    <!-- Search and Export Section -->
    <div class="card-custom">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="input-group search-input-group">
                    <input type="text" class="form-control" data-translate-key="attr_search"
                        placeholder="Search by Attribute Name" id="orderIdSearch">
                    <button class="btn" type="button"><i class="fa fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end">
                <button class="btn btn-filters bg-primary-light text-primary" data-translate-key="attr_add"
                    id="toggleFilterBtn">
                    <i class="fa-solid fa-plus"></i> Add New Language
                </button>
            </div>
        </div>
    </div>
    <!-- Order List Section -->

    <div class="card-custom">
        <div class="list-header d-flex justify-content-between align-items-center mb-3">
            <h2 data-translate-key="attr_list">Currency list<sup>{{$coupon_count}}</sup></h2>
            <button class="btn btn-primary" id="seeAllBtn">See All <i class="fa fa-chevron-down"></i></button>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th data-translate-key="attr_sl">SL</th>
                        <th data-translate-key="attr_nameth">Name</th>
                        <th data-translate-key="language_code">Code</th>
                        <th data-translate-key="language_code">Minimum_purchase</th>
                        <th data-translate-key="language_code">Limit</th>
                        <th data-translate-key="language_code">Discount_amount</th>
                        <th data-translate-key="language_code">start_date</th>
                        <th data-translate-key="language_code">end_date</th>
                        <th data-translate-key="language_code">status</th>

                        <th data-translate-key="attr_action">Action</th>
                    </tr>
                </thead>
                <tbody id="orderTableBody">
                    <!-- Data Rows Start Here -->
                    @if($coupons->count()>0)
                    @foreach ($coupons as $key=>$value)
                    @php $key +=1;@endphp
                    @if($key < 6) <tr>
                        <td>1</td>
                        <td class="customer-name">{{$value->name}}</td>
                        <td class="customer-name">{{$value->code}}</td>
                        <td class="customer-name">{{$value->minimum_purchase}}</td>
                        <td class="customer-name">{{$value->limit}}</td>
                        <td class="customer-name">{{$value->discount_amount}}</td>
                        <td class="customer-name">{{$value->start_date}}</td>
                        <td class="customer-name">{{$value->end_date}}</td>

                        <td>
                            <div class="form-check form-switch">
                                <input class="form-check-input coupon-status" type="checkbox" role="switch" {{
                                    $value->status == 1 ? 'checked' : '' }} data="{{ $value->uid }}">
                            </div>
                        </td>

                        <td class="d-flex">

                            <a href="{{route('coupon.edit',$value->uid)}}"
                                class="action-btn me-1 download-action-btn bg-white"><i class="fa fa-pencil"></i>
                            </a>

                            {{-- <a class="btn action-btn btn-delete"
                                href="{{ route('attribute.destroy',$value->uid) }}" id="delete">
                                <i class="fas fa-trash-can"></i>
                            </a> --}}

                            <a href="javascript:void(0);"
                                onclick="event.preventDefault(); document.getElementById('delete-form-{{ $value->uid }}').submit();"
                                class="btn action-btn btn-delete">
                                <i class="fas fa-trash-can"></i>
                            </a>

                            <form id="delete-form-{{ $value->uid }}" action="{{ route('coupon.destroy', $value->uid) }}"
                                method="POST" style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>

                        </td>
                        </tr>
                        @else
                        <tr class="hidden-row">
                            <td>1</td>
                            <td class="customer-name">Variation</td>
                            <td class="d-flex">
                                <a href="#" class="action-btn me-1 download-action-btn bg-white"><i
                                        class="fa fa-pencil"></i></a>
                                <a href="#" class="action-btn btn-delete bg-white"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                        @endif

                        @endforeach
                        @else
                        <tr class="">
                            <td colspan="6" class="text-center">
                                <img src="{{ asset('') }}backend/images/no-data.png" width="150" alt="No Data">
                                <br>
                                <span>No data found</span>
                            </td>
                        </tr>
                        @endif


                        <!-- These rows will be hidden by default -->


                </tbody>
            </table>
        </div>
    </div>


    </div>
</section>
<!-- All Orders Section End -->


<!-- Section End -->
<script src="{{ asset('') }}backend/js/vendor/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>

<script>
    // Form Validation
    $("#attributeForm").validate({
    rules: {
        name: {
            required: true,
        },
        
    
    },
    messages: {
        name: {
            required: " name is required!",
        },
      
       
    },
    errorElement: 'span',
    errorClass: 'text-danger',
    errorPlacement: function(error, element) {
        if (element.attr("name") === "name") {
            error.appendTo("#nameError");
        }  
        else if (element.attr("name") === "attribute_id") {
            error.appendTo("#attributeError");
        }
        
        
        else {
            error.insertAfter(element);
        }
    },
    submitHandler: function(form) {
        form.submit();
    }
    
});

    

// Update Status 
$(document).ready(function() {
    $('.coupon-status').change(function() {
        let checkbox = $(this);
        let $currency = checkbox.attr('data');
        let status = checkbox.is(':checked') ? 1 : 2;
        // console.log($currency)
        
        $.ajax({
            url: '/coupon/status/' + $currency,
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
          // Translations: English, Bangla, Hindi, Arabic
          const translations = {
            reset_button:{ en:"Reset", bn:"রিসেট", hi:"रीसेट", ar:"إعادة تعيين" },
            submit_button:{ en:"Submit", bn:"জমা দিন", hi:"सबमिट", ar:"إرسال" },
            attr_setup:{ en:"Coupun Setup", bn:"অ্যাট্রিবিউট সেটআপ", hi:"एट्रिब्यूट सेटअप", ar:"إعداد السمة" },
            attr_sl:{ en:"SL", bn:"ক্রমিক", hi:"क्रम", ar:"إس إل" },
            attr_list:{ en:"Coupun list", bn:"অ্যাট্রিবিউট তালিকা", hi:"एट्रिब्यूट सूची", ar:"قائمة السمات" },
            attr_add:{ en:"+ Add New Coupun", bn:"+ নতুন অ্যাট্রিবিউট যোগ করুন", hi:"+ नया एट्रिब्यूट जोड़ें", ar:"+ إضافة سمة جديدة" },
            attr_search:{ en:"Search by coupun Name", bn:"অ্যাট্রিবিউট নাম দ্বারা অনুসন্ধান করুন", hi:"एट्रिब्यूट नाम द्वारा खोजें", ar:"البحث حسب اسم السمة" },
            attr_placename:{ en:"Enter coupun Name", bn:"অ্যাট্রিবিউট নাম লিখুন", hi:"एट्रिब्यूट नाम दर्ज करें", ar:"أدخل اسم السمة" },
            attr_name:{ en:" Name (EN)", bn:"অ্যাট্রিবিউটের নাম* (EN)", hi:"विशेषता नाम* (EN)", ar:"اسم السمة* (EN)" },
            attr_nameth:{ en:" Name", bn:"অ্যাট্রিবিউট নাম", hi:"एट्रिब्यूट नाम", ar:"اسم السمة" },
            attr_action:{ en:"Action", bn:"অ্যাকশন", hi:"ऐक्शन", ar:"إجراء" }
          };
    
          function setDir(lang){
            const isRTL = (lang === 'ar');
            document.documentElement.dir = isRTL ? 'rtl' : 'ltr';
            document.documentElement.lang = lang;
          }
    
          function translatePage(lang){
            setDir(lang);
            document.querySelectorAll('[data-translate-key]').forEach(el=>{
              const key = el.dataset.translateKey;
              const t = translations[key]?.[lang];
              if (t){
                if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA'){
                  el.placeholder = t;
                } else if (key === 'category_name_label'){
                  el.innerHTML = `${t} (${lang.toUpperCase()})`;
                } else {
                  el.innerHTML = t;
                }
              }
            });
    
            const active = document.querySelector(`.dropdown-item[data-lang="${lang}"]`);
            if (active){
              document.getElementById('selectedLanguage').textContent = active.dataset.langName;
              document.getElementById('languageDropdownButton').textContent = active.dataset.langName;
            }
          }
    
          // Language selection
          document.querySelectorAll('.dropdown-item[data-lang]').forEach(item=>{
            item.addEventListener('click', (e)=>{
              e.preventDefault();
              const lang = item.dataset.lang;
              localStorage.setItem('preferredLanguage', lang);
              translatePage(lang);
            });
          });
    
          // On load set language
          const saved = localStorage.getItem('preferredLanguage') || 'en';
          translatePage('en');
        });
</script>

@endsection