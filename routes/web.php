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
    return redirect("/home");
});

Auth::routes();
Route::group(['middleware' => 'auth'], function () {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('/dashboard', 'HomeController@dashboard')->name('dashboard');
    Route::get('/dashboard_search', 'HomeController@dashboard_search')->name('dashboard_search');
# Room
    Route::get('/room', 'RoomController@all_room')->name('room');
    Route::get('/room/create', 'RoomController@create')->name('create_room');
    Route::post('/room/store', 'RoomController@store_room')->name('store_room');
    Route::get('/room/edit/{id}', 'RoomController@edit_room')->name('edit_room');
    Route::post('/room/update/{id}', 'RoomController@update_room')->name('update_room');
    Route::delete('delete/room/{id}', 'RoomController@delete_room')->name('delete_room');


#Department
    Route::get('/department', 'DepartmentController@all_department')->name('department');
    Route::get('/department/create', 'DepartmentController@create')->name('create_department');
    Route::post('/department/store', 'DepartmentController@store_department')->name('store_department');
    Route::delete('/department/delete/{id}', 'DepartmentController@delete')->name('delete_department');
    Route::get('/department/edit/{id}', 'DepartmentController@edit_department')->name('edit_department');
    Route::post('/department/update/{id}', 'DepartmentController@update_department')->name('update_department');

#Menu
    Route::get('/menu', 'MenuController@all_menu')->name('menu');
    Route::get('/menu/create', 'MenuController@create')->name('create_menu');
    Route::post('/menu/store', 'MenuController@store_menu')->name('store_menu');
    Route::delete('/menu/delete/{id}/', 'MenuController@delete_menu')->name('delete_menu');
    Route::get('/menu/edit/{id}/', 'MenuController@edit_menu')->name('edit_menu');
    Route::post('/menu/update/{id}/', 'MenuController@update_menu')->name('update_menu');

#Service
    Route::get('/service', 'ServiceController@all_service')->name('service');
    Route::get('/service/create', 'ServiceController@create')->name('create_service');
    Route::post('/service/store', 'ServiceController@store_service')->name('store_service');
    Route::delete('/service/delete/{id}', 'ServiceController@delete')->name('delete_service');
    Route::get('/service/edit/{id}', 'ServiceController@edit_service')->name('edit_service');
    Route::post('/service/update/{id}', 'ServiceController@update_service')->name('update_service');

#patient
    Route::get('/patient', 'PatientController@all_patient')->name('patient');
    Route::get('/patient/create', 'PatientController@create_patient')->name('create_patient');
    Route::post('/patient/store', 'PatientController@store')->name('store');
    Route::get('/patient/details/{id}', 'PatientController@detail_patient')->name('detail_patient');
    Route::delete('/patient/delete/{id}', 'PatientController@delete_patient')->name('delete_patient');
    Route::get('/patient/edit/{id}', 'PatientController@edit_patient')->name('edit_patient');
    Route::post('/patient/update/{id}', 'PatientController@update_patient')->name('update_patient');

    Route::get("/search_patient", "PatientController@search_patient")->name("search_patient");
    Route::get("/search_patient_by_appointment_id", "PatientController@search_patient_by_appointment_id")->name("search_patient_by_appointment_id");


#users
    Route::get('/users', 'UserController@index')->name('users');
    Route::get('/users/create', 'UserController@create_users')->name('create_users');
    Route::post('/users/store', 'UserController@store_users')->name('store_users');
    Route::delete('/users/delete/{id}', 'UserController@delete_users')->name('delete_users');
    Route::get('/users/edit/{id}', 'UserController@edit_users')->name('edit_users');
    Route::post('/users/update/{id}', 'UserController@update_users')->name('update_users');

#doctor
    Route::get('/doctors', 'DoctorController@index')->name('doctors');
    Route::get('/doctors/create', 'DoctorController@create_doctors')->name('create_doctors');
    Route::post('/doctors/store', 'DoctorController@store_doctors')->name('store_doctors');
    Route::get('/doctors/edit/{id}', 'DoctorController@edit_doctors')->name('edit_doctors');
    Route::post('/doctors/update/{id}', 'DoctorController@update_doctors')->name('update_doctors');
    Route::delete('/doctors/delete/{id}', 'DoctorController@delete_doctors')->name('delete_doctors');
    Route::get('/doctors/details/{id}', 'DoctorController@profile_doctors')->name('detail_doctors');

    Route::post("department-wise-doctor", "DoctorController@departmentWiseDoctor")->name("department-wise-doctor");
    Route::get("/prescription/{id}", "AppointmentController@prescription")->name("prescription");

    Route::get("/appointment_list/{type?}", "AppointmentController@appointment_list")->name("appointment_list");
# new born
    Route::get('/born', 'BornController@index')->name('born');
    Route::get('/born/create', 'BornController@create')->name('create_born');
    Route::post('/born/store', 'BornController@store')->name('store_born');
    Route::delete('/born/destory/{id}', 'BornController@destory')->name('destory_born');
    Route::get('/born/edit/{id}', 'BornController@edit')->name('edit_born');
    Route::post('/born/update/{id}', 'BornController@update')->name('update_born');
    Route::get('/born/profile/{id}', 'BornController@born_profile')->name('born_profile');
    Route::post('/death/store', 'BornController@death_store')->name('death_store');
    Route::delete('/death/destory/{id}', 'BornController@death_destory')->name('death_destory');

    Route::get('/death/edit/{id}', 'BornController@death_edit')->name('edit_death');
    Route::post('/death/update/{id}', 'BornController@death_update')->name('update_death');
    Route::get('/death/profile/{id}', 'BornController@death_profile')->name('death_profile');
    Route::get("/invoice/{inv_id}", "BillingController@invoice")->name("billing_invoice");

    Route::get("collect_payment", "BillingController@collect_payment")->name("collect_payment");
    Route::get("get_bill_info", "BillingController@getBillInfo")->name("get_bill_info");
    Route::post("store_collection_payment", "BillingController@store_collection_payment")->name("store_collection_payment");
    Route::get("pay_list", "BillingController@pay_list")->name("pay_list");
    Route::get("collection_delete/{id}", "BillingController@collection_delete")->name("collection_delete");
    Route::get("bill_details/{id}", "BillingController@bill_details")->name("bill_details");
    Route::get("schedule_delete/{id}", "AssignDoctorScheduleController@schedule_delete")->name("schedule_delete");
    Route::get("package_delete/{id}", "PackageController@package_delete")->name("package_delete");

    Route::resource("AssignDoctorSchedule", "AssignDoctorScheduleController");
    Route::resource("Appointment", "AppointmentController");
    Route::resource("package", "PackageController");
    Route::resource("billing", "BillingController");

    Route::get('/category', 'CategoryController@index')->name('category');
    Route::post('/category/store', 'CategoryController@store')->name('category_store');
    Route::delete('/cateogry/destroy/{id}', 'CategoryController@destroy')->name('category_destroy');
    Route::post('/cateogry/update/', 'CategoryController@update')->name('category_update');
    Route::get('/cateogry/edit/', 'CategoryController@edit')->name('category_edit');

    Route::get('/income', 'IncomeExpensesController@index')->name('income');
    Route::post('/income/store', 'IncomeExpensesController@store')->name('income_store');
    Route::delete('/income/destroy/{id}', 'IncomeExpensesController@destroy')->name('income_destroy');
    Route::post('/income', 'IncomeExpensesController@search')->name('income_search');

    //settings
    Route::get("/settings", "HomeController@settings")->name("settings");
    Route::post("/settings", "HomeController@settings1");

    // sms
    Route::get('/reminder', 'SmsReminder@create')->name('reminder');

    Route::get('/sms/doctor', 'SmsReminder@doctor_index')->name('doctor_index');
    Route::get('/sms/patient', 'SmsReminder@patient_index')->name('patient_index');

    Route::get('/sms/history/', 'SmsReminder@index')->name('sms_history_index');
    Route::post('/reminder/store', 'SmsReminder@store')->name('reminder_store');
    Route::get('/reminder/dlt/{id?}', 'SmsReminder@dlt')->name('reminder_dlt');

    Route::get('paitent_sms','SMSPortal@paitent_sms')->name("paitent_sms");
    Route::get('doctor_sms','SMSPortal@doctor_sms')->name("doctor_sms");
    Route::get('reminder_sms','SMSPortal@reminder_sms')->name("reminder_sms");
    Route::get('custom_sms','SMSPortal@custom_sms')->name("custom_sms");

    //store
    Route::get('/store-category', 'StoreCategoryController@index')->name('store_category');
    Route::post('/store-category-create', 'StoreCategoryController@store')->name('store_category_create');
    Route::delete('/store-category-delete/{id}', 'StoreCategoryController@destroy')->name('store_category_destroy');

    Route::get('/stock', 'StockController@index')->name('stock');
    Route::post('/stock-create', 'StockController@store')->name('stock_create');
    Route::delete('/stock-delete/{id}', 'StockController@destroy')->name('stock_destroy');

    Route::get('/store-transaction', 'StoreTransactionController@index')->name('store_transaction');
    Route::post('/store-transaction-create', 'StoreTransactionController@store')->name('store_transaction_create');
    Route::delete('/store-transaction-delete/{id}', 'StoreTransactionController@destroy')->name('store_transaction_destroy');
    Route::post('/store-transaction-search', 'StoreTransactionController@search')->name('store_transaction_search');

    Route::post('/discharge/store', 'BornController@discharge_store')->name('discharge_store');
    Route::delete('/discharge/destory/{id}', 'BornController@discharge_destory')->name('discharge_destory');

    Route::get('/discharge/edit/{id}', 'BornController@discharge_edit')->name('edit_discharge');
    Route::post('/discharge/update/{id}', 'BornController@discharge_update')->name('update_discharge');
    Route::get('/discharge/profile/{id}', 'BornController@discharge_profile')->name('discharge_profile');

});
