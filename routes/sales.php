<?php

use App\Http\Controllers\Sales\QuotationController;
use Illuminate\Support\Facades\Route;

// Quotation routes use the existing database-backed permission middleware.
Route::prefix('quotations')->name('quotations.')->group(function () {
    Route::get('/', [QuotationController::class, 'index'])
        ->middleware('permission:quotations.read')->name('index');

    Route::get('/export/csv', [QuotationController::class, 'exportCsv'])
        ->middleware('permission:quotations.read')->name('export.csv');

    Route::get('/export/pdf', [QuotationController::class, 'exportPdf'])
        ->middleware('permission:quotations.read')->name('export.pdf');

    Route::get('/create', [QuotationController::class, 'create'])
        ->middleware('permission:quotations.create')->name('create');

    Route::post('/', [QuotationController::class, 'store'])
        ->middleware('permission:quotations.create')->name('store');

    Route::get('/trash', [QuotationController::class, 'trash'])
        ->middleware('permission:quotations.read')->name('trash');

    Route::get('/{quotation}/print', [QuotationController::class, 'print'])
        ->middleware('permission:quotations.read')->name('print');

    Route::get('/{quotation}/edit', [QuotationController::class, 'edit'])
        ->middleware('permission:quotations.update')->name('edit');

    Route::put('/{quotation}', [QuotationController::class, 'update'])
        ->middleware('permission:quotations.update')->name('update');

    Route::post('/{quotation}/submit', [QuotationController::class, 'submit'])
        ->middleware('permission:quotations.update')->name('submit');

    Route::post('/{quotation}/decision', [QuotationController::class, 'decide'])
        ->middleware('permission:quotations.approve')->name('decide');

    Route::post('/{quotation}/convert', [QuotationController::class, 'convert'])
        ->middleware('permission:sales_orders.create')->name('convert');

    Route::delete('/{quotation}', [QuotationController::class, 'destroy'])
        ->middleware('permission:quotations.soft_delete')->name('destroy');

    Route::post('/{quotation}/restore', [QuotationController::class, 'restore'])
        ->withTrashed()->middleware('permission:quotations.restore')->name('restore');

    Route::get('/{quotation}', [QuotationController::class, 'show'])
        ->withTrashed()->middleware('permission:quotations.read')->name('show');
});
