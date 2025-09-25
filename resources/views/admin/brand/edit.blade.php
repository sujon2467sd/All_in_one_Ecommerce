@extends('master')
@section('adminSection')
{{--
<!-- Section Start --> test --}}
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
                        <button
                            class="btn dropdown-toggle border-end border-top-0 border-bottom-0 border-start-0 rounded-0 fs-sm"
                            type="button" id="languageDropdownButton" data-bs-toggle="dropdown" aria-expanded="false"
                            data-translate-key="select_language">English (EN)</button>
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
                    <button class="btn border-0 text-primary fs-sm" id="selectedLanguage">English (EN)</button>
                </div>
            </div>
        </div>

        {{-- success message start --}}
        @if(Session::get('success'))
        <div class="alert alert-success">
            {{session::get('success')}}
        </div>
        @endif
        {{-- sucess message end --}}

        {{-- error message start --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        {{-- error message end --}}


        <!-- Add Brand Form Card -->
        <div class="card-custom">
            <div class="row g-4">
                <!-- Left: inputs -->
                <div class="col-lg-6">
                    <form action="{{route('admin.brand.update', $brand->id)}}" method="POST" id="categoryForm"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="categoryName" class="form-label fw-medium" id="categoryNameLabel"
                                data-translate-key="category_name_label">Brand Name* (EN)</label>

                            <input type="text" name="name[en]" class="form-control"
                                value="{{ old('name.en', $brand->name['en'] ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="categoryName" class="form-label fw-medium" id="categoryNameLabel"
                                data-translate-key="category_name_label">Brand Name* (BN)</label>

                            <input type="text" name="name[bn]" class="form-control"
                                value="{{ old('name.bn', $brand->name['bn'] ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label for="imagealt" class="form-label fw-medium"
                                data-translate-key="set_imgalt_label">Image alt Text*</label>
                            <input type="text" name="logo_alt_text" class="form-control" id="imagealt"
                                value="{{ old('logo_alt_text', $brand->logo_alt_text ?? '') }}"
                                placeholder="Ex: Apex Brand" data-translate-key="new_imgalt_placeholder">
                        </div>

                        <div class="mb-4">
                            <label for="imagealt" class="form-label fw-medium"
                                data-translate-key="set_imgalt_label">Serial*</label>
                            <select name="serial" id="" class="form-select">
                                <option value="1" {{ $brand->serial == 1 ? 'selected' : '' }}>1</option>
                                <option value="2" {{ $brand->serial == 2 ? 'selected' : '' }}>2</option>
                                <option value="3" {{ $brand->serial == 3 ? 'selected' : '' }}>3</option>
                                <option value="4" {{ $brand->serial == 4 ? 'selected' : '' }}>4</option>
                                <option value="5" {{ $brand->serial == 5 ? 'selected' : '' }}>5</option>
                                <option value="6" {{ $brand->serial == 6 ? 'selected' : '' }}>6</option>
                                <option value="7" {{ $brand->serial == 7 ? 'selected' : '' }}>7</option>
                                <option value="8" {{ $brand->serial == 8 ? 'selected' : '' }}>8</option>
                                <option value="9" {{ $brand->serial == 9 ? 'selected' : '' }}>9</option>
                                <option value="10" {{ $brand->serial == 10 ? 'selected' : '' }}>10</option>

                            </select>
                        </div>



                </div>

                <!-- Right: upload -->
                <div class="col-lg-6">

                    <div class="mb-4">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <div class="form-check form-switch">
                            <!-- Hidden field ensures "0" gets sent if switch is unchecked -->
                            <input type="hidden" name="status" value="2">

                            <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{
                                $brand->status == 1 ? 'checked' : '' }}>
                        </div>
                    </div>


                    <div class="mb-4">
                        <label for="imagealt" class="form-label fw-medium"
                            data-translate-key="set_imgalt_label">Top</label>
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox"
                                role="switch" value="2" name="top" id="top" {{ $brand->top==2 ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="upload-panel">
                        <!-- Box -->

                        <div class="upload-box" id="uploadBox" title="Click to upload or drag &amp; drop">
                            <input type="file" name="logo" id="imageInput">
                            {{-- <input type="file" name="logo" id="imageInput" accept="image/jpeg,image/png,image/jpg"
                                hidden=""> --}}
                            <img id="previewImg" class="upload-preview" alt="preview">
                            <div class="upload-placeholder">
                                <div class="upload-icons">
                                    <img src="{{ asset($brand->logo) }}" alt="upload">
                                </div>
                                <div class="hint">
                                    <span data-translate-key="click_to_upload" class="text-primary">Click to
                                        upload</span><br><span data-translate-key="drag_and_drop"
                                        class="text-secondary">or drag and drop</span>
                                </div>
                            </div>
                        </div>

                        <!-- Aside -->
                        <div class="upload-aside">
                            <h6 data-translate-key="category_logo_label">Brand Logo</h6>
                            <p data-translate-key="category_logo_upload">Upload Image</p>
                            <div class="help">
                                <p data-translate-key="upload_info">JPG, JPEG, PNG Image size : max 2 MB Ratio 1:1 (500
                                    x 500 px)</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button id="resetBtn" class="btn-reset px-3"
                                    data-translate-key="reset_button">Reset</button>
                                <button class="btn btn-primary px-3" data-translate-key="submit_button">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>


    </div>
</section>
<!-- Section End -->


@endsection