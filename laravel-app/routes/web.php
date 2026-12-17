<?php

use Illuminate\Support\Facades\Route;
use App\Models\Recipe;
use App\Models\BakingClass;
use App\Models\Product;


// ==========================================
// CHEF KECIK HOMEPAGE
// ==========================================

// Existing homepage
Route::view('/', 'chefkecik.home');

// Redirect old homepage URL
Route::redirect('/index.html', '/');


// ==========================================
// RECIPES
// ==========================================

// Redirect old Recipes preview
Route::redirect('/recipes-preview', '/recipes-design');

// Recipes page connected to MySQL
Route::get('/recipes-design', function () {

    $recipes = Recipe::query()
        ->where('is_published', true)
        ->latest()
        ->get();

    return view('recipes', compact('recipes'));

});


// ==========================================
// BAKING CLASSES
// ==========================================

Route::get('/baking-classes-design', function () {

    $classes = BakingClass::query()
        ->where('is_published', true)
        ->orderBy('class_date')
        ->get();

    return view('baking-classes', compact('classes'));

});


// ==========================================
// MENU
// ==========================================

Route::get('/menu-preview', function () {

    $products = Product::query()
        ->where('is_published', true)
        ->orderBy('category')
        ->orderBy('name')
        ->get();

    $menuCategories = $products->groupBy(
        fn ($product) => $product->category ?: 'Others'
    );

    return view('chefkecik.menu', [
        'menuCategories' => $menuCategories,
    ]);

});


// ==========================================
// NEW HOMEPAGE PREVIEW
// ==========================================

// Preview your friend's updated homepage
// without replacing the existing homepage

Route::view('/home-preview', 'chefkecik.home');
// Chef Kecik Events Preview

Route::get('/events-preview', function () {

    $galleries = \App\Models\EventGallery::query()
        ->where('is_published', true)
        ->orderByDesc('event_date')
        ->get();

    return view('chefkecik.events', [
        'galleries' => $galleries,
    ]);

});


// CHEF KECIK EVENT ENQUIRY

Route::get('/event-enquiry',
    [\App\Http\Controllers\EventEnquiryController::class, 'create']
)->name('event-enquiry.create');

Route::post('/event-enquiry',
    [\App\Http\Controllers\EventEnquiryController::class, 'store']
)->middleware('throttle:5,1')
 ->name('event-enquiry.store');


// Chef Kecik About Page
Route::view('/about-preview', 'chefkecik.about');

Route::view('/outlets-preview', 'chefkecik.outlets')->name('outlets.preview');

Route::view('/contact-preview', 'chefkecik.contact')->name('contact.preview');

Route::view('/media/awards-preview', 'chefkecik.awards')->name('media.awards');

Route::view('/media/collaborations-preview', 'chefkecik.collaborations')->name('media.collaborations');

Route::view('/shoppe-preview', 'chefkecik.shoppe')->name('shoppe.preview');
