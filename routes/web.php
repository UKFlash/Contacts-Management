<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomFieldController;

Route::get('/', function () {
    return redirect()->route('contacts.index');
});

Route::get('/contacts/search', [ContactController::class, 'search'])->name('contacts.search');
Route::post('/contacts/merge', [ContactController::class, 'merge'])->name('contacts.merge');
Route::resource('contacts', ContactController::class)->except(['create']);
Route::resource('custom-fields', CustomFieldController::class)->only(['index', 'store', 'update', 'destroy']);
Route::patch('/custom-fields/{custom_field}/toggle-active', [CustomFieldController::class, 'toggleActive'])->name('custom-fields.toggle-active');
Route::patch('/custom-fields/{custom_field}/toggle-show-in-table', [CustomFieldController::class, 'toggleShowInTable'])->name('custom-fields.toggle-show-in-table');
Route::patch('/custom-fields/{custom_field}/toggle-required', [CustomFieldController::class, 'toggleRequired'])->name('custom-fields.toggle-required');
