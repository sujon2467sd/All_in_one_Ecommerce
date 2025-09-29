@extends('master')
@section('adminSection')



<!-- Category Section Start -->
<section class="add_category">
    <div class="container">
        <!-- Header -->
        <div class="header-title d-flex align-items-center gap-2 mb-4">
            <img src="{{ asset('') }}backend/images/category/category.png" alt="category">
            <span data-translate-key="category_setup_title"> Sub Sub Category Setup</span>
        </div>

        {{-- src="{{ asset('') }}backend/images/ --}}

        <!-- Language Selector -->
        <div class="row">
            <div class="col-lg-3">
                <div class="lang-selector d-flex align-items-center gap-2 mb-4">
                    <div class="dropdown">
                        <button
                            class="btn dropdown-toggle border-end border-top-0 border-bottom-0 border-start-0 rounded-0 fs-sm"
                            type="button" id="languageDropdownButton" data-bs-toggle="dropdown" aria-expanded="false"
                            data-translate-key="select_language">
                            Select language
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="languageDropdownButton">
                            <li><a class="dropdown-item" href="#" data-lang="en" data-lang-name="English (EN)">English
                                    (EN)</a>
                            </li>
                            <li><a class="dropdown-item" href="#" data-lang="bn" data-lang-name="বাংলা (BN)">বাংলা
                                    (BN)</a></li>
                            <li><a class="dropdown-item" href="#" data-lang="hi" data-lang-name="हिन्दी (HI)">हिन्दी
                                    (HI)</a>
                            </li>
                            <li><a class="dropdown-item" href="#" data-lang="ar" data-lang-name="العربية (AR)">العربية
                                    (AR)</a>
                            </li>
                        </ul>
                    </div>
                    <button class="btn border-0 text-primary fs-sm" id="selectedLanguage">English (EN)</button>
                </div>
            </div>
        </div>

        <!-- Add Category Form Card -->
        <div class="card-custom">
            <div class="row g-4">
                <!-- Left: inputs -->
                <div class="col-lg-6">
                    <form action="{{ route('sub-sub-category.store') }}" id="fromCategory" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="categoryName" class="form-label fw-medium" id="categoryNameLabel"
                                data-translate-key="category_name_label">Sub Sub Category Name* (EN)</label>
                            <input type="text" name="name[en]" class="form-control" id="categoryName"
                                placeholder="New Category" data-translate-key="new_category_placeholder"
                                value="{{ old('name[en]') }}" placeholder="Ex: Apex">
                            @error('name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <span id="nameError"></span>
                        </div>


                        <div class="mb-4">
                            <label for="categoryName" class="form-label fw-medium" id="categoryNameLabel"
                                data-translate-key="category_name_label">Sub Sub Category Name* (BN)</label>
                            <input type="text" name="name[bn]" class="form-control" id="categoryName"
                                placeholder="New Sub Category" data-translate-key="new_category_placeholder"
                                value="{{ old('name[bn]') }}" placeholder="Ex: Apex">
                            @error('name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <span id="nameError"></span>
                        </div>


                        <div class="mb-4">
                            <label for="categoryName" class="form-label fw-medium" id="categoryNameLabels"
                                data-translate-key="category_name_labels">Select Category* </label>

                            <select class="form-select form-control" name="category_id" id="category_id">
                                <option data-translate-key="select_category_placeholder">Select Category</option>
                                @foreach($categories as $category)
                                {{-- @php
                                dd($category);
                                @endphp --}}
                                <option value="{{$category->id}}" {{ old('category_id')==$category->id ? 'selected' :
                                    ''}}>
                                    {{ $category->name['en'] }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="mb-4">
                            <label for="categoryName" class="form-label fw-medium" id="categoryNameLabels"
                                data-translate-key="category_name_labels">Select SubCategory* </label>

                            <select class="form-select form-control" name="sub_category_id" id="subcategory_id">

                                <option value="" disabled selected>Select Sub Category</option>

                            </select>
                            @error('subcategory_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>




                        <div class="mb-4">
                            <label for="priority" class="form-label fw-medium"
                                data-translate-key="set_priority_label">Priority</label>
                            <select class="form-select form-control" name="priority" id="priority">
                                <option data-translate-key="set_priority_label1">Set Priority</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                            </select>
                            @error('priority')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="priority" class="form-label fw-medium"
                                data-translate-key="set_priority_labels">Banner
                                Image</label>
                            <input type="file" name="banner" class="form-control" id="banner"
                                accept="image/jpeg,image/png,image/jpg">
                            @error('banner')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                </div>


                <!-- Right: upload -->
                <div class="col-lg-6">


                    <div class="mb-4">
                        <label for="meta_titleLabel" class="form-label fw-medium" id="meta_titlelabel"
                            data-translate-key="category_name_labels">Meta Title </label>
                        <input type="text" name="meta_title" class="form-control" id="MetaTitle"
                            placeholder="Meta title" data-translate-key="meta_title_placeholder"
                            value="{{ old('meta_title') }}" placeholder="Ex: Apex">
                        @error('meta_title')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span id="meta_title"></span>
                    </div>

                    <div class="mb-4">
                        <label for="meta_descriptionLabel" class="form-label fw-medium" id="meta_descriptionlabel"
                            data-translate-key="category_name_labels">Meta Description </label>
                        <textarea name="meta_description" placeholder="Meta Description" class="form-control" id=""
                            cols="30" rows="5">
                            {{old('meta_description')}}
                        </textarea>
                        @error('meta_description')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror

                        <span id="meta_description"></span>

                    </div>



                    <div class="upload-panel">
                        <!-- Box -->
                        <div class="upload-box" id="uploadBox" title="Click to upload or drag & drop">
                            <input type="file" name="logo_file" id="imageInput" accept="image/jpeg,image/png,image/jpg"
                                hidden>
                            <img id="previewImg" class="upload-preview" alt="preview">
                            <div class="upload-placeholder">
                                <div class="upload-icons">
                                    <img src="{{ asset('') }}backend/images/category/upload.png" alt="upload">
                                </div>
                                <div class="hint">
                                    <span data-translate-key="click_to_upload" class="text-primary"><i
                                            class="fa-regular fa-hand-pointer"></i> Click to upload</span><br><span
                                        data-translate-key="drag_and_drop" class="text-secondary"><i
                                            class="fa-arrows-alt"></i> or
                                        drag and drop</span>
                                </div>
                                @error('logo_file')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <span id="logoError"></span>

                            </div>
                        </div>

                        <!-- Aside -->
                        <div class="upload-aside">
                            <h6 data-translate-key="category_logo_label">Category Logo</h6>
                            <p data-translate-key="category_logo_upload">Upload Image</p>

                            <div class="help">
                                <p data-translate-key="upload_info">JPG, JPEG, PNG Image size : max 2 MB Ratio 1:1
                                    (500 x 500 px)
                                </p>
                            </div>

                            <div class="d-flex gap-2">
                                <button id="resetBtn" class="btn-reset px-3"
                                    data-translate-key="reset_button">Reset</button>
                                <button class="btn btn-primary px-3" type="submit"
                                    data-translate-key="submit_button">Submit</button>
                            </div>

                        </div>

                    </div>
                </div>
                </form>
            </div>
        </div>

        <!-- Category List Card -->
        <div class="card-custom">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <h2 class="list-header m-0 fs-lg fw-semibold"><span data-translate-key="category_list_title">Category
                        List</span><sup>{{$subsubcategory_count}}</sup></h2>
                <div class="d-flex gap-3 category-list">
                    <div class="input-group search-input-group">
                        <input type="text" class="form-control" placeholder="Search by category"
                            id="categorySearchInput" data-translate-key="search_by_category_placeholder">
                        <button class="btn" type="button"><i class="fas fa-search"></i></button>
                    </div>
                    <button class="btn btn-export px-4">
                        <img src="{{ asset('') }}backend/images/export.png" alt="Export Icon">
                        <span data-translate-key="export_button">Export</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>

                            <th data-translate-key="th_id">ID</th>
                            <th data-translate-key="th_category_image">Sub Sub Category Image</th>
                            <th data-translate-key="th_category_name">Sub Sub Category Name</th>
                            <th data-translate-key="th_category_name">Sub Category Name</th>
                            <th data-translate-key="th_name"> Category Name</th>
                            <th data-translate-key="th_priority">Priority</th>
                            <th data-translate-key="th_home_category_status">Home Category Status</th>
                            <th data-translate-key="th_action">Action</th>
                        </tr>
                    </thead>

                    <tbody id="categoryTableBody">
                        @if($subsubcategories->count()>0)

                        @foreach ($subsubcategories as $key=>$value)
                        @php $key +=1;@endphp
                        @if($key < 6) <tr style="display: table-row;">
                            <tr>
                                <td>{{$key}}</td>
                                <td><img src="{{ asset($value->logo) }}" alt="Gifts & Crafts" class="category-img">
                                </td>
                                <td class="category-name">{{ $value->name['en'] }}</td>
                                <td class="category-namex">{{ $value->subCategory->name['en'] ?? '' }}</td>
                                <td class="category-names">{{ $value->category->name['en'] ?? '' }}</td>
                                <td>{{$value->serial}}</td>

                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input category-status" type="checkbox" role="switch" {{
                                            $value->status == 1
                                        ? 'checked' : '' }} data="{{ $value->uid }}">
                                    </div>
                                </td>
                                <td>
                                    <a class="btn action-btn download-action-btn me-2 bg-white"
                                        href="{{route('sub-sub-category.edit',$value->uid)}}"><i
                                            class="fas fa-pen-to-square"></i></a>

                                    <a href="javascript:void(0);"
                                        onclick="event.preventDefault(); document.getElementById('delete-form-{{ $value->uid }}').submit();"
                                        class="btn action-btn btn-delete">
                                        <i class="fas fa-trash-can"></i>
                                    </a>

                                    <form id="delete-form-{{ $value->uid }}"
                                        action="{{ route('sub-sub-category.destroy', $value->uid) }}" method="POST"
                                        style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                </td>
                            </tr>
                            @endif
                            @endforeach
                            @else
                            <tr class="">
                                <td colspan="6" class="text-center">
                                    <img src="{{ asset('') }}backend/images/no-data.png" width="150" alt="No Data">
                                    <br>
                                    <span>No found</span>
                                </td>
                            </tr>
                            @endif


                            <!-- Add more rows as needed -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<!-- Category Section End -->



<!-- Section End -->
<script src="{{ asset('') }}backend/js/vendor/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>


<script>
    // Form Validation
    $("#fromCategory").validate({
    rules: {
        name: {
            required: true,
        },
        category_id: {
            required: true,
        },
        sub_category_id: {
            required: true,
        },

        
        logo_file: {
            required: true,              
            extension: "jpg|jpeg|png|gif|webp",
        }
    },
    messages: {
        name: {
            required: "Category name is required!",
        },
        
        logo_file: {
            required: "Please upload a logo!",
            extension: "Only JPG, JPEG, PNG, GIF or WEBP files are allowed!"
        }
    },
    errorElement: 'span',
    errorClass: 'text-danger',
    errorPlacement: function(error, element) {
        if (element.attr("name") === "name") {
            error.appendTo("#nameError");
        }  
        else if (element.attr("name") === "logo_file") {
            error.appendTo("#logoError");
        } else if (element.attr("meta_title") === "meta_title") {
            error.appendTo("#meta_title");
        } else if (element.attr("meta_description") === "meta_description") {
            error.appendTo("#meta_description");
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
    $('.category-status').change(function() {
        let checkbox = $(this);
        let subsubcategoryId = checkbox.attr('data');
        let status = checkbox.is(':checked') ? 1 : 0;
        console.log(status)
        // console.log(subsubcategoryId)
        $.ajax({
            url: '/sub-sub-category/status/' + subsubcategoryId,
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


                // Fetch Subcategories based on selected category
                            document.getElementById('category_id').addEventListener('change', function() {
                                var categoryId = this.value;
                                var subcategorySelect = document.getElementById('subcategory_id');

                                // Clear existing options
                                subcategorySelect.innerHTML = '<option data-translate-key="select_category_placeholder">Select Sub Category</option>';

                                if (categoryId) {
                                    fetch('/get-subcategories/' + categoryId)
                                        .then(response => response.json())
                                        .then(data => {
                                            data.forEach(function(subcategory) {
                                                var option = document.createElement('option');
                                                option.value = subcategory.id;
                                                option.textContent = subcategory.name.en; // Assuming name is an object with 'en' key
                                                subcategorySelect.appendChild(option);
                                            });
                                        })
                                        .catch(error => console.error('Error fetching subcategories:', error));
                                }
                            });
                        




    document.addEventListener('DOMContentLoaded', function () {
      // Translations: English, Bangla, Hindi, Arabic
      const translations = {
        category_setup_title: {
          en: "Sub Sub Category Setup", bn: "ক্যাটাগরি সেটআপ", hi: "श्रेणी सेटअप", ar: "إعداد الفئة"
        },
        select_language: {
          en: "Select language", bn: "ভাষা নির্বাচন করুন", hi: "भाषा चुनें", ar: "اختر اللغة"
        },
        category_name_label: {
          en: "Sub Sub Category Name*", bn: "ক্যাটাগরির নাম*", hi: "श्रेणी का नाम*", ar: "اسم الفئة*"
        },
        new_category_placeholder: {
          en: "New Sub Category", bn: "নতুন ক্যাটাগরি", hi: "नई श्रेणी", ar: "فئة جديدة"
        },
        set_priority_label: {
          en: "Priority", bn: "অগ্রাধিকার", hi: "प्राथमिकता", ar: "أولوية"
        },
        set_priority_label1: {
          en: "Set Priority", bn: "অগ্রাধিকার সেট করুন", hi: "प्राथमिकता सेट करें", ar: "تعيين الأولوية"
        },
        category_logo_label: {
          en: "Category Logo", bn: "ক্যাটাগরি লোগো", hi: "श्रेणी लोगो", ar: "شعار الفئة"
        },
        banner_image_label: {
          en: "Banner Image", bn: "ক্যাটাগরি লোগো", hi: "श्रेणी लोगो", ar: "شعار الفئة"
        },
        category_logo_upload: {
          en: "Upload Image", bn: "ছবি আপলোড করুন", hi: "तस्विर अपलोड करना", ar: "تحميل الصورة"
        },
        click_to_upload: {
          en: "Click to upload", bn: "আপলোড করতে ক্লিক করুন", hi: "अपलोड करने के लिए क्लिक करें", ar: "انقر للتحميل"
        },
        drag_and_drop: {
          en: "or drag and drop", bn: "অথবা টেনে এনে রাখুন", hi: "या खींचकर छोड़ें", ar: "أو اسحب وأفلت"
        },
        upload_info: {
          en: "JPG, JPEG, PNG Image size : max 2 MB Ratio 1:1 (500 x 500 px)",
          bn: "JPG, JPEG, PNG ছবির আকার: সর্বোচ্চ ২ MB অনুপাত ১:১ (৫০০ x ৫০০ পিক্সেল)",
          hi: "JPG, JPEG, PNG छवि आकार: अधिकतम 2 MB, अनुपात 1:1 (500 x 500 px)",
          ar: "حجم الصورة JPG وJPEG وPNG: بحد أقصى 2 ميجابايت بنسبة 1:1 (500 × 500 بكسل)"
        },
        reset_button: { en: "Reset", bn: "রিসেট", hi: "रीसेट", ar: "إعادة تعيين" },
        submit_button: { en: "Submit", bn: "জমা দিন", hi: "सबमिट", ar: "إرسال" },
        category_list_title: { en: "Category List", bn: "ক্যাটাগরি তালিকা", hi: "श्रेणी सूची", ar: "قائمة الفئات" },
        search_by_category_placeholder: {
          en: "Search by category", bn: "ক্যাটাগরি দিয়ে খুঁজুন", hi: "श्रेणी से खोजें", ar: "ابحث حسب الفئة"
        },
        export_button: { en: "Export", bn: "এক্সপোর্ট", hi: "एक्सपोर्ट", ar: "تصدير" },
        th_id: { en: "ID", bn: "আইডি", hi: "आईडी", ar: "المعرف" },
        th_category_image: { en: "Sub Sub Category Image", bn: "ক্যাটাগরির ছবি", hi: "श्रेणी की छवि", ar: "صورة الفئة" },
        th_name: { en: " Category Name", bn: "নাম", hi: "नाम", ar: "الاسم" },
        th_priority: { en: "Priority", bn: "অগ্রাধিকার", hi: "प्राथमिकता", ar: "الأولوية" },
        th_home_category_status: {
          en: "Home Category Status", bn: "হোম ক্যাটাগরি স্ট্যাটাস", hi: "होम श्रेणी स्थिति", ar: "حالة فئة الصفحة الرئيسية"
        },
        th_action: { en: "Action", bn: "অ্যাকশন", hi: "ऐक्शन", ar: "إجراء" }
      };

      function setDir(lang) {
        const isRTL = (lang === 'ar');
        document.documentElement.dir = isRTL ? 'rtl' : 'ltr';
        document.documentElement.lang = lang;
      }

      function translatePage(lang) {
        setDir(lang);
        document.querySelectorAll('[data-translate-key]').forEach(el => {
          const key = el.dataset.translateKey;
          const t = translations[key]?.[lang];
          if (t) {
            if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
              el.placeholder = t;
            } else if (key === 'category_name_label') {
              el.innerHTML = `${t} (${lang.toUpperCase()})`;
            } else {
              el.innerHTML = t;
            }
          }
        });

        const active = document.querySelector(`.dropdown-item[data-lang="${lang}"]`);
        if (active) {
          document.getElementById('selectedLanguage').textContent = active.dataset.langName;
          document.getElementById('languageDropdownButton').textContent = active.dataset.langName;
        }
      }

      // Language selection
      document.querySelectorAll('.dropdown-item[data-lang]').forEach(item => {
        item.addEventListener('click', (e) => {
          e.preventDefault();
          const lang = item.dataset.lang;
          localStorage.setItem('preferredLanguage', lang);
          translatePage(lang);
        });
      });

      // On load set language
      const saved = localStorage.getItem('preferredLanguage') || 'en';
      translatePage('en');

      // IMAGE UPLOAD / DRAG & DROP / RESET
      const box = document.getElementById('uploadBox');
      const input = document.getElementById('imageInput');
      const preview = document.getElementById('previewImg');
      const resetBtn = document.getElementById('resetBtn');

      // click to open
      box.addEventListener('click', () => input.click());

      // drag & drop events
      ['dragenter', 'dragover'].forEach(ev => {
        box.addEventListener(ev, e => {
          e.preventDefault(); e.stopPropagation();
          box.classList.add('hover');
        }, false);
      });
      ['dragleave', 'drop'].forEach(ev => {
        box.addEventListener(ev, e => {
          e.preventDefault(); e.stopPropagation();
          box.classList.remove('hover');
        }, false);
      });
      box.addEventListener('drop', e => {
        const files = e.dataTransfer?.files;
        if (files && files[0]) handleFile(files[0]);
      });

      // file input change
      input.addEventListener('change', () => {
        if (input.files && input.files[0]) handleFile(input.files[0]);
      });

      function handleFile(file) {
        // validate type
        if (!/^image\/(jpe?g|png)$/i.test(file.type)) {
          alert('Please select a JPG or PNG image.');
          return;
        }
        // validate size (<= 2MB)
        if (file.size > 2 * 1024 * 1024) {
          alert('Max file size is 2 MB.');
          return;
        }
        const reader = new FileReader();
        reader.onload = e => {
          preview.src = e.target.result;
          box.classList.add('has-image');
        };
        reader.readAsDataURL(file);
      }

      // reset
      resetBtn.addEventListener('click', () => {
        input.value = '';
        preview.src = '';
        box.classList.remove('has-image');
      });

      // SEARCH BY CATEGORY NAME
      const searchInput = document.getElementById('categorySearchInput');
      const tableBody = document.getElementById('categoryTableBody');
      const rows = tableBody.getElementsByTagName('tr');

      searchInput.addEventListener('keyup', function () {
        const q = searchInput.value.toLowerCase();
        for (let row of rows) {
          const name = row.querySelector('.category-name')?.textContent.toLowerCase() || '';
          row.style.display = name.includes(q) ? '' : 'none';
        }
      });
    });
</script>


{{-- before --}}



@endsection