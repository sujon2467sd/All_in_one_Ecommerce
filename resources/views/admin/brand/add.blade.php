@extends('master')
@section('adminSection')
{{-- <!-- Section Start --> test  --}}
<section class="add_category">
    <div class="container">
        <!-- Header -->
        <div class="header-title d-flex align-items-center gap-2 mb-4">
            <img src="{{ asset('') }}backend/images/brand/brand.png" alt="category">
            <span data-translate-key="category_setup_title">Brand Setup</span>
        </div>

        <!-- Language Selector -->
        <div class="row">
            <div class="col-lg-3">
                <div class="lang-selector d-flex align-items-center gap-2 mb-4">
                    <div class="dropdown">
                    <button class="btn dropdown-toggle border-end border-top-0 border-bottom-0 border-start-0 rounded-0 fs-sm" type="button" id="languageDropdownButton" data-bs-toggle="dropdown" aria-expanded="false" data-translate-key="select_language">English (EN)</button>
                    <ul class="dropdown-menu" aria-labelledby="languageDropdownButton">
                        <li><a class="dropdown-item" href="#" data-lang="en" data-lang-name="English (EN)">English (EN)</a></li>
                        <li><a class="dropdown-item" href="#" data-lang="bn" data-lang-name="বাংলা (BN)">বাংলা (BN)</a></li>
                        <li><a class="dropdown-item" href="#" data-lang="hi" data-lang-name="हिन्दी (HI)">हिन्दी (HI)</a></li>
                        <li><a class="dropdown-item" href="#" data-lang="ar" data-lang-name="العربية (AR)">العربية (AR)</a></li>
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
                    <form>
                        <div class="mb-4">
                            <label for="categoryName" class="form-label fw-medium" id="categoryNameLabel" data-translate-key="category_name_label">Brand Name* (EN)</label>
                            <input type="text" class="form-control" id="categoryName" placeholder="Ex: Lux" data-translate-key="new_category_placeholder">
                        </div>
                        <div class="mb-4">
                            <label for="imagealt" class="form-label fw-medium" data-translate-key="set_imgalt_label">Image alt Text*</label>
                            <input type="text" class="form-control" id="imagealt" placeholder="Ex: Apex Brand" data-translate-key="new_imgalt_placeholder">
                        </div>
                    </form>
                </div>

                <!-- Right: upload -->
                <div class="col-lg-6">
                    <div class="upload-panel">
                        <!-- Box -->
                        <div class="upload-box" id="uploadBox" title="Click to upload or drag &amp; drop">
                            <input type="file" id="imageInput" accept="image/jpeg,image/png,image/jpg" hidden="">
                            <img id="previewImg" class="upload-preview" alt="preview">
                            <div class="upload-placeholder">
                                <div class="upload-icons">
                                    <img src="{{ asset('') }}backend/images/category/upload.png" alt="upload">
                                </div>
                                <div class="hint">
                                    <span data-translate-key="click_to_upload" class="text-primary">Click to upload</span><br><span data-translate-key="drag_and_drop" class="text-secondary">or drag and drop</span>
                                </div>
                            </div>
                        </div>
            
                        <!-- Aside -->
                        <div class="upload-aside">
                            <h6 data-translate-key="category_logo_label">Brand Logo</h6>
                            <p data-translate-key="category_logo_upload">Upload Image</p>
                            <div class="help">
                                <p data-translate-key="upload_info">JPG, JPEG, PNG Image size : max 2 MB Ratio 1:1 (500 x 500 px)</p>
                            </div>
                            <div class="d-flex gap-2">
                            <button id="resetBtn" class="btn-reset px-3" data-translate-key="reset_button">Reset</button>
                            <button class="btn btn-primary px-3" data-translate-key="submit_button">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <!-- Category List Card -->
        <div class="card-custom all-orders">
            <div class="row align-items-center mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="input-group search-input-group">
                        <input type="text" class="form-control" data-translate-key="search_by_category_placeholder" placeholder="Search by Brand Name" id="orderIdSearch">
                        <button class="btn" type="button"><svg class="svg-inline--fa fa-magnifying-glass" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="magnifying-glass" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"></path></svg><!-- <i class="fa fa-search"></i> Font Awesome fontawesome.com --></button>
                    </div>
                </div>
                <div class="col-md-6 d-flex justify-content-md-end">
                    <button class="btn btn-primary" data-translate-key="see_all_button" id="seeAllBtn">See all <svg class="svg-inline--fa fa-chevron-down" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"></path></svg><!-- <i class="fa fa-chevron-down"></i> Font Awesome fontawesome.com --></button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th data-translate-key="th_id">ID</th>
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
                        <tr style="display: table-row;">
                            <td>1</td>
                            <td><img src="{{ asset('') }}backend/images/category/1.jpg" alt="Gifts &amp; Crafts" class="category-img"></td>
                            <td class="customer-name">Keithson</td>
                            <td>0</td>
                            <td>15</td>
                            <td><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch"></div></td>
                            <td>
                                <button class="btn action-btn download-action-btn me-2 bg-white"><svg class="svg-inline--fa fa-pen-to-square" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pen-to-square" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z"></path></svg><!-- <i class="fas fa-pen-to-square"></i> Font Awesome fontawesome.com --></button>
                                <button class="btn action-btn btn-delete"><svg class="svg-inline--fa fa-trash-can" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash-can" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z"></path></svg><!-- <i class="fas fa-trash-can"></i> Font Awesome fontawesome.com --></button>
                            </td>
                        </tr>
                        <tr style="display: table-row;">
                            <td>1</td>
                            <td><img src="{{ asset('') }}backend/images/category/1.jpg" alt="Gifts &amp; Crafts" class="category-img"></td>
                            <td class="customer-name">Heith</td>
                            <td>0</td>
                            <td>15</td>
                            <td><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch"></div></td>
                            <td>
                                <button class="btn action-btn download-action-btn me-2 bg-white"><svg class="svg-inline--fa fa-pen-to-square" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pen-to-square" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z"></path></svg><!-- <i class="fas fa-pen-to-square"></i> Font Awesome fontawesome.com --></button>
                                <button class="btn action-btn btn-delete"><svg class="svg-inline--fa fa-trash-can" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash-can" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z"></path></svg><!-- <i class="fas fa-trash-can"></i> Font Awesome fontawesome.com --></button>
                            </td>
                        </tr>
                        <tr style="display: table-row;">
                            <td>1</td>
                            <td><img src="{{ asset('') }}backend/images/category/1.jpg" alt="Gifts &amp; Crafts" class="category-img"></td>
                            <td class="customer-name">tool</td>
                            <td>0</td>
                            <td>15</td>
                            <td><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch"></div></td>
                            <td>
                                <button class="btn action-btn download-action-btn me-2 bg-white"><svg class="svg-inline--fa fa-pen-to-square" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pen-to-square" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z"></path></svg><!-- <i class="fas fa-pen-to-square"></i> Font Awesome fontawesome.com --></button>
                                <button class="btn action-btn btn-delete"><svg class="svg-inline--fa fa-trash-can" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash-can" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z"></path></svg><!-- <i class="fas fa-trash-can"></i> Font Awesome fontawesome.com --></button>
                            </td>
                        </tr>
                        <!-- These rows will be hidden by default -->
                        <tr class="hidden-row" style="display: none;">
                            <td>1</td>
                            <td><img src="{{ asset('') }}backend/images/category/1.jpg" alt="Gifts &amp; Crafts" class="category-img"></td>
                            <td class="customer-name">name</td>
                            <td>0</td>
                            <td>15</td>
                            <td><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch"></div></td>
                            <td>
                                <button class="btn action-btn download-action-btn me-2 bg-white"><svg class="svg-inline--fa fa-pen-to-square" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pen-to-square" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z"></path></svg><!-- <i class="fas fa-pen-to-square"></i> Font Awesome fontawesome.com --></button>
                                <button class="btn action-btn btn-delete"><svg class="svg-inline--fa fa-trash-can" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash-can" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z"></path></svg><!-- <i class="fas fa-trash-can"></i> Font Awesome fontawesome.com --></button>
                            </td>
                        </tr>
                        <tr class="hidden-row" style="display: none;">
                            <td>1</td>
                            <td><img src="{{ asset('') }}backend/images/category/1.jpg" alt="Gifts &amp; Crafts" class="category-img"></td>
                            <td class="customer-name">address</td>
                            <td>0</td>
                            <td>15</td>
                            <td><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch"></div></td>
                            <td>
                                <button class="btn action-btn download-action-btn me-2 bg-white"><svg class="svg-inline--fa fa-pen-to-square" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pen-to-square" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z"></path></svg><!-- <i class="fas fa-pen-to-square"></i> Font Awesome fontawesome.com --></button>
                                <button class="btn action-btn btn-delete"><svg class="svg-inline--fa fa-trash-can" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash-can" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z"></path></svg><!-- <i class="fas fa-trash-can"></i> Font Awesome fontawesome.com --></button>
                            </td>
                        </tr>
                        <tr class="hidden-row" style="display: none;">
                            <td>1</td>
                            <td><img src="{{ asset('') }}backend/images/category/1.jpg" alt="Gifts &amp; Crafts" class="category-img"></td>
                            <td class="customer-name">total</td>
                            <td>0</td>
                            <td>15</td>
                            <td><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch"></div></td>
                            <td>
                                <button class="btn action-btn download-action-btn me-2 bg-white"><svg class="svg-inline--fa fa-pen-to-square" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pen-to-square" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z"></path></svg><!-- <i class="fas fa-pen-to-square"></i> Font Awesome fontawesome.com --></button>
                                <button class="btn action-btn btn-delete"><svg class="svg-inline--fa fa-trash-can" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash-can" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z"></path></svg><!-- <i class="fas fa-trash-can"></i> Font Awesome fontawesome.com --></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
   </section>
<!-- Section End -->
@endsection