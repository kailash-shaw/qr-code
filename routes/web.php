<?php


Route::get('/', 'QRCodeController@index');


Route::get('web-camp', 'QRCodeController@webCamp')->name('webCamp');

Route::post('uploade-data', 'QRCodeController@uploadeData')->name('uploadeData');
Route::get('print-certificate/{id}', 'QRCodeController@print')->name('printData');
Route::match(['get', 'post'], 'feedback/{id}', 'QRCodeController@feedback')->name('feedback');



Route::get('qr-code-scanner', 'QRCodeController@qrScanner');
Route::get('qr-code-generator', 'QRCodeController@qrGenerator');

// Route::group(['middleware' => ['guest']], function () {
//     Route::match(['get', 'post'], 'login', 'AuthController@login')->name('login');
//     Route::match(['get', 'post'], 'signup', 'AuthController@register')->name('register');
//     Route::match(['get', 'post'], 'create-account', 'AuthController@createAccount')->name('createAccount');
// });




Route::get('logout', 'AuthController@logout')->name('logout');




Route::get('contact', 'HomeController@contactUs');
Route::post('contact-post', 'HomeController@contactPost')->name('contactPost');


/***:- Admin section -:***/
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    Route::group(['middleware' => 'auth:admin'], function () {
        // Route::get('/', 'AdminMasterController@dashboardRediect');

        Route::get('dashboard', 'AdminMasterController@adminDashboard')->name('dashboard');
        // Route::get('dashboard', function () {
        //     return redirect()->route('admin.driver.index');
        // })->name('dashboard');


        Route::match(['get', 'post'], 'profile', 'AdminMasterController@adminProfile')->name('adminProfile');

        // Route::resource('content-manager', 'ContentManagerController');

        // Route::resource('testimonial', 'TestimonialController');

        Route::resource('driver', 'ParentController');

        Route::get('download-feedback/{id}', 'ParentController@exportCsv')->name('exportCsv');


        // Route::resource('course-category', 'CourseCategoryController');
        // Route::resource('course-type', 'CourseTypeController');

        // Route::resource('user-role', 'RoleController');
        // Route::resource('user-permission', 'PermissionController');

        Route::resource('faq', 'FaqController');

        Route::resource('contact', 'ContactController');
    });

    Route::get('/', 'AdminMasterController@loginRedirect');

    Route::match(['get', 'post'], 'admin-register', 'AdminMasterController@adminRegister');

    Route::match(['get', 'post'], 'login', 'AdminMasterController@adminLogin')
        ->name('adminLogin')
        ->middleware('guest:admin');


    Route::match(['get', 'post'], 'change-password', 'AdminMasterController@adminChangePassword')
        ->name('adminChangePassword');

    Route::match(['get', 'post'], 'password-reset-link', 'AdminMasterController@adminPasswordResetLink')->name('adminPasswordResetLink');

    Route::match(['get', 'post'], 'forget-password', 'AdminMasterController@adminForgetPassword')->name('adminForgetPassword');

    Route::get('admin-logout', 'AdminMasterController@adminLogout')->name('adminLogout');
});
