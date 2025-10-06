@extends('master')
@section('adminSection')

<!-- Add New Product Section Start -->
<section class="all-orders">
    <div class="container">
        <!-- Header -->
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div class="header-title">
                <img src="{{ asset('') }}backend/images/addproduct.png" alt="Product">
                <h1>Add New Product</h1>
            </div>
        </header>

        <div class="card-custom">
            <div class="row d-flex justify-content-between">
                <div class="col-lg-4">
                    <div class="lang-selector d-flex align-items-center gap-2">
                        <div class="dropdown">
                            <button
                                class="btn dropdown-toggle border-end border-top-0 border-bottom-0 border-start-0 rounded-0 fs-sm"
                                type="button" id="languageDropdownButton" data-bs-toggle="dropdown"
                                aria-expanded="false" data-translate-key="select_language">
                                Select language
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="languageDropdownButton">
                                <li><a class="dropdown-item" href="#" data-lang="en"
                                        data-lang-name="English (EN)">English (EN)</a></li>
                                <li><a class="dropdown-item" href="#" data-lang="bn" data-lang-name="বাংলা (BN)">বাংলা
                                        (BN)</a></li>
                                <li><a class="dropdown-item" href="#" data-lang="hi" data-lang-name="हिन्दी (HI)">हिन्दी
                                        (HI)</a></li>
                                <li><a class="dropdown-item" href="#" data-lang="ar"
                                        data-lang-name="العربية (AR)">العربية (AR)</a></li>
                            </ul>
                        </div>
                        <button class="btn border-0 text-primary fs-sm" id="selectedLanguage">English (EN)</button>
                    </div>
                </div>
                <div class="col-lg-3 d-flex justify-content-end">
                    <a class="btn btn-primary fs-sm"><i class="fa fa-plus"></i> Add Info From Gallery</a>
                </div>
            </div>
        </div>


        <form action={{route('product.store')}} method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-custom">
                <div class="row">
                    <div class="col-lg-12 mb-3">
                        <label for="productName" class="form-label" data-key="productNameLabel">Product name (EN)
                            *</label>
                        <input type="text" name="name[en]" class="form-control" id="productName"
                            data-key="productNamePlaceholder" placeholder="Enter product name">
                    </div>
                    <div class="col-lg-12 mb-4">
                        <label for="productDescription" class="form-label d-block" data-key="productDescLabel">Short
                            Description
                            (EN) *</label>
                        <textarea class="form-control" name="short_description" id="summernote" rows="4"></textarea>
                    </div>
                </div>
            </div>

            <div class="add_category">
                <div class="row g-3">
                    <!-- Product thumbnail -->

                    <div class="col-12 col-lg-3 g-4">
                        <div class="card-custom">
                            <div class="upload-aside">
                                <h6>Product thumbnail *</h6>
                                <p>Ratio 1:1 (500 x 500 px)</p>
                            </div>
                            <div class="upload-panel">
                                <div class="upload-box" id="thumbZone" role="button"
                                    aria-label="Upload product thumbnail">
                                    <input type="file" name="featured_image" id="imageInput"
                                        accept="image/jpeg,image/png,image/jpg" hidden>
                                    <img id="thumbInput" class="upload-preview" alt="preview" accept="image/*">
                                    <div class="upload-placeholder">
                                        <div class="upload-icons">
                                            <img src="{{ asset('') }}backend/images/category/upload.png" alt="upload">
                                        </div>
                                        <div class="hint">
                                            <span data-translate-key="click_to_upload" class="text-primary"><i
                                                    class="fa-regular fa-hand-pointer"></i> Click to
                                                upload</span><br><span data-translate-key="drag_and_drop"
                                                class="text-secondary"><i class="fa-arrows-alt"></i> or drag and
                                                drop</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Upload additional images -->
                    <div class="col-12 col-lg-4 g-4">
                        <div class="card-custom">
                            <div class="upload-aside">
                                <h6>Upload additional image</h6>
                                <p>Ratio 1:1 (500 x 500 px)</p>
                            </div>

                            <div class="upload-panel">
                                <!-- Master dropzone -->
                                <div class="upload-box" id="additionalBox" role="button"
                                    aria-label="Upload additional images">
                                    <input type="file" id="additionalInput" name="additional_images[]"
                                        accept="image/jpeg,image/png,image/jpg" hidden multiple>
                                    <img class="upload-preview" alt="preview">
                                    <div class="upload-placeholder">
                                        <div class="upload-icons">
                                            <img src="{{ asset('') }}backend/images/category/upload.png" alt="upload">
                                        </div>
                                        <div class="hint">
                                            <span class="text-primary"><i class="fa-regular fa-hand-pointer"></i> Click
                                                to
                                                upload</span><br>
                                            <span class="text-secondary"><i class="fa-arrows-alt"></i> or drag and
                                                drop</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Preview grid OUTSIDE the upload-panel -->
                            <div class="mt-2">
                                <div id="additionalPreview" class="row row-cols-3 g-2"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Product video -->
                    <div class="col-12 col-lg-5 g-4 inhouse_video">
                        <div class="card-custom">
                            <div class="text-center">
                                <img src="{{ asset('') }}backend/images/video.png" width="70" alt="video">
                                <h6>Product video</h6>
                            </div>
                            <label class="fs-sm mb-2 text-center">
                                Youtube video link
                                <span class="text-success">(Optional please provide embed link not direct link.)</span>
                            </label>
                            <input type="url" name="video_link" id="videoUrl" class="form-control fs-sm"
                                placeholder="Ex: https://www.youtube.com/embed/5r06lrduscE">
                            <div id="videoMsg" class="mt-2 text-danger-small"></div>
                            <!-- optional: live preview -->
                            <div id="videoPreviewWrap" class="mt-3" style="display:none;">
                                <div class="ratio ratio-16x9">
                                    <iframe id="videoIframe" src="" title="Product video" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- General setup -->
            <div class="card-custom add_category">
                <div class="">
                    <div class="header-title d-flex align-items-center justify-content-between gap-2 mb-4">
                        <div>
                            <img src="{{ asset('') }}backend/images/setup.png" alt="general setup">
                            <span data-i18n="generalSetup">General setup</span>
                        </div>

                        <button class="btn btn-primary btn-sm" id="btnGeneralAllSet" data-bs-toggle="collapse"
                            data-bs-target="#collapseGeneral" aria-expanded="false">
                            <span data-i18n="allSet">All set <i class="fa fa-chevron-down toggle-chevron"></i></span>
                        </button>
                    </div>
                    <div class="collapse" id="collapseGeneral">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label"><span data-i18n="category">Category</span> *</label>
                                    <select class="form-select form-control" name="category_id" id="category_id">
                                        <option data-translate-key="select_category_placeholder">Select Category
                                        </option>
                                        @foreach($categories as $category)
                                        {{-- @php
                                        dd($category);
                                        @endphp --}}
                                        <option value="{{$category->id}}" {{ old('category_id')==$category->id ?
                                            'selected'
                                            :
                                            ''}}>
                                            {{ $category->name['en'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="subCategory">Sub Category</label>
                                    <select class="form-select form-control" name="sub_category_id" id="subcategory_id">

                                        <option value="" disabled selected>Select Sub Category</option>

                                    </select>
                                    @error('subcategory_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="subSubCategory">Sub Sub Category</label>
                                    <select id="subSubCategory" name="sub_sub_category_id" class="form-select">
                                        <option value="">Select Sub Sub Category</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="brand">Brand</label>
                                    <select id="brand" name="brand_id" class="form-select">
                                        <option value="" data-i18n="selectBrand">Select Brand</option>
                                        @if($brands->count()>0)
                                        @foreach($brands as $brand)
                                        <option value="{{$brand->id}}">{{$brand->name}}</option>
                                        @endforeach
                                        @endif

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label"><span data-i18n="productType">Product type</span>
                                        *</label>
                                    <select id="productType" name="product_type" class="form-select">
                                        <option value="" data-i18n="selectproduct">Select type</option>
                                        <option value="101">Digital Product</option>
                                        <option value="102">Physical Product</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="productSku">Product SKU</label>
                                    <input type="text" name="sku" value="{{ old('sku') }}" id="sku" class="form-control"
                                        data-i18n-placeholder="placeholderSku">
                                </div>

                                {{-- <div class="col-md-6">
                                    <label class="form-label"><span data-i18n="unit">Unit</span> *</label>
                                    <select id="unit" name="unit_id" class="form-select">
                                        <option value="" data-i18n="selectUnit">Select Unit</option>
                                        @if ($units->count()>0)
                                        @foreach ($units as $unit )
                                        <option value="{{$unit->id}}">{{$unit->name}}</option>
                                        @endforeach

                                        @endif

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="searchTag">Search tag</label>
                                    <input type="text" id="tags" class="form-control"
                                        data-i18n-placeholder="placeholderSearchTag">
                                </div> --}}

                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Pricing & others -->
            <div class="card-custom add_category">
                <div class="">
                    <div class="header-title d-flex align-items-center justify-content-between gap-2 mb-4">
                        <div>
                            <img src="{{ asset('') }}backend/images/price.png" alt="Pricing & others">
                            <span data-i18n="generalSetup">Pricing & others</span>
                        </div>

                        <button class="btn btn-primary btn-sm" id="btnPricingAllSet" data-bs-toggle="collapse"
                            data-bs-target="#collapsePricing" aria-expanded="false">
                            <span data-i18n="allSet">See All <i class="fa fa-chevron-down toggle-chevron"></i></span>
                        </button>
                    </div>
                    <div class="collapse" id="collapsePricing">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="unitPrice">Unit price ($)</label>
                                    <input type="number" name="price" id="unitPrice" class="form-control" min="0"
                                        step="0.01" data-i18n-placeholder="placeholderUnitPrice">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="minOrderQty">Minimum order qty</label>
                                    <input type="number" name="minimum_purchase_qty" id="minQty" class="form-control"
                                        min="1" step="1" data-i18n-placeholder="placeholderMinQty">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="currentStock">Current stock qty</label>
                                    <input type="number" name="current_stock_qty" id="stockQty" class="form-control"
                                        min="0" step="1" data-i18n-placeholder="placeholderStock">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="discountType">Discount Type</label>
                                    <select id="discountType" class="form-select"></select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="discountAmount">Discount amount</label>
                                    <input type="number" name="discount" id="discountAmount" class="form-control"
                                        min="0" step="0.01" data-i18n-placeholder="placeholderDiscountAmount">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="taxAmount">Tax amount (%)</label>
                                    <input type="number" name="tax_percentage" id="taxAmount" class="form-control"
                                        min="0" step="0.01" data-i18n-placeholder="placeholderTax">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="taxCalculation">Tax calculation</label>
                                    <select id="taxCalc" name="tax_calculation" class="form-select"></select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" data-i18n="shippingCost">Shipping cost ($)</label>
                                    <input type="number" name="shipping_cost" id="shippingCost" class="form-control"
                                        min="0" step="0.01" data-i18n-placeholder="placeholderShipping">
                                </div>

                                <div class="col-12">
                                    <div class="field-card d-flex align-items-center justify-content-between">
                                        <div class="me-2" data-i18n="shippingMultiply">Shipping cost multiply with
                                            quantity
                                        </div>
                                        <div class="form-check form-switch m-0">
                                            <input class="form-check-input" type="checkbox" id="shippingMultiplySwitch">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEO Section (Collapsible) -->
            <div class="card-custom add_category">
                <div class="mb-4">
                    <!-- <div class="section-header seo-toggle-btn" data-bs-toggle="collapse" href="#seoCollapse" role="button" aria-expanded="false" aria-controls="seoCollapse">
                              <h5><i class="fa-solid fa-chart-line"></i> <span data-key="seoSectionTitle">Seo section</span></h5>
                              <i class="fa-solid fa-chevron-down"></i>
                          </div> -->
                    <div class="header-title d-flex align-items-center justify-content-between gap-2 mb-4"
                        data-bs-toggle="collapse" href="#seoCollapse" role="button" aria-expanded="false"
                        aria-controls="seoCollapse">
                        <div>
                            <img src="{{ asset('') }}backend/images/seo.png" alt="SEO">
                            <span data-key="seoSectionTitle">Seo section</span>
                        </div>
                    </div>
                    <div class="collapse" id="seoCollapse">
                        <div class="section-body">
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="mb-3">
                                        <label class="form-label" data-key="metaTitle">Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" data-key="metaDesc">Meta Description</label>
                                        <textarea class="form-control" name="meta_description" rows="5"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-4 add_category">
                                    <div class="card-custom">
                                        <div class="upload-aside">
                                            <h6>Meta Image</h6>
                                            <p>Ratio 2:1</p>
                                        </div>
                                        <div class="upload-panel">
                                            <div class="upload-box" id="thumbZone" role="button"
                                                aria-label="Upload product thumbnail">
                                                <input type="file" name="meta_image" id="imageInput"
                                                    accept="image/jpeg,image/png,image/jpg" hidden>
                                                <img id="thumbInput" class="upload-preview" alt="preview"
                                                    accept="image/*">
                                                <div class="upload-placeholder">
                                                    <div class="upload-icons">
                                                        <img src="{{ asset('') }}backend/images/category/upload.png"
                                                            alt="upload">
                                                    </div>
                                                    <div class="hint">
                                                        <span data-translate-key="click_to_upload"
                                                            class="text-primary"><i
                                                                class="fa-regular fa-hand-pointer"></i> Click to
                                                            upload</span><br><span data-translate-key="drag_and_drop"
                                                            class="text-secondary"><i class="fa-arrows-alt"></i> or drag
                                                            and
                                                            drop</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="indexCheck"><label class="form-check-label" for="indexCheck">Index <span
                                                data-bs-toggle="tooltip"
                                                title="Allow search engines to put this web page on their list or index and show it on search results."><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="noFollowCheck"><label class="form-check-label" for="noFollowCheck">No
                                            Follow
                                            <span data-bs-toggle="tooltip"
                                                title="Instruct search engines not to follow links from this web page."><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="noImageIndexCheck"><label class="form-check-label"
                                            for="noImageIndexCheck">No Image Index <span data-bs-toggle="tooltip"
                                                title="Prevents images from being listed or indexed by search engines"><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="noIndexCheck"><label class="form-check-label" for="noIndexCheck">No
                                            Index
                                            <span data-bs-toggle="tooltip"
                                                title="Disallow search engines to put this web page on their list or index and do not show it on search results."><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="noArchiveCheck"><label class="form-check-label" for="noArchiveCheck">No
                                            Archive <span data-bs-toggle="tooltip"
                                                title="Instruct search engines not to display this webpages cached or saved version."><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="noSnippetCheck"><label class="form-check-label" for="noSnippetCheck">No
                                            Snippet <span data-bs-toggle="tooltip"
                                                title="Instruct search engines not to show a summary or snippet of this webpages content in search results."><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="maxSnippetCheck"><label class="form-check-label"
                                            for="maxSnippetCheck">Max
                                            Snippet <span data-bs-toggle="tooltip"
                                                title="Determine the maximum length of a snippet or preview text of the webpage."><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="maxVideoCheck"><label class="form-check-label" for="maxVideoCheck">Max
                                            Video
                                            Preview <span data-bs-toggle="tooltip"
                                                title="Determine the maximum duration of a video preview that search engines will display"><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox"
                                            id="maxImageCheck"><label class="form-check-label" for="maxImageCheck">Max
                                            Image
                                            Preview <span data-bs-toggle="tooltip"
                                                title="Determine the maximum size or dimensions of an image preview that search engines will display."><i
                                                    class="fa-solid fa-question-circle"></i></span></label></div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <input type="number" id="" class="form-control" placeholder="-1">
                                    </div>
                                    <div class="mb-2">
                                        <input type="number" id="" class="form-control" placeholder="-1">
                                    </div>
                                    <select name="" id="" class="form-select">
                                        <option value="large">Large</option>
                                        <option value="medium">Medium</option>
                                        <option value="small">Small</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 action-buttons">
                    <button type="reset" class="btn btn-reset" data-key="resetBtn">Reset</button>
                    <button type="submit" class="btn btn-primary fs-sm" data-key="submitBtn">Submit</button>
                </div>
            </div>

        </form>

    </div>
</section>
<!--  Add New Product Section End -->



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


                // Fetch Subcategories based on selected category
                            document.getElementById('category_id').addEventListener('change', function() {
                                var categoryId = this.value;
                                // console.log(categoryId);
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


                    //fetch subsub category
                        $('#subcategory_id').on('change', function() {
                        var subcategoryId = $(this).val();
                         console.log(subcategoryId);
                        var subSubCategorySelect = $('#subSubCategory');
                       

                        // Clear old options
                        subSubCategorySelect.html('<option value="">Select Sub Sub Category</option>');

                        if (subcategoryId) {
                            $.ajax({
                                url: '/get-sub-subcategories/' + subcategoryId,
                                type: 'GET',
                                success: function(data) {
                                    data.forEach(function(subsubcategory) {
                                        subSubCategorySelect.append(
                                            $('<option>', {
                                                value: subsubcategory.id,
                                                text: subsubcategory.name.en // adjust field according to your DB (ex: subsubcategory.name['en'])
                                            })
                                        );
                                    });
                                },
                                error: function() {
                                    console.error('Error fetching sub-subcategories');
                                }
                            });
                        }
                    });




    (function () {
      const box = document.getElementById('additionalBox');
      const input = document.getElementById('additionalInput');
      const grid = document.getElementById('additionalPreview');

      if (!box || !input || !grid) return;

      let filesArr = []; // keep current selected files as File[]

      function updateInput() {
        const dt = new DataTransfer();
        filesArr.forEach(f => dt.items.add(f));
        input.files = dt.files;
      }

      function render() {
        grid.innerHTML = '';
        filesArr.forEach((file, i) => {
          const url = URL.createObjectURL(file);
          const col = document.createElement('div');
          col.className = 'col';
          col.innerHTML = `
        <div class="thumb">
          <img src="${url}" alt="">
          <button type="button" class="remove" data-i="${i}" title="Remove">×</button>
        </div>`;
          grid.appendChild(col);
          // free object URL when loaded
          col.querySelector('img').addEventListener('load', () => URL.revokeObjectURL(url));
        });

        grid.querySelectorAll('.remove').forEach(btn => {
          btn.addEventListener('click', () => {
            const idx = +btn.dataset.i;
            filesArr.splice(idx, 1);
            updateInput();
            render();
          });
        });
      }

      function handleFiles(fileList) {
        const imgs = Array.from(fileList || []).filter(f => /^image\//.test(f.type));
        if (!imgs.length) return;
        filesArr = filesArr.concat(imgs);
        updateInput();
        render();
      }

      // Click to open file picker
      box.addEventListener('click', () => input.click());

      // On choose files
      input.addEventListener('change', e => handleFiles(e.target.files));

      // Drag & drop
      box.addEventListener('dragover', e => { e.preventDefault(); box.classList.add('dragover'); });
      box.addEventListener('dragleave', e => { e.preventDefault(); box.classList.remove('dragover'); });
      box.addEventListener('drop', e => {
        e.preventDefault(); box.classList.remove('dragover');
        if (e.dataTransfer?.files?.length) handleFiles(e.dataTransfer.files);
      });

      // Optional: external button (Add Info From Gallery) opens picker
      document.querySelector('.card-custom .row.d-flex .col-lg-3 .btn.btn-primary.fs-sm')
        ?.addEventListener('click', (e) => { e.preventDefault(); input.click(); });

    })();
</script>
<script>
    (function () {
      // Safe query helpers
      const qs = (s, r = document) => r.querySelector(s);
      const qsa = (s, r = document) => [...r.querySelectorAll(s)];

      // Minimal i18n for this page only
      const I18N = {
        en: { meta: { name: "English", code: "EN", dir: "ltr" }, selectLanguage: "English", productName: "Product name", description: "Description" },
        bn: { meta: { name: "বাংলা", code: "BN", dir: "ltr" }, selectLanguage: "বাংলা", productName: "পণ্যের নাম", description: "বর্ণনা" },
        hi: { meta: { name: "हिन्दी", code: "HI", dir: "ltr" }, selectLanguage: "हिन्दी", productName: "प्रोडक्ट का नाम", description: "विवरण" },
        ar: { meta: { name: "العربية", code: "AR", dir: "rtl" }, selectLanguage: "العربية", productName: "اسم المنتج", description: "الوصف" }
      };
      const SKEY = { lang: "prod:lang", colGen: "prod:col:general", colPrice: "prod:col:pricing" };

      // Media state (no additional images here)
      const media = { thumb: null, meta: null, videoUrl: "" };

      // Utils
      function fileToDataURL(file) {
        return new Promise((resolve, reject) => {
          const fr = new FileReader();
          fr.onload = () => resolve(fr.result);
          fr.onerror = reject;
          fr.readAsDataURL(file);
        });
      }
      function bindDropzone(zone, onFiles) {
        if (!zone) return;
        zone.addEventListener("dragover", e => { e.preventDefault(); zone.classList.add("dragover"); });
        zone.addEventListener("dragleave", e => { e.preventDefault(); zone.classList.remove("dragover"); });
        zone.addEventListener("drop", async e => {
          e.preventDefault(); zone.classList.remove("dragover");
          if (e.dataTransfer?.files?.length) await onFiles(e.dataTransfer.files);
        });
      }

      // Language
      function applyLanguage(code) {
        const t = I18N[code] || I18N.en;
        sessionStorage.setItem(SKEY.lang, code);
        document.documentElement.lang = code;
        document.documentElement.dir = t.meta.dir;

        const ddBtn = document.getElementById('languageDropdownButton');
        if (ddBtn) ddBtn.textContent = t.selectLanguage;

        const nameLbl = qsa('[data-key="productNameLabel"]')[0];
        if (nameLbl) nameLbl.textContent = `${t.productName} (${t.meta.code}) *`;
        const descLbl = qsa('[data-key="productDescLabel"]')[0];
        if (descLbl) descLbl.textContent = `${t.description} (${t.meta.code}) *`;

        const sel = qs('#selectedLanguage');
        if (sel) sel.textContent = `${t.meta.name} (${t.meta.code})`;
      }

      // Collapses
      function persistCollapse(id, key) {
        const el = qs('#' + id);
        if (!el) return;
        const saved = sessionStorage.getItem(key);
        const inst = new bootstrap.Collapse(el, { toggle: false });
        if (saved === "true") inst.show(); else inst.hide();

        el.addEventListener('shown.bs.collapse', () => sessionStorage.setItem(key, "true"));
        el.addEventListener('hidden.bs.collapse', () => sessionStorage.setItem(key, "false"));
      }

      // DOM helpers (keep your structure)
      function getMediaRow() {
        return qsa('.add_category .row.g-3')[0] || qs('.add_category');
      }
      function getThumbBox() {
        const r = getMediaRow(); if (!r) return null;
        return qsa('.upload-box', r)[0] || null; // first is thumbnail
      }
      function getMetaBox() {
        return qs('#seoCollapse .upload-box') || null;
      }

      // Thumbnail
      async function setThumbFromFiles(fileList) {
        const box = getThumbBox(); if (!box) return;
        const preview = box.querySelector('img.upload-preview');
        const placeholder = box.querySelector('.upload-placeholder');

        const f = fileList?.[0]; if (!f || !/^image\//.test(f.type)) return;
        const src = await fileToDataURL(f);
        media.thumb = src;

        if (preview) { preview.src = src; preview.style.display = "block"; }
        if (placeholder) placeholder.style.display = "none";
      }
      function clearThumb() {
        const box = getThumbBox(); if (!box) return;
        const preview = box.querySelector('img.upload-preview');
        const placeholder = box.querySelector('.upload-placeholder');
        media.thumb = null;
        if (preview) { preview.src = ""; preview.style.display = "none"; }
        if (placeholder) placeholder.style.display = "";
      }

      // Meta image (SEO)
      async function setMetaFromFiles(fileList) {
        const box = getMetaBox(); if (!box) return;
        const preview = box.querySelector('img.upload-preview');
        const placeholder = box.querySelector('.upload-placeholder');

        const f = fileList?.[0]; if (!f || !/^image\//.test(f.type)) return;
        const src = await fileToDataURL(f);
        media.meta = src;

        if (preview) { preview.src = src; preview.style.display = "block"; }
        if (placeholder) placeholder.style.display = "none";
      }
      function clearMeta() {
        const box = getMetaBox(); if (!box) return;
        const preview = box.querySelector('img.upload-preview');
        const placeholder = box.querySelector('.upload-placeholder');
        media.meta = null;
        if (preview) { preview.src = ""; preview.style.display = "none"; }
        if (placeholder) placeholder.style.display = "";
      }

      // Video
      function setVideoUrl(url) {
        media.videoUrl = (url || "").trim();
        const wrap = qs("#videoPreviewWrap");
        const msg = qs("#videoMsg");
        const iframe = qs("#videoIframe");
        if (!wrap || !msg || !iframe) return;

        msg.textContent = "";
        if (!media.videoUrl) { wrap.style.display = "none"; iframe.src = ""; return; }

        // Normalize youtu.be & watch?v= -> embed
        let emb = media.videoUrl;
        const m1 = media.videoUrl.match(/^https?:\/\/youtu\.be\/([A-Za-z0-9_-]+)/);
        const m2 = media.videoUrl.match(/[?&]v=([A-Za-z0-9_-]+)/);
        if (m1) emb = `https://www.youtube.com/embed/${m1[1]}`;
        else if (m2) emb = `https://www.youtube.com/embed/${m2[1]}`;

        const ok = /^https?:\/\/(www\.)?youtube\.com\/embed\/[A-Za-z0-9_-]+/.test(emb);
        if (!ok) { msg.textContent = "Please use an embed link (e.g., https://www.youtube.com/embed/VIDEO_ID)."; wrap.style.display = "none"; iframe.src = ""; return; }

        iframe.src = emb;
        wrap.style.display = "";
      }

      // Reset (no additional images here)
      // function resetAll(){
      //   ["productName","summernote","sku","tags","unitPrice","minQty","stockQty","discountAmount","taxAmount","shippingCost","videoUrl"].forEach(id=>{
      //     const el = qs("#"+id); if (el) el.value="";
      //   });
      //   const g = bootstrap.Collapse.getOrCreateInstance(qs("#collapseGeneral"), {toggle:false}); g.hide(); sessionStorage.setItem(SKEY.colGen,"false");
      //   const p = bootstrap.Collapse.getOrCreateInstance(qs("#collapsePricing"), {toggle:false}); p.hide(); sessionStorage.setItem(SKEY.colPrice,"false");

      //   clearThumb(); clearMeta(); setVideoUrl("");
      // }
      function resetAll() {
        const curLang = sessionStorage.getItem(SKEY.lang) || 'en';

        // Clear text/number/url/textarea
        qsa('input[type="text"], input[type="number"], input[type="url"], textarea')
          .forEach(el => { el.value = ''; });

        // Clear all file inputs (thumbnail, meta, additional etc.)
        qsa('input[type="file"]').forEach(el => { el.value = ''; });

        // Reset all selects to first option
        qsa('select').forEach(sel => { sel.selectedIndex = 0; });

        // Uncheck all checkboxes/radios
        qsa('input[type="checkbox"], input[type="radio"]').forEach(el => { el.checked = false; });

        // Additiona Image
        if (window.resetAdditionalImages) window.resetAdditionalImages();

        // Media resets
        clearThumb();
        clearMeta();
        if (window.resetAdditionalImages) window.resetAdditionalImages(); // from the first script

        // Video reset
        const v = qs('#videoUrl'); if (v) v.value = '';
        setVideoUrl('');

        // Collapse states: General & Pricing hidden; SEO visible
        const gen = qs('#collapseGeneral');
        const pri = qs('#collapsePricing');
        if (gen) { const c = bootstrap.Collapse.getOrCreateInstance(gen, { toggle: false }); c.hide(); sessionStorage.setItem(SKEY.colGen, 'false'); }
        if (pri) { const c = bootstrap.Collapse.getOrCreateInstance(pri, { toggle: false }); c.hide(); sessionStorage.setItem(SKEY.colPrice, 'false'); }
        const seo = qs('#seoCollapse');
        if (seo) { const c = bootstrap.Collapse.getOrCreateInstance(seo, { toggle: false }); c.show(); }

        // Re-apply language labels/placeholders (keep current language)
        applyLanguage(curLang);
      }

      // Boot
      document.addEventListener("DOMContentLoaded", () => {
        // Language
        applyLanguage(sessionStorage.getItem(SKEY.lang) || "en");
        qsa('.dropdown-item[data-lang]').forEach(a => {
          a.addEventListener("click", e => { e.preventDefault(); applyLanguage(a.dataset.lang); });
        });

        // Collapses persist (default hidden)
        if (sessionStorage.getItem(SKEY.colPrice) === null) sessionStorage.setItem(SKEY.colPrice, "false");
        if (sessionStorage.getItem(SKEY.colGen) === null) sessionStorage.setItem(SKEY.colGen, "false");
        persistCollapse("collapseGeneral", SKEY.colGen);
        persistCollapse("collapsePricing", SKEY.colPrice);

        // SEO forced visible
        const seo = qs("#seoCollapse");
        if (seo) {
          const inst = bootstrap.Collapse.getOrCreateInstance(seo, { toggle: false });
          inst.show();
          const header = qs(".seo-toggle-btn");
          header?.addEventListener("click", e => { e.preventDefault(); e.stopPropagation(); inst.show(); });
          seo.addEventListener('hide.bs.collapse', e => { e.preventDefault(); inst.show(); });
        }

        // "All set" buttons
        qs("#btnGeneralAllSet")?.addEventListener("click", () => {
          const c = bootstrap.Collapse.getOrCreateInstance(qs("#collapseGeneral"), { toggle: false });
          c.show(); sessionStorage.setItem(SKEY.colGen, "true");
          setTimeout(() => qs("#collapseGeneral").scrollIntoView({ behavior: "smooth" }), 150);
        });
        qs("#btnPricingAllSet")?.addEventListener("click", () => {
          const c = bootstrap.Collapse.getOrCreateInstance(qs("#collapsePricing"), { toggle: false });
          c.show(); sessionStorage.setItem(SKEY.colPrice, "true");
          setTimeout(() => qs("#collapsePricing").scrollIntoView({ behavior: "smooth" }), 150);
        });

        // Thumbnail
        const thumbBox = getThumbBox();
        if (thumbBox) {
          const input = thumbBox.querySelector('input[type="file"]');
          if (input) { input.multiple = false; input.addEventListener("change", e => setThumbFromFiles(e.target.files)); }
          thumbBox.addEventListener("click", e => { if (e.target.tagName !== "BUTTON" && input) input.click(); });
          bindDropzone(thumbBox, setThumbFromFiles);
        }

        // Meta image (SEO)
        const metaBox = getMetaBox();
        if (metaBox) {
          const input = metaBox.querySelector('input[type="file"]');
          if (input) { input.multiple = false; input.addEventListener("change", e => setMetaFromFiles(e.target.files)); }
          metaBox.addEventListener("click", e => { if (e.target.tagName !== "BUTTON" && input) input.click(); });
          bindDropzone(metaBox, setMetaFromFiles);
        }

        // Video
        qs("#videoUrl")?.addEventListener("input", e => setVideoUrl(e.target.value));

        // Buttons (only reset; no submit handler)
        qsa(".btn-reset").forEach(b => b.addEventListener("click", e => { e.preventDefault(); resetAll(); }));
      });
    })();
</script>


@endsection