<?php
use Illuminate\Support\Facades\Route;
use Skynettechnologies\SkynetAccessibilityScanner\Http\Controllers\SettingsController;

Route::prefix('skynettechnologies/statamic-skynet-accessibility-scanner')->name('skynettechnologies/statamic-skynet-accessibility-scanner.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('settings');
});
