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

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();
// Route::get('/home', 'HomeController@index');
// Route::get('/admin/change', 'HomeController@change');
// Route::post('/admin/change_password', 'HomeController@change_password');
Route::get('/', 'DashboardController@index');
Route::get('/change', 'DashboardController@change');
Route::post('/change_password', 'DashboardController@change_password');

//---MASTERDATA---//
//Kapal
Route::get('/admin/datamaster/datakapal', 'KapalController@index')->name('kapal.index');
Route::post('/admin/datamaster/datakapal', 'KapalController@store')->name('kapal.store');
Route::delete('/admin/datamaster/datakapal/{nama_kapal}', 'KapalController@destroy')->name('kapal.destroy');

//Gudang
Route::get('/admin/datamaster/datagudang', 'GudangController@index')->name('gudang.index');
Route::post('/admin/datamaster/datagudang', 'GudangController@store')->name('gudang.store');
Route::delete('/admin/datamaster/datagudang/{nama_gudang}', 'GudangController@destroy')->name('gudang.destroy');

//Container
Route::get('/admin/datamaster/datacontainer', 'ContainerController@index')->name('container.index');
Route::post('/admin/datamaster/datacontainer', 'ContainerController@store')->name('container.store');
Route::delete('/admin/datamaster/datacontainer/{nama}', 'ContainerController@destroy')->name('container.destroy');

//Customer
Route::get('/admin/datamaster/datacustomer', 'CustomerController@index')->name('customer.index');
Route::post('/admin/datamaster/datacustomer', 'CustomerController@store')->name('customer.store');
Route::delete('/admin/datamaster/datacustomer/{nama_customer}', 'CustomerController@destroy')->name('customer.destroy');

//Tarif
Route::get('/admin/datamaster/datatarif', 'TarifController@index')->name('tarif.index');
Route::post('/admin/datamaster/datatarif', 'TarifController@store')->name('tarif.store');
Route::delete('/admin/datamaster/datatarif/{nama_jasa}', 'TarifController@destroy')->name('tarif.destroy');
//---MASTERDATA---//


// Work Order
Route::get('/admin/workorder', 'WorkorderController@index')->name('workorder.index');
Route::post('/admin/workorder', 'WorkorderController@store')->name('workorder.store');
Route::post('/admin/workorder-detail', 'WorkorderController@storedetail')->name('workorder.storedetail');
Route::get('/admin/workorder/{id}', 'WorkorderController@show')->name('workorder.show');
Route::get('/admin/workorderdetail/{id}', 'WorkorderController@showdetail')->name('workorder.showdetail');
Route::get('/admin/workorder/generate-pdf/{nomor_wo}', 'WorkorderController@generatePDF')->name('admin.workorder.generate-pdf');


// Ann Import
Route::get('/admin/annimport', 'AnnimportController@index')->name('annimport.index');
Route::post('/admin/annimport', 'AnnimportController@store')->name('annimport.store');
Route::post('/admin/annimport/import-excel', 'AnnimportController@importExcel')->name('annimport.importExcel');
Route::post('/admin/annimport/{no_container}/update-status', 'AnnimportController@updateStatus')->name('annimport.updateStatus');
Route::delete('/admin/annimport/{no_container}', 'AnnimportController@destroy')->name('annimport.destroy');

// Survey
Route::get('/admin/survey', 'SurveyController@index')->name('survey.index');
Route::get('/admin/survey/create', 'SurveyController@create')->name('survey.create');
Route::post('/admin/survey', 'SurveyController@store_detail')->name('survey.store_detail');

// Billing
Route::get('/admin/billing', 'BillingController@index')->name('billing.index');
Route::get('/admin/billing/searchWorkOrder', 'BillingController@searchWorkOrder')->name('billing.searchWorkOrder');
Route::post('/admin/billing/savePayment', 'BillingController@savePayment')->name('billing.savePayment');

// Payment
Route::get('/admin/payment', 'PaymentController@index')->name('payment.index');

// Gatein
Route::get('/admin/gatein', 'GateinController@index')->name('gatein.index');
Route::post('/admin/gatein', 'GateinController@store')->name('gatein.store');

// Gateout
Route::get('/admin/gateout', 'GateoutController@index')->name('gateout.index');
Route::post('/admin/gateout', 'GateoutController@store')->name('gateout.store');

// Report In
Route::get('/admin/reportin', 'ReportinController@index')->name('reportin.index');

// Report By Customer
Route::get('/admin/reportcustomer', 'ReportcustomerController@index')->name('reportcustomer.index');
Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
