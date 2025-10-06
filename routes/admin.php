<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\AttributeValueController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\SubSubCategoryController;
use App\Http\Controllers\Admin\UnitController;

Route::middleware('guest')->group(function () {
    Route::get('admin/login', [AdminController::class, 'login'])
        ->name('admin.login');
    Route::post('admin/login', [AdminController::class, 'loginStore'])->name('admin.store');

    // Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
    //     ->name('password.request');

    // Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
    //     ->name('password.email');

    // Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
    //     ->name('password.reset');

    // Route::post('reset-password', [NewPasswordController::class, 'store'])
    //     ->name('password.store');
});

Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/logout', [AdminController::class, 'Adminlogout'])->name('admin.logout');
    // Brand
    Route::controller(BrandController::class)->group(function () {
        Route::get('/brand/create', 'create')->name('admin.brand.create');
        Route::get('/brand/list', 'list')->name('admin.brand.list');
        Route::post('/brand/store', 'store')->name('admin.brand.store');
        Route::get('/brand/edit/{uid}', 'edit')->name('admin.brand.edit');
        Route::post('/brand/update/{brand}', 'update')->name('admin.brand.update');
        Route::get('/brand/delete/{uid}', 'destroy')->name('admin.brand.delete');
        Route::post('/brand/status/{uid}', 'updateStatus');
    });
    // End Brand

    //Category
    Route::resource('category', CategoryController::class);
    Route::post('/category/status/{uid}', [CategoryController::class, 'updateStatus']);

    //SubCategory
    Route::resource('sub-category', SubCategoryController::class);
    Route::post('/sub-category/status/{uid}', [SubCategoryController::class, 'updateStatus']);

    //Sub SubCategory
    Route::resource('sub-sub-category', SubSubCategoryController::class);
    Route::get('/get-subcategories/{category_id}', [SubSubCategoryController::class, 'GetSubCategory']);
    Route::post('/sub-sub-category/status/{uid}', [SubSubCategoryController::class, 'updateStatus']);

    // Attribute
    Route::resource('attribute', AttributeController::class);
    Route::post('/attribute/status/{uid}', [AttributeController::class, 'updateStatus']);
    //Attribute Value
    Route::resource('attribute-value', AttributeValueController::class);
    Route::post('/attribute-value/status/{uid}', [AttributeValueController::class, 'updateStatus']);
    //unit 
    Route::resource('unit', UnitController::class);

    //product
    Route::resource('product', ProductController::class);
    Route::get('/get-sub-subcategories/{subcategory_id}', [ProductController::class, 'GetSubSubCategory']);

    //language
    Route::resource('language', LanguageController::class);
    Route::post('/language/status/{uid}', [LanguageController::class, 'updateStatus']);

    //currency
    Route::resource('currency', CurrencyController::class);
    Route::post('/currency/status/{uid}', [CurrencyController::class, 'updateStatus']);

    //coupon
    Route::resource('coupon', CouponController::class);
    Route::post('/coupon/status/{uid}', [CouponController::class, 'updateStatus']);
});
