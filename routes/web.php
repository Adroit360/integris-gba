<?php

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

if (env('APP_ENV') === 'production' || env('ENABLE_HTTPS')) {
    URL::forceScheme('https');
}

Route::get('/', function () { return view('welcome'); });
Route::get('/terms-and-conditions', function () { return view('pages.terms'); })->name('terms');
Route::get('/privacy-policy', function () { return view('pages.privacy'); })->name('privacy');

Auth::routes();

Route::resource('receipts','ReceiptController')->parameters(['receipts' => 'receipts']);

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/clei', 'HomeController@clei')->name('clei');

Route::get('/resources', 'HomeController@resources')->name('resources');
Route::get('/changepass','HomeController@changePass')->name('changePass');
Route::post('/changepass','HomeController@changePassword')->name('changePassword');
Route::post('/simplepasschange','HomeController@simplePassChange')->name('simplePassChange');
Route::get('/settings','HomeController@settings')->name('settings');
Route::post('/upSettings','HomeController@upSettings')->name('upSettings');

Route::get('/profile/edit', 'ProfileController@edit')->name('editProfile');
Route::put('/profile/update', 'ProfileController@update')->name('updateProfile');
Route::get('/profile/avatar', 'ProfileController@uploadAvatar')->name('uploadAvatar');
Route::put('/profile/avatar', 'ProfileController@updateAvatar')->name('updateAvatar');
Route::get('/gs', function() {
	return \Illuminate\Support\Facades\DB::table('manual_dues')
            ->leftJoin('white_lists', 'manual_dues.bar_number', '=', 'white_lists.bar_number')
            ->get();
});

Route::get('/conf_pay/{conf_pay}','ConferenceController@conf_pay')->name('conf_pay');

Route::name('conference.')->prefix('conference')->middleware(['has_profile'])->group(function () {
	Route::post('/pay','ConferenceController@pay')->name('pay');
	Route::resource('menu','MenuController');
	Route::get('/splash','ConferenceController@splash')->name('splash');
	Route::get('/outline','ConferenceController@outline')->name('outline');
	Route::get('/menu','ConferenceController@menu')->name('menu');
	Route::get('/payback','ConferenceController@payback')->name('payback');
	Route::get('/register', 'ConferenceController@register')->name('register');
	Route::get('/hotels', 'ConferenceController@hotels')->name('hotels');
	Route::get('/genqr', 'ConferenceController@genQr')->name('genqr');
	Route::post('/ticket', 'ConferenceController@ticket')->name('ticket');
});
Route::resource('conference','ConferenceController')->middleware(['has_profile']);

Route::name('locator.')->prefix('locator')->group(function () {
	Route::get('/','LocatorController@index')->name('index');
	Route::get('/lawyers','LocatorController@lawyers')->name('lawyers');
	Route::get('/chambers','LocatorController@chambers')->name('chambers');
	Route::get('/chambers/{chambers}','LocatorController@showChambers')->name('showChambers');
	Route::get('/lawyers/{lawyer}','LocatorController@profile')->name('profile');
	Route::post('/lawyers/{lawyer}','LocatorController@contact')->name('contact');
});

Route::resource('license','LicenseController')->middleware(['has_profile']);
Route::post('/license/{license}/pay','LicenseController@pay')->name('makePayment');
Route::get('/payback', 'LicenseController@payback')->name('payback');

Route::get('/search/whitelist/{data?}', 'SearchController@whiteList')->name('whiteList');
Route::get('/search/goodlawyers/{data?}', 'SearchController@goodLawyers')->name('goodlawers');
Route::get('/search/chambers/{data?}', 'SearchController@chambers')->name('searchChambers');
Route::get('/search/pupchambers/{data?}', 'SearchController@pupchambers')->name('searchPupChambers');

Route::get('/dues','DuesController@index')->name('dues.index');
Route::post('/dues/pay','DuesController@pay')->name('payDues');
Route::get('/paycall','PaymentController@payCall')->name('payCall');
Route::get('/paycaller','PaymentController@payCaller')->name('payCaller');

Route::get('/dues/{dues}','DuesController@show')->name('dues.show');

Route::post('/chambers/{chambers}/pay','ChambersController@pay')->name('payChambers');
Route::get('/chambers/payback', 'ChambersController@payback')->name('chambers.payback');
Route::resource('chambers','ChambersController')->except(['index'])->parameters(['chambers' => 'chambers']);

Route::group(['middleware' => ['glc_approver']], function () {
	Route::get('/echambers/glc', 'EChambersController@glc')->name('echambers.glc');
	Route::post('/echambers/{chambers}/glcapprove', 'EChambersController@glcApprove')->name('echambers.glcapprove');
	Route::post('/echambers/{chambers}/reject', 'EChambersController@reject')->name('echambers.reject');
	Route::post('/echambers/{chambers}/inspect', 'EChambersController@inspect')->name('echambers.inspect');
	Route::post('/echambers/{chambers}/report','EChambersController@report')->name('echambers.report');
	Route::post('/echambers/{chambers}/delreport','EChambersController@delreport')->name('echambers.delreport');
});
Route::get('/echambers/renew','EChambersController@renew')->name('echambers.renew');
Route::post('/echambers/renewal','EChambersController@renewal')->name('echambers.renewal');
Route::post('/echambers/newrenewal/{gChambers}','EChambersController@newRenewal')->name('echambers.newRenewal');
Route::get('/echambers/{chambers}/addlawyers','EChambersController@addLawyers')->name('echambers.addlawyers');
Route::post('/echambers/{chambers}/addhead','EChambersController@addHead')->name('echambers.addHead');
Route::get('/echambers/{chambers}/delhead/{id}','EChambersController@delHead')->name('delHead');
Route::post('/echambers/{chambers}/addjunior','EChambersController@addJunior')->name('echambers.addJunior');
Route::get('/echambers/{chambers}/uploads','EChambersController@uploads')->name('echambers.uploads');
Route::post('/echambers/{chambers}/upload','EChambersController@upload')->name('echambers.upload');
Route::post('/echambers/{chambers}/delupload/{type}','EChambersController@delUpload')->name('echambers.delupload');
Route::get('/echambers/{chambers}/invoices','EChambersController@invoices')->name('echambers.invoices');
Route::get('/echambers/{chambers}/deljunior/{id}','EChambersController@delJunior')->name('delJunior');
Route::post('/echambers/{chambers}/pay','EChambersController@pay')->name('payEChambers');
Route::get('/echambers/payback', 'EChambersController@payback')->name('echambers.payback');
Route::get('/echambers/{chambers}/cert', 'EChambersController@cert')->name('echambers.cert');
Route::resource('echambers','EChambersController')->parameters(['echambers' => 'chambers']);

Route::get('/pupilage/apply', 'PupilageController@apply')->name('applyPupilage');
Route::post('/pupilage/{pupil}/submit', 'PupilageController@submit')->name('submitPupilage');
Route::put('/pupilage/{pupil}/complete', 'PupilageController@complete')->name('completePupilage');
Route::group(['middleware' => ['senior']], function () {
	Route::get('/pupilage/{pupil}/action', 'PupilageController@action')->name('actionPupilage');
	Route::post('/pupilage/{pupil}/accept', 'PupilageController@accept')->name('acceptPupilage');
	Route::post('/pupilage/{pupil}/approve', 'PupilageController@approve')->name('approvePupilage');
});
Route::group(['middleware' => ['glc_approver']], function () {
	Route::get('/pupilage/glc', 'PupilageController@glc')->name('pupilage.glc');
	Route::post('/pupilage/{pupil}/glcapprove', 'PupilageController@glcApprove')->name('glcApprove');
});
Route::get('/pupilage/payback', 'PupilageController@payback')->name('pupilage.payback');
Route::resource('pupilage', 'PupilageController')->parameters(['pupilage' => 'pupil']);

// Route::get('/app/chambers/renew', 'ChambersController@renew')->name('renewChambers');
// Route::post('/app/chambers/store', 'ChambersController@storeRenew')->name('storeRenew');
// Route::post('/app/chambers/pay','ChambersController@pay')->name('payChambers');
// Route::get('/app/chambers/payback', 'ChambersController@payback')->name('paybackChambers');
// Route::get('/app/chambers/{chambers}', 'ChambersController@showRenew')->name('showRenew');

Route::group(['middleware' => ['admin_pass']], function () {
	Route::name('datatable.')->prefix('datatable')->group(function () {
	    Route::get('/admin/{post}', 'DataTableController@admin')->name('admin');
	});

	Route::name('ajax.')->prefix('ajax')->group(function () {
		Route::get('/admin/{post}/{data}', 'AdminController@ajax')->name('admin.ajax');
	});

	Route::name('admin.')->prefix('admin')->group(function () {
		Route::get('/exports/{id}', 'AdminController@exports')->name('exports');
		Route::get('/products/{product}/edit', 'AdminController@prodedit')->name('prodedit');
		Route::post('/products/{product}/save', 'AdminController@prodsave')->name('prodsave');
		Route::post('/passreset', 'AdminController@passreset')->name('passReset');
		Route::post('/deluser', 'AdminController@deluser')->name('deluser');
		Route::get('/settings','AdminController@settings')->name('settings');
		Route::post('/upSettings','AdminController@upSettings')->name('upSettings');
		Route::get('/o_settings','AdminController@otherSettings')->name('otherSettings');
		Route::post('/o_settings','AdminController@upOtherSettings')->name('upOtherSettings');
	    Route::get('/', 'AdminController@dash')->name('dash');
	    Route::get('/{post}', 'AdminController@index')->name('index');
	    Route::post('/{post}', 'AdminController@store')->name('master.store');
		Route::post('/{post}/delpost', 'AdminController@delpost')->name('delpost');
	    Route::get('/{post}/excel', 'AdminController@excel')->name('master.excel');
	    Route::post('/{post}/import', 'AdminController@import')->name('import');
	    Route::put('/{post}/{id}', 'AdminController@update')->name('master.update');
	});
});

// Route::name('manage.')->prefix('manage')->group(function () {
// 	Route::resource('users', 'UserManageController')->only(['index', 'store', 'update']);
// });

Route::resource('biometrics','BiometricController')->middleware(['paid_dues', 'has_profile']);

Route::post('orders/{order}/pay','OrderController@pay')->name('payOrder');
Route::get('orders/{order}/manual','OrderController@manual')->name('manualOrder');
Route::get('/orders/payback','OrderController@payback')->name('paybackOrder');
Route::get('/orders/{order}/cert','OrderController@cert')->name('orders.cert');
Route::resource('orders','OrderController');
// Route::get('/gchambers/{gchambers}/renewals','EChambersController@renewals')->name('gchambersRenewals');

Route::get('products/{product}/regdues','ProductController@regdues')->name('products.regdues');
Route::get('products/{product}/sub','ProductController@sub')->name('products.sub');
Route::get('products/{product}/coptions','ProductController@coptions')->name('products.coptions');
Route::put('products/{product}/coptions','ProductController@coptionsUpdate')->name('products.coptionsUpdate');
Route::get('products/{product}/flight','ProductController@flight')->name('products.flight');
Route::put('products/{product}/flight','ProductController@flightUpdate')->name('products.flightUpdate');
Route::get('products/{product}/confiles','ProductController@confiles')->name('products.confiles');
Route::post('products/dboxdown','ProductController@dboxdown')->name('products.dboxdown');
Route::resource('products','ProductController');

Route::name('shop.')->prefix('shop')->group(function () {
	Route::get('/', 'ShopController@index')->name('index');
	Route::get('cart', 'ShopController@cart')->name('cart');
	Route::get('add-to-cart/{id}', 'ShopController@addToCart')->name('addtocart');
	Route::get('submit', 'ShopController@submit')->name('submit');
	Route::patch('update-cart', 'ShopController@update')->name('update');
	Route::delete('remove-from-cart', 'ShopController@remove')->name('remove');
});