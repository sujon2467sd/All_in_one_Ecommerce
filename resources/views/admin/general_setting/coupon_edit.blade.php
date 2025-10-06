@extends('master')
@section('adminSection')

<!-- All Orders Section Start -->
<section class="all-orders add_category">
    <div class="container">
        <!-- Header -->
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div class="header-title">
                <img src="{{ asset('') }}backend/images/attribute.png" alt="Attribute">
                <h1 data-translate-key="attr_setup">Currency Setup</h1>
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
        <div class="card-custom" id="orderFilterSectionx">
            <form action="{{route('coupon.update',$value->uid)}}" method="POST" id="attributeForm"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">


                    <div class="col-md-6 col-lg-6">
                        <label for="attributename" class="form-label" data-translate-key="attr_name">Unit
                            Name* (EN)</label>
                        <input type="text" value="{{$value->name}}" name="name" class="form-control" id="attributename"
                            data-translate-key="attr_placename" placeholder="Enter Attribute Name">

                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span id="nameError"></span>
                    </div>


                    <div class="col-md-6 col-lg-6">
                        <label for="attributename" class="form-label" data-translate-key="attr_code">
                            Code</label>
                        <input type="text" value="{{$value->code}}" name="code" class="form-control" id="attributename"
                            data-translate-key="attr_placenames" placeholder="Enter  code">
                        @error('code')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span id="nameError"></span>
                    </div>


                    <div class="col-md-6 col-lg-6">
                        <label for="attributename" class="form-label" data-translate-key="limit">Limit</label>
                        <input type="text" value="{{$value->limit}}" name="limit" class="form-control"
                            id="attributename" data-translate-key="attr_placenames" placeholder="Enter limit">
                        @error('limit')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span id="codeError"></span>
                    </div>


                    <div class="col-md-6 col-lg-6">
                        <label for="attributename" class="form-label" data-translate-key="attr_code">
                            Discount amount</label>
                        <input type="text" value="{{$value->discount_amount}}" name="discount_amount"
                            class="form-control" id="attributename" data-translate-key="attr_placenames"
                            placeholder="Enter discount amount">
                        @error('discount_amount')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span id="nameError"></span>
                    </div>

                    <div class="col-md-6 col-lg-6">
                        <label for="attributename" class="form-label" data-translate-key="attr_code">
                            Minimum purchase</label>
                        <input type="text" value="{{$value->minimum_purchase}}" name="minimum_purchase"
                            class="form-control" id="attributename" data-translate-key="attr_placenames"
                            placeholder="Enter minimum_purchase">
                        @error('minimum_purchase')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span id="nameError"></span>
                    </div>

                    <div class="col-md-6 col-lg-6">
                        <label for="attributename" class="form-label" data-translate-key="attr_code">
                            Start date</label>
                        <input type="date" value="{{$value->start_date}}" name="start_date" class="form-control"
                            id="attributename" data-translate-key="attr_placenames" placeholder="Enter start_date">
                        @error('start_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span id="nameError"></span>
                    </div>

                    <div class="col-md-6 col-lg-6">
                        <label for="attributename" class="form-label" data-translate-key="attr_code">
                            End date</label>
                        <input type="date" value="{{$value->end_date }}" name="end_date" class="form-control"
                            id="attributename" data-translate-key="attr_placenames" placeholder="Enter end_date">
                        @error('end_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span id="nameError"></span>
                    </div>


                </div>

                <div class="col-md-6 col-lg-6">
                    <div class="d-flex justify-content-end mt-4 gap-2">
                        <button type="reset" class="btn btn-reset" data-translate-key="reset_button">Reset</button>
                        <button type="submit" class="btn btn-primary fs-sm"
                            data-translate-key="submit_button">Submit</button>
                    </div>
                </div>
        </div>
        </form>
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
        attribute_id: {
            required: " attribute is required!",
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

    




    document.addEventListener('DOMContentLoaded', function () {
          // Translations: English, Bangla, Hindi, Arabic
          const translations = {
            reset_button:{ en:"Reset", bn:"রিসেট", hi:"रीसेट", ar:"إعادة تعيين" },
            submit_button:{ en:"Submit", bn:"জমা দিন", hi:"सबमिट", ar:"إرسال" },
            attr_setup:{ en:"Currency Edit", bn:"অ্যাট্রিবিউট সেটআপ", hi:"एट्रिब्यूट सेटअप", ar:"إعداد السمة" },
            attr_sl:{ en:"SL", bn:"ক্রমিক", hi:"क्रम", ar:"إس إل" },
            attr_list:{ en:"Currency list", bn:"অ্যাট্রিবিউট তালিকা", hi:"एट्रिब्यूट सूची", ar:"قائمة السمات" },
            attr_add:{ en:"+ Add New Attribute", bn:"+ নতুন অ্যাট্রিবিউট যোগ করুন", hi:"+ नया एट्रिब्यूट जोड़ें", ar:"+ إضافة سمة جديدة" },
            attr_search:{ en:"Search by Attribute Name", bn:"অ্যাট্রিবিউট নাম দ্বারা অনুসন্ধান করুন", hi:"एट्रिब्यूट नाम द्वारा खोजें", ar:"البحث حسب اسم السمة" },
            attr_placename:{ en:"Enter Attribute Name", bn:"অ্যাট্রিবিউট নাম লিখুন", hi:"एट्रिब्यूट नाम दर्ज करें", ar:"أدخل اسم السمة" },
            attr_name:{ en:" Name* (EN)", bn:"অ্যাট্রিবিউটের নাম* (EN)", hi:"विशेषता नाम* (EN)", ar:"اسم السمة* (EN)" },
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