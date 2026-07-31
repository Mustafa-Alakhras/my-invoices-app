<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\InvoiceDetailController;
use App\Http\Controllers\InvoiceAttachmentController;
use App\Http\Controllers\InvoiceArchiveController;
use App\Http\Controllers\SectionsController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\InvoiceReportController;
use App\Http\Controllers\CustomerReportController;


Route::get('/', function () {
    return view('auth.login');
});

//Auth::routes();
Auth::routes(['register' => false]);

Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware(['auth', 'active']);
Route::resource('invoices', InvoicesController::class);
Route::resource('sections', SectionsController::class);
Route::resource('products', ProductsController::class);
Route::resource('InvoiceAttachments', InvoiceAttachmentController::class);
Route::get('/section/{id}', [InvoicesController::class, 'getproducts']);
Route::get('InvoiceDetail/{id}', [InvoiceDetailController::class, 'index']);
Route::get('view_file/{invoice_number}/{file_name}', [InvoiceDetailController::class, 'open_file']);
Route::get('download/{invoice_number}/{file_name}', [InvoiceDetailController::class, 'get_file']);
Route::post('delete_file', [InvoiceDetailController::class, 'destroy'])->name('delete_file');
Route::get('edit_invoice/{id}', [InvoicesController::class, 'edit']);
Route::get('status_show/{id}', [InvoicesController::class, 'show'])->name('status_show');
Route::post('/status_update/{id}', [InvoicesController::class, 'status_update'])->name('status_update');
Route::get('invoices_paid', [InvoicesController::class, 'invoice_paid']);
Route::get('invoices_unpaid', [InvoicesController::class, 'invoice_unpaid']);
Route::get('invoices_partial', [InvoicesController::class, 'invoice_partial']);
Route::resource('archive', InvoiceArchiveController::class);
Route::get('print_invoice/{id}', [InvoicesController::class, 'print_invoice']);

Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
});
Route::get('invoices_report', [InvoiceReportController::class, 'index']);
Route::post('search_invoices', [InvoiceReportController::class, 'search_invoices']);
Route::get('customers_report', [CustomerReportController::class, 'index'])->name("customers_report");
Route::post('search_customers', [CustomerReportController::class, 'search_customers']);
Route::get('/{page}', [AdminController::class, 'index']);
