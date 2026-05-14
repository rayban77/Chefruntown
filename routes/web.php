<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/ui', function(){
    return view("delivery_agent.orders");
});

// General
Route::namespace('Web')->group(function () {
    Route::get('/', 'WebController@index')->name('homepage');
    Route::get('/file/{path}', 'WebController@read_file')->name('read_file');
    Route::get('/region/food-categories/{id}', 'WebController@regionFoodCategories')->name('region_food_categories');
    Route::get('/how-to-order', 'WebController@how_to_order')->name('how_to_order');
    Route::get('/contact-us', 'WebController@contact_us')->name('contact_us');
    Route::get('/partner-with-us', 'WebController@partner_with_us')->name('partner_with_us');
    Route::get('/about-us', 'WebController@about_us')->name('about_us');
    Route::get('/our-blog', 'WebController@our_blog')->name('our_blog');
    Route::get('/blog-details{id}/{slug}', 'WebController@blog_details')->name('blog_details');

    Route::as('dish.')->prefix('dish')->group(function () {
        Route::get('index', 'DishController@index')->name('index');
        Route::get('details/{id}/{slug}', 'DishController@info')->name('details');
        Route::post('/place-order', 'DishController@place_order')->name('place_order')->middleware('auth', 'verified');
    });


    Route::prefix('our-chefs')->as('web.chef.')->group(function () {
        Route::get('/', 'ChefController@index')->name('index');
        Route::get('/{id}/{slug}', 'ChefController@info')->name('info');
    });
});


Route::namespace('User\Web')->middleware(['auth', 'verified', 'active_user'])->group(function () {

    Route::as('cart.')->prefix('cart')->group(function () {
        Route::get('/', 'CartController@items')->name('items');

        Route::post('/process', 'CartController@processCartActions')->name('process');
        // Route::post('/remove', 'CartController@removeProductFromCart')->name('remove');
        Route::get('/checkout', 'CartController@checkout')->name('checkout');
        Route::post('/checkout/success/{data}', 'CartController@checkoutSuccess')->name('checkout.success');
        Route::post('/update-quantity', 'CartController@updateQuantity')->name('update_quantity');


        Route::post('/charge/{method}', 'CartController@charge')->name('charge');
        Route::get('/receipt/{order}', 'CartController@receipt')->name('receipt');
        Route::get('handle-payment', 'CartController@handlePayment')->name('make.payment');
        Route::get('cancel-payment', 'CartController@paymentCancel')->name('cancel.payment');
        Route::get('payment-success', 'CartController@paymentSuccess')->name('success.payment');
    });
});




Route::get('/migrate/fresh', function () {
    $output = [];  //'--path' => 'vendor/laravel/passport/database/migrations'
    \Artisan::call('migrate:fresh', $output);
    dd($output);
});


Route::get('/migrate', function () {
    $output = [];  //'--path' => 'vendor/laravel/passport/database/migrations'
    \Artisan::call('migrate', $output);
    dd($output);
});

// Auth


Route::get('/auth/redirect', 'SocialController@redirect');
Route::get('/auth/google/callback', 'SocialController@callback');

// Route::get('/auth/redirect', 'SocialAuthGoogleController@redirect');
// Route::get('/auth/google/callback', 'SocialAuthGoogleController@callback');




Auth::routes(['verify' => true]);


Route::get('/home', 'HomeController@index')->name('home')->middleware(['verified', 'active_user']);
Route::get('/logout', 'HomeController@logout')->name('logout');



// Users
Route::middleware(['auth', 'active_user'])->middleware('verified')->group(function () {
    Route::get('/home', 'HomeController@index')->name('home');



    Route::namespace('User\Web')->as('user.')->prefix('user')->group(function () {
        Route::get('dashboard', 'UserController@index')->name('dashboard');
        Route::get('settings', 'UserController@settings')->name('settings');
        Route::resource('addresses', 'AddressController');
        Route::match(['get', 'post'], 'update-profile', 'UserController@updateProfile')->name('updateProfile');
        Route::match(['get', 'post'], 'change-password', 'UserController@changePassword')->name('changePassword');
        Route::match(['get', 'post'], 'deactivate-account', 'UserController@deactivateAccount')->name('deactivateAccount');

        Route::as('dish.')->group(function () {
            Route::post('comment/store', 'DishController@storeComment')->name('comment.store');
            Route::post('review/store', 'DishController@storeReview')->name('review.store');
        });

        Route::as('wallet.')->prefix('wallet')->group(function () {
            Route::post('/fund', 'WalletController@fund')->name('fund');
            Route::post('/withdraw', 'WalletController@withdraw')->name('withdraw');
        });
    });


    // Chefs
    Route::namespace('Chef\Web')->as('chef.')->group(function () {

        Route::get('/become-a-chef', 'VerificationController@applyChef')->name('apply');
        Route::post('/submit-chef-application', 'VerificationController@submitChef')->name('apply.submit');


        // Verified chefs
        Route::prefix('chef')->middleware(['chef', 'active_user'])->group(function () {
            Route::get('/dashboard', 'HomeController@index')->name('dashboard');
            Route::match(['get', 'post'], '/submit-food', 'Controller@store')->name('submitFood');
            Route::match(['get'], '/view-dishes', 'ChefController@show');
            Route::post('fetch_food_cats', 'ChefController@food_cats');
            Route::resource('dishes', 'ChefFoodController');
            Route::resource('dishes/image', 'ChefFoodImageController');
            Route::prefix('orders')->as('orders.')->group(function () {
                Route::get('/', 'OrderController@index')->name('index');
                Route::post('/update', 'OrderController@update')->name('update');
                Route::post('/mark-food-as-ready', 'OrderController@foodReady')->name('food.ready');
            });
            Route::get('/account', 'HomeController@account')->name('account');
        });
    });
});


// Admins
Route::namespace('Admin')->as('admin.')->prefix('admin')->middleware(['admin', 'active_user'])->group(function () {
    Route::get('/dashboard', 'AdminController@index')->name('dashboard');

    Route::get('/verify-chef-info/{id}', 'ChefsController@verify_chef_info')->name('verify_chef_info');
    Route::post('/verify-chef-status/{id}', 'ChefsController@verify_chef_status')->name('verify_chef_status');
    Route::resource('chefs', 'ChefsController');

    Route::get('/unverified-agents', 'DeliveryAgentController@unverified_agents')->name('unverified_agents');
    Route::get('/verify-agent-info/{id}', 'DeliveryAgentController@verify_agent_info')->name('verify_agent_info');
    Route::post('/verify-agent-status/{id}', 'DeliveryAgentController@verify_agent_status')->name('verify_agent_status');
    Route::resource('agents', 'DeliveryAgentController');

    Route::get('/unapproved-dishes', 'AdminController@unapproved_dishes')->name('unapproved_dishes');
    Route::get('/verify-dish-info/{id}', 'AdminController@verify_dish_info')->name('verify_dish_info');
    Route::post('/verify-dish-status/{id}', 'AdminController@verify_dish_status')->name('verify_dish_status');
    Route::get('/approved-dishes', 'AdminController@approved_dishes')->name('approved_dishes');
    Route::resource('admins', 'AdminController');


    Route::resource('food/regions', 'RegionController');

    Route::resource('food/categories', 'FoodCategoryController');

    Route::resource('delivery/agents', 'DeliveryAgentController');

    Route::as('image.')->prefix('image')->group(function () {
        Route::resource('categories', 'FoodImageCategoryController');
        Route::resource('gallery', 'FoodImageGalleryController');
    });
});

// DeliveryAgent
Route::namespace('DeliveryAgent\Web')->as('delivery_agent.')->prefix('agent')->middleware(['delivery', 'active_user'])->group(function () {
    Route::get('/dashboard', 'DeliveryAgentController@index')->name('dashboard');
    Route::get('/become-a-delivery-agent', 'VerificationController@applyAgent')->name('applyAgent');
    Route::post('/submit-application', 'VerificationController@submitAgent')->name('applyAgent.submit');
    Route::resource('orders', 'OrderController');
    Route::get('/orders/{orderItem}/mark-as-picked-up', 'OrderController@markAsPickedUp')->name('orders.mark.picked_up');
    Route::post('/orders/mark-as-delivered', 'OrderController@markAsDelivered')->name('orders.mark.delivered');
});

Route::get('details', function () {
    dd(request()->ip());
});
